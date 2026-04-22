<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('customers')->insert([
            ['phone' => '5050050500', 'referral_code' => '2VR3A2', 'api_token' => 'my_token_is_5050050500'],
            ['phone' => '8080080800', 'referral_code' => 'GYIPWC', 'api_token' => 'my_token_is_8080080800'],
        ]);
    }
}
