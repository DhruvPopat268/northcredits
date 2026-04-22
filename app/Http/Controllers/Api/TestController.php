<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Infrastructure\AppConstant;
use Illuminate\Http\Request;
use Twilio\Rest\Client;
use Validator;

class TestController extends BaseController
{

    public function index(Request $request)
    {

        $twilioSid = AppConstant::$twilioSid;
        $twilioToken = AppConstant::$twilioToken;
        $twilioFrom = AppConstant::$twilioFrom;

        $twilio = new Client($twilioSid, $twilioToken);

        $message = $twilio->messages->create('+918140169137', ['body' => 'Hi there', 'from' => $twilioFrom]);

        return $message;
    }

}
