@extends('layouts.dashboardapp')

@section('content')
    <style>
        .table-responsive {
            overflow-x: auto;
            width: 100%;
            margin-bottom: 1rem;
        }

        .defaulter {
            background-color: #f8d7da !important;
            /* Light red background for defaulter */
            color: #721c24 !important;
            /* Dark red text */
        }

        .details-control {
            cursor: pointer;
        }
    </style>
    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Student List</h4>
                </div>
            </div>

            <div class="row">
                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Course</label>
                        <select name="course" id="course_id" class="form-control">
                            <option value="ALL">All</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->course_name }} ({{ $course->course_short }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Class</label>
                        <select name="class" id="class" class="form-control">
                            <option value="ALL">All</option>
                            @foreach ($schoolclasses as $class)
                                <option value="{{ $class->class_slug }}">{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" id="gender" class="form-control">
                            <option value="ALL">All</option>
                            <option value="M">Male</option>
                            <option value="F">Female</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" id="category" class="form-control">
                            <option value="ALL">All</option>
                        @foreach ($categories as $Category)
                            <option value="{{ $Category['value'] }}">{{ $Category['label'] }}</option>
                        @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Export Columns</label>
                        <button type="button" class="btn btn-outline-info form-control" data-toggle="modal" data-target="#exportColumnsModal">
                            <i class="fa fa-list"></i> Choose Columns
                        </button>
                    </div>
                </div>

                <!-- Search Button -->
                <div class="col-md-2">
                    <div class="form-group" style="margin-top: 30px;">
                        <button type="button" id="searchButton" class="btn btn-primary">
                            <i class="icon-copy fa fa-search" aria-hidden="true"></i> Search
                        </button>
                        <button id="exportCSVButton" type="button" class="btn btn-primary">
                            <i class="icon-copy fi-page-export-csv"></i> CSV
                        </button>
                        <button id="exportPDFButton" type="button" class="btn btn-danger">
                            <i class="icon-copy fa fa-file-pdf-o"></i> PDF
                        </button>
                    </div>
                </div>

                <!-- Total Students Message -->
                <div class="col-md-9 text-right">
                    <h5 id="totalStudents"></h5>
                </div>
            </div>

            <div class="table-responsive">
                    <div id="recordCount" class="mb-2 font-weight-bold"></div>
                <form id="exportPDFForm" action="{{ route('student.exportPDF', $client) }}" method="POST" target="_blank" style="display: none;">
                    @csrf
                    <input type="hidden" name="course" id="pdf_course">
                    <input type="hidden" name="classSlug" id="pdf_classSlug">
                    <input type="hidden" name="gender" id="pdf_gender">
                    <input type="hidden" name="category" id="pdf_category">
                    <!-- Default columns to export -->
                    <div id="dynamic_columns"></div>
                </form>

                <table id="studentTable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                             <th>Roll No</th>
                            <th>Course</th>
                            <th>Class</th>
                            <th>Major Subjects</th>
                            <th>Other Subjects</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>DOB</th>
                            <th>Category</th>
                            <th>Religion</th>
                            <th>Caste</th>
                            <th>Nationality</th>
                            <th>Blood Group</th>
                            <th>Marital Status</th>
                            <th>Aadhar No</th>
                            <th>U-Dise No</th>
                            <th>PEN No</th>
                            <th>SR No</th>
                            <th>Apaar Id</th>
                            <th>Father Name</th>
                            <th>Mother Name</th>
                            <th>Income</th>
                            <th>Address</th>
                            <th>District</th>
                            <th>State</th>
                            <th>Pin Code</th>
                            <th>Contact No</th>
                            <th>Whatsapp No</th>
                            <th>Local Guardian</th>
                            <th>Relation</th>
                            <th>Local Address</th>
                            <th>Local Contact</th>
                            <th>Last School</th>
                            <th>Leaved Time</th>
                            <th>Group</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Export Columns Modal -->
    <div class="modal fade" id="exportColumnsModal" tabindex="-1" role="dialog" aria-labelledby="exportColumnsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exportColumnsModalLabel">Select Columns to Export</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <button type="button" class="btn btn-sm btn-primary" id="selectAllColumns">Select All</button>
                        <button type="button" class="btn btn-sm btn-secondary" id="deselectAllColumns">Deselect All</button>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="roll_no" checked> Roll No</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="course_name" checked> Course</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="class_name" checked> Class</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="name" checked> Name</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="subjects_group" checked> Major Subjects</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="other_subjects_group" checked> Other Subjects</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="gender" checked> Gender</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="dob" checked> DOB</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="category" checked> Category</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="contact_no" checked> Contact No</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="address" checked> Address</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="religion"> Religion</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="caste"> Caste</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="nationality"> Nationality</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="blood_group"> Blood Group</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="marital_status"> Marital Status</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="adhar_no"> Aadhar No</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="u_dise_no"> U-Dise No</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="pen_no"> PEN No</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="sr_no"> SR No</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="apaar_id"> Apaar Id</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="father_name"> Father Name</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="mother_name"> Mother Name</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="parents_income"> Income</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="district"> District</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="state"> State</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="pin_code"> Pin Code</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="whatsapp_no"> Whatsapp No</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="local_guardian_name"> Local Guardian</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="relation"> Relation</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="local_address"> Local Address</label></div>
                        <div class="col-md-4 mb-2"><label style="cursor:pointer;"><input type="checkbox" class="export-column-checkbox" value="local_guardian_contact"> Local Contact</label></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-dismiss="modal">Done</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // On button click, trigger the CSV download
        document.getElementById('exportCSVButton').addEventListener('click', function() {

            var course    = document.getElementById('course_id').value;
            var classSlug = document.getElementById('class').value;
            var gender    = document.getElementById('gender').value;
            var category  = document.getElementById('category').value;

            var exportColumns = $('.export-column-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            var columnsQuery = '';
            if (exportColumns && exportColumns.length > 0) {
                columnsQuery = '&' + exportColumns.map(function(col) { return 'columns[]=' + encodeURIComponent(col); }).join('&');
            }

            var exportUrl = '{{ route('student.export', $client) }}' +
                '?course=' + encodeURIComponent(course) +
                '&classSlug=' + encodeURIComponent(classSlug) +
                '&gender=' + encodeURIComponent(gender) +
                '&category=' + encodeURIComponent(category) +
                columnsQuery;

            // Redirect to the URL, triggering the CSV download
            window.location.href = exportUrl;
        });

        // On button click, trigger the PDF download
        document.getElementById('exportPDFButton').addEventListener('click', function() {
            document.getElementById('pdf_course').value = document.getElementById('course_id').value;
            document.getElementById('pdf_classSlug').value = document.getElementById('class').value;
            document.getElementById('pdf_gender').value = document.getElementById('gender').value;
            document.getElementById('pdf_category').value = document.getElementById('category').value;

            var exportColumns = $('.export-column-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            var dynamicColumnsDiv = document.getElementById('dynamic_columns');
            dynamicColumnsDiv.innerHTML = ''; // Clear previous fields

            if (exportColumns && exportColumns.length > 0) {
                exportColumns.forEach(function(col) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'columns[]';
                    input.value = col;
                    dynamicColumnsDiv.appendChild(input);
                });
            } else {
                alert("Please select at least one column to export.");
                return;
            }

            document.getElementById('exportPDFForm').submit();
        });

        // Checkbox Select All / Deselect All Logic
        document.getElementById('selectAllColumns').addEventListener('click', function() {
            var checkboxes = document.querySelectorAll('.export-column-checkbox');
            checkboxes.forEach(function(checkbox) { checkbox.checked = true; });
        });
        document.getElementById('deselectAllColumns').addEventListener('click', function() {
            var checkboxes = document.querySelectorAll('.export-column-checkbox');
            checkboxes.forEach(function(checkbox) { checkbox.checked = false; });
        });
    </script>

    <script>
        $(document).ready(function() {
            var client = "{{ $client }}"; // Client from Blade template

            // Initialize DataTable with "destroy" option
            var dataTable = $('#studentTable').DataTable({
                destroy: true,
                searching: true,
                paging: true,
                info: true,
                pageLength: 100,
                ordering: false
            });

            // Dynamically load classes based on course selection
            $('#course_id').change(function() {
                var courseId = $(this).val();
                if (courseId && courseId !== 'ALL') {
                    $('#class').html('<option value="ALL">Loading...</option>');
                    $.ajax({
                        url: '/api/getClassesByCourse/{{ $client }}',
                        data: { course_id: courseId },
                        method: 'GET',
                        success: function(response) {
                            $('#class').empty();
                            $('#class').append('<option value="ALL">All</option>');
                            var data = response.data || response;
                            if (data && data.length > 0) {
                                $.each(data, function(index, schoolClass) {
                                    $('#class').append('<option value="' + schoolClass.id + '">' + schoolClass.class_name + '</option>');
                                });
                            }
                        }
                    });
                } else {
                    // Reset to all classes if ALL courses selected
                    var allClasses = @json($schoolclasses);
                    $('#class').empty();
                    $('#class').append('<option value="ALL">All</option>');
                    $.each(allClasses, function(index, sc) {
                        $('#class').append('<option value="' + sc.class_slug + '">' + sc.class_name + '</option>');
                    });
                }
            });

            // Function to fetch and display student data
            function fetchStudentData() {
                var course      = $('#course_id').val();
                var classSlug   = $('#class').val();
                var gender      = $('#gender').val();
                var category    = $('#category').val();
                // AJAX request to fetch student data with filters
                $.ajax({
                    url: "/" + client + "/ClassWiseStudentsList",
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}",
                        course: course,
                        classSlug: classSlug,
                        gender: gender,
                        category: category
                    },
                    beforeSend: function() {
                        $("#loader").show(); // Optional: show a loader
                    },
                    success: function(response) {
                        dataTable.clear(); // Clear existing data in DataTable
                        $("#totalStudents").text("Total Students: "+response.length);
                        if (response.length > 0) {
                            // Loop through response data and add each row to DataTable
                            $.each(response, function(index, student) {
                                // Adding Sr. No. (index + 1)
                                var newRowData = [
                                    index + 1, // Sr. No.
                                    student.roll_no,
                                    student.course_name,
                                    student.class_name,
                                    student.subjects_group,
                                    student.other_subjects_group,
                                    student.name,

                                    student.gender === 'M' ? 'Male' : (student.gender === 'F' ? 'Female' : 'Other'),
                                    student.dob,
                                    student.category,
                                    student.religion,
                                    student.caste,
                                    student.nationality,
                                    student.blood_group,
                                    student.marital_status,
                                    student.adhar_no,
                                    student.u_dise_no,
                                    student.pen_no,
                                    student.sr_no,
                                    student.apaar_id,
                                    student.father_name,
                                    student.mother_name,
                                    student.parents_income,
                                    student.address,
                                    student.district,
                                    student.state,
                                    student.pin_code,
                                    student.contact_no,
                                    student.whatsapp_no,
                                    student.local_guardian_name,
                                    student.relation,
                                    student.local_address,
                                    student.local_guardian_contact,
                                    student.last_school_name,
                                    student.leaved_time,
                                    student.group
                                ];

                                dataTable.row.add(newRowData); // Add row to DataTable
                            });

                            dataTable.draw(false); // Draw DataTable with new data
                        } else {
                            dataTable.draw(); // Redraw if no data is returned
                        }

                        $("#loader").hide();
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseText, 'Error');
                        $("#loader").hide();
                    }
                });
            }

            // Fetch all student data on page load
            fetchStudentData();

            // Bind fetchStudentData function to the "Search" button
            $('#searchButton').click(function() {
                fetchStudentData();
            });
        });
    </script>
@endsection
