<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LuCompanyNameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('lu_company_names')->insert([
            ['name' => 'Runolfsson Ltd'],
            ['name' => 'Bergstrom PLC'],
            ['name' => 'Wuckert LLC'],
            ['name' => 'Mills Wehner'],
            ['name' => 'Windler Ankunding'],
            ['name' => 'Schuster Ltd'],
            ['name' => 'Howe and Sons'],
            ['name' => 'Nicolas Group'],
            ['name' => 'Hettinger Ltd'],
            ['name' => 'Veum Ltd'],
            ['name' => 'Cronin PLC'],
            ['name' => 'Wolf Inc'],
        ]);
    }
}
