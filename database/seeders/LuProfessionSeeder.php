<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LuProfessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('lu_professions')->insert([
            ['name' => 'Medical'],
            ['name' => 'Merchant Navy'],
            ['name' => 'Engineering'],
            ['name' => 'Teaching'],
            ['name' => 'Chartered Accountant'],
            ['name' => 'Management'],
            ['name' => 'Business Man'],
            ['name' => 'Legal profession'],
            ['name' => 'Management Consultant'],
            ['name' => 'Civil Service'],
            ['name' => 'Law Enforcement'],
            ['name' => 'Scientist'],
            ['name' => 'Entertainment Industry'],
            ['name' => 'Designer'],
            ['name' => 'Hotel Management'],
            ['name' => 'Fashion Industry'],
            ['name' => 'Technology Careers'],
            ['name' => 'NGO/ Charity Careers'],
            ['name' => 'Hair or makeup or beauty artists'],
            ['name' => 'Artist'],
        ]);
    }
}
