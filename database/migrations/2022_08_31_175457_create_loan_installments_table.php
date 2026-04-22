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
        Schema::create('loan_installments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->unsignedDouble('amount');
            $table->string('payment_id')->nullable();
            $table->unsignedInteger('principle_amount')->default(0);
            $table->unsignedInteger('interest')->default(0);
            $table->tinyInteger('is_completed')->default(0);
            $table->date('end_date');
            $table->date('complete_date')->nullable();
            $table->timestamps();

            $table->foreign('loan_id')->references('id')->on('loans')->onUpdate('cascade')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('loan_installments');
    }
};
