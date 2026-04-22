<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request){
    return $request->user();
});

Route::group(['namespace' => API_NAMESPACE_PREFIX], function (){

    Route::get('test', 'TestController@index');

    // Auth
    Route::post('store-login', 'AuthController@login');

    // Get Configuration
    Route::get('get-profile-config', 'ProfileController@getProfileConfig');

    // Middleware
    Route::group(['middleware' => 'auth.api'], function (){

        // Login OTP verified
        Route::post('verify-otp-login', 'AuthController@verifyOtpLogin');

        // Store referral code
        Route::post('store-referral-code', 'ProfileController@storeReferralCode');

        // Store email
        Route::post('update-email', 'ProfileController@updateEmail');

        // Update profile details
        Route::get('get-full-profile', 'ProfileController@getFullProfile');
        Route::post('update-profile', 'ProfileController@updateProfile');
        Route::post('update-basic-information', 'ProfileController@updateBasicInformation');
        Route::post('update-reference-contacts', 'ProfileController@updateReferenceContacts');
        Route::post('update-kyc-documents', 'ProfileController@updateKycDocuments');
        Route::get('get-eligibility-status', 'ProfileController@getEligibilityStatus');

        // Verify Pan card
        Route::post('verify-pan-card', 'ProfileController@verifyPanCard');
//        Route::post('verify-addhar-number', 'ProfileController@verifyAddharNumber');
        Route::post('send-addhar-phone-otp', 'ProfileController@sendAddharPhoneOtp');
        Route::post('save-addhar-phone-otp', 'ProfileController@saveAddharPhoneOtp');
        Route::post('store-addhar-details', 'ProfileController@storeAddharDetails');

        // Get Loan List
        Route::get('get-loan-list', 'LoanController@getLoanList');
        Route::get('get-loan-types', 'LoanController@getLoanType');
        Route::post('get-loan-details', 'LoanController@getLoanDetails');
        Route::post('get-loan-installment', 'LoanController@getLoanInstallment');

        // Get Loan
        Route::get('get-loan-purposes', 'LoanController@getLoanPurposes');
        Route::post('apply-for-loan', 'LoanController@applyForLoan');

        // Applied
        Route::get('get-transaction-info', 'LoanController@getTransactionInfo');
        Route::get('get-applied-loans', 'LoanController@getAppliedLoans');
        Route::post('get-applied-loan-details', 'LoanController@getAppliedLoanDetails');
        Route::get('get-current-loan', 'LoanController@getCurrentLoan');
        Route::post('store-loan-installment', 'LoanController@storeLoanInstallment');

        // Sign Service
        Route::post('send-sign-service-otp', 'LoanController@sendSignServiceOtp');
        Route::post('verify-sign-service-otp', 'LoanController@verifySignServiceOtp');
        Route::post('verify-biometric', 'LoanController@verifyBiometric');

        // Get Coupon
        Route::get('get-coupon', 'CouponController@getCoupon');
        Route::post('check-coupon-code', 'CouponController@checkCouponCode');

        // Bank Account
        Route::get('get-bank-account-list', 'BankController@getBankAccountList');
        Route::post('store-bank-account', 'BankController@storeBankAccount');

        // Store Contact Book
        Route::post('store-contact-book', 'ProfileController@storeContactBook');

        // Logout
        Route::get('logout', 'AuthController@logout');

        // Sens OTP
        Route::get('send-otp', 'AuthController@getOtp');


        // Get Loan Transfer Bank Details
        Route::post('get-loan-transfer-bank-details', 'LoanController@getLoanTransferBankDetails');


        // Dev APIs /////////////////////////////////////////////////////////////////
        // Remove Current Loan
        Route::get('get-current-otp', 'DevController@getCurrentOtp');
        Route::get('remove-current-loan', 'DevController@removeCurrentLoan');

    });
    // Get Agreement
    Route::post('get-agreement', 'LoanController@getAgreementPost');
    Route::get('get-agreement/{customerId?}/{loanTypeId?}/{transactionId?}/{isSave?}', 'LoanController@getAgreement');

    // Dev APIs /////////////////////////////////////////////////////////////////
    Route::get('clear-coupon', 'DevController@clearCoupon');

});
