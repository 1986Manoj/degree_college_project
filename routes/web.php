<?php

use App\Http\Controllers\API\SchoolController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\DashboardController;
use App\Http\Controllers\Auth\NewSchoolController;
use App\Http\Controllers\Auth\StudentController;
use App\Http\Controllers\Auth\ImportDataController;
use App\Http\Controllers\Staff\SchoolStaffController;
use App\Http\Controllers\StandardSetting\FeesSettingController;
use App\Models\School;
use App\Models\Staff;
use App\Models\EmpAttendance;
use App\Http\Controllers\ArtisanController;
use App\Http\Controllers\Transport\TransportController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\StandardSetting\StaffLeaveSettingController;
use App\Http\Controllers\StandardSetting\StaffSchoolTimingSettingController;
use App\Http\Controllers\StandardSetting\SchoolAcademicCalendarSettingController;
use App\Http\Controllers\StandardSetting\SubjectController;
use App\Http\Controllers\Exam\ExamController;
use App\Http\Controllers\Accounts\FeesController;
use App\Http\Controllers\Accounts\DiscountRequestController;
use App\Http\Controllers\Reports\ReportController;
use App\Http\Controllers\Inventory\InventoryController;
use App\Http\Controllers\Inventory\InventoryExpencesManagementController;
use App\Http\Controllers\TimeTable\TimeTableController;
use App\Http\Controllers\School\SchoolManagementController;
use App\Http\Controllers\Notification\NotificationController;
use App\Http\Controllers\StandardSetting\SubjectCourseController;
use App\Http\Controllers\WebsiteEnquiryController;
use App\Http\Controllers\Permission\PermissionController;
use App\Http\Controllers\Exam\PromoteStudentController;
use App\Http\Controllers\School\ClassAssignmentController;
use App\Http\Controllers\Email\EmailController;
use App\Http\Controllers\School\CourseUploadController;
use App\Http\Controllers\Attendance\StudentAttendanceController;
use App\Http\Controllers\Attendance\StaffAttendanceController;
use App\Http\Controllers\School\FaceApiController;
use App\Http\Controllers\School\HomeworkController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/{client}/', function ($client) {
    $schools = School::all();
    return view('welcome', ['client' => $client, 'schools' => $schools]);
});

// Login Routes
Route::get('/{client}/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/{client}/login', [LoginController::class, 'login']);

// Registration Routes
Route::get('/{client}/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/{client}/register', [RegisterController::class, 'register']);

Route::get('/{client}/test', [DashboardController::class, 'test'])->name('test');
Route::get('/{client}/add_new_staff', [LoginController::class, 'addNewStaffFromMainPanel'])->name('add_new_staff');
Route::post('/{client}/upload_staff_info', [LoginController::class, 'uploadNewStaffFromMainPanel'])->name('upload_staff_info');
Route::get('{client}/testing', [ArtisanController::class, 'testing'])->name('testing');
// Authenticated Routes
Route::middleware(['auth'])->group(function () {

    // School Route
    Route::get('/{client}/school/uploadLogoAndSign', [SchoolManagementController::class, 'uploadLogoAndSign'])->name('uploadLogoAndSign');
    Route::post('/{client}/school/storeupdate/school_logo', [SchoolManagementController::class, 'storeOrUpdateSchoolLogo']);
    Route::post('/{client}/school/storeupdate/principal_sign', [SchoolManagementController::class, 'storeOrUpdatePrincipalSignImage']);
    Route::post('/{client}/school/storeupdate/manager_sign', [SchoolManagementController::class, 'storeOrUpdateManagerSignatureImage']);
    Route::post('/{client}/school/storeupdate/slogan_logo', [SchoolManagementController::class, 'storeOrUpdateSloganImage']);

    Route::post('/{client}/school/storeupdate/primary_school_logo', [SchoolManagementController::class, 'storeOrUpdatePrimarySchoolImage']);
    Route::post('/{client}/school/storeupdate/senior_school_logo', [SchoolManagementController::class, 'storeOrUpdateSeniorSchoolImage']);

    Route::get('/{client}/transferCertificate/{id}', [SchoolManagementController::class, 'transferCertificate'])
    ->name('transferCertificate');
    Route::post('/{client}/transferCertificateStore', [SchoolManagementController::class, 'transferCertificateStore'])->name('transferCertificateStore');
    Route::get('/{client}/transfer-certificate/{transferCertificate}', [SchoolManagementController::class, 'transferCertificatePrint'])
    ->name('transferCertificatePrint');
    Route::post('/{client}/tc-print-update', [SchoolManagementController::class, 'transferCertificatePrintUpdate'])
    ->name('transferCertificatePrintUpdate');


     Route::get('/{client}/deletedStudent', [SchoolManagementController::class, 'deletedStudent'])->name('deletedStudent');;

Route::post('/{client}/student/restore/{id}',
    [SchoolManagementController::class, 'restoreStudent']
)->name('student.restore');



    // Dashboard Route
    Route::get('/{client}/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/{client}/add_new_school', [NewSchoolController::class, 'addNewSchool'])->name('add_new_school');
    Route::resource('/{client}/schools', NewSchoolController::class);
    Route::post('/{client}/dashboardreport', [DashboardController::class, 'dashboardreport'])->name('dashboardreport');
    Route::get('/{client}/get_student_attendance/{classId}', [DashboardController::class, 'getStudentAttendance']);


   // Student
    Route::get('/{client}/add_new_student', [StudentController::class, 'addNewStudent'])->name('add_new_student');
    Route::post('/{client}/updateStudentRecord', [StudentController::class, 'updateStudentRecord'])->name('updateStudentRecord');
    Route::post('/{client}/registerStudentRecord', [StudentController::class, 'registerStudentRecord'])->name('registerStudentRecord');
    Route::resource('/{client}/students', StudentController::class);

    Route::get('/{client}/student_profile/{id}', [StudentController::class, 'showStudentProfile'])
    ->name('showStudentProfile');

    Route::get('/{client}/autocomplete', [StudentController::class, 'autocomplete'])->name('students.autocomplete');
    Route::post('/{client}/updateStudentPic', [StudentController::class, 'updateStudentPic'])->name('updateStudentPic');
    Route::get('/{client}/import_data', [ImportDataController::class, 'importData'])->name('import_data');
    Route::post('/{client}/upload_import_data', [ImportDataController::class, 'uploadImportData'])->name('upload_import_data');
    Route::get('/{client}/student_master_view', [StudentController::class, 'studentMasterView'])->name('student_master_view');
    Route::get('/{client}/student_alumni', [StudentController::class, 'studentAlumni'])->name('student_alumni');
    Route::post('/{client}/submit_fees', [StudentController::class, 'submitFees'])->name('submit_fees');
    Route::post('/{client}/submitFeesForNewStudent', [StudentController::class, 'submitFeesForNewStudent'])->name('submitFeesForNewStudent');


    Route::delete('/{client}/student/{id}', [StudentController::class, 'destroy'])->name('student.destroy');
    Route::get('/{client}/generateICard/{class}', [StudentController::class, 'generateICard'])->name('generateICard');
    Route::get('/{client}/fetchStudentsForICard', [StudentController::class, 'fetchStudentsForICard'])->name('fetchStudentsForICard');
    Route::get('/{client}/ClassWiseStudentsList', [StudentController::class, 'studentClassWiseList']);
    Route::get('/{client}/exportStudents', [StudentController::class, 'exportStudents'])->name('student.export');
    Route::post('/{client}/exportStudentsPDF', [StudentController::class, 'exportStudentsPDF'])->name('student.exportPDF');



    //Standard Setting
    Route::get('/{client}/fees_setting', [FeesSettingController::class, 'feesSetting'])->name('fees_setting');
    Route::get('/{client}/staff_leave_setting', [StaffLeaveSettingController::class, 'staffLeaveSetting'])->name('staff_leave_setting');
    Route::post('/{client}/add_staff_leave_setting', [StaffLeaveSettingController::class, 'addStaffLeaveSetting'])->name('add_staff_leave_setting');
    Route::get('/{client}/staff_school_timing_setting', [StaffSchoolTimingSettingController::class, 'staffSchoolTimingSetting'])->name('staff_school_timing_setting');
    Route::post('/{client}/add_staff_school_timing_setting', [StaffSchoolTimingSettingController::class, 'updateOrCreateStaffSchoolTimingSetting'])->name('add_staff_school_timing_setting');
    Route::get('/{client}/search_staff_school_timing_setting/{id}', [StaffSchoolTimingSettingController::class, 'searchStaffSchoolTimingSetting'])->name('search_staff_school_timing_setting');
    Route::get('/{client}/school_academic_calendar', [SchoolAcademicCalendarSettingController::class, 'schoolAcademicCalendar'])->name('school_academic_calendar');
    Route::post('/{client}/add_event_in_academic_calendar', [SchoolAcademicCalendarSettingController::class, 'addEventInAcademicCalendar'])->name('add_event_in_academic_calendar');
    Route::resource('/{client}/feessetup', FeesSettingController::class);
    Route::get('/{client}/subject_panel', [SubjectController::class, 'subjectPanel'])->name('subject_panel');
    Route::post('/{client}/add_subject', [SubjectController::class, 'addSubject'])->name('add_subject');
    Route::get('/{client}/search_subject/{id}', [SubjectController::class, 'searchSubject'])->name('search_subject');
    Route::get('/{client}/delete_subject/{id}', [SubjectController::class, 'deleteSubject'])->name('delete_subject');
    Route::get('{client}/edit_fees_setup/{slug}', [FeesSettingController::class, 'editFeesSetup'])->name('edit_fees_setup');
    Route::post('/{client}/storeAllotSubjectsToClass', [SubjectController::class, 'storeAllotSubjectsToClass'])->name('storeAllotSubjectsToClass');
    Route::get('{client}/getClassWiseSubjects', [SubjectController::class, 'getClassWiseSubjects']);
    Route::post('/{client}/updateAllotSubjectsToClassBySlug/{slug}', [SubjectController::class, 'updateAllotSubjectsToClassBySlug']);
    Route::get('/{client}/add_subject_in_class', [SubjectController::class, 'classsubjectAllotmentPanel'])->name('classsubjectAllotmentPanel');
    Route::post('/{client}/storeClassSubjectAllocation', [SubjectController::class, 'storeClassSubjectAllocation'])->name('storeClassSubjectAllocation');
    Route::get('/{client}/getAllocatedClasses', [SubjectController::class, 'getAllocatedClasses'])->name('getAllocatedClasses');
    Route::get('/{client}/getClassAllocationDetails', [SubjectController::class, 'getClassAllocationDetails'])->name('getClassAllocationDetails');

    // Add more authenticated routes as needed

    //StaffgetAttendanceByMonth
    Route::resource('/{client}/staff', SchoolStaffController::class);
    Route::get('/{client}/staff_approval_setting', [SchoolStaffController::class, 'staffApprovalPanel'])->name('staff_approval_setting');
    Route::patch('{client}/staff/{id}/update-status', [SchoolStaffController::class, 'updateStatus'])->name('staff.update');
    Route::post('/{client}/update_staff_profile', [SchoolStaffController::class, 'updateStaffRecord'])->name('update_staff_profile');
    Route::get('/{client}/generateSalary', [SchoolStaffController::class, 'generateStaffSalarySheet'])->name('generateSalary');
    Route::post('/{client}/update_staff_profile', [SchoolStaffController::class, 'updateStaffRecord'])->name('update_staff_profile');
    Route::post('/{client}/getAttendanceByMonth', [SchoolStaffController::class, 'getAttendanceByMonth'])->name('getAttendanceByMonth');
    Route::get('/{client}/changePassword', [SchoolStaffController::class, 'changePassword'])->name('changePassword');
    Route::post('/{client}/updatePassword', [SchoolStaffController::class, 'updatePassword'])->name('updatePassword');
    Route::post('/{client}/updateStaffPic', [SchoolStaffController::class, 'updateStaffPic'])->name('updateStaffPic');
    Route::get('/{client}/staffList', [SchoolStaffController::class, 'staffList'])->name('staffList');
    Route::get('/{client}/staffMasterList', [SchoolStaffController::class, 'staffMasterList'])->name('staffMasterList');
    Route::get('/{client}/staffRegistration', [SchoolStaffController::class, 'staffRegistration'])->name('staffRegistration');
    Route::post('/{client}/staffRegistrationStore', [SchoolStaffController::class, 'staffRegistrationStore'])->name('staffRegistrationStore');
    Route::get('/{client}/showAttendance', [SchoolStaffController::class, 'showAttendancePage'])->name('showAttendance');
    Route::post('/{client}/showAttendanceByDate', [SchoolStaffController::class, 'showAttendance'])->name('showAttendanceByDate');
    Route::delete('/{client}/staff/{id}', [SchoolStaffController::class, 'destroy'])->name('staff.destroy');
    Route::get('/{client}/generateStaffICard/{staff}', [SchoolStaffController::class, 'generateStaffICard'])->name('generateStaffICard');


   Route::get('/{client}/attendance/upload', [SchoolManagementController::class, 'showUploadForm'])->name('attendance.upload.form');
   Route::post('/{client}/attendance/upload', [SchoolManagementController::class, 'uploadCsv'])->name('attendance.upload');
   Route::get('/{client}/exam/syllabus', [CourseUploadController::class, 'viewExamSyllabus'])->name('viewExamSyllabus');


    //Transport
    Route::get('/{client}/showMainPanel', [TransportController::class, 'showMainPanel'])->name('showMainPanel');
    Route::post('/{client}/addTransportRoutes', [TransportController::class, 'addRoutes'])->name('addTransportRoutes');

    Route::post('/{client}/addVehicle', [TransportController::class, 'addVehicle'])->name('addVehicle');
    Route::post('/{client}/updateVehicle', [TransportController::class, 'updateVehicle'])->name('updateVehicle');
    Route::get('/{client}/getStoppage/{slug}', [TransportController::class, 'getStoppage'])->name('getStoppage');
    Route::get('/{client}/showVehicles', [TransportController::class, 'showVehicles'])->name('showVehicles');
    Route::get('/{client}/transportEnableStudent', [TransportController::class, 'transportEnableStudent'])->name('transportEnableStudent');
    Route::get('/{client}/fetchtransportEnableStudentRecords', [TransportController::class, 'fetchtransportEnableStudentRecords'])->name('fetchtransportEnableStudentRecords');
    Route::get('/{client}/transport/export', [TransportController::class, 'exportTransport'])->name('transport.export');
    Route::get('/{client}/driverList', [TransportController::class, 'driverList'])->name('driverList');
    Route::get('/{client}/getVehicleStutus', [TransportController::class, 'getVehicleStutus'])->name('getVehicleStutus');
    Route::get('/{client}/getVehicleDetails', [TransportController::class, 'getVehicleDetails']);

    // 1. Updated Update Route: Added optional {session} parameter
    Route::get('/{client}/update-route/{slug}/{session?}', [TransportController::class, 'updateRoute'])->name('updateRoute');

    // 2. Duplicate Route: (Matches your existing structure)
    Route::post('/{client}/transport/duplicate', [TransportController::class, 'duplicateRoute'])->name('duplicateRoute');
        //Exam
    Route::get('/{client}/printResult/{class}', [ExamController::class, 'printResult'])->name('printResult');

    Route::get('/{client}/printNewResult/{class}', [ExamController::class, 'printNewResult'])->name('printNewResult');

    Route::get('/{client}/reportCardSetting', [ExamController::class, 'reportCardSetting'])->name('reportCardSetting');
    Route::post('/{client}/submitReportCardSetting', [ExamController::class, 'submitReportCardSetting'])->name('submitReportCardSetting');
    Route::get('/{client}/viewMarks', [ExamController::class, 'viewMarks'])->name('viewMarks');
    Route::post('/{client}/updateMarks', [ExamController::class, 'updateMarks'])->name('updateMarks');
    Route::get('/{client}/viewResult', [ExamController::class, 'viewResult'])->name('viewResult');
    Route::get('/{client}/createExam', [ExamController::class, 'createExam'])->name('createExam');
    Route::get('/{client}/createNewExam', [ExamController::class, 'createNewExam'])->name('createNewExam');

    Route::post('/{client}/exams/store', [ExamController::class, 'storeExam'])->name('exams.store');

    Route::get('/{client}/exam/exam_list', [ExamController::class, 'examList'])->name('exam_list');
        Route::post('/{client}/exam/duplicate', [ExamController::class, 'duplicateExam']);


    // Route to get the details of a specific exam
    Route::get('/{client}/exam/{id}/details', [ExamController::class, 'getExamDetails'])->name('exam.details');
    Route::get('/{client}/upload_exam_marks', [ExamController::class, 'uploadExamMarks'])->name('upload_exam_marks');
    Route::post('/{client}/store_exam_marks', [ExamController::class, 'submitStudentMarks'])->name('store_exam_marks');

    Route::get('/{client}/generateAdmitCard', [ExamController::class, 'generateAdmitCard'])->name('generateAdmitCard');
    Route::get('/{client}/studentListWithCompleteInfo', [SchoolController::class, 'studentListWithCompleteInfo']);
    Route::get('/{client}/examDeskSlipForStudent', [ExamController::class, 'examDeskSlipOfStudents'])->name('examDeskSlipForStudent');
    Route::get('/{client}/exam/viewmarks', [ExamController::class, 'newExamMarksView'])->name('newExamMarksView');
    Route::get('/{client}/print-result/{roll_no}', [ExamController::class, 'printExamResult'])->name('print.result');
    Route::get('/{client}/class/{class}/print-result', [ExamController::class, 'printNewResult'])->name('print.new.result');
    Route::get('/{client}/add_exam_type', [ExamController::class, 'addExamType'])->name('add_exam_type');
    Route::post('/{client}/storeExamType', [ExamController::class, 'storeExamType'])->name('storeExamType');


    // Logout Route
    Route::post('/{client}/logout', [LoginController::class, 'logout'])->name('logout');


    // Reports
    Route::get('/{client}/exportTodayTutionOtherReport', [ReportController::class, 'downloadTodaySubmitTutionAndOtherFeesReportCSV'])->name('exportTodayTutionOtherReport');
    Route::get('/{client}/exportTodayTransportReport', [ReportController::class, 'downloadTodaySubmitTransportFeesReportCSV'])->name('exportTodayTransportReport');
    Route::get('/{client}/exportCurrentMonthTutionOtherReport', [ReportController::class, 'downloadCurrentMonthSubmitTutionAndOtherFeesReportCSV'])->name('exportCurrentMonthTutionOtherReport');
    Route::get('/{client}/exportCurrentMonthTransportReport', [ReportController::class, 'downloadCurrentMonthSubmitTransportFeesReportCSV'])->name('exportCurrentMonthTransportReport');
    Route::get('/{client}/feesReport', [ReportController::class, 'feesReport'])->name('feesReport');
    Route::get('/{client}/searchFeesReport', [ReportController::class, 'searchFeesReport'])->name('searchFeesReport');
    Route::get('/{client}/fees/export', [ReportController::class, 'searchFeesReportCSV'])->name('fees.export');
    Route::get('/{client}/searchDemoFeesReport', [ReportController::class, 'searchDemoFeesReport'])->name('searchDemoFeesReport');
    Route::get('/{client}/searchDemo2FeesReport', [ReportController::class, 'searchDemo2FeesReport'])->name('searchDemo2FeesReport');
    // Logout Route
     Route::post('/{client}/logout', [LoginController::class, 'logout'])->name('logout');
         Route::get('/{client}/studentCustomeListPage', [ReportController::class, 'studentCustomeListPage'])->name('studentCustomeListPage');
    Route::get('/{client}/studentCustomeList', [ReportController::class, 'studentCustomeList'])->name('studentCustomeList');
    Route::get('/{client}/exportCustomeStudents', [ReportController::class, 'exportCustomeStudents'])->name('student.exportCustomeStudents');


      Route::get('/{client}/siblingReport', [ReportController::class, 'siblingReport'])->name('siblingReport');
    Route::get('/{client}/siblingStudents', [ReportController::class, 'siblingStudents'])->name('siblingStudents');
    Route::post('/{client}/changeSiblingGroup', [ReportController::class, 'changeSiblingGroup']);

    Route::get('/{client}/report/users', [ReportController::class, 'showReport']); // View Report
    Route::get('/{client}/export/users', [ReportController::class, 'exportReport']); // Export Report
        Route::get('/{client}/export/todayCollection', [ReportController::class, 'exportTodayFeesCollectionReport']); // Export Report
    Route::get('/{client}/report/reportManager', [ReportController::class, 'reportManager'])->name('report.reportManager');; // Export Report
    Route::get('/{client}/export/monthlyCollection', [ReportController::class, 'exportMonthlyFeesCollectionReport']); // Export Report
    Route::get('/{client}/export/currentSessionCollection', [ReportController::class, 'exportcurrentSessionFeesCollectionReport']); // Export Report
   Route::get('/{client}/deletedStaff', [ReportController::class, 'deletedStaff'])->name('deletedStaff');
    Route::get('/{client}/export/exportStudentMarksReport', [ReportController::class, 'exportStudentMarksReport']); // Export Report

    Route::get('/{client}/export/newStudentReport', [ReportController::class, 'newStudentReport']); // Export Report

    Route::get('/{client}/export/oldStudentReport', [ReportController::class, 'oldStudentReport']); // Export Report

    Route::get('/{client}/export/allStudentReport', [ReportController::class, 'allStudentReport']); // Export Report

    Route::get('/{client}/export/siblingStudentReport', [ReportController::class, 'siblingStudentReport']); // Export Report

    Route::get('/{client}/export/todaySchoolReport', [ReportController::class, 'exportTodaySchoolReport']); // Export Report

    Route::get('/{client}/customizeFeesReport', [ReportController::class, 'customizeFeesReport'])->name('customizeFeesReport');
    Route::get('/{client}/customizeDemoFeesReport', [ReportController::class, 'customizeDemoFeesReport'])->name('customizeDemoFeesReport');
    Route::get('/{client}/studentTransportAttendanceReport', [ReportController::class, 'studentTransportAttendanceReport'])->name('studentTransportAttendanceReport');

    Route::get('/{client}/export/exporCustomeFeesReport', [ReportController::class, 'exporCustomeFeesReport']); // Export Report
    Route::get('/{client}/export/exporSubmitFeesReport', [ReportController::class, 'exporSubmitFeesReport']); // Export Report

          //School Management
     Route::get('/{client}/viewFeesSubmittionDetail', [FeesController::class, 'viewFeesSubmittionDetail'])->name('viewFeesSubmittionDetail');
     Route::get('/{client}/viewFeesSubmittionReport', [FeesController::class, 'viewFeesSubmittionReport'])->name('viewFeesSubmittionReport');
     Route::post('/{client}/showFeesSubmittionReport', [FeesController::class, 'showFeesSubmittionReport'])->name('showFeesSubmittionReport');
     Route::post('/{client}/deleteFeesReceipt', [FeesController::class, 'deleteFeesReceipt'])->name('deleteFeesReceipt');
     Route::get('/{client}/printReceipt/{id}/{roll_no}', [FeesController::class, 'printReceipt'])->name('printReceipt');
     Route::get('/{client}/reverseFees/{id}', [FeesController::class, 'reverseFees'])->name('reverseFees');
       Route::get('/{client}/submittedFeesRecp', [FeesController::class, 'submittedFeesRecp'])->name('submittedFeesRecp');
    Route::post('/{client}/editRecp/{recepId}', [FeesController::class, 'updateSubmitDate']);
    Route::get('/{client}/viewSubmittedFeesRecp', [FeesController::class, 'viewFeesSubmittionReport'])->name('viewSubmittedFeesRecp');



      // Time Table
    Route::post('/{client}/storeTimeTable', [TimeTableController::class, 'storeTimeTable'])->name('storeTimeTable');
    Route::get('{client}/getTimetableJson', [TimeTableController::class, 'getTimetableJson']);
    Route::get('{client}/studentTimeTable', [TimeTableController::class, 'studentTimeTable'])->name('studentTimeTable');;
    Route::get('{client}/studentTimeTableClassWise', [TimeTableController::class, 'studentTimeTableClassWise'])->name('studentTimeTableClassWise');
    Route::get('{client}/staffTimeTable', [TimeTableController::class, 'staffTimeTable'])->name('staffTimeTable');;
    Route::get('{client}/viewStaffTimeTable', [TimeTableController::class, 'staffTimeTableByStaffId'])->name('viewStaffTimeTable');
    Route::get('{client}/teacherAvailabilityTimetablePage', [TimeTableController::class, 'teacherAvailabilityTimetablePage'])->name('teacherAvailabilityTimetablePage');
    Route::get('{client}/teacherAvailabilityTimetable', [TimeTableController::class, 'teacherAvailabilityTimetable'])->name('teacherAvailabilityTimetable');
    Route::get('{client}/time_table_setting', [TimeTableController::class, 'timeTablePanel'])->name('time_table_setting');
    Route::get('{client}/class_subject_staff_list', [TimeTableController::class, 'getClassSubjectStaffList']);
    Route::post('{client}/copyTimetableRecords', [TimeTableController::class, 'copyTimetableRecords'])->name('copyTimetableRecords');
      Route::get('{client}/timetablePage', [TimeTableController::class, 'timeTablePage'])->name('timetablePage');
    Route::get('{client}/getBusyTeachers', [TimeTableController::class, 'getBusyTeachers'])->name('getBusyTeachers');
        Route::get('{client}/timeTablePeriodWise', [TimeTableController::class, 'timeTablePeriodWise'])->name('timeTablePeriodWise');
    Route::get('{client}/getTimeTablePeriodWise', [TimeTableController::class, 'getTimeTablePeriodWise'])->name('getTimeTablePeriodWise');
    Route::get('{client}/getTimeTableClassWise', [TimeTableController::class, 'getTimeTableClassWise'])->name('getTimeTableClassWise');
    Route::post('{client}/copyMondayToOtherWeekdays', [TimeTableController::class, 'copyMondayToOtherWeekdays'])->name('copyMondayToOtherWeekdays');

    //Inventory Management
    Route::get('/{client}/showInventoryCategory', [InventoryController::class, 'showInventoryCategory'])->name('showInventoryCategory');
    Route::post('/{client}/addInventoryCategory', [InventoryController::class, 'addInventoryCategory'])->name('addInventoryCategory');
    Route::get('/{client}/editInventoryCategory/{id}', [InventoryController::class, 'editInventoryCategory'])->name('editInventoryCategory');
    Route::get('/{client}/showInventoryItems', [InventoryController::class, 'showInventoryItems'])->name('showInventoryItems');
    // Route to handle form submissions for adding or updating an item
    Route::post('/{client}/addOrUpdateInventoryItem', [InventoryController::class, 'addOrUpdateInventoryItem'])
        ->name('inventory.addOrUpdateInventoryItem');

    // Route for retrieving the inventory list
    Route::get('/{client}/inventoryList', [InventoryController::class, 'listInventoryItems'])
        ->name('inventory.list');

    // Route to get item details for editing
    Route::get('/{client}/inventoryItem/{item}', [InventoryController::class, 'getItemDetails'])
        ->name('inventory.item');
    Route::get('/{client}/showInventoryTransactions', [InventoryController::class, 'showInventoryTransactions'])->name('showInventoryTransactions');
    Route::get('/{client}/get-items/{categoryId}', [InventoryController::class, 'getItemsByCategory'])->name('inventory.getItemsByCategory');
    Route::get('/{client}/get-vehicles', [InventoryController::class, 'getVehicles']);
    Route::post('/{client}/inventory/addOrUpdate', [InventoryController::class, 'addOrUpdate'])->name('inventory.addOrUpdate');
    Route::get('/{client}/inventory/transaction/{id}', [InventoryController::class, 'getTransactionDetails']);
    Route::get('/{client}/inventory/transactions', [InventoryController::class, 'getTransactionsTable']);
    Route::get('/{client}/inventory/showInventoryReport', [InventoryController::class, 'showInventoryReport'])->name('inventory.showInventoryReport');;
    Route::post('/{client}/inventory/search', [InventoryController::class, 'search'])->name('inventory.search');
    Route::post('/{client}/inventory/addInventoryForAReference', [InventoryController::class, 'addInventoryForAReference'])->name('inventory.addInventoryForReference');
    Route::post('/{client}/inventory/deleteInventory', [InventoryController::class, 'deleteInventory'])->name('inventory.deleteInventory');
    Route::get('/{client}/inventory/export', [InventoryController::class, 'exportInventory'])->name('inventory.export');
    Route::get('/{client}/inventory/addStaffSalaryExpence', [InventoryController::class, 'addStaffSalaryExpence'])->name('inventory.addStaffSalaryExpence');
    Route::post('/{client}/inventory/saveStaffSalaryExpence', [InventoryController::class, 'saveStaffSalaryExpence'])->name('inventory.saveStaffSalaryExpence');
    Route::post('/{client}/inventory/fetchSalaryExpences', [InventoryController::class, 'fetchSalaryExpences'])->name('inventory.fetchSalaryExpences');
    Route::get('/{client}/inventory/salaryExpencesExport', [InventoryController::class, 'exportSalaryInventory'])->name('inventory.salaryExpencesExport');

       //School Management
    Route::get('/{client}/classWiseCourseStatus', [SchoolManagementController::class, 'classWiseCourseStatus'])->name('classWiseCourseStatus');

    Route::get('/{client}/officialLetters', [SchoolManagementController::class, 'officialLetters'])->name('officialLetters');
    Route::post('/{client}/joining-letter-format', [SchoolManagementController::class, 'joingLetterFormat'])->name('letter.loajoingLetterFormatdLetter');

    Route::get('/{client}/dummySalarySeet', [SchoolManagementController::class, 'dummySalarySeet'])->name('dummySalarySeet');


        //Notification
    Route::get('/{client}/showStaffNotification', [NotificationController::class, 'showStaffNotification'])->name('showStaffNotification');
    Route::post('/{client}/storeAndSendNotificationForStaff', [NotificationController::class, 'storeAndSendNotificationForStaff'])->name('storeAndSendNotificationForStaff');

      //Permission
    Route::get('/{client}/createPermission', [PermissionController::class,'createPermission'])->name('createPermission');
    Route::post('/{client}/storepermissions', [PermissionController::class, 'storePermission'])->name('permissions.storePermission');
    Route::get('/{client}/fetchpermissions/{post}', [PermissionController::class, 'fetchPermissions'])->name('fetchpermissions');


    //Fees Controller
       Route::post('/{client}/submitprevsessionfees', [FeesController::class, 'submitPrevSessionFees'])->name('submit.prev.session.fees');


   //Promote Student
   Route::get('/{client}/exam/promoteStudent', [PromoteStudentController::class, 'promoteStudent'])->name('exam.promoteStudent');

       Route::post('/{client}/submitprevsessionfees', [FeesController::class, 'submitPrevSessionFees'])->name('submit.prev.session.fees');


     Route::get('/{client}/viewClassTeacherAssignments', [ClassAssignmentController::class, 'viewAssignments'])->name('assignments.viewAssignments');
    Route::get('/{client}/assignClassTeacher', [ClassAssignmentController::class, 'assignClassTeacher'])->name('assignments.assignClassTeacher');
    Route::post('/{client}/storeAssignClassTeacher', [ClassAssignmentController::class, 'storeAssignClassTeacher'])->name('assignments.storeAssignClassTeacher');
    Route::get('/{client}/class-assignments/delete', [ClassAssignmentController::class, 'deleteClassTeacher'])->name('assignments.deleteClassTeacher');
    Route::get('/{client}/showStudentAttendance', [StudentAttendanceController::class, 'showStudentAttendance'])->name('showStudentAttendance');
    Route::get('/{client}/filterStudentAttendance', [StudentAttendanceController::class, 'filterStudentAttendance'])->name('filterStudentAttendance');
    Route::get('/{client}/filterStudentAttendanceByRollNO', [StudentAttendanceController::class, 'filterStudentAttendanceByRollNO']);
    Route::get('/{client}/email', [EmailController::class, 'sendEmail']);
    Route::post('/{client}/MixSeatingArrangement', [ExamController::class, 'generateMixSeating'])->name('exam.mix_seating');
    Route::post('/{client}/icard/templates', [SchoolManagementController::class, 'storeICardBackground'])->name('icard.templates.store');
    Route::post('/{client}/icard/deletetemplates', [SchoolManagementController::class, 'deleteICardBackground'])->name('icard.templates.destroy');


});




    // For API routes:
   Route::get('/{client}/schools', [SchoolController::class, 'getSchoolList']);
   Route::get('/api/classList/{client}', [SchoolController::class, 'classList']);
   Route::get('/api/studentList/{client}', [SchoolController::class, 'studentList']);
   Route::post('/api/appSubmitAttendance/{client}', [SchoolController::class, 'appSubmitAttendance']);

   Route::post('/api/submitStudentAttendance/{client}', [SchoolController::class, 'submitStudentAttendance']);
   Route::post('/api/submitTransportStudentAttendance/{client}', [SchoolController::class, 'submitTransportStudentAttendance']);

   Route::post('/api/{client}/appLogin', [SchoolController::class, 'appLogin']);
   Route::post('/api/{client}/appStudentLogin', [SchoolController::class, 'appLoginWithAadhar']);
   Route::post('/api/uploadProfilePic/{client}', [SchoolController::class, 'uploadProfilePic']);
   Route::post('/api/updateStaffProfile/{client}', [SchoolController::class, 'updateStaffProfile']);
   Route::post('/api/changeStaffPassword/{client}', [SchoolController::class, 'changeStaffPassword']);
   Route::get('/api/classWiseFeesInfo/{client}', [SchoolController::class, 'classWiseFeesInfo']);
   Route::get('/api/staffAttendanceStatus/{client}', [SchoolController::class, 'staffAttendanceStatus']);
   Route::get('/api/student_info/{client}', [SchoolController::class, 'getStudentFullDetail']);
   Route::get('/api/getStudentFullInfo/{client}', [SchoolController::class, 'getStudentFullInfo']);


   Route::post('/api/storeApplyLeaveOfStaff/{client}', [SchoolController::class, 'storeApplyLeaveOfStaff']);
   Route::get('/api/staffLeaveListByStaffId/{client}', [SchoolController::class, 'staffLeaveListByStaffId']);
   Route::post('/api/updateStaffLeave/{client}', [SchoolController::class, 'updateStaffLeave']);
   Route::post('/api/deleteApplyLeaveOfStaff/{client}', [SchoolController::class, 'deleteApplyLeaveOfStaff']);
Route::get('/api/class_subject_staff_list/{client}', [SchoolController::class, 'getClassSubjectAllStaffList']);
   Route::post('/api/takeStaffAttendance/{client}', [SchoolController::class, 'takeStaffAttendance']);
   Route::get('/api/exam_list/{client}', [SchoolController::class, 'getExamList']);

       Route::get('/api/exam_list_by_class/{client}', [SchoolController::class, 'examListByClass']);


Route::get('/api/getExamSubjectList/{client}', [SchoolController::class, 'getExamSubjectList']);
Route::post('/api/storeExamMarks/{client}', [SchoolController::class, 'storeExamMarks']);
Route::get('/api/getSubjectExamMarks/{client}', [SchoolController::class, 'getSubjectExamMarks']);
Route::get('/api/studentListWithMarks/{client}', [SchoolController::class, 'studentListWithMarks']);
Route::post('/api/uploadStudetProfilePic/{client}', [SchoolController::class, 'uploadStudetProfilePic']);
//Staff
Route::get('/api/getSubjectListFromStaffID/{client}', [SchoolController::class, 'getSubjectListFromStaffID']);
Route::post('/api/uploadSubjectCourseStatus/{client}', [SchoolController::class, 'uploadSubjectCourseStatus']);

Route::get('/api/studentListForAttendance/{client}', [SchoolController::class, 'studentListForAttendance']);
Route::get('/api/studentListForTransportAttendance/{client}', [SchoolController::class, 'studentListForTransportAttendance']);

Route::get('/api/classWiseSubjectList/{client}', [SchoolController::class, 'classWiseSubjectList'])->name('classWiseSubjectList');

Route::get('/api/classWiseSubjectList/{client}', [SchoolController::class, 'classWiseSubjectList'])->name('classWiseSubjectList');

Route::get('/api/appDashboardReport/{client}', [DashboardController::class, 'dashboardreport'])->name('appDashboardReport');

Route::get('/api/getExamShedule/{client}', [SchoolController::class, 'getExamShedule']);
Route::get('/api/getDetailExamShedule/{client}', [SchoolController::class, 'getDetailExamShedule']);

Route::post('/api/addCourse/{client}', [SubjectCourseController::class, 'addCourse'])->name('addCourse');
Route::get('/api/getCourses/{client}', [SubjectCourseController::class, 'getCourses'])->name('getCourses');
Route::get('/api/getSubjectList/{client}', [SubjectCourseController::class, 'getSubjectList'])->name('getSubjectList');
Route::post('/api/updateCourse/{client}', [SubjectCourseController::class, 'updateCourse'])->name('updateCourse');
Route::get('/api/getLocation/{client}', [SchoolController::class, 'getLocation'])->name('getLocation');

// Homework routes
Route::post('/api/homework/{client}', [SchoolController::class, 'storeHomework']);
Route::get('/api/homework/{client}', [SchoolController::class, 'getHomework']);

Route::get('/api/getClassAndSubjectList/{client}', [SchoolController::class, 'getClassAndSubjectList']);

Route::get('/api/getHomeworkByRollNo/{client}', [SchoolController::class, 'getHomeworkByRollNo']);
Route::get('/api/getStudentFeesDetailByRollNo/{client}', [SchoolController::class, 'getStudentFeesDetailByRollNo']);


Route::get('/api/checkAttendance/{client}', [SchoolController::class, 'checkAttendance']);
Route::get('/api/studentTimeTable/{client}', [SchoolController::class, 'studentTimeTable']);

Route::get('/api/studentExamList/{client}', [SchoolController::class, 'studentExamList']);

Route::get('/api/getEmployeeTrackLocations/{client}', [SchoolController::class, 'getEmployeeTrackLocations'])->name('getEmployeeTrackLocations');


Route::post('/api/inquiry/{client}', [WebsiteEnquiryController::class, 'storeWevInquiry']);

Route::get('/api/get-marks/{client}', [SchoolController::class, 'getMarks']);

Route::post('/api/promoteStudents/{client}', [PromoteStudentController::class, 'promoteStudents']);
Route::post('/api/storeStudent/{client}', [SchoolController::class, 'storeStudent']);

Route::get('/api/getConstantValues/{client}', [SchoolController::class, 'getConstantValues']);

Route::post('/api/updateStudentRecordApp/{client}', [SchoolController::class, 'updateStudentRecordApp']);

Route::get('/api/todayTracking/{client}', [SchoolController::class, 'todayTracking']);

Route::get('/api/deleteAllTracking/{client}', [SchoolController::class, 'deleteAllTracking']);
Route::get('/{client}/studentListWithCompleteInfoForAdmitCard', [SchoolController::class, 'studentListWithCompleteInfoForAdmitCard']);
Route::post('/api/storeDailyVehicleMeterUpdate/{client}', [TransportController::class, 'storeDailyVehicleMeterUpdate']);
Route::get('/api/deleteAllTracking/{client}', [SchoolController::class, 'deleteAllTracking']);
Route::get('/api/getVehicle/{client}', [TransportController::class, 'getVehicle']);
Route::post('/api/storeDailyVehicleFuelEntry/{client}', [TransportController::class, 'storeDailyVehicleFuelEntry']);
Route::post('/api/updateReminder/{client}', [SchoolController::class, 'updateReminder']);
Route::post('/api/storeCourse/{client}', [CourseUploadController::class, 'storeCourse']);
Route::get('/api/checkCourse/{client}', [CourseUploadController::class, 'checkCourse']);
Route::get('/api/getSyllabusList/{client}', [CourseUploadController::class, 'getSyllabusList']);
Route::post('/api/storeExamSyllabus/{client}', [CourseUploadController::class, 'storeExamSyllabus']);
Route::get('/api/getExamSyllabusList/{client}', [CourseUploadController::class, 'getExamSyllabusList']);
Route::post('/api/storeDiscountRequest/{client}', [DiscountRequestController::class, 'storeOrUpdate']);
Route::get('/api/getDiscountRequests/{client}', [DiscountRequestController::class, 'getDiscountRequests']);
Route::post('/api/updateDiscountStatus/{client}', [DiscountRequestController::class, 'updateDiscountStatus']);
Route::post('/api/updateChapterStatus/{client}', [CourseUploadController::class, 'updateChapterStatus']);
Route::post('/api/saveBulkStudentCopyStatus/{client}', [CourseUploadController::class, 'saveBulkStudentCopyStatus']);
Route::get('/api/getStudentsForCopyCheck/{client}', [CourseUploadController::class, 'getStudentsForCopyCheck']);


Route::post('/api/registerStaffFace/{client}', [FaceApiController::class, 'registerStaffFace']);
Route::get('/api/getAllStaffFace/{client}', [FaceApiController::class, 'getAllStaffFace']);


Route::get('/api/getStaffList/{client}', [SchoolStaffController::class, 'getStaffList']);
Route::get('/api/getStudentFeeLedger/{client}', [ReportController::class, 'getStudentFeeLedger']);
Route::get('/api/studentFilterFeesInformation/{client}', [ReportController::class, 'searchDemoFeesReport'])->name('studentFilterFeesInformation');

Route::get('/api/getSchoolInfo/{client}', [SchoolController::class, 'getSchoolInfo']);
Route::post('/api/storeHomework/{client}', [HomeworkController::class, 'storeHomework']);

Route::get('/api/filterStudentAttendance/{client}', [StudentAttendanceController::class, 'filterStudentAttendance']);
Route::get('/api/filterStudentAttendanceByRollNO/{client}', [StudentAttendanceController::class, 'filterStudentAttendanceByRollNO']);
Route::get('/api/fetchAPPPermissionMenu/{client}/{staff_id}', [PermissionController::class, 'fetchAPPPermissionMenu'])->name('fetchAPPPermissionMenu');
Route::post('/api/storeStaffPermissions/{client}', [PermissionController::class, 'storeStaffPermissions'])->name('storeStaffPermissions');
Route::post('/api/storeSchoolTiming/{client}', [StaffSchoolTimingSettingController::class, 'storeSchoolTiming'])->name('storeSchoolTiming');
Route::get('/api/fetchSchoolTiming/{client}', [StaffSchoolTimingSettingController::class, 'fetchSchoolTiming'])->name('fetchSchoolTiming');
Route::get('/api/deleteSchoolTiming/{client}/{id}', [StaffSchoolTimingSettingController::class, 'deleteSchoolTiming']);
Route::post('/api/storeHoliday/{client}', [SchoolAcademicCalendarSettingController::class, 'storeHoliday'])->name('storeHoliday');
Route::get('/api/fetchHolidays/{client}', [SchoolAcademicCalendarSettingController::class, 'fetchHolidays']);
Route::get('/api/deleteHoliday/{client}/{id}', [SchoolAcademicCalendarSettingController::class, 'deleteHoliday']);
Route::get('/api/getAttendanceSummary/{client}', [StaffAttendanceController::class, 'getAttendanceSummary']);
Route::post('/api/updateAttendanceStatus/{client}', [StaffAttendanceController::class, 'updateAttendanceStatus']);
Route::get('/api/generateBulkSalaryReport/{client}', [StaffAttendanceController::class, 'generateBulkSalaryReport']);

Route::get('/api/getAllStopage/{client}', [TransportController::class, 'getAllStopage']);



Route::get('/api/getSubjects/{client}', [SchoolController::class, 'getSubjects']);
Route::post('/api/storeMasterCategory/{client}', [InventoryExpencesManagementController::class, 'storeMasterCategory']);
Route::get('/api/getMasterCategories/{client}', [InventoryExpencesManagementController::class, 'getMasterCategories']);
Route::post('/api/storeDailyExpense/{client}', [InventoryExpencesManagementController::class, 'storeDailyExpense']);
Route::get('/api/getDailyTransactions/{client}', [InventoryExpencesManagementController::class, 'getDailyTransactions']);
Route::get('/api/getClassesByCourse/{client}', [StudentController::class, 'getClassesByCourse']);
Route::get('/api/getSubjectsByClass/{client}', [StudentController::class, 'getSubjectsByClass']);
Route::get('/api/getMinorSubjects/{client}', [StudentController::class, 'getMinorSubjects']);


/*********************************Cron JOB**********************************/
Route::get('/cron/process-attendance/{key}', function ($key) {
    if ($key !== 'aapka_secret_code_123') {
        return response('Unauthorized', 401);
    }
    (new StaffAttendanceController)->storeDailyAttendanceByCron();
});

Route::get('/cron/process-attendance-by-school-and-date/{key}', function ($key) {
    if ($key !== 'aapka_secret_code_123') {
        return response('Unauthorized', 401);
    }
    (new StaffAttendanceController)->storeDailyAttendanceByCron(null,'2025-04-01','2026-03-06');
});
