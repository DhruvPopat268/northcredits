<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoanTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('loan_types')->insert([
            ['name' => 'Silver', 'description' => 'Use the Personal Loan Eligibility calculator to get pre-qualified for a loan.', 'amount' => '3000', 'employee_types' => '1', 'total_interest' => '50', 'insurance_premium' => '50', 'process_fees' => '50', 'loan_sign_fees' => '30', 'gst' => '100', 'transfer_to_bank' => '2500', 'tenure_month' => '2', 'tenure_days' => '31',],
            ['name' => 'Online Purchase Loan', 'description' => 'A final, personal loan amount that you can get from a lender depends on your salary', 'amount' => '5000', 'employee_types' => '1', 'total_interest' => '50', 'insurance_premium' => '50', 'process_fees' => '50', 'loan_sign_fees' => '30', 'gst' => '100', 'transfer_to_bank' => '4500', 'tenure_month' => '2', 'tenure_days' => '31',],
        ]);
    }
}
