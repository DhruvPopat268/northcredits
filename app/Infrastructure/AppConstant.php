<?php

namespace App\Infrastructure;

use Illuminate\Support\Facades\Storage;

//use Image;

class AppConstant
{
    public static $secret_ = null;
    public static $secret_key = null;

    public static $twilioSid = null;
    public static $twilioToken = null;
    public static $twilioFrom = null;

    public static function init() {
        self::$secret_ = env('SECRET_');
        self::$secret_key = env('SECRET_KEY');
        self::$twilioSid = env('TWILIO_SID');
        self::$twilioToken = env('TWILIO_TOKEN');
        self::$twilioFrom = env('TWILIO_FROM');
    }

    public static $referralCoins = 50;

    public static $tenureDays = 31;
    public static $penaltyAmount = 45;
    public static $interestRateDivider = 1000;

    public static $gender = [
        ['id' => 1, 'name' => 'Male'],
        ['id' => 2, 'name' => 'Female'],
    ];

    public static $employeeType = [
        ['id' => 1, 'name' => 'Salaried'],
        ['id' => 2, 'name' => 'Self Employed'],
    ];

    public static $maritalStatus = [
        ['id' => 1, 'name' => 'Single'],
        ['id' => 2, 'name' => 'Married'],
        ['id' => 3, 'name' => 'Divorced'],
    ];

    public static $contactReference = [
        ['id' => 1, 'name' => 'Father'],
        ['id' => 2, 'name' => 'Mother'],
        ['id' => 3, 'name' => 'Spouse'],
    ];

}
