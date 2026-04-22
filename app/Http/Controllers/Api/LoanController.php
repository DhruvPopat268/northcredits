<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Infrastructure\ApiServiceResponse;
use App\Infrastructure\AppConstant;
use App\Infrastructure\Media;
use App\Infrastructure\ServiceResponse;
use App\Infrastructure\SmsSend;
use App\Models\AppliedCoupon;
use App\Models\BankAccount;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\LoanPurpose;
use App\Models\LoanType;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\LoanTypeSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;
use PDF;

class LoanController extends BaseController
{

    // Helpers
    public function generateTransactionId($userId){

        $todayDate = Carbon::now()->format('d_m_Y_g_i_s');
        $orderId = 'XX' . preg_replace('/[^a-zA-Z0-9\']/', '', microtime());

        if (!empty($todayDate)) {
            $todayDate = explode('_', $todayDate);
            if (count($todayDate) == 6) {
                $orderId = 'TI_UI' . $userId . 'D' . $todayDate[0] . 'M' . $todayDate[1] . 'Y' . $todayDate[2] . 'H' . $todayDate[3] . 'I' . $todayDate[4] . 'S' . $todayDate[5];
            }
        }
//        dd($orderId);
        return $orderId;
    }





//    public function getPenalty($obj, $id){
//        foreach ($obj as $i => $row) {
//            if ($row['id'] == $id) {
//                return $row;
//            }
//        }
//        return [];
//    }


    // Get Loan Type
    public function getLoanType(Request $request){

        $reqData = $request->all();
        $response = new ApiServiceResponse();


        $record = LoanType::orderBy('amount')->get()->toArray();

        if (!empty($record)) {
            $user = $this->getUser();
            $maxLoanAmount = Loan::where('customer_id', $user->id)->max('amount');

//            $maxLoanAmount = 20;
            $isNextOpenIndex = null;
            foreach ($record as $i => $row) {
                $row['isOpened'] = 1;
                if ($row['amount'] > $maxLoanAmount) {
                    $row['isOpened'] = 0;
                    if ($isNextOpenIndex === null) {
                        $isNextOpenIndex = $i;
//                        dd($isNextOpenIndex);
                    }
                }
                $record[$i] = $row;
            }

//            dd($isNextOpenIndex, $record);
            if (!empty($record[$isNextOpenIndex])) {
                $record[$isNextOpenIndex]['isOpened'] = 1;
            }
//            dd($record);

        }

        $response->Data = $record;
        $response->IsSuccess = true;
        $response->Data = $record;

        return $this->GetJsonResponse($response);

    }


    // Get Loan List
    public function getLoanList(Request $request){

        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $record = LoanType::select('id', 'name', 'amount', 'tenure_days')->orderBy('name')->get()->toArray();

        $response->Data = $record;
        $response->IsSuccess = true;
        $response->Message = 'Record Found successfully.';
        $response->Data = $record;

        return $this->GetJsonResponse($response);

    }


    // Get Loan Details
    public function getLoanDetails(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();

        // Check validation [
        $validation = [
            'id' => 'required',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $record = LoanType::with([
            'loanDocumentMap.loanDocument' => function ($q){
//                $q->select('id', 'title', 'loan_type_id');
            }, 'loanEligibilityCriteriaMap.loanEligibllityCriteria' => function ($q){
//                $q->select('id', 'title', 'loan_type_id');
            }])->find($reqData['id'])->toArray();


        if (!empty($record['loan_document_map'])) {
            $record['loan_document'] = array_column($record['loan_document_map'], 'loan_document');
        }

        if (!empty($record['loan_eligibility_criteria_map'])) {
            $record['loan_eligibllity_criteria'] = array_column($record['loan_eligibility_criteria_map'], 'loan_eligibllity_criteria');
        }
        unset($record['loan_document_map'], $record['loan_eligibility_criteria_map']);

        $user = $this->getUser();
        $record['coins'] = $user->coins;

        $response->Data = $record;
        $response->IsSuccess = true;
        $response->Message = 'record found successfully.';
        $response->Data = $record;

        return $this->GetJsonResponse($response);

    }


    // Get Transaction Info
    public function getTransactionInfo(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();

        $user = $this->getUser();
        $data = [
            'transaction_id' => $this->generateTransactionId($user['id']),
            'date' => Carbon::now()->format('d-m-Y h:i:s'),
        ];


        $response->Data = $data;
        $response->IsSuccess = true;
        $response->Message = 'record found successfully.';

        return $this->GetJsonResponse($response);

    }


    // Apply For Loan
    public function applyForLoan(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();

        // Check validation [
        $validation = [
            'loan_type_id' => 'required',
            'accident_cover' => 'required',
            'loan_purpose_id' => 'required',
            'bank_account_id' => 'required',
            'device_id' => 'required',
            'ip_address' => 'required',
            'transaction_id' => 'required',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

//        checkCouponCode

        $loanType = LoanType::with([
            'loanTypeDocuments' => function ($q){
                $q->select('id', 'title', 'loan_type_id');
            }, 'loanTypeCriteria' => function ($q){
                $q->select('id', 'title', 'loan_type_id');
            }])->find($reqData['loan_type_id'])->toArray();

        $user = $this->getUser();

        if (!empty($user->loan_id)) {
            $response->Message = 'Your loan is already active.';
            return $this->GetJsonResponse($response);
        }

        $loanPurpose = LoanPurpose::find($reqData['loan_purpose_id'])->toArray();
        $finalAmount = $loanType['transfer_to_bank'];
        $couponAmount = 0;

        if (!empty($reqData['coupon_id'])) {
            $coupon = Coupon::find($reqData['coupon_id'])->toArray();
//            dd($coupon['amount']);
            $couponAmount = $coupon['amount'];
            $finalAmount += $couponAmount;
        }

        if (!empty($reqData['coin'])) {
            if ($user->coins - $reqData['coin'] < 0) {
                $response->Data = 'Insufficient coins.';
                return $this->GetJsonResponse($response);

            }
            $user->coins -= $reqData['coin'];
            $user->save();
            $finalAmount += $reqData['coin'];
        }

        $accidentCover = getValue($reqData, 'accident_cover', 't');
        if ($accidentCover) {
            $finalAmount -= $loanType['insurance_premium'];
        }

        $record = new Loan;
        $record->accident_cover = $accidentCover;
        $record->loan_purpose_id = getValue($reqData, 'loan_purpose_id');
        $record->bank_account_id = getValue($reqData, 'bank_account_id');
        $record->device_id = getValue($reqData, 'device_id');
        $record->ip_address = getValue($reqData, 'ip_address');

        $record->customer_id = $user['id'];
        $record->transaction_id = $reqData['transaction_id'];
        $record->loan_purpose_title = $loanPurpose['name'];
        $record->name = $loanType['name'];
        $record->description = $loanType['description'];
        $record->amount = $loanType['amount'];
        $record->interest_rate = $loanType['interest_rate'];
        $record->total_interest = $loanType['total_interest'];
        $record->insurance_premium = $loanType['insurance_premium'];
        $record->process_fees = $loanType['process_fees'];
        $record->loan_sign_fees = $loanType['loan_sign_fees'];
        $record->gst = $loanType['gst'];
        $record->installments = $loanType['installments'];
        $record->transfer_to_bank = $loanType['transfer_to_bank'];
        $record->tenure_month = $loanType['tenure_month'];
        $record->tenure_days = $loanType['tenure_days'];
        $record->coupon_amount = $couponAmount;
        $record->coin = getValue($reqData, 'coin', 's');
        $record->final_amount = $finalAmount;
        $record->total_pay_amount = $loanType['amount'] + $loanType['total_interest'];

        $record->save();

        $user->loan_id = $record->id;
        $user->save();

        if (!empty($reqData['coupon_id'])) {

            $addCoupon = new AppliedCoupon;
            $addCoupon->customer_id = $user->id;
            $addCoupon->loan_id = $record->id;
            $addCoupon->coupon_id = $coupon['id'];
            $addCoupon->save();

        }

        // Loan Installment [
//        $fullLoanAmount = $record->total_pay_amount;
//        $installmentAmount = ceil($fullLoanAmount / $record->tenure_month);
        $newInstallment = [];
        $tenureDays = AppConstant::$tenureDays;
        $now = Carbon::now();
        $installmentPer = explode('%', $record->installments);
//        dd($installmentPer);
        foreach ($installmentPer as $i => $row) {
            if (!is_numeric($row)) {
                continue;
            }

//            dd($i , $row);
//            dd($tenureDays, $i + 1, $tenureDays * ($i + 1));

            $tenureAmount = ceil(($row / 100) * $loanType['amount']);
            $tenureTotalInterest = ceil(($row / 100) * $record->total_interest);
            $endDate = $now->addDays($tenureDays * ($i + 1))->format('Y-m-d');

            // cccc
//            dd($endDate);

            $newInstallment[] = [
                'loan_id' => $record->id,
                'amount' => $tenureAmount + $tenureTotalInterest,
                'end_date' => $endDate,
                'principle_amount' => $tenureAmount,
                'interest' => $tenureTotalInterest,

            ];
        }
//        dd($newInstallment);
//        dd($newInstallment);
        if (!empty($newInstallment)) {
            LoanInstallment::insert($newInstallment);
        }
//        dd($record, $newInstallment);

        // ] Loan Installment

        $response->Data = $record;
        $response->IsSuccess = true;
        $response->Message = 'record created successfully.';

        return $this->GetJsonResponse($response);

    }


    // Get Loan Installment
    public function getLoanInstallment(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();

        // Check validation [
        $validation = [
            'loan_type_id' => 'required',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

        $loanType = LoanType::with([
            'loanTypeDocuments' => function ($q){
                $q->select('id', 'title', 'loan_type_id');
            }, 'loanTypeCriteria' => function ($q){
                $q->select('id', 'title', 'loan_type_id');
            }
        ])->find($reqData['loan_type_id']);

        if (empty($loanType)) {
            return $this->GetJsonResponse($response);
        }
        $loanType = $loanType->toArray();
        $user = $this->getUser();


//        $loanPurpose = LoanPurpose::find($reqData['loan_purpose_id'])->toArray();
        $finalAmount = $loanType['transfer_to_bank'];

        $couponAmount = 0;
        if (!empty($reqData['coupon_id'])) {
            $coupon = Coupon::find($reqData['coupon_id'])->toArray();
            $couponAmount = $coupon['amount'];
            $finalAmount += $couponAmount;
        }
        if (!empty($reqData['coin'])) {
            $finalAmount += $reqData['coin'];
        }

//        $record = new Loan;
        $loan = [
//            'accident_cover' => getValue($reqData, 'accident_cover', 't'),
//            'loan_purpose_id' => getValue($reqData, 'loan_purpose_id'),
//            'bank_account_id' => getValue($reqData, 'bank_account_id'),
//            'device_id' => getValue($reqData, 'device_id'),
//            'ip_address' => getValue($reqData, 'ip_address'),

            'customer_id' => $user['id'],
            'transaction_id' => $this->generateTransactionId($user['id']),
//            'loan_purpose_title' => $loanPurpose['name'],
            'name' => $loanType['name'],
            'description' => $loanType['description'],
            'amount' => $loanType['amount'],
            'total_interest' => $loanType['total_interest'],
            'insurance_premium' => $loanType['insurance_premium'],
            'process_fees' => $loanType['process_fees'],
            'loan_sign_fees' => $loanType['loan_sign_fees'],
            'gst' => $loanType['gst'],
            'transfer_to_bank' => $loanType['transfer_to_bank'],
            'installments' => $loanType['installments'],
            'tenure_month' => $loanType['tenure_month'],
            'tenure_days' => $loanType['tenure_days'],
            'coupon_amount' => $couponAmount,
            'coin' => getValue($reqData, 'coin', 's'),
            'final_amount' => $finalAmount,
            'total_pay_amount' => $loanType['amount'] + $loanType['total_interest'],
        ];


        // Loan Installment [
        $fullLoanAmount = $loan['total_pay_amount'];
        $newInstallment = [];
        $tenureDays = AppConstant::$tenureDays;
//        $tenureAmount = ceil($loanType['amount'] / $loan['tenure_month']);
//        $tenureTotalInterest = ceil($loanType['total_interest'] / $loan['tenure_month']);
//        foreach (range(1, $loan['tenure_month']) as $i => $row) {
        $installmentPer = explode('%', $loan['installments']);
//        dd($installmentPer);
        foreach ($installmentPer as $i => $row) {
            if (!is_numeric($row)) {
                continue;
            }

//            dd($i , $row);
//            dd($tenureDays, $i + 1, $tenureDays * ($i + 1));

            $tenureAmount = ceil(($row / 100) * $loanType['amount']);
            $tenureTotalInterest = ceil(($row / 100) * $loanType['total_interest']);

            $endDate = Carbon::now();
            $endDate = $endDate->addDays($tenureDays * ($i + 1))->format('Y-m-d');

//            $installmentAmount = ceil($fullLoanAmount / $loan['tenure_month']);
//            dd($endDate);
            $newInstallment[] = [
                'index' => $i + 1,
                'amount' => $tenureAmount + $tenureTotalInterest,
                'end_date' => $endDate,
                'principle_amount' => $tenureAmount,
                'interest' => $tenureTotalInterest,

            ];
        }

        $loan['installment'] = $newInstallment;
        // ] Loan Installment

        $response->Data = $loan;
        $response->IsSuccess = true;
        $response->Message = 'record created successfully.';

        return $this->GetJsonResponse($response);

    }


    // Send Sign Service Otp
    public function sendSignServiceOtp(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();


        $user = $this->getUser();
        $user->otp = empty($user->otp) ? rand(100000, 999999) : $user->otp;
        $user->save();
        SmsSend::sendOtpSms($user->phone, $user->otp);

        $response->IsSuccess = true;
        $response->Message = 'otp send successfully.';
        return $this->GetJsonResponse($response);

    }


    // Verify Sign Service Otp
    public function verifySignServiceOtp(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();

        // Check validation [
        $validation = [
            'otp' => 'required',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $user = $this->getUser();

        if ($user->otp != $reqData['otp']) {
            $response->Message = 'OTP does not match. ';
            return $this->GetJsonResponse($response);
        }

        $user->otp = null;
        $user->save();

        $response->IsSuccess = true;
        $response->Message = 'otp verified successfully.';
        return $this->GetJsonResponse($response);

    }


    // Verify Biometric
    public function verifyBiometric(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();

//        dd($reqData);
        // Check validation [
        $validation = [
//            'loan_id' => 'required',
            'passport_image' => 'required',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $user = $this->getUser();
//        $loan = Loan::find($reqData['loan_id']);
//
//        dd($reqData['loan_id']);
//        if (empty($loan)) {
//            return $this->GetJsonResponse($response);
//        }
//        dd($loan);

        $loanPassportImage = $this->setMedia($reqData, 'UserMedia', 'passport_image', null);
        $loanPassportImage = Media::getUserMedia($loanPassportImage);

        $userPassportImage = Media::getUserMedia($user->passport_image);
        
        $My_Message = $loanPassportImage;

//        dd($user->toArray());
        if (empty($userPassportImage) || empty($loanPassportImage)) {
            return $this->GetJsonResponse($response);
        }
//        dd($userPassportImage, $loanPassportImage);

        // Match Face [

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.gridlines.io/face-api/verify",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => '{"file_1_url": "' . $userPassportImage . '","file_2_url": "' . $loanPassportImage . '","consent": "Y"}',
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "X-API-Key: i3DK6NYX20NluKONbKU0HLUddlKtEIvR",
                "X-Auth-Type: API-Key"
            ],
        ]);

        $biometricVerifyRes = curl_exec($curl);
        curl_close($curl);


        /*$file1Base64 = 'storage/app/' . $user['passport_image'];
        $file2Base64 = $reqData['passport_image'];
        $file2Base64 = base64_encode(file_get_contents($file2Base64));
        $file1Base64 = base64_encode(file_get_contents($file1Base64));
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.gridlines.io/face-api/verify',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
                "file_1_base64": "' . $file1Base64 . '",
                "file_2_base64": "' . $file2Base64 . '",
                "consent": "Y"
            }',
            CURLOPT_HTTPHEADER => array(
                'X-Auth-Type: API-Key',
                'X-API-Key: i3DK6NYX20NluKONbKU0HLUddlKtEIvR',
                'Content-Type: application/json'
            ),
        ));

        $biometricVerifyRes = curl_exec($curl);

        curl_close($curl);*/

        if (empty($biometricVerifyRes)) {
            $response->ApiResponse = $biometricVerifyRes;
            $response->Message = 'Something went wrong.';
            return $this->GetJsonResponse($response);
        }


        $biometricVerifyRes = json_decode($biometricVerifyRes, true);
//                dd($biometricVerifyRes);

        $response->ApiResponse = $biometricVerifyRes;

//        dd($biometricVerifyRes);

        if (empty($biometricVerifyRes['status']) || $biometricVerifyRes['status'] != 200) {
//            $response->Message = !empty($biometricVerifyRes['message']) ? $biometricVerifyRes['message'] : 'Somthing is wrong.';
            return $this->GetJsonResponse($response);
        }

//        dd($biometricVerifyRes);
        $response->IsSuccess = true;
        if ($biometricVerifyRes['data']['code'] !== 1000) {
            $response->Data = !empty($biometricVerifyRes['data']['confidence']) ? $biometricVerifyRes['data']['confidence'] : '';
            $response->Message = !empty($biometricVerifyRes['data']['message']) ? $biometricVerifyRes['data']['message'] : '';
            return $this->GetJsonResponse($response);
        }
        // ] Match Face
//        dd($biometricVerifyRes);

//        $response->IsSuccess = true;
        $response->Data = $biometricVerifyRes;
        $response->Message = 'Biometric verified successfully.';
        $response->My_Message = $loanPassportImage;
        return $this->GetJsonResponse($response);

    }


    // Get Applied Loans
    public function getAppliedLoans(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();


        $user = $this->getUser();
        $loans = Loan::where('customer_id', $user->id)->orderByDesc('id')->get()->toArray();

        foreach ($loans as $i => $row) {
            $loans[$i]['index'] = $i + 1;
        }
        $response->Data = $loans;
        $response->IsSuccess = true;
        $response->Message = 'Record found.';
        return $this->GetJsonResponse($response);

    }


    // Get Applied Loan Details
    public function getAppliedLoanDetails(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();

        // Check validation [
        $validator = Validator::make($reqData, [
            'loan_id' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $loans = Loan::with('loanInstallments')->find($reqData['loan_id']);

        if (empty($loans)) {
            return $this->GetJsonResponse($response);
        }

        $loans = $loans->toArray();
        if (!empty($loans['loan_installments'])) {
            foreach ($loans['loan_installments'] as $i => $row) {
                $row['index'] = $i + 1;
                if (!$row['is_completed']) {
                    $row['is_completed'] = 2;
//                    break;
                }
                $loans['loan_installments'][$i] = $row;
            }
        }
        $response->Data = $loans;
        $response->IsSuccess = true;
        $response->Message = 'Record found.';
        return $this->GetJsonResponse($response);

    }


    // Get Current Loan
    public function getCurrentLoan(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();

        $user = $this->getUser();
        if (empty($user->loan_id)) {
            $response->Message = 'Active loan not found.';
            return $this->GetJsonResponse($response);
        }

        $loans = Loan::with('loanInstallments')->find($user->loan_id);

        if (empty($loans)) {
            return $this->GetJsonResponse($response);
        }


        $loans = $loans->toArray();
        // xxxx
        if (!empty($loans['loan_installments'])) {
            foreach ($loans['loan_installments'] as $i => $row) {
                $row['index'] = $i + 1;
                if (!$row['is_completed'] && empty($loans['current_installment_date'])) {
//                    $row['end_date'] = '0001-8-23';
                    $date = Carbon::parse($row['end_date']);
                    $now = Carbon::now();
                    $row['day_difference'] = $date->diffInDays($now);
                    $row['is_completed'] = 2;
                    $loans['current_installment_date'] = $row['end_date'];

                    // Penalty [
                    $row['penalty_amount'] = 0;
                    $row['overdue_interest_amount'] = 0;

                    if ($date->format('Y-m-d') < $now->format('Y-m-d')) {

                        if ($row['day_difference'] >= 1) {
                            $row['penalty_amount'] = ($row['principle_amount'] * 2) / 100;
                            $penaltyAmount = $row['penalty_amount'];
                        }

                        if ($row['day_difference'] >= 2) {
                            $row['penalty_amount'] += (($row['principle_amount'] / 100) * 0.02) * 30;
                            $row['overdue_interest_amount'] = ($row['penalty_amount'] / 100) * 3;
                            $overdueInterestAmount = $row['overdue_interest_amount'];
                        }

                        if ($row['day_difference'] >= 3 && $row['day_difference'] <= 30) {
                            $row['overdue_interest_amount'] = $row['overdue_interest_amount'] * ($row['day_difference'] - 1);
                        }

                        if ($row['day_difference'] >= 31) {
                            $row['penalty_amount'] = (($row['principle_amount'] * 0.12) / 100) * 60;
                            $row['penalty_amount'] += $penaltyAmount;
                            $overdueInterestAmount2 = (($row['penalty_amount'] / 100) * 3);
                            $row['overdue_interest_amount'] = ($overdueInterestAmount * 29) + $overdueInterestAmount2;
                        }

//                        if ($row['day_difference'] >= 32) {
//                            $overdueInterestAmount2 = $row['overdue_interest_amount'];
//                            $row['overdue_interest_amount'] = ($overdueInterestAmount * 29) + $row['overdue_interest_amount'];
//
//                        }

                        if ($row['day_difference'] >= 32) {
                            $row['overdue_interest_amount'] += $overdueInterestAmount2 * ($row['day_difference'] - 31);
                        }


//                        $row['penalty_amount'] = ceil(($row['principle_amount'] * $penaltyPer) / 100);
//                        $row['overdue_interest_amount'] = ceil(($row['penalty_amount'] * $penaltyPer) / 100);

                    }
//                    dd($row['day_difference']);

//                    $row['penalty_amount'] = AppConstant::$penaltyAmount * $row['day_difference'];
                    // ] Penalty
//                    $row['overdue_interest_amount'] = ceil(($row['interest'] / 100) * $row['day_difference']);
                    $row['penalty_amount'] = ceil($row['penalty_amount']);
                    $row['overdue_interest_amount'] = ceil($row['overdue_interest_amount']);
                    $row['pay_amount'] = $row['penalty_amount'] + $row['overdue_interest_amount'] + $row['principle_amount'] + $row['interest'];
//                    break;
                }
                $loans['loan_installments'][$i] = $row;
            }
        }
        $response->Data = $loans;
        $response->IsSuccess = true;
        $response->Message = 'Loan found.';
        return $this->GetJsonResponse($response);

    }


    // Store Loan Installment
    public function storeLoanInstallment(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();

        // Check validation [
        $validator = Validator::make($reqData, [
            'loan_installment_id' => 'required',
            'payment_id' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $user = $this->getUser();
        if (empty($user->loan_id)) {
            $response->Message = 'Active loan not found.';
            return $this->GetJsonResponse($response);
        }

        $installment = LoanInstallment::find($reqData['loan_installment_id']);

        if (empty($installment)) {
            return $this->GetJsonResponse($response);
        }

        $installment->payment_id = $reqData['payment_id'];
        $installment->is_completed = 1;
        $installment->complete_date = $this->getCurrentTime();

        $installment->save();

        $pendingInstallment = LoanInstallment::where('loan_id', $installment->loan_id)->where('is_completed', 0)->count();
        if ($pendingInstallment == 0) {
            $loan = Loan::find($installment->loan_id);
            if (!empty($loan)) {
                $loan->status = 1;
                $loan->save();
                $user = $this->getUser();
                $user->loan_id = null;
                $user->save();
            }
        }

        $response->Data = $installment;
        $response->IsSuccess = true;
        $response->Message = 'Record found.';
        return $this->GetJsonResponse($response);

    }


    // Get Loan Transfer Bank Details
    public function getLoanTransferBankDetails(Request $request){

        $reqData = $request->all();
        $response = new ServiceResponse();

        // Check validation [
        $validator = Validator::make($reqData, [
            'loan_id' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $loan = Loan::with('bankAccount.bankName')->find($reqData['loan_id']);
        if (empty($loan)) {
            return $this->GetJsonResponse($response);
        }

        $loan = $loan->toArray();

        $loan['bank_name'] = !empty($loan['bank_account']['bank_name']['name']) ? $loan['bank_account']['bank_name']['name'] : '';
        $loan['account_holder_name'] = !empty($loan['bank_account']['account_holder_name']) ? $loan['bank_account']['account_holder_name'] : '';
        $loan['account_number'] = !empty($loan['bank_account']['account_number']) ? $loan['bank_account']['account_number'] : '';
        $loan['ifsc_code'] = !empty($loan['bank_account']['ifsc_code']) ? $loan['bank_account']['ifsc_code'] : '';
        unset($loan['bank_account']);


        $response->Data = $loan;
        $response->IsSuccess = true;
        $response->Message = 'Record found.';
        return $this->GetJsonResponse($response);

    }


    // Get Agreement
    public function getAgreement($customerId, $loanTypeId, $transactionId, $isSave = 0){

//        $reqData = $request->all();
        $response = new ServiceResponse();

//        $validation = [
//            'loan_type_id' => 'required',
////            'device_id' => 'required',
////            'ip_address' => 'required',
//            'transaction_id' => 'required',
//        ];
//
//        $validator = Validator::make($reqData, $validation);
//
//        if ($validator->fails()) {
//            $response->Message = $this->getValidationMessagesFormat($validator->messages());
//            return $this->GetJsonResponse($response);
//        }

//        dd($reqData);


        $data = Customer::find($customerId)->toArray();
//        a($data);
        $loan = LoanType::find($loanTypeId)->toArray();

        // bbbb
        $tenureDays = AppConstant::$tenureDays;
        $now = Carbon::now();
        $loan['loanInstallmentDate'] = $now->addDays($tenureDays)->format('Y-m-d');

        $data['currentDate'] = $now;
        $data['loan'] = $loan;
        $data['transaction_id'] = $transactionId;

//        $data = array_merge($data, $user, );

//        dd($data);

        $pdf = PDF::loadView('pdf.sanction-letter', $data);
        $pdf->setPaper([0, 0, 595, 663]);

        $fileName = $data['id'] . '.pdf';
        if ($isSave) {
            $pdf->render();
            $output = $pdf->output();
            $filePath = 'storage/app/pdf/' . $this->generateTransactionId('PDF') . '.pdf';
            file_put_contents($filePath, $output);

            $response->Data = asset($filePath);
            $response->IsSuccess = true;
            $response->Message = 'Pdf found.';
            return $this->GetJsonResponse($response);

        }

        return $pdf->stream($fileName);
    }

    public function getAgreementPost(Request $request){


        $reqData = $request->all();
        $response = new ServiceResponse();

        $validation = [
            'customer_id' => 'required',
            'loan_type_id' => 'required',
//            'device_id' => 'required',
//            'ip_address' => 'required',
            'transaction_id' => 'required',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

        return $this->getAgreement($reqData['customer_id'], $reqData['loan_type_id'], $reqData['transaction_id'], 1);

//        dd($reqData);


//            getAgreementPost
    }
}
