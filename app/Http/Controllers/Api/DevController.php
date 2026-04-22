<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Infrastructure\ApiServiceResponse;
use App\Infrastructure\ServiceResponse;
use App\Models\AppliedCoupon;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class DevController extends BaseController
{

    // Get Current Otp
    public function getCurrentOtp(Request $request){
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $user = $this->getUser();

        $response->Data = $user->otp;
        $response->IsSuccess = true;
        $response->Message = 'Current Otp found successfully';
        return $this->GetJsonResponse($response);
    }


    // Remove Current Loan
    public function removeCurrentLoan(Request $request){
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $user = $this->getUser();
        $user->loan_id = null;
        $user->save();

        $response->Data = null;
        $response->IsSuccess = true;
        $response->Message = 'Loan clear successfully.';
        return $this->GetJsonResponse($response);
    }

    // Clear Coupon
    public function clearCoupon(Request $request){
        $reqData = $request->all();
        $response = new ApiServiceResponse();

        AppliedCoupon::truncate();

        $response->Data = null;
        $response->IsSuccess = true;
        $response->Message = 'Applied Coupon clear successfully.';
        return $this->GetJsonResponse($response);
    }


}
