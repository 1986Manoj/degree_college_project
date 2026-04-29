@extends('layouts.dashboardapp')


@section('content')
    <div class="row">

        <div class="col-md-12">


            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">View Marks</h4>
                </div>
            </div>

            <!-- Form Fields -->
            <div class="row">
                <!-- Section Dropdown -->
                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Session</label>
                        <select id="session" name="section" class="form-control">
                            <option value="">-Select-</option>
                            <option value="2024-2025">2024-2025</option>
                            <option value="2025-2026">2025-2026</option>
                        </select>
                    </div>
                </div>
                <!-- Classes Dropdown -->
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Classes</label>
                        <select id="class-select" name="class" class="form-control">
                            <option value="">Select Class</option>
                            @foreach ($schoolclasses as $class)
                                <option value='{{ $class->class_slug }}'>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Section Dropdown -->
                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Section</label>
                        <select id="section-select" name="section" class="form-control">
                            <option value="">-Select-</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                    </div>
                </div>

                <!-- Exam Dropdown -->
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Exam</label>
                        <select id="exam-select" name="exam" class="form-control">
                            <option value="">Select Exam</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label></label>
                        <span class="btn btn-primary btn-block print-btn">
                            <strong>Print Result</strong>
                        </span>
                    </div>
                </div>
                
                    <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label></label>
                        <span class="btn btn-primary btn-block" id="ExportStudentMarksReport">
                            <strong>Export Result</strong>
                        </span>
                    </div>
                </div>
                
            </div>
            <div id="marks-container" style="width:auto;overflow: scroll;"></div>



            <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
            <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

            <!-- JavaScript for dynamic form handling -->
            <script>
                $(document).ready(function() {
                    var client = "{{ $client }}"; // Ensure this is defined in Laravel

                    $('#class-select, #session').on('change', function() {
                        var selectedClass = $('#class-select').val();
                        var session = $('#session').val();
                        $('#loader').show();
                        if (selectedClass) {
                            $('#exam-select').html('<option>Loading...</option>');
                            $.ajax({
                                url: '/api/exam_list/' + client,
                                method: 'GET',
                                data: {
                                    class: selectedClass,
                                    session: session
                                },
                                success: function(response) {
                                    $('#exam-select').html(
                                        '<option value="">Select Exam</option><option value="ALL">All</option>'
                                    );
                                  
                                    if (response && response.exams && response.exams.length > 0) {
                                        response.exams.forEach(function(exam) {
                                            $('#exam-select').append(
                                                `<option value="${exam.exam_slug}">${exam.exam_name}</option>`
                                            );
                                        });
                                    } else {
                                        $('#exam-select').html(
                                            '<option value="">No exams available</option>');
                                    }
                                    $('#loader').hide();
                                },
                                error: function(xhr) {
                                    console.error('Error fetching exams:', xhr);
                                    $('#exam-select').html(
                                        '<option value="">Error loading exams</option>');
                                    $('#loader').hide();
                                }
                            });
                        } else {
                            $('#exam-select').html('<option value="">Select Exam</option>');
                            $('#loader').hide();
                        }
                    });

                    $('#exam-select').on('change', function() {
                        var selectedClass = $('#class-select').val();
                        var selectedSection = $('#section-select').val();
                        var selectedSession = $('#session').val();
                        var selectedExam = $('#exam-select').val();
                        $('#loader').show();
                        if (selectedClass && selectedSection && selectedSession) {
                            $.ajax({
                                url: '/api/get-marks/' + client,
                                method: 'GET',
                                data: {
                                    class: selectedClass,
                                    section: selectedSection,
                                    session: selectedSession,
                                    exam: selectedExam
                                },
                                success: function(response) {
                                    $('#loader').hide();
                                    console.log("API Response:", response); // Debugging

                                    if (response.marks && Object.keys(response.marks).length > 0) {
                                        var subjects = Object.values(response.subjects || {});
                                        var exams = Object.values(response.exams || {});
                                        var examsNames = Object.values(response.exams_names || {});
                                        var tableHtml =
                                            '<table id="marks-table" class="table table-bordered display">';

                                        // Build Table Header
                                        tableHtml +=
                                            '<thead><tr><th rowspan="2">Roll No</th><th rowspan="2">Student Name</th><th rowspan="2">Print</th>';
                                        examsNames.forEach(function(exam) {
                                            tableHtml +=
                                                `<th colspan="${subjects.length + 1}">${exam}</th>`; // +1 for Total
                                        });
                                        tableHtml += '</tr><tr>';

                                        exams.forEach(function(exam) {
                                            subjects.forEach(function(subject) {
                                                let maxMarks = response.max_marks &&
                                                    response.max_marks[exam] &&
                                                    response.max_marks[exam][
                                                        subject
                                                    ] !== undefined ?
                                                    (response.max_marks[exam][subject][
                                                            'practical_max_marks'
                                                        ] +
                                                        response.max_marks[exam][
                                                            subject
                                                        ]['theory_max_marks']
                                                    ) : '-';
                                                tableHtml +=
                                                    `<th>${subject} (${maxMarks})</th>`; // Show "English (20)"
                                            });
                                            tableHtml += '<th>Total</th>'; // Total column
                                        });

                                        tableHtml += '</tr></thead><tbody>';

                                        // Populate Student Marks
                                        for (const roll_no in response.marks) {
                                            let studentName = response.students[roll_no] ||
                                                'Unknown'; // Fetch full name
                                            tableHtml +=
                                                `<tr><td>${roll_no}</td><td>${studentName}</td> <td><button class="btn btn-primary disabled" data-roll="${roll_no}">Print</button></td>`; // Add Name Column

                                            exams.forEach(function(exam) {
                                                let totalMarks = 0;

                                                subjects.forEach(function(subject) {
                                                    let markEntry = response.marks?.[
                                                        roll_no
                                                    ]?.[exam]?.find(m => m
                                                        .subject_name === subject);

                                                    let grade = markEntry ? markEntry
                                                        .grade ?? null : null;


                                                    let theoryMarks = markEntry ?
                                                        parseInt(markEntry
                                                            .theory_obtain_marks) || 0 :
                                                        0;
                                                    let practicalMarks = markEntry &&
                                                        markEntry
                                                        .practical_max_marks > 0 ?
                                                        parseInt(markEntry
                                                            .practical_obtain_marks) ||
                                                        0 :
                                                        0;

                                                    let totalSubjectMarks =
                                                        theoryMarks + practicalMarks;
                                                    totalMarks += totalSubjectMarks;
                                                    let subjectDisplay = '';
                                                    if (!grade) {
                                                        subjectDisplay = markEntry ?
                                                            `${theoryMarks}` + (
                                                                markEntry
                                                                .practical_max_marks >
                                                                0 ?
                                                                ` | ${practicalMarks}` :
                                                                ''
                                                            ) :
                                                            '0';
                                                    } else {
                                                        subjectDisplay = grade;
                                                    }

                                                    tableHtml +=
                                                        `<td>${subjectDisplay}</td>`;
                                                });

                                                tableHtml +=
                                                    `<td><b>${totalMarks}</b></td>`; // Total column
                                            });
                                            tableHtml += '</tr>';
                                        }

                                        tableHtml += '</tbody></table>';
                                        $('#marks-container').html(tableHtml);

                                        // Initialize DataTable
                                        $('#marks-table').DataTable({
                                            "paging": true,
                                            "ordering": true,
                                            "info": true
                                        });
                                        $('#loader').hide();
                                    } else {
                                        console.warn("No marks data found in response.");
                                        $('#marks-container').html('<p>No marks found.</p>');
                                        $('#loader').hide();
                                    }
                                     $('#loader').hide();
                                },
                                error: function(xhr, status, error) {
                                    console.error("Error fetching marks:", xhr.responseText);
                                    $('#marks-container').html('<p>Error fetching marks.</p>');
                                    $('#loader').hide();
                                }
                            });
                        }
                    });


                    $(document).on('click', '.print-btn', function() {
                        var rollNo = $(this).data('roll');
                        var client = "{{ $client }}"; // Ensure client is defined correctly
                        var selectedClass = $('#class-select').val();
                        var selectedSection = $('#section-select').val();
                        var selectedSession = $('#session').val();
                        var selectedExam = $('#exam-select').val();

                        if (!selectedClass || !selectedSection || !selectedSession) {
                            alert("Please select Class, Section, and Session first.");
                            return;
                        }
                        // alert(rollNo);
                        // Redirect to print page
                        window.location.href =
                            `/${client}/print-result/${rollNo}?class=${selectedClass}&section=${selectedSection}&session=${selectedSession}&exam=${selectedExam}`;
                    });



                    $(document).on("click", "#StudentMarksReport", function() {
                        var clientId = "{{ $client }}"; // Replace with dynamic client ID

                        // Get class and section values (assuming you have inputs or dropdowns for them)
                        var classId         = $("#class-select").val(); // Replace with your actual element ID or class
                        var sectionId       = $("#section-select").val(); // Replace with your actual element ID or class
                        var exam            =  $("#exam-select").val(); // Replace with your actual element ID or class
                        var session         =  $("#session").val(); // Replace with your actual element ID or class

                        $.ajax({
                            url: `/${clientId}/export/exportStudentMarksReport`,
                            type: "GET",
                            data: {
                                class: classId,
                                section: sectionId,
                                exam: exam,
                                session: session
                            },
                            xhrFields: {
                                responseType: "blob"
                            },
                            success: function(data, status, xhr) {
                                var filename = "exam_marks.xlsx";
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
                    
                    
                    
                    $(document).on("click", "#ExportStudentMarksReport", function() {
                        var clientId = "{{ $client }}"; // Replace with dynamic client ID
                        $("#loader").show();
                        // Get class and section values (assuming you have inputs or dropdowns for them)
                        var classId         = $("#class-select").val(); // Replace with your actual element ID or class
                        var sectionId       = $("#section-select").val(); // Replace with your actual element ID or class
                        var exam            =  $("#exam-select").val(); // Replace with your actual element ID or class
                        var session         =  $("#session").val(); // Replace with your actual element ID or class

                        $.ajax({
                            url: `/${clientId}/export/exportStudentMarksReport`,
                            type: "GET",
                            data: {
                                class: classId,
                                section: sectionId,
                                exam: exam,
                                session: session
                            },
                            xhrFields: {
                                responseType: "blob"
                            },
                            success: function(data, status, xhr) {
                                var filename = "exam_marks.xlsx";
                                var blob = new Blob([data], {
                                    type: xhr.getResponseHeader("Content-Type")
                                });

                                var link = document.createElement("a");
                                link.href = window.URL.createObjectURL(blob);
                                link.download = filename;
                                link.click();
                                toastr.success("Report generate successfully.", 'Success');
                                $("#loader").hide();
                            },
                            error: function() {
                                //alert("Download failed! Please try again.");
                                toastr.error("Download failed! Please try again.", 'Error');
                                $("#loader").hide();
                            }
                        });
                    });


                });
            </script>
        @endsection
