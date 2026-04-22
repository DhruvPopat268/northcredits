<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Infrastructure\ApiServiceResponse;
use App\Infrastructure\ServiceResponse;
use App\Infrastructure\SmsSend;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class AuthController extends BaseController
{

    // Login & Registration
    public function login(Request $request){

        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'phone' => 'required | numeric | digits:10',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

        $record = Customer::where('phone', $reqData['phone'])->first();

        if (empty($record)) {
            $record = new Customer;
            $record->phone = $reqData['phone'];
            $record->is_active = 1;
//            $record->is_verified = 0;
            $record->referral_code = $this->getReferrerCode();
            $response->IsNewUser = true;
            $response->Message = 'Registration successfully!';

        } else {
            $response->IsNewUser = false;
            $response->Message = 'Login successfully!';

        }

        $record->fcm_token = !empty($reqData['fcm_token']) ? $reqData['fcm_token'] : null;
        $record->api_token = $response->getNewApiToken();
        $record->save();

        // Send OTP
        $otpResponse = $this->sendOtp($record->id);

        $response->IsSuccess = true;
        $response->Data = $record;

        $response->ApiToken = $record->api_token;
        return $this->GetJsonResponse($response);

    }

    // Set & send otp
    public function sendOtp($id){

        $customer = Customer::find($id);

        if (empty($customer->otp)) {
            $customer->otp = rand(100000, 999999);
            $customer->save();
        }
        SmsSend::sendOtpSms($customer->phone, $customer->otp);

        return $customer->otp;

    }

    // Get OTP
    public function getOtp(){

        $response = new ApiServiceResponse();
        $customer = $this->getUser();

        if (empty($customer->otp)) {
            $customer->otp = rand(100000, 999999);
            $customer->save();
        }

        SmsSend::sendOtpSms($customer->phone, $customer->otp);

        $response->Data = null;
        $response->IsSuccess = true;
        $response->Message = 'Current Otp send successfully';
        return $this->GetJsonResponse($response);

    }

    // Verify otp login
    public function verifyOtpLogin(Request $request){

        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $validator = Validator::make($reqData, [
            'otp' => 'required | numeric | digits:6',
        ]);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }

        $customerId = Auth::guard('api')->user()->id;
        $record = Customer::find($customerId);

        if ($record->otp != $reqData['otp']) {
            $response->Message = 'Invalid OTP.';
            return $this->GetJsonResponse($response);
        }

        $record->otp = null;
        $record->save();

        $response->IsSuccess = true;
        $response->Message = 'OTP verified successfully';
        return $this->GetJsonResponse($response);
    }

    // Logout
    public function logout(Request $request){
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $user = $this->getUser();
        $user->api_token = null;
        $user->save();

        $response->Data = null;
        $response->IsSuccess = true;
        $response->Message = 'Logout Successfully.';
        return $this->GetJsonResponse($response);
    }


}
