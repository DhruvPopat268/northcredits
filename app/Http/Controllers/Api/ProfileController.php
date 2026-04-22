<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Infrastructure\ApiServiceResponse;
use App\Infrastructure\AppConstant;
use App\Models\BankName;
use App\Models\Customer;
use App\Models\CustomerContactBook;
use App\Models\LoanPurpose;
use App\Models\LuCompanyName;
use App\Models\LuEducation;
use App\Models\LuProfession;
use App\Models\LuSalaryMode;
use Illuminate\Http\Request;
use Validator;

class ProfileController extends BaseController
{

    // Get profile config
    //4R6Xo06PkusM76QOQhBPXvHoTokO7wSo
    public function getProfileConfig(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $data = [];

        $data['gender'] = AppConstant::$gender;
        $data['employeeType'] = AppConstant::$employeeType;
        $data['maritalStatus'] = AppConstant::$maritalStatus;
        $data['contactReference'] = AppConstant::$contactReference;
        $data['luCompanyName'] = LuCompanyName::select('id', 'name')->orderBy('name')->get()->toArray();
        $data['luSalaryMode'] = LuSalaryMode::select('id', 'name')->orderBy('name')->get()->toArray();
        $data['luEducation'] = LuEducation::select('id', 'name')->orderBy('name')->get()->toArray();
        $data['luProfession'] = LuProfession::select('id', 'name')->orderBy('name')->get()->toArray();
        $data['loanPurposes'] = LoanPurpose::select('id', 'name')->orderBy('name')->get()->toArray();
        $data['bankName'] = BankName::select('id', 'name')->orderBy('name')->get()->toArray();

        $response->Data = $data;
        $response->IsSuccess = true;
        $response->Message = 'Referred successfully';
        return $this->GetJsonResponse($response);

    }


    // Login & Registration
    public function storeReferralCode(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'referral_code' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

        $user = $this->getUser();
        if (!empty($user->referral_by)) {
            $response->Message = 'Already referral.';
            return $this->GetJsonResponse($response);
        }

        $customer = Customer::where('referral_code', $reqData['referral_code'])->where('id', '!=', $user->id)->first();
//        dd($customer);

        if (empty($customer)) {
            $response->Message = 'Invalid referral code.';
            return $this->GetJsonResponse($response);
        }


        $customer->total_referral += 1;
        $customer->coins += AppConstant::$referralCoins;
        $customer->save();

        $user->referral_by = $customer->id;
        $user->save();

        $response->IsSuccess = true;
        $response->Message = 'Referred successfully';
        return $this->GetJsonResponse($response);
    }


    // Update Email
    public function updateEmail(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'email' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

        $user = $this->getUser();
        $user->email = $reqData['email'];
        $user->save();

        $response->Data = $user;
        $response->IsSuccess = true;
        $response->Message = 'Email updated successfully';
        return $this->GetJsonResponse($response);
    }


    // get all profile information
    public function getFullProfile(Request $request)
    {

        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $user = $this->getUser();


//        dd($user);

        $isValid = $user->is_complete_kyc + $user->is_complete_profile_details + $user->is_complete_reference_details;

        if ($isValid == 3 && $user->is_complete_check_eligibility == 0) {
            $user->is_complete_check_eligibility = ($user->is_complete_kyc + $user->is_complete_profile_details + $user->is_complete_reference_details) ? 1 : 0;
            $user->save();
        }


        $response->Data = $user;
        $response->IsSuccess = true;
        $response->Message = 'Profile get successfully';
        return $this->GetJsonResponse($response);
    }


    // Update profile
    public function updateProfile(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'first_name' => 'required',
            'last_name' => 'required',
            'birth_date' => 'required',
            'gender' => 'required',
            'pin_code' => 'required',
            'employee_type' => 'required',
//            'lu_company_name_id' => 'required',
            'lu_salary_mode_id' => 'required',
            'monthly_income' => 'required',
            'pan_number' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

        // Verify Pan details [

        $panNumber = $reqData['pan_number'];
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.gridlines.io/pan-api/fetch',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"pan_number": "' . $panNumber . '","consent": "Y"}',
            CURLOPT_HTTPHEADER => array('X-Auth-Type: API-Key', 'X-API-Key: i3DK6NYX20NluKONbKU0HLUddlKtEIvR', 'Content-Type: application/json'),
        ));

        $panVerifyRes = curl_exec($curl);

        curl_close($curl);
        if (empty($panVerifyRes)) {
            $response->Message = 'Something went wrong.';
            return $this->GetJsonResponse($response);
        }

        $panVerifyRes = json_decode($panVerifyRes, true);
        if ($panVerifyRes['status'] != 200) {
            $response->Message = $panVerifyRes['error']['message'];
            return $this->GetJsonResponse($response);
        }

        // ] Verify Pan details

        $user = $this->getUser();
        $user->first_name = getValue($reqData, 'first_name');
        $user->last_name = getValue($reqData, 'last_name');
        $user->birth_date = getValue($reqData, 'birth_date');
        $user->gender = getValue($reqData, 'gender');
        $user->pin_code = getValue($reqData, 'pin_code');
        $user->employee_type = getValue($reqData, 'employee_type');
        $user->lu_company_name_id = getValue($reqData, 'lu_company_name_id');
        $user->lu_salary_mode_id = getValue($reqData, 'lu_salary_mode_id');
        $user->monthly_income = getValue($reqData, 'monthly_income');
        $user->pan_number = getValue($reqData, 'pan_number');
        $user->company_name = getValue($reqData, 'company_name');
        $user->is_complete_check_eligibility = 1;
        $user->save();

        $response->Data = $user;
        $response->IsSuccess = true;
        $response->Message = 'Profile updated successfully';
        return $this->GetJsonResponse($response);
    }


    // Update Basic Information
    public function updateBasicInformation(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'marital_status' => 'required',
            'lu_education_id' => 'required',
            'lu_profession_id' => 'required',
            'pin_code' => 'required',
            'address_line_1' => 'required',
            'address_line_2' => 'required',
            'city' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

        $user = $this->getUser();
        $user->marital_status = getValue($reqData, 'marital_status');
        $user->lu_education_id = getValue($reqData, 'lu_education_id');
        $user->lu_profession_id = getValue($reqData, 'lu_profession_id');
        $user->pin_code = getValue($reqData, 'pin_code');
        $user->address_line_1 = getValue($reqData, 'address_line_1');
        $user->address_line_2 = getValue($reqData, 'address_line_2');
        $user->city = getValue($reqData, 'city');
        $user->is_complete_profile_details = 1;
        $user->save();

        $response->Data = $user;
        $response->IsSuccess = true;
        $response->Message = 'Basic information updated successfully';
        return $this->GetJsonResponse($response);
    }


    // Update Reference Contacts
    public function updateReferenceContacts(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'father_name' => 'required',
            'mother_name' => 'required',
            'contact_reference' => 'required',
            'family_phone' => 'required',
            'friend_name' => 'required',
            'friend_phone' => 'required',
            'family_name' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

        $user = $this->getUser();
        $user->father_name = getValue($reqData, 'father_name');
        $user->mother_name = getValue($reqData, 'mother_name');
        $user->contact_reference = getValue($reqData, 'contact_reference');
        $user->family_phone = getValue($reqData, 'family_phone');
        $user->friend_name = getValue($reqData, 'friend_name');
        $user->friend_phone = getValue($reqData, 'friend_phone');
        $user->family_name = getValue($reqData, 'family_name');
        $user->is_complete_reference_details = 1;
        $user->save();

        $response->Data = $user;
        $response->IsSuccess = true;
        $response->Message = 'Reference contacts updated successfully';
        return $this->GetJsonResponse($response);
    }

    // Update kyc documents
//    public function updateKycDocuments(Request $request)
//    {
//        $reqData = $request->all();
//        $response = new ApiServiceResponse();
//
//        $validator = Validator::make($reqData, [
//            'addhar_number' => 'required',
//        ]);
//
//        if ($validator->fails()) {
//            $response->Message = $this->getValidationMessagesFormat($validator->messages());
//            return $this->GetJsonResponse($response);
//        }
//
//        // Addhar card verify [
//
//        $addharNumber = $reqData['addhar_number'];
//
//        $curl = curl_init();
//
//        curl_setopt_array($curl, array(
//            CURLOPT_URL => 'https://api.gridlines.io/aadhaar-api/verify',
//            CURLOPT_RETURNTRANSFER => true,
//            CURLOPT_ENCODING => '',
//            CURLOPT_MAXREDIRS => 10,
//            CURLOPT_TIMEOUT => 0,
//            CURLOPT_FOLLOWLOCATION => true,
//            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//            CURLOPT_CUSTOMREQUEST => 'POST',
//            CURLOPT_POSTFIELDS => '{"aadhaar_number": "' . $addharNumber . '","consent": "Y"}',
//            CURLOPT_HTTPHEADER => array('X-Auth-Type: API-Key', 'X-API-Key: i3DK6NYX20NluKONbKU0HLUddlKtEIvR', 'Content-Type: application/json'),
//        ));
//
//        $addharNumberVerifyRes = curl_exec($curl);
//
//        curl_close($curl);
//        if (empty($addharNumberVerifyRes)) {
//            $response->Message = 'Something went wrong.';
//            return $this->GetJsonResponse($response);
//        }
//
//        $addharNumberVerifyRes = json_decode($addharNumberVerifyRes, true);
//        if ($addharNumberVerifyRes['status'] != 200) {
//            $response->Message = $addharNumberVerifyRes['error']['message'];
//            return $this->GetJsonResponse($response);
//        }
////        if (empty($addharNumberVerifyRes['data']['code'])) {
////            $response->Message = 'Something went wrong.';
////            return $this->GetJsonResponse($response);
////        }
////        $addharShareCode = $addharNumberVerifyRes['data']['code'];
//
//        // ] Addhar card verify
//
//        $user = $this->getUser();
//        $user->addhar_number = getValue($reqData, 'addhar_number');
//        $user->save();
//
//        // Delete or Store File [
//
//        $user->pan_card_image = $this->setMedia($reqData, 'UserMedia', 'pan_card_image', $user->pan_card_image);
//        $user->addhar_card_image = $this->setMedia($reqData, 'UserMedia', 'addhar_card_image', $user->addhar_card_image);
//        $user->passport_image = $this->setMedia($reqData, 'UserMedia', 'passport_image', $user->passport_image);
//        // ] Delete or Store File
//
//        $response->Data = $user;
//        $response->IsSuccess = true;
//        $response->Message = 'Reference contacts updated successfully';
//        return $this->GetJsonResponse($response);
//    }

    public function updateKycDocuments(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'pan_card_image' => 'required',
            'passport_image' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }


        // Delete or Store File [

        $user = $this->getUser();
        $user->is_complete_kyc = 1;

        $user->pan_card_image = $this->setMedia($reqData, 'UserMedia', 'pan_card_image', $user->pan_card_image);
        $user->passport_image = $this->setMedia($reqData, 'UserMedia', 'passport_image', $user->passport_image);

        $user->save();
        // ] Delete or Store File

        $response->Data = $user;
        $response->IsSuccess = true;
        $response->Message = 'Record updated successfully';
        return $this->GetJsonResponse($response);
    }


    public function verifyPanCard(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'pan_number' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // Verify Pan details [

        $panNumber = $reqData['pan_number'];
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.gridlines.io/pan-api/fetch',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"pan_number": "' . $panNumber . '","consent": "Y"}',
            CURLOPT_HTTPHEADER => array('X-Auth-Type: API-Key', 'X-API-Key: i3DK6NYX20NluKONbKU0HLUddlKtEIvR', 'Content-Type: application/json'),
        ));

        $panVerifyRes = curl_exec($curl);

        curl_close($curl);
        if (empty($panVerifyRes)) {
            $response->Message = 'Something went wrong.';
            return $this->GetJsonResponse($response);
        }

        $panVerifyRes = json_decode($panVerifyRes, true);
        if ($panVerifyRes['status'] != 200) {
            $response->Message = $panVerifyRes['error']['message'];
            return $this->GetJsonResponse($response);
        }

        $response->Data = null;
        $response->IsSuccess = true;
        $response->Message = 'Pan number is valid';
        return $this->GetJsonResponse($response);
        // ] Verify Pan details
    }


//    public function verifyAddharNumber(Request $request)
//    {
//        $reqData = $request->all();
//        $response = new ApiServiceResponse();
//
//        $validator = Validator::make($reqData, [
//            'addhar_number' => 'required',
//        ]);
//
//        if ($validator->fails()) {
//            $response->Message = $this->getValidationMessagesFormat($validator->messages());
//            return $this->GetJsonResponse($response);
//        }
//        // Verify Pan details [
//
//        $addharNumber = $reqData['addhar_number'];
//        $curl = curl_init();
//
//        curl_setopt_array($curl, array(
//            CURLOPT_URL => 'https://api.gridlines.io/aadhaar-api/verify',
//            CURLOPT_RETURNTRANSFER => true,
//            CURLOPT_ENCODING => '',
//            CURLOPT_MAXREDIRS => 10,
//            CURLOPT_TIMEOUT => 0,
//            CURLOPT_FOLLOWLOCATION => true,
//            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//            CURLOPT_CUSTOMREQUEST => 'POST',
//            CURLOPT_POSTFIELDS => '{"aadhaar_number": "' . $addharNumber . '","consent": "Y"}',
//            CURLOPT_HTTPHEADER => array('X-Auth-Type: API-Key', 'X-API-Key: 4R6Xo06PkusM76QOQhBPXvHoTokO7wSo', 'Content-Type: application/json'),));
//
//        $panVerifyRes = curl_exec($curl);
//        curl_close($curl);
//        if (empty($panVerifyRes)) {
//            $response->Message = 'Something went wrong.';
//            return $this->GetJsonResponse($response);
//        }
//
//        $panVerifyRes = json_decode($panVerifyRes, true);
//        if ($panVerifyRes['status'] != 200) {
//            $response->Message = $panVerifyRes['error']['message'];
//            return $this->GetJsonResponse($response);
//        }
//
//        $response->Data = null;
//        $response->IsSuccess = true;
//        $response->Message = 'Addhar number is valid';
//        return $this->GetJsonResponse($response);
//        // ] Verify Pan details
//    }


    public function sendAddharPhoneOtp(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'addhar_number' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // Verify Pan details [

        $addharNumber = $reqData['addhar_number'];
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.gridlines.io/aadhaar-api/boson/generate-otp',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"aadhaar_number": "' . $addharNumber . '","consent": "Y"}',
            CURLOPT_HTTPHEADER => array('X-Auth-Type: API-Key', 'X-API-Key: i3DK6NYX20NluKONbKU0HLUddlKtEIvR', 'Content-Type: application/json'),));

        $panVerifyRes = curl_exec($curl);
        curl_close($curl);
        //dd($panVerifyRes);
        if (empty($panVerifyRes)) {
            $response->Message = 'Something went wrong.';
            return $this->GetJsonResponse($response);
        }

        $panVerifyRes = json_decode($panVerifyRes, true);
//        dd($panVerifyRes);
        if ($panVerifyRes['status'] != 200) {
            $response->Message = $panVerifyRes['error']['message'];
            return $this->GetJsonResponse($response);
        }

        //$response->Data = null;
        $response->Data = $panVerifyRes['data']['transaction_id'];;
        $response->IsSuccess = true;
        $response->Message = 'Otp Send Successfully';
        return $this->GetJsonResponse($response);
        // ] Verify Pan details
    }


    public function saveAddharPhoneOtp(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'otp' => 'required',
            'fetch_transaction_id' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // Verify Pan details [

        $otp = $reqData['otp'];
        $fetch_transaction_id = $reqData['fetch_transaction_id'];
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.gridlines.io/aadhaar-api/boson/submit-otp',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{"otp": ' . $otp . ',"include_xml": true,"share_code": "1001"}',
            CURLOPT_HTTPHEADER => array(
                'X-Auth-Type: API-Key',
                'X-Transaction-ID: ' . $fetch_transaction_id . ' ',
                'X-API-Key: i3DK6NYX20NluKONbKU0HLUddlKtEIvR',
                'Content-Type: application/json'
            ),
        ));
        $panVerifyRes = curl_exec($curl);
        curl_close($curl);
        if (empty($panVerifyRes)) {
            $response->Message = 'Something went wrong.';
            return $this->GetJsonResponse($response);
        }

        $panVerifyRes = json_decode($panVerifyRes, true);
        if ($panVerifyRes['status'] != 200) {
            $response->Message = $panVerifyRes['error']['message'];
            return $this->GetJsonResponse($response);
        }

        $response->Data = null;
        $response->IsSuccess = true;
        $response->Message = 'Otp Verified Successfully';
        return $this->GetJsonResponse($response);
        // ] Verify Pan details
    }


    // Store Addhar Details
    public function storeAddharDetails(Request $request)
    {
        $reqData = $request->all();
//        dd($reqData);
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'addhar_card_image_front' => 'required',
            'addhar_card_image_back' => 'required',
            'addhar_number' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

        // xxx
        $this->sendAddharPhoneOtp($request);

        $user = $this->getUser();
        $user->addhar_card_image_front = $this->setMedia($reqData, 'UserMedia', 'addhar_card_image_front', $user->addhar_card_image_front);
        $user->addhar_card_image_back = $this->setMedia($reqData, 'UserMedia', 'addhar_card_image_back', $user->addhar_card_image_back);
        $user->addhar_number = getValue($reqData, 'addhar_number');
        $user->save();


        $response->Data = $user;
        $response->IsSuccess = true;
        $response->Message = 'Addhar card updated';
        return $this->GetJsonResponse($response);
    }

    // Get Eligibility Status
    public function getEligibilityStatus(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();


        $user = $this->getUser();

        $data = [
            'is_complete_check_eligibility' => $user->is_complete_check_eligibility,
            'is_complete_kyc' => $user->is_complete_kyc,
            'is_complete_profile_details' => $user->is_complete_profile_details,
            'is_complete_reference_details' => $user->is_complete_reference_details,
        ];
        $response->Data = $data;
        $response->IsSuccess = true;
        $response->Message = 'Eligibility Status';
        return $this->GetJsonResponse($response);
    }

    // Store Contact Book
    public function storeContactBook(Request $request)
    {
        $reqData = $request->all();
        $response = new ApiServiceResponse();


        // Check validation [
        $validator = Validator::make($reqData, [
            'contacts' => 'required',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        $user = $this->getUser();
        $contacts = file_get_contents($request->file('contacts')->getRealPath());
        if (empty($contacts)) {
            return $this->GetJsonResponse($response);
        }

        $contacts = json_decode($contacts, true);
        $validPhoneNumbers = array_values(array_unique(array_column($contacts, 'mobile_number')));

        foreach ($validPhoneNumbers as $p => $phone) {
            $validPhoneNumbers[$p] = str_replace(' ', '', $phone);

        }
        $newCustomerContactBookRows = [];
        foreach ($contacts as $i => $row) {
            $phone = str_replace(' ', '', $row['mobile_number']);
            if (in_array($phone, $validPhoneNumbers)) {
                $newCustomerContactBookRows[] = [
                    'customer_id' => $user->id,
                    'name' => $row['name'],
                    'phone' => $phone,
                ];

                if (($i = array_search($row['mobile_number'], $validPhoneNumbers)) !== false) {
                    unset($validPhoneNumbers[$i]);
                }
            }
        }

        $customerContactBook = null;
        if (!empty($newCustomerContactBookRows)) {
            $customerContactBook = CustomerContactBook::insert($newCustomerContactBookRows);
        }

        $response->Data = $customerContactBook;
        $response->IsSuccess = true;
        $response->Message = 'Contact Book Uploaded.';
        return $this->GetJsonResponse($response);
    }

}


