<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoanTypeDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('loan_type_documents')->insert([
            ['loan_type_id' => 1, 'title' => 'PAN Card'],
            ['loan_type_id' => 1, 'title' => 'Address Proof'],
            ['loan_type_id' => 2, 'title' => 'PAN Card'],
            ['loan_type_id' => 2, 'title' => 'Address Proof'],

        ]);
    }
}
