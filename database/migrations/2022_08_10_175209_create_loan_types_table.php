<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loan_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();

            $table->unsignedDouble('amount')->default(0);

            $table->unsignedInteger('interest_rate')->default(0);
            $table->unsignedDouble('total_interest')->default(0);
            $table->unsignedDouble('insurance_premium')->default(0);
//            $table->unsignedDouble('fees_charges')->default(0);

            $table->unsignedDouble('process_fees')->default(0);
            $table->unsignedDouble('loan_sign_fees')->default(0);
            $table->unsignedDouble('gst')->default(0);
            $table->unsignedDouble('gst_amount')->default(0);

            $table->unsignedDouble('transfer_to_bank')->default(0);

            $table->string('installments')->nullable();
            $table->unsignedInteger('tenure_month')->default(0);
            $table->unsignedInteger('tenure_days')->default(0);

            $table->tinyInteger('employee_types')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('loan_types');
    }
};
