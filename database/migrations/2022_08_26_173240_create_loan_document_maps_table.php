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
        Schema::create('loan_document_maps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_type_id');
            $table->unsignedBigInteger('loan_document_id');
            $table->timestamps();

            $table->foreign('loan_type_id')->references('id')->on('loan_types')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('loan_document_id')->references('id')->on('loan_documents')->onUpdate('cascade')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('loan_document_maps');
    }
};
