<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoanPurposesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('loan_purposes')->insert([
            ['name' => 'Personal Loans'],
            ['name' => 'Auto Loans'],
            ['name' => 'Student Loans'],
            ['name' => 'Mortgage Loans'],
        ]);
    }
}
