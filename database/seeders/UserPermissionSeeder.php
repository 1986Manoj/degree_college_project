<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('menu')->insert([
            [
                'main_menu' => 'Office Desk',
                'sub_menu' => 'Add Inquery',
                'slug' => 'add_inquery',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Office Desk',
                'sub_menu' => 'View Inquery',
                'slug' => 'view_inquery',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Permission',
                'sub_menu' => 'Allow Permission',
                'slug' => 'allow_permission',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'School Management',
                'sub_menu' => 'Add Student',
                'slug' => 'add_student',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'School Management',
                'sub_menu' => 'Add New Staff',
                'slug' => 'add_new_staff',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'School Management',
                'sub_menu' => 'Staff Approval',
                'slug' => 'staff_approval',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'School Management',
                'sub_menu' => 'Import Data',
                'slug' => 'import_data',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'School Management',
                'sub_menu' => 'Generate Salary Seet',
                'slug' => 'generate_salary_seet',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'School Management',
                'sub_menu' => 'Student Fees Report',
                'slug' => 'student_fees_report',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'School Management',
                'sub_menu' => 'Class Course Status',
                'slug' => 'class_course_status',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Student List',
                'slug' => 'student_list',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Alumni',
                'slug' => 'alumni',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Generate I-Card',
                'slug' => 'generate_i_card',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Sibling Students',
                'slug' => 'sibling_students',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Staff Management',
                'sub_menu' => 'Staff List',
                'slug' => 'staff_list',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Staff Management',
                'sub_menu' => 'Staff Master View',
                'slug' => 'staff_master_view',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Staff Management',
                'sub_menu' => 'View Staff Attendance',
                'slug' => 'view_staff_attendance',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Transport Management',
                'sub_menu' => 'Transport Setting',
                'slug' => 'transport_setting',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Transport Management',
                'sub_menu' => 'Transport Student Report',
                'slug' => 'transport_student_report',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Inventory Management',
                'sub_menu' => 'Add Inventory Category',
                'slug' => 'add_inventory_category',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Inventory Management',
                'sub_menu' => 'Add Inventory Item',
                'slug' => 'add_inventory_item',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Inventory Management',
                'sub_menu' => 'Add Expences',
                'slug' => 'add_expences',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'System Setting',
                'sub_menu' => 'Fees Configuration',
                'slug' => 'fees_configuration',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'System Setting',
                'sub_menu' => 'Staff School Timing Seting',
                'slug' => 'staff_school_timing_setting',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'System Setting',
                'sub_menu' => 'Academic Calender Setting',
                'slug' => 'academic_calender_setting',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'System Setting',
                'sub_menu' => 'Subject Setting',
                'slug' => 'subject_setting',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'System Setting',
                'sub_menu' => 'Add Subject In Class',
                'slug' => 'add_subject_in_class',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'System Setting',
                'sub_menu' => 'Staff Leave Setting',
                'slug' => 'staff_leave_setting',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Notification',
                'sub_menu' => 'Send Staff Notification',
                'slug' => 'send_staff_notification',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Notification',
                'sub_menu' => 'Send Student Notification',
                'slug' => 'send_student_notification',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Notification',
                'sub_menu' => 'Send Notification To All',
                'slug' => 'send_notification_to_all',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Time Table',
                'sub_menu' => 'Time Table Setting',
                'slug' => 'time_table_setting',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Time Table',
                'sub_menu' => 'Time Table',
                'slug' => 'time_table',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Time Table',
                'sub_menu' => 'Time Table Period Wise',
                'slug' => 'time_table_period_wise',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Time Table',
                'sub_menu' => 'Teacher Availability Time Table',
                'slug' => 'teacher_availability_time_table',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Time Table',
                'sub_menu' => 'Staff Time Table',
                'slug' => 'staff_time_table',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Time Table',
                'sub_menu' => 'Student Time Table',
                'slug' => 'student_time_table',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Exam',
                'sub_menu' => 'Print Result',
                'slug' => 'print_result',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Exam',
                'sub_menu' => 'View/Edit Marks',
                'slug' => 'view_edit_marks',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Exam',
                'sub_menu' => 'Create Exam',
                'slug' => 'create_exam',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Exam',
                'sub_menu' => 'Upload Marks',
                'slug' => 'upload_marks',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Exam',
                'sub_menu' => 'Exam Admit Card',
                'slug' => 'exam_admit_card',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Exam',
                'sub_menu' => 'Exam Desk Slip',
                'slug' => 'exam_desk_slip',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Reports',
                'sub_menu' => 'Submit Fees Report',
                'slug' => 'submit_fees_report',
                'plateform' => 'web'
            ],
            [
                'main_menu' => 'Reports',
                'sub_menu' => 'Class Wise Student Reports',
                'slug' => 'class_wise_student_reports',
                'plateform' => 'web'
            ],


            //App Permissions
            [
                'main_menu' => 'Dashboard',
                'sub_menu' => 'Today Collection',
                'slug' => 'today_collection',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Dashboard',
                'sub_menu' => 'Current Month Collection',
                'slug' => 'current_month_collection',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Dashboard',
                'sub_menu' => 'Current Year Collection',
                'slug' => 'current_year_collection',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Dashboard',
                'sub_menu' => 'Current Month Expences',
                'slug' => 'current_month_expences',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Dashboard',
                'sub_menu' => 'Today Staff Att',
                'slug' => 'today_staff_att',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Dashboard',
                'sub_menu' => 'Today Student Att',
                'slug' => 'today_student_att',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Admin Controle Panel',
                'sub_menu' => 'Leave Approval',
                'slug' => 'leave_approval',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Admin Controle Panel',
                'sub_menu' => 'Class Course Status',
                'slug' => 'app_class_course_status',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Admin Controle Panel',
                'sub_menu' => 'Take Staff Attendance',
                'slug' => 'take_staff_attendance',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'My Section',
                'sub_menu' => 'My Attendance',
                'slug' => 'my_attendance',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'My Section',
                'sub_menu' => 'Update Profile',
                'slug' => 'update_profile',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'My Section',
                'sub_menu' => 'Apply Leave',
                'slug' => 'apply_leave',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'My Section',
                'sub_menu' => 'Upload Course',
                'slug' => 'upload_course',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Add Student',
                'slug' => 'app_add_student',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Take Student Attendance',
                'slug' => 'take_student_attendance',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Student Info',
                'slug' => 'student_info',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Fees Details',
                'slug' => 'fees_details',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Upload Exam Marks',
                'slug' => 'Homework',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Update Course Status',
                'slug' => 'update_course_status',
                'plateform' => 'app'
            ],
            [
                'main_menu' => 'Student Management',
                'sub_menu' => 'Copy Check Status',
                'slug' => 'copy_check_status',
                'plateform' => 'app'
            ],
        ]);
    }
}
