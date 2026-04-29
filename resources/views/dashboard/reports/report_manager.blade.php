@extends('layouts.dashboardapp')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Report Manager</h4>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-3">
                    <span class="btn btn-primary btn-block" id="todayCollectionReport">
                        <strong>Today Fees Collection Report</strong>
                        <br><small>Summary of today's collected fees</small>
                    </span>
                </div>
                <div class="col-md-3">
                    <span class="btn btn-primary btn-block" id="monthlyCollectionReport">
                        <strong>Current Month Fees Collection Report</strong>
                        <br><small>Fees collected during the current month</small>
                    </span>
                </div>
                <div class="col-md-3">
                    <span class="btn btn-primary btn-block" id="currentSessionCollectionReport">
                        <strong>Current Session Fees Collection Report</strong>
                        <br><small>Total fees collected in this session</small>
                    </span>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('feesReport', ['client' => $client]) }}" class="btn btn-primary btn-block">
                        <strong>Customize Fees Report</strong>
                        <br><small>Create customized student fee summaries</small>
                    </a>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-3">
                       <span class="btn btn-primary btn-block" id="newStudentReport">
                        <strong>New Student Report</strong>
                        <br><small>Details of newly admitted students</small>
                    </span>
                </div>
                <div class="col-md-3">
                       <span class="btn btn-primary btn-block" id="oldStudentReport">
                        <strong>OLD Student Report</strong>
                        <br><small>Details of old admitted students</small>
                    </span>
                </div>
                 <div class="col-md-3">
                       <span class="btn btn-primary btn-block" id="allStudentReport">
                        <strong>All Student Report</strong>
                        <br><small>Details of all  students</small>
                    </span>
                </div>
               <div class="col-md-3">
                       <span class="btn btn-primary btn-block" id="siblingStudentReport">
                        <strong>Sibling Student Report</strong>
                        <br><small>Details of all sibling  students</small>
                    </span>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-3">
                    <a href="{{ route('studentTransportAttendanceReport', ['client' => $client]) }}" class="btn btn-primary btn-block">
                        <strong>Student Transport Attendance Report</strong>
                        <br><small>Attendance records of transport active students</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn btn-primary btn-block  disabled">
                        <strong>Active Student Report</strong>
                        <br><small>Currently enrolled students</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn btn-primary btn-block  disabled">
                        <strong>Transport Student Report</strong>
                        <br><small>Students availing transport services</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn btn-primary btn-block  disabled">
                        <strong>Deleted Student Report</strong>
                        <br><small>Students removed from the system</small>
                    </a>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-3">
                    <a href="#" class="btn btn-primary btn-block  disabled">
                        <strong>Staff Report</strong>
                        <br><small>Details of all staff members</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn btn-primary btn-block  disabled">
                        <strong>Staff Attendance Report</strong>
                        <br><small>Attendance records of staff</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn btn-primary btn-block  disabled">
                        <strong>Staff Leave Report</strong>
                        <br><small>Leave details of staff members</small>
                    </a>
                </div>
               <div class="col-md-3">
                    <a href="{{ route('deletedStaff', ['client' => $client]) }}" class="btn btn-primary btn-block">
                        <strong>Deleted Staff Report</strong>
                        <br><small>Coming Soon</small>
                    </a>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-3">
                    <a href="#" class="btn btn-primary btn-block disabled">
                        <strong>Today Expenses</strong>
                        <br><small>Summary of today's expenses</small>
                        <br><small>Coming Soon</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn btn-primary btn-block disabled">
                        <strong>Current Month Expenses</strong>
                        <br><small>Expenses incurred during the current month</small>
                        <br><small>Coming Soon</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn btn-primary btn-block disabled">
                        <strong>Current Session Expenses</strong>
                        <br><small>Total expenses for the current session</small>
                        <br><small>Coming Soon</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn btn-primary btn-block disabled">
                        <strong>Salary Advance Report</strong>
                        <br><small>Details of salary advances given</small>
                        <br><small>Coming Soon</small>
                    </a>
                </div>
            </div>
        </div>
    </div>



    <script>
        $(document).ready(function() {

            $(document).on("click", "#todayCollectionReport", function() {

                var clientId = "{{ $client }}"; // Replace with dynamic client ID

                $.ajax({
                    url: `/${clientId}/export/todayCollection`,
                    type: "GET",
                    xhrFields: {
                        responseType: "blob"
                    },
                    success: function(data, status, xhr) {
                        var filename = "today_collection.xlsx"; // Default filename
                        var blob = new Blob([data], {
                            type: xhr.getResponseHeader("Content-Type")
                        });

                        var link = document.createElement("a");
                        link.href = window.URL.createObjectURL(blob);
                        link.download = filename;
                        link.click();
                    },
                    error: function() {
                        alert("Download failed! Please try again.");
                    }
                });
            });
            
               $(document).on("click", "#newStudentReport", function() {

                var clientId = "{{ $client }}"; // Replace with dynamic client ID

                $.ajax({
                    url: `/${clientId}/export/newStudentReport`,
                    type: "GET",
                    xhrFields: {
                        responseType: "blob"
                    },
                    success: function(data, status, xhr) {
                        var filename = "new_student_report.xlsx"; // Default filename
                        var blob = new Blob([data], {
                            type: xhr.getResponseHeader("Content-Type")
                        });

                        var link = document.createElement("a");
                        link.href = window.URL.createObjectURL(blob);
                        link.download = filename;
                        link.click();
                    },
                    error: function() {
                        alert("Download failed! Please try again.");
                    }
                });
            });
            
            
                    $(document).on("click", "#oldStudentReport", function() {

                var clientId = "{{ $client }}"; // Replace with dynamic client ID

                $.ajax({
                    url: `/${clientId}/export/oldStudentReport`,
                    type: "GET",
                    xhrFields: {
                        responseType: "blob"
                    },
                    success: function(data, status, xhr) {
                        var filename = "old_student_report.xlsx"; // Default filename
                        var blob = new Blob([data], {
                            type: xhr.getResponseHeader("Content-Type")
                        });

                        var link = document.createElement("a");
                        link.href = window.URL.createObjectURL(blob);
                        link.download = filename;
                        link.click();
                    },
                    error: function() {
                        alert("Download failed! Please try again.");
                    }
                });
            });
            
            $(document).on("click", "#allStudentReport", function() {

                var clientId = "{{ $client }}"; // Replace with dynamic client ID

                $.ajax({
                    url: `/${clientId}/export/allStudentReport`,
                    type: "GET",
                    xhrFields: {
                        responseType: "blob"
                    },
                    success: function(data, status, xhr) {
                        var filename = "all_student_report.xlsx"; // Default filename
                        var blob = new Blob([data], {
                            type: xhr.getResponseHeader("Content-Type")
                        });

                        var link = document.createElement("a");
                        link.href = window.URL.createObjectURL(blob);
                        link.download = filename;
                        link.click();
                    },
                    error: function() {
                        alert("Download failed! Please try again.");
                    }
                });
            });
            
                  $(document).on("click", "#siblingStudentReport", function() {

                var clientId = "{{ $client }}"; // Replace with dynamic client ID

                $.ajax({
                    url: `/${clientId}/export/siblingStudentReport`,
                    type: "GET",
                    xhrFields: {
                        responseType: "blob"
                    },
                    success: function(data, status, xhr) {
                        var filename = "sibling_student_report.xlsx"; // Default filename
                        var blob = new Blob([data], {
                            type: xhr.getResponseHeader("Content-Type")
                        });

                        var link = document.createElement("a");
                        link.href = window.URL.createObjectURL(blob);
                        link.download = filename;
                        link.click();
                    },
                    error: function() {
                        alert("Download failed! Please try again.");
                    }
                });
            });
            

            $(document).on("click", "#monthlyCollectionReport", function() {
                var clientId = "{{ $client }}"; // Replace with dynamic client ID

                // Get the current month and year
                var currentDate = new Date();
                var month = currentDate.toLocaleString('default', {
                    month: 'long'
                }); // Full month name (e.g., "April")
                var year = currentDate.getFullYear();

                // Construct the file name
                var filename = `fees_collection_${month}_${year}.xlsx`;

                $.ajax({
                    url: `/${clientId}/export/monthlyCollection`,
                    type: "GET",
                    xhrFields: {
                        responseType: "blob"
                    },
                    success: function(data, status, xhr) {
                        var blob = new Blob([data], {
                            type: xhr.getResponseHeader("Content-Type")
                        });

                        var link = document.createElement("a");
                        link.href = window.URL.createObjectURL(blob);
                        link.download = filename; // Set dynamic filename
                        link.click();
                    },
                    error: function() {
                        alert("Download failed! Please try again.");
                    }
                });
            });

            $(document).on("click", "#currentSessionCollectionReport", function() {
                var clientId = "{{ $client }}"; // Replace with dynamic client ID

                // Get the current month and year
                var currentDate = new Date();
                var month = currentDate.toLocaleString('default', {
                    month: 'long'
                }); // Full month name (e.g., "April")
                var year = currentDate.getFullYear();

                // Construct the file name
                var filename = `fees_collection_current_session.xlsx`;

                $.ajax({
                    url: `/${clientId}/export/currentSessionCollection`,
                    type: "GET",
                    xhrFields: {
                        responseType: "blob"
                    },
                    success: function(data, status, xhr) {
                        var blob = new Blob([data], {
                            type: xhr.getResponseHeader("Content-Type")
                        });

                        var link = document.createElement("a");
                        link.href = window.URL.createObjectURL(blob);
                        link.download = filename; // Set dynamic filename
                        link.click();
                    },
                    error: function() {
                        alert("Download failed! Please try again.");
                    }
                });
            });



        });
    </script>
@endsection
