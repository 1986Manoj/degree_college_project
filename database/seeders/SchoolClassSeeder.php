<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class SchoolClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('school_classes')->insert(
           [
            [
            'class_name'   => 'Play Group',
            'class_slug'   => 'PLAY_GROUP',
            'class_code'   => '1',
            'active_status'=> 'YES'
            ],
            [
                'class_name' => 'Nursery',
                'class_slug' => 'NURSERY',
                'class_code' => '2',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => 'KG',
                'class_slug' => 'KG',
                'class_code' => '3',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => 'LKG',
                'class_slug' => 'LKG',
                'class_code' => '4',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => 'UKG',
                'class_slug' => 'UKG',
                'class_code' => '5',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '1st',
                'class_slug' => 'ONE',
                'class_code' => '6',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '2st',
                'class_slug' => 'TWO',
                'class_code' => '6',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '3rd',
                'class_slug' => 'THREE',
                'class_code' => '7',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '4th',
                'class_slug' => 'FOUR',
                'class_code' => '8',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '5th',
                'class_slug' => 'FIVE',
                'class_code' => '9',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '6th',
                'class_slug' => 'SIX',
                'class_code' => '10',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '7th',
                'class_slug' => 'SEVEN',
                'class_code' => '11',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '8th',
                'class_slug' => 'EIGHT',
                'class_code' => '12',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '9th',
                'class_slug' => 'NINE',
                'class_code' => '13',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '10th',
                'class_slug' => 'TEN',
                'class_code' => '14',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '11th',
                'class_slug' => 'ELEVEN',
                'class_code' => '15',
                'active_status'=> 'YES'
            ],
            [
                'class_name' => '12th',
                'class_slug' => 'TWELVE',
                'class_code' => '16',
                'active_status'=> 'YES'
            ],
           ]

        );
    }
}
