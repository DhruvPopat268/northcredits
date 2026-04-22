<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Infrastructure\ApiServiceResponse;
use App\Infrastructure\ServiceResponse;
use App\Models\AppliedCoupon;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\LoanType;
use Database\Seeders\LoanTypeSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class CouponController extends BaseController
{

    // Get Loan Type
    public function getCoupon(Request $request)
    {

        $reqData = $request->all();
        $response = new ApiServiceResponse();

        $record = Coupon::orderBy('title')->get()->toArray();

        $response->Data = $record;
        $response->IsSuccess = true;
        $response->Data = $record;

        return $this->GetJsonResponse($response);

    }


    // Check Coupon Code
    public function checkCouponCode(Request $request)
    {

        $reqData = $request->all();
        $response = new ServiceResponse();

        // Check validation [
        $validation = [
            'coupon_code' => 'required',
        ];

        $validator = Validator::make($reqData, $validation);

        if ($validator->fails()) {
            $response->Message = $this->getValidationMessagesFormat($validator->messages());
            return $this->GetJsonResponse($response);
        }
        // ] Check validation

//        dd($id);
        $user = $this->getUser();
        $coupon = Coupon::where('code', $reqData['coupon_code'])->first();
        if (empty($coupon)) {
            $response->Message = 'Invalid Coupon Code.';
            return $this->GetJsonResponse($response);
        }

        $appliedCoupon = AppliedCoupon::where('customer_id', $user->id)->where('coupon_id', $coupon->id)->first();
        if (!empty($appliedCoupon)) {
            $response->Message = 'Coupon Code Already Used';
            return $this->GetJsonResponse($response);
        }

        $response->IsSuccess = true;
        $response->Data = $coupon;
        $response->Message = 'Coupon Code Is Valid';
        return $this->GetJsonResponse($response);
    }


}
