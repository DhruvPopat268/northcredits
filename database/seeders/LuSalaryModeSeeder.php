<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LuSalaryModeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('lu_salary_modes')->insert([
            ['name' => 'Bank Transfer'],
            ['name' => 'Cash'],
            ['name' => 'Cheque'],
        ]);
    }
}
