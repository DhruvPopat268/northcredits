<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UserSeeder::class,
            LuCompanyNameSeeder::class,
            LuSalaryModeSeeder::class,
            LuEducationSeeder::class,
            LuProfessionSeeder::class,
            CustomerSeeder::class,
            LoanTypeSeeder::class,
            LoanPurposeSeeder::class,
            BankNameSeeder::class,
            LoanTypeDocumentSeeder::class,
            LoanTypeCriteriaSeeder::class,
            CouponSeeder::class,
            LoanSeeder::class,

        ]);
    }
}
