<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('coupons')->insert([
            ['title' => 'Try New', 'code' => 'TYRNEW', 'amount' => 50],
            ['title' => 'Apply First', 'code' => 'APLFST', 'amount' => 40],
            ['title' => 'Get 50% Off', 'code' => 'GET50P', 'amount' => 10],
        ]);
    }
}
