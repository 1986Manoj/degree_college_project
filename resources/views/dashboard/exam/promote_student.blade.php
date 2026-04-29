@extends('layouts.dashboardapp')

{{--
    NOTE: Is page ko behtar banane ke liye SweetAlert2 ka istemal kiya gaya hai.
    Please apne main layout file (e.g., resources/views/layouts/dashboardapp.blade.php)
    ke <head> section mein ye line add karein:
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
--}}

@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="text-blue h4 mb-0">Promote Students</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Current Class Details -->
                <div class="col-lg-6 border-right">
                    <fieldset class="p-2">
                        <legend class="w-auto h6">1. Select Current Class</legend>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="current_session">Session</label>
                                <select id="current_session" name="current_session" class="form-control">
                                    <option value="">-Select-</option>
                                    <option value="2025-2026" selected>2025-2026</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="current_class">Class</label>
                                <select id="current_class" name="current_class" class="form-control">
                                    <option value="">-Select-</option>
                                    @foreach ($schoolclasses as $class)
                                        <option value='{{ $class->class_slug }}'>{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="current_section">Section</label>
                                <select id="current_section" name="current_section" class="form-control">
                                    <option value="">-Select-</option>
                                    @foreach(config('constants.SECTIONS') as $section)
                                        <option value="{{ $section['value'] }}">{{ $section['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="current_medium">Medium</label>
                                <select id="current_medium" name="current_medium" class="form-control">
                                    <option value="">-Select-</option>
                                    @foreach(config('constants.MEDIUM') as $medium)
                                        <option value="{{ $medium['value'] }}">{{ $medium['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="current_stream">Stream</label>
                                <select id="current_stream" name="current_stream" class="form-control">
                                    <option value="">-Select-</option>
                                    @foreach(config('constants.STREAM') as $stream)
                                        <option value="{{ $stream['value'] }}">{{ $stream['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="current_side">Side</label>
                                <select id="current_side" name="current_side" class="form-control">
                                    <option value="">-Select-</option>
                                    @foreach(config('constants.SIDE') as $side)
                                        <option value="{{ $side['value'] }}">{{ $side['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </fieldset>
                </div>

                <!-- Promoted Class Details -->
                <div class="col-lg-6">
                    <fieldset class="p-2">
                        <legend class="w-auto h6">2. Select Promoted Class</legend>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="promoted_session">Session</label>
                                <select id="promoted_session" name="promoted_session" class="form-control">
                                    <option value="">-Select-</option>
                                    <option value="2026-2027" selected>2026-2027</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="promoted_class">Class</label>
                                <select id="promoted_class" name="promoted_class" class="form-control">
                                    <option value="">-Select-</option>
                                    @foreach ($schoolclasses as $class)
                                        <option value='{{ $class->class_slug }}'>{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="promoted_section">Section</label>
                                <select id="promoted_section" name="promoted_section" class="form-control">
                                    <option value="">-Select-</option>
                                    @foreach(config('constants.SECTIONS') as $section)
                                        <option value="{{ $section['value'] }}">{{ $section['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="promoted_medium">Medium</label>
                                <select id="promoted_medium" name="promoted_medium" class="form-control">
                                    <option value="">-Select-</option>
                                    @foreach(config('constants.MEDIUM') as $medium)
                                        <option value="{{ $medium['value'] }}">{{ $medium['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="promoted_stream">Stream</label>
                                <select id="promoted_stream" name="promoted_stream" class="form-control">
                                    <option value="">-Select-</option>
                                    @foreach(config('constants.STREAM') as $stream)
                                        <option value="{{ $stream['value'] }}">{{ $stream['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="promoted_side">Side</label>
                                <select id="promoted_side" name="promoted_side" class="form-control">
                                    <option value="">-Select-</option>
                                    @foreach(config('constants.SIDE') as $side)
                                        <option value="{{ $side['value'] }}">{{ $side['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>

            <!-- Action Button -->
            <div class="text-center mt-3">
                <button id="load-students-btn" class="btn btn-primary px-4">
                    <i class="icon-copy dw dw-search2"></i> Load Students
                </button>
            </div>
        </div>
    </div>

    <!-- Student List Container -->
    <div id="students-list-card" class="card mt-4" style="display: none;">
        <div class="card-header">
            <h5 class="mb-0">3. Select Students to Promote</h5>
        </div>
        <div class="card-body">
            <div id="students-container" class="col-sm-12">
                <!-- Student table will be rendered here by JavaScript -->
            </div>
        </div>
    </div>

    <!-- JavaScript for dynamic form handling -->
    <script>
        $(document).ready(function() {
            var client = "{{ $client }}";

            // Load students button click event
            $('#load-students-btn').on('click', function() {
                var currentClass = $('#current_class').val();
                var currentSection = $('#current_section').val();
                var currentSession = $('#current_session').val();
                var currentMedium = $('#current_medium').val();
                var currentStream = $('#current_stream').val();
                var currentSide = $('#current_side').val();

                if (currentClass && currentSection && currentSession) {
                    fetchStudents(currentClass, currentSection, currentSession, currentMedium, currentStream, currentSide);
                } else {
                    Swal.fire('Incomplete', 'Please select Session, Class, and Section first.', 'warning');
                }
            });

            // Function to fetch students via AJAX
            function fetchStudents(currentClass, currentSection, currentSession, currentMedium, currentStream, currentSide) {
                $('#students-list-card').show();
                let container = $('#students-container');
                container.html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div><p>Loading students...</p></div>');

                $.ajax({
                    url: `/api/studentList/${client}`,
                    method: 'GET',
                    data: {
                        class: currentClass,
                        section: currentSection,
                        session: currentSession,
                        medium: currentMedium,
                        stream: currentStream,
                        side: currentSide
                    },
                    success: function(response) {
                        if (response && response.students && response.students.length > 0) {
                            renderStudentRows(response.students);
                        } else {
                            container.html('<div class="alert alert-warning text-center">No students found for the selected criteria.</div>');
                        }
                    },
                    error: function(xhr) {
                        console.error('Error fetching students:', xhr);
                        container.html('<div class="alert alert-danger text-center">An error occurred while loading students. Please try again.</div>');
                    }
                });
            }

            // Function to render student rows in a table
            function renderStudentRows(students) {
                let totalStudents = students.length;
                let totalBoys = students.filter(s => s.gender === 'M' || s.gender === 'Male').length;
                let totalGirls = students.filter(s => s.gender === 'F' || s.gender === 'Female').length;

                let tableHtml = `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="m-0">Total Students: <span class="badge badge-primary">${totalStudents}</span> | Boys: <span class="badge badge-info">${totalBoys}</span> | Girls: <span class="badge badge-danger">${totalGirls}</span></h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width: 5%;"><input type="checkbox" id="select-all"></th>
                                <th>Roll No</th>
                                <th>Student Name</th>
                                <th>Father's Name</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>`;

                students.forEach(student => {
                    let genderDisplay = student.gender === 'M' || student.gender === 'Male' ? 'Boy' : (student.gender === 'F' || student.gender === 'Female' ? 'Girl' : student.gender || 'N/A');
                    tableHtml += `
                    <tr>
                        <td><input type="checkbox" class="student-checkbox" value="${student.roll_no}"></td>
                        <td>${student.roll_no || 'N/A'}</td>
                        <td>${student.full_name || 'N/A'}</td>
                        <td>${student.father_name || 'N/A'}</td>
                        <td>${genderDisplay}</td>
                    </tr>`;
                });

                tableHtml += `</tbody></table></div>
                <div class="text-center mt-3">
                    <button id="promote-students-btn" class="btn btn-success btn-lg">
                        <i class="icon-copy dw dw-upload1"></i> Promote Selected Students
                    </button>
                </div>`;

                $('#students-container').html(tableHtml);

                // Direct event binding after the button is rendered
                $('#promote-students-btn').on('click', promoteStudents);
            }

            // Event delegation for 'select-all' checkbox
            $('#students-container').on('change', '#select-all', function() {
                $('.student-checkbox').prop('checked', this.checked);
            });

            // Function to handle student promotion
            function promoteStudents() {

                var selectedRollNos = $('.student-checkbox:checked').map(function() {
                    return this.value;
                }).get();

                var currentSession = $('#current_session').val();
                var currentClass = $('#current_class').val();
                var currentSection = $('#current_section').val();
                var currentMedium = $('#current_medium').val();
                var currentStream = $('#current_stream').val();
                var currentSide = $('#current_side').val();

                var promotedSession = $('#promoted_session').val();
                var promotedClass = $('#promoted_class').val();
                var promotedSection = $('#promoted_section').val();
                var promotedMedium = $('#promoted_medium').val();
                var promotedStream = $('#promoted_stream').val();
                var promotedSide = $('#promoted_side').val();

                if (selectedRollNos.length === 0) {
                    Swal.fire('No Students Selected', 'Please select at least one student to promote.', 'warning');
                    return;
                }

                if (!promotedSession || !promotedClass || !promotedSection) {
                    Swal.fire('Incomplete Details', 'Please select the "Promoted To" Session, Class, and Section.', 'error');
                    return;
                }

                Swal.fire({
                    title: 'Are you sure?',
                    html: `You are about to promote <b>${selectedRollNos.length}</b> student(s) from <b>${currentClass}-${currentSection}</b> to <b>${promotedClass}-${promotedSection}</b>. <br><br>This action cannot be undone.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, promote them!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceed with AJAX call
                        $.ajax({
                            url: `/api/promoteStudents/${client}`,
                            method: 'POST',
                            data: {
                                roll_nos: selectedRollNos,
                                current_session: currentSession,
                                current_class: currentClass,
                                current_section: currentSection,
                                current_medium: currentMedium,
                                current_stream: currentStream,
                                current_side: currentSide,
                                promoted_session: promotedSession,
                                promoted_class: promotedClass,
                                promoted_section: promotedSection,
                                promoted_medium: promotedMedium,
                                promoted_stream: promotedStream,
                                promoted_side: promotedSide,
                                _token: "{{ csrf_token() }}"
                            },
                            beforeSend: function() {
                                Swal.fire({
                                    title: 'Promoting...',
                                    text: 'Please wait while students are being promoted.',
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });
                            },
                            success: function(response) {
                                Swal.fire(
                                    response.status === 'success' ? 'Promoted!' : 'Success',
                                    response.message || 'Students have been promoted successfully.',
                                    'success'
                                ).then(() => {
                                    // Refresh the list to show remaining students
                                    fetchStudents(currentClass, currentSection, currentSession, currentMedium, currentStream, currentSide);
                                });
                            },
                            error: function(xhr) {
                                let errorMsg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred while promoting students. Please try again.';
                                console.error('Error promoting students:', xhr);
                                Swal.fire(
                                    'Error!',
                                    errorMsg,
                                    'error'
                                );
                            }
                        });
                    }
                });
            }
        });
    </script>
@endsection
