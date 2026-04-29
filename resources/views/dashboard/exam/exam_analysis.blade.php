@extends('layouts.dashboardapp')

@section('content')
    <div class="row">
        <!-- Form Section -->
        <div class="col-xl-12 col-lg-4 col-md-4 col-sm-12 mb-30">
            <div class="pd-20 card-box height-100-p">
                <div class="row">
                    <div class="col-md-12">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Upload Marks</h4>
                            </div>
                        </div>

                        <form id="marks-form" method="POST">
                            @csrf

                            <!-- Form Fields -->
                            <div class="row">
                                <!-- Classes Dropdown -->
                                <div class="col-md-2 col-sm-12">
                                    <div class="form-group">
                                        <label>Classes</label>
                                        <select id="class-select" name="class" class="form-control">
                                            <option value="">Select Class</option>
                                            @foreach ($schoolclasses as $class)
                                                <option value="{{ $class->class_slug }}">{{ $class->class_name }}</option>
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
                                <div class="col-md-2 col-sm-12">
                                    <div class="form-group">
                                        <label>Exam</label>
                                        <select id="exam-select" name="exam" class="form-control">
                                            <option value="">Select Exam</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Subject Dropdown -->
                                <div class="col-md-2 col-sm-12">
                                    <div class="form-group">
                                        <label>Subject</label>
                                        <select id="subject-select" name="subject" class="form-control">
                                            <option value="">Select Subject</option>
                                            <option value="All">All</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Status Dropdown -->
                                <div class="col-md-2 col-sm-12">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select id="status-select" name="status" class="form-control">
                                            <option value="All">All Statuses</option>
                                            <option value="Excellent">Excellent</option>
                                            <option value="Good">Good</option>
                                            <option value="Average">Average</option>
                                            <option value="Weak">Weak</option>
                                            <option value="Poor">Poor</option>
                                            <option value="No Data">No Data</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-1 col-sm-12">
                                    <div class="form-group">
                                        <button type="button" id="reset-button" class="btn btn-primary mt-4">Reset</button>
                                    </div>
                                </div>
                            </div>


                            <!-- Students Section -->
                            <div id="students-container" class="row">
                                <div class="table-responsive col-xl-8">
                                    <div id="recordCount" class="mb-2 font-weight-bold"></div>
                                    <table id="studentTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>

                                                <th>Roll No</th>
                                                <th>Name</th>
                                                <th>Total</th>
                                                <th>Percentage</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-xl-4 mb-30">
                                    <div class="card-box height-100-p widget-style1">
                                        <div class="d-flex flex-wrap align-items-center">

                                            <div id="examanalysis"></div> <!-- Paid Chart -->

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="row mt-3">
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <button type="button" id="submit-button" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .sub-table {
            background-color: #e6f9e6;
            /* Light green background */
        }

        .sub-table th {
            background-color: #b3e6b3;
            /* Darker green for the header */
            color: #2d572c;
            /* Dark green text */
        }

        .sub-table td {
            color: #2d572c;
            /* Dark green text for table data */
        }
    </style>
    <!-- JavaScript for dynamic form handling -->
    <script>
        $(document).ready(function() {
            var client = "{{ $client }}"; // Client from Blade template
            var session = "2024-2025"; // Assuming the session is hardcoded
            var subjectList = null;
            var selectedSubjectObject = null;
            var chart = null; // Define the chart variable globally

            var dataTable = $('#studentTable').DataTable({
                destroy: true,
                searching: true,
                paging: true,
                info: true,
                pageLength: 100,
                ordering: true,
                order: [
                    [3, 'desc']
                ]
            });

            $('#class-select').on('change', function() {
                var selectedClass = $(this).val();
                resetStudentRows();

                if (selectedClass) {
                    $('#exam-select').html('<option>Loading...</option>');

                    $.ajax({
                        url: '/api/exam_list/' + client,
                        method: 'GET',
                        data: {
                            class: selectedClass
                        },
                        success: function(response) {
                            $('#exam-select').html('<option value="">Select Exam</option>');
                            if (response?.exams?.length > 0) {
                                response.exams.forEach(function(exam) {
                                    $('#exam-select').append(
                                        `<option value="${exam.exam_slug}">${exam.exam_name}</option>`
                                    );
                                });
                            } else {
                                $('#exam-select').html(
                                    '<option value="">No exams available</option>');
                            }
                        },
                        error: function(xhr) {
                            console.error('Error fetching exams:', xhr);
                            $('#exam-select').html(
                                '<option value="">Error loading exams</option>');
                        }
                    });
                } else {
                    $('#exam-select').html('<option value="">Select Exam</option>');
                }
            });

            $('#exam-select').on('change', function() {
                var selectedExam = $(this).val();

                if (selectedExam) {
                    $('#subject-select').html('<option>Loading...</option>');

                    $.ajax({
                        url: '/api/getTheoryExamSubjectList/' + client,
                        method: 'GET',
                        data: {
                            exam_slug: selectedExam
                        },
                        success: function(response) {
                            $('#subject-select').html(
                                '<option value="">Select Subject</option><option value="All">All</option>'
                            );
                            subjectList = response?.exam_subjects;

                            if (subjectList?.length > 0) {
                                subjectList.forEach(function(subject) {
                                    $('#subject-select').append(
                                        `<option value="${subject.subject_id}">${convertString(subject.subject_id)}</option>`
                                    );
                                });
                            } else {
                                $('#subject-select').html(
                                    '<option value="">No subjects available</option>');
                            }
                        },
                        error: function(xhr) {
                            console.error('Error fetching subjects:', xhr);
                            $('#subject-select').html(
                                '<option value="">Error loading subjects</option>');
                        }
                    });
                } else {
                    $('#subject-select').html('<option value="">Select Subject</option>');
                }
            });

            $('#subject-select').on('change', function() {
                var selectedClass = $('#class-select').val();
                var selectedSection = $('#section-select').val();
                var selectedSubject = $(this).val();
                var selectedExam = $('#exam-select').val();
                var status = $('#status-select').val();
                selectedSubjectObject = subjectList?.find(function(subject) {
                    return subject.subject_id === selectedSubject;
                });

                if (selectedClass && selectedSection && selectedSubject) {
                    fetchStudents(selectedClass, selectedSection, selectedSubject, selectedExam, status);
                } else {
                    resetStudentRows();
                }
            });

            $('#status-select').on('change', function() {
                var selectedClass = $('#class-select').val();
                var selectedSection = $('#section-select').val();
                var selectedSubject = $("#subject-select").val();
                var selectedExam = $('#exam-select').val();
                var status = $('#status-select').val();
                fetchStudents(selectedClass, selectedSection, selectedSubject, selectedExam, status);
            });



            // Fetch and display students data
            function fetchStudents(selectedClass, selectedSection, selectedSubject, selectedExam, status) {
               $("#loader").show();
                let examData = [];
                $.ajax({
                    url: '/api/studentListWithMarksWithAnalysis/' + client,
                    method: 'GET',
                    data: {
                        class: selectedClass,
                        section: selectedSection,
                        subject: selectedSubject,
                        exam: selectedExam,
                        status: status
                    },
                    success: function(response) {
                        dataTable.clear(); // Clear existing data in DataTable
                        if (response?.students?.length > 0) {
                            response.students.forEach(function(student, index) {
                                var totalMarks = (student.theory_obtain_marks ?? 0) + (student
                                    .practical_obtain_marks ?? 0);
                                var newRowData = [
                                    student.roll_no,
                                    student.full_name ?? '',
                                    student.total + "/" + response?.totalMarks,
                                    student.percentage + '%',
                                    student.status,
                                    JSON.stringify(student
                                        .subject_details
                                    ) // Add subject_details as a hidden value
                                ];
                                dataTable.row.add(newRowData);
                            });
                            dataTable.draw(false); // Redraw the table with new data
                            examData[0] = response?.status_counts?.Excellent;
                            examData[1] = response?.status_counts?.Good;
                            examData[2] = response?.status_counts?.Average;
                            examData[3] = response?.status_counts?.Weak;
                            examData[4] = response?.status_counts?.Poor;
                            examMarksAnalysis(examData);
                            // Add row click event to expand and show subject details
                            $('#studentTable tbody').on('click', 'tr', function() {
                                var tr = $(this);
                                var row = dataTable.row(tr);

                                if (row.child.isShown()) {
                                    row.child.hide();
                                    tr.removeClass('shown');
                                } else {
                                    var subjectDetails = JSON.parse(row.data()[
                                        5]); // Parse the JSON string
                                    if (subjectDetails.length > 0) {
                                        var detailsHtml =
                                            '<table class="table table-bordered sub-table"><thead><tr>' +
                                            '<th>Subject</th><th>Subject Name</th><th>Theory Marks</th>' +
                                            '<th>Practical Marks</th><th>Max Marks</th><th>Status</th></tr></thead><tbody>';

                                        subjectDetails.forEach(function(detail) {
                                            detailsHtml += `<tr>
                        <td>${detail.subject}</td>
                        <td>${detail.subject_name}</td>
                        <td>${detail.theory_marks}</td>
                        <td>${detail.practical_marks}</td>
                        <td>${detail.maxMarks}</td>
                        <td>${detail.status}</td>
                    </tr>`;
                                        });

                                        detailsHtml += '</tbody></table>';

                                        row.child(detailsHtml).show();
                                        tr.addClass('shown');
                                    } else {
                                        row.child('<div>No subject details available</div>')
                                            .show();
                                        tr.addClass('shown');
                                    }
                                }
                            });
                        } else {
                            alert('No students found.');
                        }
                        $("#loader").hide();
                    },
                    error: function(xhr) {
                        console.error('Error fetching students:', xhr);
                        alert('Error loading student data.');
                        $("#loader").hide();
                    }
                });
            }


            function resetStudentRows() {
                dataTable.clear().draw();
                $('#recordCount').text('');
            }

            function convertString(subject) {
                return subject.replace(/_/g, ' ').replace(/\b\w/g, function(c) {
                    return c.toUpperCase();
                });
            }

            function examMarksAnalysis(examData) {
                // Destroy the existing chart before creating a new one
                if (chart) {
                    chart.destroy();
                }

                // Custom colors for categories
                var colors = ['#1ab7ea', '#0084ff', '#00e396', '#ff6347',
                    '#8b0000'
                ]; // Light red for "Weak", Dark red for "Poor"

                var options = {
                    title: {
                        text: 'Exam Marks Analysis', // Set dynamic title
                        align: 'center', // Align the title (e.g., 'left', 'center', 'right')
                        margin: 10, // Margin above the title
                        style: {
                            fontSize: '16px', // Font size of the title
                            color: '#333' // Color of the title
                        }
                    },
                    series: [{
                        data: examData // Values for the bars (6 bars)
                    }],
                    chart: {
                        height: 350,
                        width: 500,
                        type: 'bar',
                    },
                    colors: colors, // Applying the custom colors
                    plotOptions: {
                        bar: {
                            columnWidth: '60%', // Adjusted to reduce bar width
                            distributed: true,
                            dataLabels: {
                                position: 'top' // Show labels at the top of each bar
                            }
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontSize: '12px',
                            colors: ['#333']
                        },
                        formatter: function(val) {
                            return val; // Format value with currency
                        }
                    },
                    tooltip: {
                        enabled: true, // Enable tooltips for better interactivity
                        y: {
                            formatter: function(val) {
                                return val; // Format tooltip values with currency
                            }
                        }
                    },
                    legend: {
                        show: false // Disable legend as it is not necessary
                    },
                    xaxis: {
                        categories: [
                            'Excellent',
                            'Good',
                            'Average',
                            'Weak',
                            'Poor'
                        ],
                        labels: {
                            style: {
                                colors: colors,
                                fontSize: '12px'
                            }
                        }
                    }
                };

                // Initialize a new chart after destroying the old one
                chart = new ApexCharts(document.querySelector("#examanalysis"), options);
                chart.render();
            }

        });
    </script>
@endsection
