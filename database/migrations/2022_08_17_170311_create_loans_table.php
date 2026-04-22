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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('loan_purpose_id')->nullable();
            $table->unsignedBigInteger('bank_account_id')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('device_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('loan_purpose_title')->nullable();
            $table->string('name');
            $table->string('description')->nullable();
            $table->unsignedDouble('amount')->default(0);
            $table->unsignedInteger('interest_rate')->default(0);
            $table->unsignedDouble('total_interest')->default(0);
            $table->unsignedDouble('insurance_premium')->default(0);
            $table->unsignedDouble('process_fees')->default(0);
            $table->unsignedDouble('loan_sign_fees')->default(0);
            $table->unsignedDouble('gst')->default(0);
            $table->unsignedDouble('transfer_to_bank')->default(0);
            $table->string('installments')->nullable();
            $table->unsignedInteger('tenure_month')->default(0);
            $table->unsignedInteger('tenure_days')->default(0);
            $table->unsignedDouble('coupon_amount')->default(0);
            $table->unsignedDouble('coin')->default(0);
            $table->unsignedDouble('accident_cover')->default(0);
            $table->unsignedDouble('final_amount')->default(0);
            $table->unsignedDouble('total_pay_amount')->default(0);
            $table->string('passport_image')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->tinyInteger('is_active')->default(0);
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('customers')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('loan_purpose_id')->references('id')->on('loan_purposes')->onUpdate('cascade')->onDelete('set null');
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts')->onUpdate('cascade')->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('loans');
    }
};
