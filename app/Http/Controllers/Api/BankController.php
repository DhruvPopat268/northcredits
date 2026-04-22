<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Infrastructure\ApiServiceResponse;
use App\Infrastructure\ServiceResponse;
use App\Models\BankAccount;
use App\Models\BankName;
use App\Models\Customer;
use App\Models\LoanType;
use Database\Seeders\LoanTypeSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class BankController extends BaseController
{

    // Get Bank Account List
    public function getBankAccountList(Request $request)
    {

        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $user = $this->getUser();

        $record = BankAccount::with('bankName')->where('customer_id', $user->id)->orderByDesc('id')->get()->toArray();

        $response->IsSuccess = true;
        $response->Data = $record;
        $response->Message = 'Bank Account Found.';

        return $this->GetJsonResponse($response);

    }

    // Add Update Bank Accounts
    public function storeBankAccount(Request $request)
    {
        $reqData = $request->all();
        $response = new ServiceResponse();
        $id = !empty($reqData['id']) ? $reqData['id'] : 0;

        // Check validation [
        $validation = [
            'customer_id' => 'required',
            'bank_name_id' => 'required',
            'account_holder_name' => 'required',
            'account_number' => 'required',
            'ifsc_code' => 'required',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

        // Verify Bank Account [
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.gridlines.io/bank-api/verify',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => '{
                "account_number": "'.$reqData['account_number'].'",
                "ifsc": "'.$reqData['ifsc_code'].'",
                "consent": "Y"
            }',
            CURLOPT_HTTPHEADER => array(
                'X-Auth-Type: API-Key',
                'X-API-Key: i3DK6NYX20NluKONbKU0HLUddlKtEIvR',
                'Content-Type: application/json'
            ),
        ));

        $bankVerifyRes = curl_exec($curl);
        curl_close($curl);
        if (empty($bankVerifyRes)) {
            $response->Message = 'Something went wrong.';
            return $this->GetJsonResponse($response);
        }

        $bankVerifyRes = json_decode($bankVerifyRes, true);
        if ($bankVerifyRes['status'] != 200) {
            $response->Message = $bankVerifyRes['error']['message'];
            return $this->GetJsonResponse($response);
        }
//        dd($bankVerifyRes);

        if (!empty($bankVerifyRes['data']['code']) && $bankVerifyRes['data']['code'] != 1000) {
            $response->Message = $bankVerifyRes['data']['message'];
            return $this->GetJsonResponse($response);
        }

        if (!empty($bankVerifyRes['data']['bank_account_data']['branch']) && $bankVerifyRes['data']['bank_account_data']['branch'] == 'NOT_AVAILABLE') {
            $response->Message = 'Invalid Bank Details';
            return $this->GetJsonResponse($response);
        }
        // ] Verify Bank Account

//        dd($id);
        $record = $id > 0 ? BankAccount::find($id) : new BankAccount;

        $record->customer_id = getValue($reqData, 'customer_id');
        $record->bank_name_id = getValue($reqData, 'bank_name_id');
        $record->account_holder_name = getValue($reqData, 'account_holder_name');
        $record->account_number = getValue($reqData, 'account_number');
        $record->ifsc_code = getValue($reqData, 'ifsc_code');

        $record->save();
        $response->IsSuccess = true;
        $response->Data = $record;
        $response->Message = $id > 0 ? 'Bank Details updated successfully.' : 'Bank Details added successfully.';
        return $this->GetJsonResponse($response);
    }


}
