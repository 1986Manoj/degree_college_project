<!DOCTYPE html>
<html>

<head>
    <!-- Basic Page Info -->
    <meta charset="utf-8">
    <title>{{ generateSortForm(getSchoolName($client)) }} </title>

    <!-- Site favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset(getSchoolLogo($client)) }}">
    <link rel="icon" type="image/jpg" sizes="32x32" href="{{ asset(getSchoolLogo($client)) }}">
    <link rel="icon" type="image/jpg" sizes="16x16" href="{{ asset(getSchoolLogo($client)) }}">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('src/plugins/datatables/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('src/plugins/datatables/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/style.css') }}">

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-119386393-1');
    </script>

    <style>
        .active-status {
            color: green;
            font-weight: bold;
        }

        .inactive-status {
            color: red;
            font-weight: bold;
        }

        .toast-success {
            background-color: #006400 !important;
            /* Dark Green */
            opacity: 1 !important;
            /* Remove transparency */
        }

        .toast-error {
            background-color: #a00303 !important;
            /* Dark Green */
            opacity: 1 !important;
            /* Remove transparency */
        }

        .toast {
            color: white !important;
            /* Set text color to white for better visibility */
            box-shadow: none !important;
            /* Optional: remove shadow */
        }

        .toast-close-button {
            color: white !important;
            /* Set close button color to white */
        }

        /* Style for the progress bar */
        .toast-progress {
            background-color: white !important;
            /* White progress bar */
        }

        /* Optional: Remove box shadow */
        .toast {
            box-shadow: none !important;
        }

        /* Custom style to reduce margin between form rows */
        .form-group {
            margin-bottom: 5px;
            /* Reduce the default spacing */
        }

        .rupee-input {
            position: relative;
        }

        .rupee-input input {
            padding-left: 20px;
            /* Adjust to give space for Rupee symbol */
        }

        .rupee-input::before {
            content: '₹';
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #495057;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>


    <div class="header">
        <div class="header-left">
            <div class="menu-icon dw dw-menu"></div>
            <div class="search-toggle-icon dw dw-search2" data-toggle="header_search"></div>
            <div class="header-search">
                {{-- <form>
                    <div class="form-group mb-0">
                        <i class="dw dw-search2 search-icon"></i>
                        <input type="text" class="form-control search-input" placeholder="Search Here">
                    </div>
                </form> --}}
                <div class="row">
                    <div class="col-sm-8 form-group mb-0 position-relative">
                        <i class="dw dw-search2 search-icon"></i>
                        <input type="text" class="form-control search-input" id="search-input"
                            placeholder="Search Here">
                        <ul id="suggestions-list" class="list-group position-absolute w-100"></ul>
                    </div>

                    <div class="col-sm-4 form-group mb-0 position-relative">
                        <select name="session" class="form-control">
                            @foreach (config('constants.SESSIONS', []) as $session)
                                <option value='{{ $session['value'] }}'>{{ $session['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

            </div>


        </div>
        <div class="header-right">
            <div class="dashboard-setting user-notification">
                <div class="dropdown">
                    <a class="dropdown-toggle no-arrow" href="javascript:;" data-toggle="right-sidebar">
                        <i class="dw dw-settings2"></i>
                    </a>
                </div>
            </div>
            <div class="user-notification">
                <div class="dropdown">
                    <a class="dropdown-toggle no-arrow" href="#" role="button" data-toggle="dropdown">
                        <i class="icon-copy dw dw-notification"></i>
                        <span class="badge notification-active"></span>
                    </a>
                    <!--<div class="dropdown-menu dropdown-menu-right">-->
                    <!--    <div class="notification-list mx-h-350 customscroll">-->
                    <!--        <ul>-->
                    <!--            <li>-->
                    <!--                <a href="#">-->
                    <!--                    <img src="vendors/images/img.jpg" alt="">-->
                    <!--                    <h3>John Doe</h3>-->
                    <!--                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>-->
                    <!--                </a>-->
                    <!--            </li>-->
                    <!--            <li>-->
                    <!--                <a href="#">-->
                    <!--                    <img src="vendors/images/photo1.jpg" alt="">-->
                    <!--                    <h3>Lea R. Frith</h3>-->
                    <!--                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>-->
                    <!--                </a>-->
                    <!--            </li>-->
                    <!--            <li>-->
                    <!--                <a href="#">-->
                    <!--                    <img src="vendors/images/photo2.jpg" alt="">-->
                    <!--                    <h3>Erik L. Richards</h3>-->
                    <!--                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>-->
                    <!--                </a>-->
                    <!--            </li>-->
                    <!--            <li>-->
                    <!--                <a href="#">-->
                    <!--                    <img src="vendors/images/photo3.jpg" alt="">-->
                    <!--                    <h3>John Doe</h3>-->
                    <!--                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>-->
                    <!--                </a>-->
                    <!--            </li>-->
                    <!--            <li>-->
                    <!--                <a href="#">-->
                    <!--                    <img src="vendors/images/photo4.jpg" alt="">-->
                    <!--                    <h3>Renee I. Hansen</h3>-->
                    <!--                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>-->
                    <!--                </a>-->
                    <!--            </li>-->
                    <!--            <li>-->
                    <!--                <a href="#">-->
                    <!--                    <img src="vendors/images/img.jpg" alt="">-->
                    <!--                    <h3>Vicki M. Coleman</h3>-->
                    <!--                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed...</p>-->
                    <!--                </a>-->
                    <!--            </li>-->
                    <!--        </ul>-->
                    <!--    </div>-->
                    <!--</div>-->
                </div>
            </div>
            <div class="user-info-dropdown">
                <div class="dropdown">
                    <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <span class="user-icon">

                            <img src="{{ asset(auth()->user()->staff->pic ?? null) }}" alt=""
                                style='height:50px;width:50px;'>
                        </span>
                        {{-- <span class="user-name">@auth {{ auth()->user()->name }}  @endauth </span> --}}
                        <span class="user-name"> {{ auth()->user()->name }} </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                        <a class="dropdown-item"
                            href="{{ url($client . '/staff') }}/{{ auth()->user()->staff_id }}"><i
                                class="dw dw-user1"></i> Profile</a>
                        <a class="dropdown-item" href="{{ route('changePassword', ['client' => $client]) }}"><i
                                class="dw dw-settings2"></i> Change Password </a>
                        {{-- <a class="dropdown-item" href="faq.html"><i class="dw dw-help"></i> Help</a> --}}

                        <!-- Authentication -->
                        {{-- <form method="POST" action="{{ route('logout', ['client' => $client]) }}" method="POST">
                            @csrf
                            <a class="dropdown-item" href="{{ route('logout', ['client' => $client]) }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i
                                class="dw dw-logout"></i>  Logout
                             </a>
                        </form> --}}

                        <a class="dropdown-item" href="{{ route('logout', ['client' => $client]) }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="dw dw-logout"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout', ['client' => $client]) }}" method="POST"
                            style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
            <div class="github-link">
                <a href="https://github.com/dropways/deskapp" target="_blank"><img src="vendors/images/github.svg"
                        alt=""></a>
            </div>
        </div>
    </div>

    <div class="right-sidebar">
        <div class="sidebar-title">
            <h3 class="weight-600 font-16 text-blue">
                Layout Settings
                <span class="btn-block font-weight-400 font-12">User Interface Settings</span>
            </h3>
            <div class="close-sidebar" data-toggle="right-sidebar-close">
                <i class="icon-copy ion-close-round"></i>
            </div>
        </div>
        <div class="right-sidebar-body customscroll">
            <div class="right-sidebar-body-content">
                <h4 class="weight-600 font-18 pb-10">Header Background</h4>
                <div class="sidebar-btn-group pb-30 mb-10">
                    <a href="javascript:void(0);" class="btn btn-outline-primary header-white active">White</a>
                    <a href="javascript:void(0);" class="btn btn-outline-primary header-dark">Dark</a>
                </div>

                <h4 class="weight-600 font-18 pb-10">Sidebar Background</h4>
                <div class="sidebar-btn-group pb-30 mb-10">
                    <a href="javascript:void(0);" class="btn btn-outline-primary sidebar-light ">White</a>
                    <a href="javascript:void(0);" class="btn btn-outline-primary sidebar-dark active">Dark</a>
                </div>

                <h4 class="weight-600 font-18 pb-10">Menu Dropdown Icon</h4>
                <div class="sidebar-radio-group pb-10 mb-10">
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="sidebaricon-1" name="menu-dropdown-icon"
                            class="custom-control-input" value="icon-style-1" checked="">
                        <label class="custom-control-label" for="sidebaricon-1"><i
                                class="fa fa-angle-down"></i></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="sidebaricon-2" name="menu-dropdown-icon"
                            class="custom-control-input" value="icon-style-2">
                        <label class="custom-control-label" for="sidebaricon-2"><i
                                class="ion-plus-round"></i></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="sidebaricon-3" name="menu-dropdown-icon"
                            class="custom-control-input" value="icon-style-3">
                        <label class="custom-control-label" for="sidebaricon-3"><i
                                class="fa fa-angle-double-right"></i></label>
                    </div>
                </div>

                <h4 class="weight-600 font-18 pb-10">Menu List Icon</h4>
                <div class="sidebar-radio-group pb-30 mb-10">
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="sidebariconlist-1" name="menu-list-icon"
                            class="custom-control-input" value="icon-list-style-1" checked="">
                        <label class="custom-control-label" for="sidebariconlist-1"><i
                                class="ion-minus-round"></i></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="sidebariconlist-2" name="menu-list-icon"
                            class="custom-control-input" value="icon-list-style-2">
                        <label class="custom-control-label" for="sidebariconlist-2"><i class="fa fa-circle-o"
                                aria-hidden="true"></i></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="sidebariconlist-3" name="menu-list-icon"
                            class="custom-control-input" value="icon-list-style-3">
                        <label class="custom-control-label" for="sidebariconlist-3"><i
                                class="dw dw-check"></i></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="sidebariconlist-4" name="menu-list-icon"
                            class="custom-control-input" value="icon-list-style-4" checked="">
                        <label class="custom-control-label" for="sidebariconlist-4"><i
                                class="icon-copy dw dw-next-2"></i></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="sidebariconlist-5" name="menu-list-icon"
                            class="custom-control-input" value="icon-list-style-5">
                        <label class="custom-control-label" for="sidebariconlist-5"><i
                                class="dw dw-fast-forward-1"></i></label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="sidebariconlist-6" name="menu-list-icon"
                            class="custom-control-input" value="icon-list-style-6">
                        <label class="custom-control-label" for="sidebariconlist-6"><i
                                class="dw dw-next"></i></label>
                    </div>
                </div>

                <div class="reset-options pt-30 text-center">
                    <button class="btn btn-danger" id="reset-settings">Reset Settings</button>
                </div>
            </div>
        </div>
    </div>

    <div class="left-side-bar">
        <div class="brand-logo">
            <a href="{{ route('dashboard', ['client' => $client]) }}">
                <!--<img src="{{ asset('logo/sister_neetu_international_intermediate_college_logo_20240318170100.jpeg') }}" alt=""-->
                <!--    class="dark-logo">-->
                <img src="{{ asset(getSchoolLogo($client)) }}" style="height: 50px; width: 50px; border-radius: 50%;"
                    alt="" class="light-logo">
                &nbsp; {{ getSchool($client)->short_name }}
            </a>
            <div class="close-sidebar" data-toggle="left-sidebar-close">
                <i class="ion-close-round"></i>
            </div>
        </div>
        <div class="menu-block customscroll">
            <div class="sidebar-menu">
                <ul id="accordion-menu">
                    @if (auth()->user()->job_title === 'SUPER_ADMIN')
                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon dw dw-house-1"></span><span class="mtext">College</span>
                        </a>

                            <ul class="submenu">
                                {{-- <li><a href="{{ route('admin.add-school') }}">Add College / View College</a></li> --}}
                                <li><a href="{{ route('add_new_school', ['client' => $client]) }}">Add College / View
                                        College</a></li>
                                <li><a href="{{ route('uploadLogoAndSign', ['client' => $client]) }}">Upload Logo And
                                        Signature</a></li>
                            </ul>
                    </li>
                    @endif
                    @if (auth()->user()->job_title === 'ADMIN')
                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon dw dw-house-1"></span><span class="mtext">Permission</span>
                        </a>
                        <ul class="submenu">
                            <li><a href="{{ route('createPermission', ['client' => $client]) }}">Create Permission</a>
                            </li>
                        </ul>
                    </li>
                    @endif

                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon dw dw-edit2"></span><span class="mtext">College Management</span>
                        </a>
                        <ul class="submenu">

                            @if (isset($userPermissions['add_student']) && $userPermissions['add_student'] == 1)
                                <li><a href="{{ route('add_new_student', ['client' => $client]) }}">Add Student's</a>
                                </li>
                            @endif

                            @if (isset($userPermissions['add_new_staff']) && $userPermissions['add_new_staff'] == 1)
                                <li><a href="{{ route('staffRegistration', ['client' => $client]) }}">Add New
                                        Staff</a></li>
                            @endif

                            @if (isset($userPermissions['gen_joining_letter']) && $userPermissions['gen_joining_letter'] == 1)
                                 <li><a href="{{ route('officialLetters', ['client' => $client]) }}">Generate Joining Letter</a></li>
                            @endif

                            <!--@if (isset($userPermissions['staff_approval']) && $userPermissions['staff_approval'] == 1)-->
                            <!--    <li><a href="{{ route('staff_approval_setting', ['client' => $client]) }}">Staff-->
                            <!--            Aprroval-->
                            <!--        </a></li>-->
                            <!--@endif-->

                            @if (isset($userPermissions['import_data']) && $userPermissions['import_data'] == 1)
                                <li><a href="{{ route('import_data', ['client' => $client]) }}">Import Data</a></li>
                            @endif
                            {{-- @if (isset($userPermissions['generate_salary_seet']) && $userPermissions['generate_salary_seet'] == 1)
                                <li><a href="{{ route('generateSalary', ['client' => $client]) }}">Generate Salary
                                        Sheet</a></li>
                            @endif --}}
                            {{-- @if (isset($userPermissions['add_student']) && $userPermissions['add_student'] == 1)
                            <li><a href="{{ route('viewFeesSubmittionDetail', ['client' => $client]) }}">Student Fees Detail</a></li>
                            @endif --}}

                            {{-- @if (isset($userPermissions['student_fees_report']) && $userPermissions['student_fees_report'] == 1)
                                <li><a href="{{ route('feesReport', ['client' => $client]) }}">Fees Collection Report</a></li>
                            @endif --}}

                            {{-- @if (isset($userPermissions['student_fees_report']) && $userPermissions['student_fees_report'] == 1)
                                <li><a href="{{ route('viewSubmittedFeesRecp', ['client' => $client]) }}">Edit/Delete Student Fees Rcpt.</a></li>
                            @endif --}}


                            {{-- @if (isset($userPermissions['class_course_status']) && $userPermissions['class_course_status'] == 1)
                                <li><a href="{{ route('classWiseCourseStatus', ['client' => $client]) }}">Class Course
                                        Status</a></li>
                            @endif --}}


                                <li><a href="{{ route('deletedStudent', ['client' => $client]) }}">Deleted Student</a></li>
{{--
                          <li><a href="{{ route('attendance.upload.form', ['client' => $client]) }}">Upload Staff Attendance</a>
                                </li> --}}


                        </ul>
                    </li>

                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <i class="micon icon-copy fi-torsos-all-female"></i>
                            <span class="mtext">Student Management</span>
                        </a>
                        <ul class="submenu">
                            @if (isset($userPermissions['student_list']) && $userPermissions['student_list'] == 1)
                                <li><a href="{{ route('student_master_view', ['client' => $client]) }}">Student
                                        List</a></li>
                            @endif

                            @if (isset($userPermissions['alumni']) && $userPermissions['alumni'] == 1)
                                <li><a href="{{ route('student_alumni', ['client' => $client]) }}">Alumni</a></li>
                            @endif

                            @if (isset($userPermissions['generate_i_card']) && $userPermissions['generate_i_card'] == 1)
                                <li><a
                                        href="{{ route('generateICard', ['client' => $client, 'class' => 'PLAY_GROUP']) }}">Generate
                                        I-Card</a></li>
                            @endif

                            {{-- @if (isset($userPermissions['sibling_students']) && $userPermissions['sibling_students'] == 1)
                                <li><a href="{{ route('siblingReport', ['client' => $client]) }}">Sibling
                                        Student's</a></li>
                            @endif --}}

                            @if (isset($userPermissions['sibling_students']) && $userPermissions['sibling_students'] == 1)
                                <li><a href="{{ route('showStudentAttendance', ['client' => $client]) }}">Student Attendance</a></li>
                            @endif

                        </ul>
                    </li>

                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <i class="micon icon-copy fi-torso-business"></i><span class="mtext">Staff
                                Management</span>
                        </a>
                        <ul class="submenu">

                            @if (isset($userPermissions['staff_list']) && $userPermissions['staff_list'] == 1)
                                <li><a href="{{ route('staffList', ['client' => $client]) }}">Staff List</a></li>
                            @endif

                            @if (isset($userPermissions['staff_master_view']) && $userPermissions['staff_master_view'] == 1)
                                <li><a href="{{ route('staffMasterList', ['client' => $client]) }}">Staff Master
                                        View</a></li>
                            @endif

                            @if (isset($userPermissions['view_staff_attendance']) && $userPermissions['view_staff_attendance'] == 1)
                                <li><a href="{{ route('showAttendance', ['client' => $client]) }}">View Staff
                                        Attendance</a></li>
                            @endif

                            {{-- <li><a href="{{ route('assignments.assignClassTeacher', ['client' => $client]) }}">Assign Class Teacher</a></li> --}}

                        </ul>
                    </li>

                    {{-- <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <i class="micon icon-copy fa fa-bus" aria-hidden="true"></i>
                            <span class="mtext">Transport Management</span>
                        </a>
                        <ul class="submenu">
                            @if (isset($userPermissions['transport_setting']) && $userPermissions['transport_setting'] == 1)
                                <li><a href="{{ route('showMainPanel', ['client' => $client]) }}">Transport
                                        Setting</a>
                            @endif
                            @if (isset($userPermissions['transport_student_report']) && $userPermissions['transport_student_report'] == 1)
                                <li><a href="{{ route('transportEnableStudent', ['client' => $client]) }}">Transport
                                        Student Report</a>
                            @endif

                            <li><a href="{{ route('getVehicleStutus', ['client' => $client]) }}">Vehicle Status</a>
                            <li><a href="{{ route('driverList', ['client' => $client]) }}">Driver List</a>

                        </ul>
                    </li> --}}

                    <!-------------Inventory Management-------------------->

                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <i class="micon icon-copy ion-ios-compose" aria-hidden="true"></i>
                            <span class="mtext">Inventory Management</span>
                        </a>
                        <ul class="submenu">
                            @if (isset($userPermissions['add_inventory_category']) && $userPermissions['add_inventory_category'] == 1)
                                <li><a href="{{ route('showInventoryCategory', ['client' => $client]) }}">Add
                                        Inventory Category</a>
                            @endif
                            @if (isset($userPermissions['add_inventory_item']) && $userPermissions['add_inventory_item'] == 1)
                                <li><a href="{{ route('showInventoryItems', ['client' => $client]) }}">Add Inventory
                                        Item</a>
                            @endif
                            @if (isset($userPermissions['add_expences']) && $userPermissions['add_expences'] == 1)
                                <li><a href="{{ route('inventory.showInventoryReport', ['client' => $client]) }}">Add
                                        Expences</a>
                            @endif
                            @if (isset($userPermissions['staff_salary_expences']) && $userPermissions['staff_salary_expences'] == 1)
                                <li><a href="{{ route('inventory.addStaffSalaryExpence', ['client' => $client]) }}">Staff
                                        Salary Expences</a>
                            @endif
                        </ul>
                    </li>

                    <li class="dropdown">

                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon dw dw-library"></span><span class="mtext">System Setting</span>
                        </a>
                        <ul class="submenu">
                            @if (isset($userPermissions['fees_configuration']) && $userPermissions['fees_configuration'] == 1)
                                <li><a href="{{ route('fees_setting', ['client' => $client]) }}">Fees
                                        Configuration</a>
                                </li>
                            @endif
                            @if (isset($userPermissions['staff_school_timing_setting']) && $userPermissions['staff_school_timing_setting'] == 1)
                                <li><a href="{{ route('staff_school_timing_setting', ['client' => $client]) }}">Staff
                                        School Timing Setting</a></li>
                            @endif
                            @if (isset($userPermissions['academic_calender_setting']) && $userPermissions['academic_calender_setting'] == 1)
                                <li><a href="{{ route('school_academic_calendar', ['client' => $client]) }}">Academic
                                        Calender Setting</a></li>
                            @endif
                            @if (isset($userPermissions['subject_setting']) && $userPermissions['subject_setting'] == 1)
                                <li><a href="{{ route('subject_panel', ['client' => $client]) }}">Subject Setting</a>
                                </li>
                            @endif
                            @if (isset($userPermissions['add_subject_in_class']) && $userPermissions['add_subject_in_class'] == 1)
                                {{-- <li><a href="{{ route('reportCardSetting', ['client' => $client]) }}">Add Subjects In
                                        Class</a></li> --}}
                                <li><a href="{{ route('classsubjectAllotmentPanel', ['client' => $client]) }}">Add Subject In Class</a></li>
                            @endif
                            {{-- @if (isset($userPermissions['staff_leave_setting']) && $userPermissions['staff_leave_setting'] == 1)
                                <li><a href="{{ route('staff_leave_setting', ['client' => $client]) }}">Staff Leave
                                        Setting</a></li>
                            @endif --}}



                        </ul>
                    </li>


                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <i class="micon fa fa-bell" aria-hidden="true"></i>
                            <span class="mtext">Notification</span>
                        </a>
                        <ul class="submenu">
                            @if (isset($userPermissions['send_staff_notification']) && $userPermissions['send_staff_notification'] == 1)
                                <li><a href="{{ route('showStaffNotification', ['client' => $client]) }}">Send Staff
                                        Notification</a>
                            @endif
                            @if (isset($userPermissions['send_student_notification']) && $userPermissions['send_student_notification'] == 1)
                                <li><a href="{{ route('showMainPanel', ['client' => $client]) }}">Send Student
                                        Notification</a>
                            @endif
                            @if (isset($userPermissions['send_notification_to_all']) && $userPermissions['send_notification_to_all'] == 1)
                                <li><a href="{{ route('showMainPanel', ['client' => $client]) }}">Send Notification To
                                        All</a>
                            @endif
                        </ul>
                    </li>


                    <!--------------Time Table-------------------------------------->
                    {{-- <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon dw dw-library"></span><span class="mtext">Time Table</span>
                        </a>
                        <ul class="submenu">
                            @if (isset($userPermissions['time_table_setting']) && $userPermissions['time_table_setting'] == 1)
                                <li><a href="{{ route('time_table_setting', ['client' => $client]) }}">Time Table
                                        Setting</a></li>
                            @endif
                            @if (isset($userPermissions['time_table']) && $userPermissions['time_table'] == 1)
                            <li><a href="{{ route('timetablePage', ['client' => $client]) }}">Time Table</a>
                            </li>
                            @endif
                            @if (isset($userPermissions['time_table_period_wise']) && $userPermissions['time_table_period_wise'] == 1)
                            <li><a href="{{ route('timeTablePeriodWise', ['client' => $client]) }}">Time Table Period
                                    Wise</a>
                            </li>
                            @endif
                            @if (isset($userPermissions['teacher_availability_time_table']) && $userPermissions['teacher_availability_time_table'] == 1)
                            <li><a href="{{ route('teacherAvailabilityTimetablePage', ['client' => $client]) }}">Teacher
                                    Availability Timetable</a></li>
                            @endif
                            @if (isset($userPermissions['staff_time_table']) && $userPermissions['staff_time_table'] == 1)
                            <li><a href="{{ route('staffTimeTable', ['client' => $client]) }}">Staff Time Table</a>
                            </li>
                            @endif
                            @if (isset($userPermissions['student_time_table']) && $userPermissions['student_time_table'] == 1)
                            <li><a href="{{ route('studentTimeTable', ['client' => $client]) }}">Student Time
                                    Table</a></li>
                            @endif
                        </ul>
                    </li> --}}

                    <!---------Examination------------->
                    {{-- <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon dw dw-edit2"></span><span class="mtext">Exam</span>
                        </a>
                        <ul class="submenu">
                            <!--@if (isset($userPermissions['print_result']) && $userPermissions['print_result'] == 1)-->
                            <!--<li><a href="{{ route('printResult', ['client' => $client, 'class' => 'SIX']) }}">Print-->
                            <!--        Result</a></li>-->
                            <!--@endif-->

                            @if (isset($userPermissions['print_result']) && $userPermissions['print_result'] == 1)
                            <li><a href="{{ route('printNewResult', ['client' => $client, 'class' => 'NONE']) }}">Print
                                    Result</a></li>
                            @endif

                            @if (isset($userPermissions['VIEW_MARKS']) && $userPermissions['VIEW_MARKS'] == 1)
                            <li><a href="{{ route('newExamMarksView', ['client' => $client]) }}">View Marks</a></li>
                            @endif
                            <!--@if (isset($userPermissions['view_edit_marks']) && $userPermissions['view_edit_marks'] == 1)-->
                            <!--<li><a href="{{ route('viewMarks', ['client' => $client]) }}">View/Edit Marks</a></li>-->
                            <!--@endif-->
                            <!--  @if (isset($userPermissions['view_edit_marks']) && $userPermissions['view_edit_marks'] == 1)-->
                            <!--<li><a href="{{ route('newExamMarksView', ['client' => $client]) }}">View Marks</a></li>-->
                            <!--@endif-->
                            @if (isset($userPermissions['create_exam']) && $userPermissions['create_exam'] == 1)
                            <li><a href="{{ route('createExam', ['client' => $client]) }}">Create Exam</a></li>
                                <!--<li><a href="{{ route('createNewExam', ['client' => $client]) }}">Create Exam</a></li>-->

                            @endif
                            @if (isset($userPermissions['upload_marks']) && $userPermissions['upload_marks'] == 1)
                            <li><a href="{{ route('upload_exam_marks', ['client' => $client]) }}">Upload Marks</a>
                            </li>
                            @endif
                            @if (isset($userPermissions['exam_admit_card']) && $userPermissions['exam_admit_card'] == 1)
                            <li><a href="{{ route('generateAdmitCard', ['client' => $client]) }}">Exam Admit Card</a>
                            </li>
                            @endif
                            @if (isset($userPermissions['exam_desk_slip']) && $userPermissions['exam_desk_slip'] == 1)
                            <li><a href="{{ route('examDeskSlipForStudent', ['client' => $client]) }}">Exam Desk
                                    Slip</a></li>
                            @endif

                             @if (isset($userPermissions['promote_student']) && $userPermissions['promote_student'] == 1)

                            <li><a href="{{ route('exam.promoteStudent', ['client' => $client]) }}">Promote Student</a></li>
                            @endif

                            <li><a href="{{ route('viewExamSyllabus', ['client' => $client]) }}">View Exam Syllabus</a></li>
                        <li><a href="{{ route('add_exam_type', ['client' => $client]) }}">Add Exam Type</a></li>
                        </ul>
                    </li> --}}

                    <li class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle">
                            <span class="micon dw dw-library"></span><span class="mtext">Report's</span>
                        </a>
                        <ul class="submenu">
                            @if (isset($userPermissions['submit_fees_report']) && $userPermissions['submit_fees_report'] == 1)
                            <li><a href="{{ route('customizeFeesReport', ['client' => $client]) }}">Student Fees Report</a>
                            </li>
                            @endif



                            {{-- @if (isset($userPermissions['class_wise_student_reports']) && $userPermissions['class_wise_student_reports'] == 1)
                            <li><a href="{{ route('student_master_view', ['client' => $client]) }}">Class Wise
                                    Students Reports</a></li>
                            @endif --}}

                             {{-- @if (isset($userPermissions['custome_student_report']) && $userPermissions['custome_student_report'] == 1)
                               <li><a href="{{ route('studentCustomeListPage', ['client' => $client]) }}">Custome Students Report</a></li>
                                  @endif --}}
                                      @if (isset($userPermissions['report_manager']) && $userPermissions['report_manager'] == 1)

                                    <li><a href="{{ route('report.reportManager', ['client' => $client]) }}">Report Manager</a></li>
                                     @endif
                        </ul>
                    </li>


                    <!--<li class="dropdown">-->
                    <!--    <a href="javascript:;" class="dropdown-toggle">-->
                    <!--        <span class="micon dw dw-library"></span><span class="mtext">Testing Menu</span>-->
                    <!--    </a>-->
                    <!--    <ul class="submenu">-->
                    <!--        <li><a href="{{ route('classsubjectAllotmentPanel', ['client' => $client]) }}">Add Subject In Class</a></li>-->
                    <!--        <li><a href="{{ route('createNewExam', ['client' => $client]) }}">Create Exam</a></li>-->
                    <!--        <li><a href="{{ route('add_exam_type', ['client' => $client]) }}">Add Exam Type</a></li>-->

                    <!--    </ul>-->
                    <!--</li>-->


                </ul>
            </div>
        </div>
    </div>
    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="pd-ltr-20">
            <div class="card-box pd-20 height-100-p mb-30">
                <div class="row align-items-center">

                    <div class="col-md-12">

                        @yield('content')

                    </div>
                </div>
            </div>

            <div class="footer-wrap pd-20 mb-20 card-box">
                <a href="#" target="_blank">School Samadhan</a>
            </div>
        </div>
    </div>


    <!--------------------------------Loader-------------------------------------->


    <!-- Loader -->
    <div id="loader" class="loader-wrapper" style="display:none;">
        <div class="loader"></div>
    </div>

    <style>
        /* Fullscreen loader styles */
        .loader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            /* Faded background */
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .loader {
            border: 8px solid #f3f3f3;
            border-top: 8px solid #3498db;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>



    <!---------------------------------------------------------------------->


    <!-- js -->
    <script src="{{ asset('vendors/scripts/core.js') }}"></script>
    <script src="{{ asset('vendors/scripts/script.min.js') }}"></script>
    <script src="{{ asset('vendors/scripts/process.js') }}"></script>
    <script src="{{ asset('vendors/scripts/layout-settings.js') }}"></script>
    <script src="{{ asset('src/plugins/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('vendors/scripts/dashboard.js') }}"></script>
    <!-- buttons for Export datatable -->
    <script src="{{ asset('src/plugins/datatables/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/pdfmake.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/vfs_fonts.js') }}"></script>
    <!-- Datatable Setting js -->
    <script src="{{ asset('vendors/scripts/datatable-setting.js') }}"></script>


</body>
<script>
    $(function() {
        var inputField = $("#search-input");
        var suggestionsList = $("#suggestions-list");

        inputField.on('input', function() {
            var term = $(this).val();

            $.ajax({
                url: "{{ route('students.autocomplete', ['client' => $client]) }}",
                dataType: "json",
                data: {
                    term: term
                },
                success: function(data) {
                    displaySuggestions(data);
                }
            });
        });


        // Hide suggestions when clicking anywhere outside the input field
        $(document).on('click', function(event) {
            if (!$(event.target).closest('#search-input').length) {
                suggestionsList.hide();
            }
        });

        // Handle click events using delegation
        suggestionsList.on('click', 'li', function() {
            var studentId = $(this).data('student-id');
            var profile = $(this).data('student-profile');

            if (studentId !== undefined && studentId !== null && profile === 'Student') {
                window.location.href = "{{ url($client . '/students') }}/" + studentId;
            } else if (studentId !== undefined && studentId !== null && profile === 'Staff') {
                window.location.href = "{{ url($client . '/staff') }}/" + studentId;
            }
        });



        // Handle mouseover event for highlighting
        suggestionsList.on('mouseover', 'li', function() {
            $(this).addClass('highlight');
        });

        // Handle mouseout event for removing highlighting
        suggestionsList.on('mouseout', 'li', function() {
            $(this).removeClass('highlight');
        });

        function displaySuggestions(suggestions) {
            suggestionsList.empty();

            if (suggestions.length > 0) {
                suggestions.forEach(function(student) {
                    var listItem = '<li class="list-group-item" data-student-id="' + student.id +
                        '" data-student-profile="' + student.profile + '">';
                    listItem += 'Profile: ' + student.profile + '<br>';
                    listItem += student.profile === 'Student' ? 'Roll No: ' + student.id + '<br>' :
                        'Staff Id: ' + student.id + '<br>';
                    listItem += 'Full Name: ' + student.full_name + '<br>';
                    listItem += student.class ? 'Class: ' + student?.class + '<br>' : '';
                    listItem += 'Father Contact: ' + student.contact;

                    listItem += '</li>';
                    suggestionsList.append(listItem);
                });

                // Set a maximum height for the suggestion list
                suggestionsList.css('max-height', '500px');

                // Show the suggestion list below the input field
                suggestionsList.show().css({
                    top: inputField.position().top + inputField.outerHeight(),
                    left: inputField.position().left,
                    zIndex: 1000 // Set a higher z-index
                });

                // Enable overflow-y if the number of suggestions exceeds 5
                if (suggestions.length > 5) {
                    suggestionsList.css('overflow-y', 'scroll');
                } else {
                    suggestionsList.css('overflow-y', 'auto');
                }
            } else {
                // Hide the suggestion list if there are no suggestions
                suggestionsList.hide();
            }
        }
    });
</script>



<style>
    /* Highlight effect */
    .highlight {
        background-color: #f2f2f2;
        cursor: pointer;
    }
</style>

<script>
    $(document).ready(function() {
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right", // You can change the position
            "preventDuplicates": true,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000", // Auto-dismiss after 5 seconds
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
    });
</script>
</body>

</html>
