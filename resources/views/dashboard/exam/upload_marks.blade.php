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
                                            <option value="ALL">All</option>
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

                                <!-- Subject Dropdown -->
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label>Subject</label>
                                        <select id="subject-select" name="subject" class="form-control">
                                            <option value="">Select Subject</option>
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
                                <!-- Student rows will be dynamically populated here -->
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

    <!-- JavaScript for dynamic form handling -->
    <script>
        $(document).ready(function() {
            var client = "{{ $client }}"; // Client from Blade template
            var session = "2024-2025"; // Assuming the session is hardcoded
            var subjectList = null;
            var selectedSubjectObject = null;

            // Event listener for the class dropdown change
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

            // Event listener for the exam dropdown change
            $('#exam-select').on('change', function() {
                var selectedExam = $(this).val();

                if (selectedExam) {
                    $('#subject-select').html('<option>Loading...</option>');

                    $.ajax({
                        url: '/api/getExamSubjectList/' + client,
                        method: 'GET',
                        data: {
                            exam_slug: selectedExam
                        },
                        success: function(response) {
                            $('#subject-select').html(
                                '<option value="">Select Subject</option>');
                            subjectList = response?.exam_subjects;

                            if (response && response.exam_subjects && response.exam_subjects
                                .length > 0) {
                                response.exam_subjects.forEach(function(subject) {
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

            // Event listener for the subject dropdown change
            $('#subject-select').on('change', function() {
                var selectedClass = $('#class-select').val();
                var selectedSection = $('#section-select').val();
                var selectedSubject = $(this).val();
                var selectedExam    =  $('#exam-select').val();

                selectedSubjectObject = subjectList?.find(function(subject) {
                    return subject.subject_id === selectedSubject;
                });

                if (selectedClass && selectedSection && selectedSubject) {
                    fetchStudents(selectedClass, selectedSection, selectedSubject,selectedExam);
                } else {
                    resetStudentRows();
                }
            });

            // Function to fetch students
            function fetchStudents(selectedClass, selectedSection, selectedSubject, selectedExam) {
                $.ajax({
                    url: '/api/studentListWithMarks/' + client,
                    method: 'GET',
                    data: {
                        class: selectedClass,
                        section: selectedSection,
                        subject: selectedSubject,
                        exam: selectedExam
                    },
                    success: function(response) {
                        if (response && response.students && response.students.length > 0) {
                            renderStudentRows(response.students);
                        } else {
                            $('#students-container').html(
                                '<div class="col-md-12"><p>No students available.</p></div>');
                        }
                    },
                    error: function(xhr) {
                        console.error('Error fetching students:', xhr);
                        $('#students-container').html(
                            '<div class="col-md-12"><p>Error loading students.</p></div>');
                    }
                });
            }

            // Function to render student rows
            function renderStudentRows(students) {
                var theoryMaxMarks = selectedSubjectObject ? selectedSubjectObject?.theory_max_marks : 0;
                var practicalMaxMarks = selectedSubjectObject ? selectedSubjectObject?.practical_max_marks : 0;
                var isGrading = selectedSubjectObject ? selectedSubjectObject?.is_grading : 0;
                var container = $('#students-container');
                container.empty(); // Clear previous students if any

                students.forEach(function(student, index) {
                    var backgroundColor = index % 2 === 0 ? '#f8f9fa' : '#ffffff';

                    var gradingDropdown = `
                        <select name="grading[${student.roll_no}]" class="form-control" ${isGrading === 0 ? 'disabled' : ''}>
                            <option value="">Select Grade</option>
                            <option value="A" ${student.grade == 'A' ? 'selected' : ''}>A</option>
                            <option value="B" ${student.grade == 'B' ? 'selected' : ''}>B</option>
                            <option value="C" ${student.grade == 'C' ? 'selected' : ''}>C</option>
                            <option value="D" ${student.grade == 'D' ? 'selected' : ''}>D</option>
                            <option value="E" ${student.grade == 'E' ? 'selected' : ''}>E</option>
                            <option value="F" ${student.grade == 'F' ? 'selected' : ''}>F</option>
                        </select>
                    `;

                    var row = `
                        <div class="col-md-12" style="background-color: ${backgroundColor}; padding: 10px; border-bottom: 1px solid #ddd;">
                            <div class="row align-items-center mb-3">
                                <div class="col-md-1 col-sm-12">
                                    <strong>${index + 1}</strong>
                                </div>
                                <div class="col-md-2 col-sm-12">
                                    <strong>${student.roll_no} - ${student.full_name}</strong>
                                </div>
                                <div class="col-md-2 col-sm-12">
                                    <div class="d-flex align-items-center">
                                        <input type="number" name="theory_marks[${student.roll_no}]" value="${student?.theory_obtain_marks ?? 0 }" min="0" max="${theoryMaxMarks}" class="form-control me-2" placeholder="Theory Marks" id="theory_marks_${student.roll_no}">
                                        <span>/${theoryMaxMarks}</span>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-12">
                                    <div class="d-flex align-items-center">
                                        <input type="number" name="practical_marks[${student.roll_no}]" value="${student?.practical_obtain_marks ?? 0 }" min="0" max="${practicalMaxMarks}" class="form-control me-2" placeholder="Practical Marks" id="practical_marks_${student.roll_no}">
                                        <span>/${practicalMaxMarks}</span>
                                    </div>
                                </div>
                                 <div class="col-md-2 col-sm-12">
                                    ${gradingDropdown}
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <input type="text" name="remarks[${student.roll_no}]" value="${student?.remarks ?? '' }"  class="form-control" placeholder="Remarks">
                                </div>
                               
                            </div>
                        </div>
                    `;

                    container.append(row);

                    if (theoryMaxMarks === 0) {
                        $(`#theory_marks_${student.roll_no}`).prop('readonly', true);
                    }

                    if (practicalMaxMarks === 0) {
                        $(`#practical_marks_${student.roll_no}`).prop('readonly', true);
                    }
                });
            }

            // Function to reset the student rows section
            function resetStudentRows() {
                $('#students-container').empty();
            }
            
               $('#reset-button').on('click', function() {
                    resetStudentRows();
                    $('#marks-form').get(0).reset();
                });

            // Convert string to formatted title case
            function convertString(input) {
                const words = input.toLowerCase().split('_');
                const formattedWords = words.map(word => {
                    return word.charAt(0).toUpperCase() + word.slice(1);
                });
                return formattedWords.join(' ');
            }

            // Event listener for submit button
            $('#submit-button').on('click', function() {
                $("#loader").show();
                var formData = $('#marks-form').serializeArray();
                var theoryMarks = {};
                var practicalMarks = {};
                var grading = {};
                var remarks = {};

                // Process form data into appropriate format
                formData.forEach(function(item) {
                    if (item.name.startsWith('theory_marks')) {
                        theoryMarks[item.name.split('[')[1].split(']')[0]] = item.value;
                    }
                    if (item.name.startsWith('practical_marks')) {
                        practicalMarks[item.name.split('[')[1].split(']')[0]] = item.value;
                    }
                    if (item.name.startsWith('grading')) {
                        grading[item.name.split('[')[1].split(']')[0]] = item.value;
                    }
                    if (item.name.startsWith('remarks')) {
                        remarks[item.name.split('[')[1].split(']')[0]] = item.value;
                    }
                });

                // Prepare the data to send
                var dataToSend = {
                    _token: "{{ csrf_token() }}",
                    class: $('#class-select').val(),
                    section: $('#section-select').val(),
                    exam: $('#exam-select').val(),
                    subject: $('#subject-select').val(),
                    theory_marks: theoryMarks,
                    practical_marks: practicalMarks,
                    grading: grading,
                    remarks: remarks,
                    theory_max_marks: selectedSubjectObject?.theory_max_marks,
                    practical_max_marks: selectedSubjectObject?.practical_max_marks,
                };

                // AJAX request to save marks
                $.ajax({
                    url: '/' + client + '/store_exam_marks',
                    method: 'POST',
                    data: dataToSend,
                    success: function(response) {
                        toastr.success(response?.message, 'Success');
                        resetStudentRows(); // Clear the student rows after submission
                        $('#marks-form').get(0).reset();
                        $("#loader").hide();
                    },
                    error: function(xhr) {
                        var errors = xhr.responseJSON?.errors;
                        if (errors) {
                            var errorMessage = '';
                            for (var field in errors) {
                                errorMessage += errors[field].join('\n') + '\n';
                            }
                            toastr.error('Error submitting marks:\n' + errorMessage,
                                'Validation Error');
                        } else {
                            toastr.error('Error submitting marks. Please try again.', 'Error');
                        }
                        $("#loader").hide();
                    }
                });
            });

        });
    </script>
@endsection
