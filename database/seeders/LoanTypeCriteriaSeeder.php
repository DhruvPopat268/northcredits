<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoanTypeCriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('loan_type_criterias')->insert([
            ['loan_type_id' => 1, 'title' => 'Above 21 years of age.'],
            ['loan_type_id' => 1, 'title' => 'Residence of india'],
            ['loan_type_id' => 1, 'title' => 'Minimum family income of 15000'],
            ['loan_type_id' => 2, 'title' => 'Above 21 years of age.'],
            ['loan_type_id' => 2, 'title' => 'Residence of india'],
            ['loan_type_id' => 2, 'title' => 'Minimum family income of 15000'],

        ]);
    }
}
