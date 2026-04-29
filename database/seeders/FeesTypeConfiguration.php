<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class FeesTypeConfiguration extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('fee_types')->insert(
           [
            [
                'fees_name'   => 'Addmission Fees',
                'fees_slug'   => 'ADDMISSION_FEES',
                'fees_type'   => 'One Time Fees',
                'status'      => 'ACTIVE',
                'for_student' => 'NEW',
                'for_classes' => '',
                'for_months'  => '',
                'session'     => getCurrentSession()


            ],
            [
                'fees_name'   => 'Renewal Fees',
                'fees_slug'   => 'RENEWAL_FEES',
                'fees_type'   => 'One Time Fees',
                'status'      => 'ACTIVE',
                'for_student' => 'NEW',
                'for_classes' => '',
                'for_months'  => '',
                'session'     => getCurrentSession()
            ],
            [
                'fees_name'   => 'Board Registration Fees',
                'fees_slug'   => 'BOARD_REGISTRATION_FEES',
                'fees_type'   => 'One Time Fees',
                'status'      => 'ACTIVE',
                'for_student' => 'NEW',
                'for_classes' => '',
                'for_months'  => '',
                'session'     => getCurrentSession()
            ],
            [
                'fees_name'   => 'Term 1st Fees',
                'fees_slug'   => 'TERM_FIRST_FEES',
                'fees_type'   => 'One Time Fees',
                'status'      => 'ACTIVE',
                'for_student' => 'NEW',
                'for_classes' => '',
                'for_months'  => '',
                'session'     => getCurrentSession()
            ],
            [
                'fees_name'   => 'Term 2nd Fees',
                'fees_slug'   => 'TERM_TWO_FEES',
                'fees_type'   => 'One Time Fees',
                'status'      => 'ACTIVE',
                'for_student' => 'NEW',
                'for_classes' => '',
                'for_months'  => '',
                'session'     => getCurrentSession()
            ],
            [
                'fees_name'   => 'Unit Test Fees',
                'fees_slug'   => 'UNIT_TEST_FEES',
                'fees_type'   => 'One Time Fees',
                'status'      => 'ACTIVE',
                'for_student' => 'NEW',
                'for_classes' => '',
                'for_months'  => '',
                'session'     => getCurrentSession()
            ],
            [
                'fees_name'   => 'Tuition Fees',
                'fees_slug'   => 'TUITION_FEES',
                'fees_type'   => 'Recurring Fees',
                'status'      => 'ACTIVE',
                'for_student' => 'NEW',
                'for_classes' => '',
                'for_months'  => '',
                'session'     => getCurrentSession()
            ],
            [
                'fees_name'   => 'Transport Fees',
                'fees_slug'   => 'TRANSPORT_FEES',
                'fees_type'   => 'Recurring Fees',
                'status'      => 'ACTIVE',
                'for_student' => 'NEW',
                'for_classes' => '',
                'for_months'  => '',
                'session'     => getCurrentSession()
            ],
           ]

        );
    }
}
