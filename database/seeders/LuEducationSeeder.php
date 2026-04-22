<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LuEducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('lu_education')->insert([
            ['name' => 'Advanced Diploma Courses'],
            ['name' => 'Aeronautical Engineering'],
            ['name' => 'Automation and Robotics'],
            ['name' => 'Automobile Engineering'],
            ['name' => 'Aviation Courses'],
            ['name' => 'B.Com (Hons.)'],
            ['name' => 'B.Com- Bachelor of Commerce'],
            ['name' => 'B.Sc- Interior Design'],
            ['name' => 'B.Sc.- Hospitality and Hotel Administration'],
            ['name' => 'BA (Hons.) in Economics'],
            ['name' => 'BA in Histor'],
            ['name' => 'BBA- Bachelor of Business Administration'],
            ['name' => 'BBA- Bachelor of Business Administration'],
            ['name' => 'BBS- Bachelor of Business Studies'],
            ['name' => 'BEM- Bachelor of Event Management'],
            ['name' => 'BFA- Bachelor of Fine Arts'],
            ['name' => 'BFD- Bachelor of Fashion Designing'],
            ['name' => 'BJMC- Bachelor of Journalism and Mass Communication'],
            ['name' => 'BMS- Bachelor of Management Science'],
            ['name' => 'BSW- Bachelor of Social Work'],
            ['name' => 'BTTM- Bachelor of Travel and Tourism Management'],
            ['name' => 'Bachelor in Foreign Language'],
            ['name' => 'Bachelor of Design'],
            ['name' => 'Bachelor of Design (B. Design)'],
            ['name' => 'Bachelor of Performing Arts'],
            ['name' => 'Biotechnology Engineering'],
            ['name' => 'CA- Chartered Accountancy'],
            ['name' => 'CS- Company Secretary'],
            ['name' => 'Ceramic Engineering'],
            ['name' => 'Certificate Courses'],
            ['name' => 'Chemical Engineering'],
            ['name' => 'Civil Engineering'],
            ['name' => 'Computer Science and Engineering'],
            ['name' => 'Construction Engineering'],
            ['name' => 'Diploma Courses'],
            ['name' => 'Electrical and Electronics Engineering'],
            ['name' => 'Electronics and Communication Engineering'],
            ['name' => 'Instrumentation Engineering'],
            ['name' => 'Integarted Law Program- BBA LL.B'],
            ['name' => 'Integrated Law Course- BA + LL.B'],
            ['name' => 'Integrated Law Program- B.Com LL.B.'],
            ['name' => 'Petroleum Engineering'],
            ['name' => 'Power Engineering'],
            ['name' => 'Robotics Engineering'],
            ['name' => 'Smart Manufacturing & Automation'],
            ['name' => 'Structural Engineering'],
            ['name' => 'Textile Engineering'],
            ['name' => 'Transportation Engineering'],
        ]);
    }
}
