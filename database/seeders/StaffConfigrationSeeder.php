<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class StaffConfigrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('staff_configurations')->insert(
           [
            [
                'name'         => 'Teacher',
                'slug'         => 'TEACHER',
                'department'   => 'ACADEMIC',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],
            [
                'name'         => 'Assistant Teacher',
                'slug'         => 'ASSISTANT_TEACHER',
                'department'   => 'ACADEMIC',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],
            [
                'name'         => 'Principal',
                'slug'         => 'PRINCIPAL',
                'department'   => 'ACADEMIC',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],
            [
                'name'         => 'Vice Principal',
                'slug'         => 'VICE_PRINCIPAL',
                'department'   => 'ACADEMIC',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],
            [
                'name'         => 'Academic Coordinator',
                'slug'         => 'ACADEMIC_COORDINATOR',
                'department'   => 'ACADEMIC',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],
            [
                'name'         => 'Admin',
                'slug'         => 'ADMIN',
                'department'   => 'ADNINISTRATIVE',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],
            [
                'name'         => 'Office Manager',
                'slug'         => 'OFFICE_MANAGER',
                'department'   => 'ADNINISTRATIVE',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],
            [
                'name'         => 'Accountant',
                'slug'         => 'ACCOUNTANT',
                'department'   => 'ADNINISTRATIVE',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],
            [
                'name'         => 'Driver',
                'slug'         => 'DRIVER',
                'department'   => 'AUXILIART',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],
            [
                'name'         => 'Office Boy',
                'slug'         => 'OFFICE_BOY',
                'department'   => 'AUXILIART',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],
            [
                'name'         => 'Maintenance Worker',
                'slug'         => 'MAINTENANCE_WORKER',
                'department'   => 'AUXILIART',
                'active_status'=> 'YES',
                'description'  =>  ''
            ],

           ]

        );
    }
}
