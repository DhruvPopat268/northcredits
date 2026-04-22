<?php

use Illuminate\Support\Facades\Route;

//Route::get('/', function () { return redirect()->route('home');});

// User /////////////////////////////////////////////////////////////////////////////////////////////////////////////

//Route::group(['namespace' => USER_NAMESPACE_PREFIX, 'as' => USER_NAMED_ROUTE_PREFIX], function () {
//    // Home
//    Route::get('/', 'HomeController@index')->name('home');
//
//});
Route::get('/', function (){
    return redirect()->route('dashboard');
});

// Admin /////////////////////////////////////////////////////////////////////////////////////////////////////////////
Route::get('/admin', function (){
    return redirect()->route('dashboard');
});

Route::group(['namespace' => ADMIN_NAMESPACE_PREFIX, 'prefix' => ADMIN_NAME], function (){

    // Authentication
    Route::get('login', 'AuthenticationController@index')->name('login');
    Route::post('login/store', 'AuthenticationController@store')->name('login.store');

    // Middleware
    Route::group(['middleware' => ['auth']], function (){

        // Dashboard
//        Route::get('dashboard', 'DashboardController@index')->name('dashboard');
        Route::get('dashboard', function (){
            return redirect()->route('customers');
        })->name('dashboard');
        // Logout

        Route::get('logout', 'AuthenticationController@logout')->name('logout');

        // Customer Loan  //////////////////////////////////////////////////////////////////////////

        // Customer
        Route::get('customers', 'CustomerController@index')->name('customers');
        Route::post('customers/show', 'CustomerController@show')->name('customers.show');
        Route::post('customer/store', 'CustomerController@store')->name('customer.store');
        Route::get('customer/details/{customerId}', 'CustomerController@details')->name('customer.details');

        // Loan
        Route::get('loans/{customerId?}', 'LoanController@index')->name('loans');
        Route::post('loan/show', 'LoanController@show')->name('loan.show');
        Route::post('loan/store', 'LoanController@store')->name('loan.store');
        Route::get('loan/pdf', 'LoanController@sendLoanApproved')->name('send.loan.approved');

        // Loan Installment
        Route::get('loan-installments/{loanId?}', 'LoanInstallmentController@index')->name('loan.installments');
        Route::post('loan-installments/show', 'LoanInstallmentController@show')->name('loan.installments.show');

        // Contact Book
        Route::get('phone-books/{customerId?}', 'PhoneBookController@index')->name('phone.books');
        Route::post('phone-books/show', 'PhoneBookController@show')->name('phone.books.show');


        // Bank Accounts
        Route::get('Bank-accounts/{customerId?}', 'BankAccountController@index')->name('bank.accounts');
        Route::post('Bank-accounts/show', 'BankAccountController@show')->name('bank.accounts.show');


        // Loan  //////////////////////////////////////////////////////////////////////////

        // Loan Type
        Route::get('loan-types', 'LoanTypeController@index')->name('loan.types');
        Route::post('loan-types/show', 'LoanTypeController@show')->name('loan.types.show');
        Route::post('loan-type/store', 'LoanTypeController@store')->name('loan.type.store');
        Route::post('loan-type/destroy', 'LoanTypeController@destroy')->name('loan.type.destroy');

        // Loan Purpose
        Route::get('loan-purposes', 'LoanPurposeController@index')->name('loan.purposes');
        Route::post('loan-purposes/show', 'LoanPurposeController@show')->name('loan.purposes.show');
        Route::post('loan-purpose/store', 'LoanPurposeController@store')->name('loan.purpose.store');
        Route::post('loan-purpose/destroy', 'LoanPurposeController@destroy')->name('loan.purpose.destroy');

        // Loan Document
        Route::get('loan-documents', 'LoanDocumentController@index')->name('loan.documents');
        Route::post('loan-documents/show', 'LoanDocumentController@show')->name('loan.documents.show');
        Route::post('loan-document/store', 'LoanDocumentController@store')->name('loan.document.store');
        Route::post('loan-document/destroy', 'LoanDocumentController@destroy')->name('loan.document.destroy');

        // Loan Criteria
        Route::get('loan-criterias', 'LoanCriteriaController@index')->name('loan.criterias');
        Route::post('loan-criterias/show', 'LoanCriteriaController@show')->name('loan.criterias.show');
        Route::post('loan-criteria/store', 'LoanCriteriaController@store')->name('loan.criteria.store');
        Route::post('loan-criteria/destroy', 'LoanCriteriaController@destroy')->name('loan.criteria.destroy');

        // Coupon  //////////////////////////////////////////////////////////////////////////
        Route::get('coupons', 'CouponController@index')->name('coupons');
        Route::post('coupons/show', 'CouponController@show')->name('coupons.show');
        Route::post('coupon/store', 'CouponController@store')->name('coupon.store');
        Route::post('coupon/destroy', 'CouponController@destroy')->name('coupon.destroy');


        // Master Data  //////////////////////////////////////////////////////////////////////////

        // Company Name
        Route::get('company-names', 'CompanyNameController@index')->name('company.names');
        Route::post('company-names/show', 'CompanyNameController@show')->name('company.names.show');
        Route::post('company-name/store', 'CompanyNameController@store')->name('company.name.store');
        Route::post('company-name/destroy', 'CompanyNameController@destroy')->name('company.name.destroy');

        // Education
        Route::get('educations', 'EducationController@index')->name('educations');
        Route::post('educations/show', 'EducationController@show')->name('educations.show');
        Route::post('education/store', 'EducationController@store')->name('education.store');
        Route::post('education/destroy', 'EducationController@destroy')->name('education.destroy');

        // Profession
        Route::get('professions', 'ProfessionController@index')->name('professions');
        Route::post('professions/show', 'ProfessionController@show')->name('professions.show');
        Route::post('profession/store', 'ProfessionController@store')->name('profession.store');
        Route::post('profession/destroy', 'ProfessionController@destroy')->name('profession.destroy');

        // Salary Modes
        Route::get('salary-modes', 'SalaryModeController@index')->name('salary.modes');
        Route::post('salary-modes/show', 'SalaryModeController@show')->name('salary.modes.show');
        Route::post('salary-mode/store', 'SalaryModeController@store')->name('salary.mode.store');
        Route::post('salary-mode/destroy', 'SalaryModeController@destroy')->name('salary.mode.destroy');

        // Bank Name
        Route::get('bank-names', 'BankNameController@index')->name('bank.names');
        Route::post('bank-names/show', 'BankNameController@show')->name('bank.names.show');
        Route::post('bank-name/store', 'BankNameController@store')->name('bank.name.store');
        Route::post('bank-name/destroy', 'BankNameController@destroy')->name('bank.name.destroy');


    });
});
