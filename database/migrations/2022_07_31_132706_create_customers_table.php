<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->date('birth_date')->nullable();

            $table->tinyInteger('gender')->nullable();  // constant
            $table->tinyInteger('marital_status')->nullable();  // constant
            $table->tinyInteger('employee_type')->nullable();  // constant

            $table->unsignedBigInteger('lu_company_name_id')->nullable();
            $table->string('company_name')->nullable();
            $table->unsignedBigInteger('lu_salary_mode_id')->nullable();
            $table->unsignedInteger('monthly_income')->nullable();
            $table->unsignedBigInteger('lu_education_id')->nullable();
            $table->unsignedBigInteger('lu_profession_id')->nullable();

            $table->string('pin_code')->nullable();
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('city')->nullable();

            $table->string('pan_card_image')->nullable();
            $table->string('pan_number')->nullable();
            $table->tinyInteger('is_verified_pan_number')->default(0);

            $table->string('addhar_card_image_front')->nullable();
            $table->string('addhar_card_image_back')->nullable();
            $table->string('addhar_number')->nullable();
            $table->tinyInteger('is_verified_addhar_number')->default(0);

            $table->string('passport_image')->nullable();

            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('contact_reference')->nullable();
            $table->string('family_name')->nullable();
            $table->string('family_phone')->nullable();
            $table->string('friend_name')->nullable();
            $table->string('friend_phone')->nullable();

            $table->string('referral_code')->nullable();
            $table->unsignedInteger('total_referral')->default(0);
            $table->unsignedBigInteger('referral_by')->nullable();
            $table->unsignedInteger('coins')->default(0);

            $table->unsignedBigInteger('loan_id')->nullable();
            $table->tinyInteger('is_complete_check_eligibility')->default(0);
            $table->tinyInteger('is_complete_kyc')->default(0);
            $table->tinyInteger('is_complete_profile_details')->default(0);
            $table->tinyInteger('is_complete_reference_details')->default(0);
            $table->tinyInteger('is_verified')->default(0);

            $table->string('token')->nullable();
            $table->unsignedInteger('otp')->nullable();
            $table->string('fcm_token')->nullable();
            $table->string('api_token')->nullable();
            $table->tinyInteger('is_active')->default(0);

            $table->timestamps();

            $table->foreign('lu_company_name_id')->references('id')->on('lu_company_names')->onUpdate('cascade')->onDelete('set null');
            $table->foreign('lu_salary_mode_id')->references('id')->on('lu_salary_modes')->onUpdate('cascade')->onDelete('set null');
            $table->foreign('lu_education_id')->references('id')->on('lu_education')->onUpdate('cascade')->onDelete('set null');
            $table->foreign('lu_profession_id')->references('id')->on('lu_professions')->onUpdate('cascade')->onDelete('set null');
            $table->foreign('referral_by')->references('id')->on('customers')->onUpdate('cascade')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customers');
    }
};
