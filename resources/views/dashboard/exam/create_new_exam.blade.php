@extends('layouts.dashboardapp')

@section('content')
<style>
    /* Modern UI Refinements */
    .card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border-radius: 0.75rem;
    }
    .form-control, .selectpicker, .btn {
        border-radius: 0.5rem;
    }
    .form-group label {
        font-weight: 600;
        font-size: 0.875rem;
        color: #495057;
        margin-bottom: 0.5rem;
    }
    .table thead th {
        background-color: #f8f9fa;
        border-top: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        vertical-align: middle;
    }
    .highlight {
        background-color: #e3f2fd;
        color: #0d47a1;
        font-weight: bold;
    }
    
    /* Responsive sticky sidebar */
    @media (min-width: 992px) {
        .sticky-sidebar {
            position: sticky;
            top: 20px;
        }
    }

    @media print {
        #printableArea { padding: 0 !important; margin: 0 !important; }
        table { width: 100% !important; border: 1px solid #000 !important; }
        th, td { border: 1px solid #000 !important; padding: 10px !important; }
    }
    .table-active-highlight {
    background-color: #e3f2fd !important; /* Light blue */
    transition: background-color 0.3s ease;
    border-left: 4px solid #007bff; /* Primary color indicator */
}

#examTable tbody tr {
    cursor: default;
}
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-weight-bold text-dark mb-0">Exam Configuration</h3>
            <p class="text-muted mb-0">Define exam schedules and subject criteria</p>
        </div>
        <div id="date_sheet" style="display:none;">
            <button class="btn btn-outline-primary shadow-sm" data-toggle="modal" data-target="#bd-example-modal-lg">
                <i class="icon-copy fi-print mr-2"></i> Print Date Sheet
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body p-4">
                    <form id="examForm" method="POST" action="{{ route('exams.store', ['client' => $client]) }}">
                        @csrf
                        
                        <h5 class="mb-3 text-primary d-flex align-items-center">
                            <i class="fa fa-info-circle mr-2"></i> General Information
                        </h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Exam Name</label>
                                    <input id="exam_id" type="hidden" name="exam_id">
                                    <input id="exam_name" type="text" name="exam_name" placeholder="e.g., Annual Exam 2026" required class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Exam Type</label>
                                    <select name="exam_type" class="form-control custom-select">
                                        @foreach ($examTypes as $examType)
                                            <option value='{{ $examType->exam_slug }}'>{{ $examType->exam_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control custom-select">
                                        <option value='ACTIVE'>ACTIVE</option>
                                        <option value='INACTIVE'>INACTIVE</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-5">

                        <h5 class="mb-3 text-primary d-flex align-items-center">
                            <i class="fa fa-calendar-alt mr-2"></i> Class & Date Range
                        </h5>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Classes</label>
                                    <select name="classes[]" id='classes' class="selectpicker form-control" multiple data-actions-box="true" data-style="btn-outline-secondary">
                                        @foreach ($schoolclasses as $class)
                                            <option value='{{ $class->class_slug }}'>{{ $class->class_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group"><label>Section</label>
                                    <select name="section" id="section" class="form-control custom-select">
                                        @foreach ($sections as $section)
                                            <option value='{{ $section['value'] }}'>{{ $section['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group"><label>Start Date</label>
                                    <input id="start_date" type="date" name="start_date" required class="form-control">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group"><label>End Date</label>
                                    <input id="end_date" type="date" name="end_date" required class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group"><label>Medium</label>
                                    <select name="medium" class="form-control custom-select" required>
                                        @foreach ($mediums as $medium)
                                            <option value='{{ $medium['value'] }}'>{{ $medium['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group"><label>Stream</label>
                                    <select name="stream" id="stream" class="form-control custom-select">
                                        @foreach ($streams as $stream)
                                            <option value='{{ $stream['value'] }}'>{{ $stream['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                              <div class="col-md-3">
                                <div class="form-group"><label>Side</label>
                                    <select name="side" id="side" class="form-control custom-select">
                                        @foreach ($sides as $side)
                                            <option value='{{ $side['value'] }}'>{{ $side['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group"><label>Board</label>
                                    <select name="board" class="form-control custom-select">
                                        @foreach (config('constants.BOARDS') as $group)
                                            <option value="{{ $group['value'] }}" {{ $group['value'] == 'UPMSP' ? 'selected' : '' }}>{{ $group['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="bg-light p-3 rounded mb-4 border">
                            <h6 class="mb-3 text-muted font-weight-bold">Global Settings (Shift & Max Marks)</h6>
                            <div class="row">
                                <div class="col-md-2"><div class="form-group"><label>S1 Start</label><input type="time" name="shift1_start_time" class="form-control"></div></div>
                                <div class="col-md-2"><div class="form-group"><label>S1 End</label><input type="time" name="shift1_end_time" class="form-control"></div></div>
                                <div class="col-md-2"><div class="form-group"><label>S2 Start</label><input type="time" name="shift2_start_time" class="form-control"></div></div>
                                <div class="col-md-2"><div class="form-group"><label>S2 End</label><input type="time" name="shift2_end_time" class="form-control"></div></div>
                                <div class="col-md-4"><div class="form-group"><label>Total Marks</label><input type="number" name="total_marks" placeholder="100" class="form-control"></div></div>
                            </div>
                        </div>

                        <div id="subject_detail_section" class="mt-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0 text-primary"><i class="fa fa-book mr-2"></i>Subject Schedule</h5>
                                <button type="button" class="btn btn-sm btn-success px-3 shadow-sm" id="addSubjectButton">
                                    <i class="fa fa-plus-circle mr-1"></i> Add Subject
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover border" id="subjectsTable">
                                    <thead>
                                        <tr>
                                            <th style="min-width: 250px;">Subject Name</th>
                                            <th>Grading</th>
                                            <th style="width: 150px;">Max Marks</th>
                                            <th>Exam Date</th>
                                            <th>Shift</th>
                                            <th style="width: 50px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="subjectsContainer">
                                        </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex">
                            <button type="submit" class="btn btn-primary px-5 py-2 font-weight-bold shadow-sm" id="submitButton">Save Exam</button>
                            <button type="button" class="btn btn-light px-4 py-2 ml-3 border" id="cancelButton">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="sticky-sidebar">
                <div class="card">
                    <div class="card-header bg-white font-weight-bold d-flex align-items-center">
                        <i class="fa fa-list-ul mr-2 text-primary"></i> Recent Exams
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0" id="examTable">
                            <thead class="thead-light">
                                <tr>
                                    <th class="pl-3">Exam</th>
                                    <th>Classes</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<!------------------------------------------------------------------>
<div class="modal fade" id="duplicateExamModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title font-weight-bold text-dark">Duplicate Exam Configuration</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="duplicateExamForm">
                <div class="modal-body">
                    <input type="hidden" name="original_exam_id" id="dup_original_id">
                    
                    <div class="form-group">
                        <label class="font-weight-bold">New Exam Name</label>
                        <input type="text" name="exam_name" id="dup_exam_name" class="form-control" placeholder="Enter new exam name" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Exam Type</label>
                        <select name="exam_type" id="dup_exam_type" class="form-control custom-select">
                          @foreach ($examTypes as $examType)
                                            <option value='{{ $examType->exam_slug }}'>{{ $examType->exam_name }}</option>
                                        @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success px-4" id="duplicateExamSubmit">
                        <i class="fa fa-copy mr-1"></i> Create Duplicate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!----------------------------------------------------------------->




<div class="modal fade" id="viewScheduleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-white border-bottom-0">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="printableSchedule">
                <div class="text-center mb-3">
                    <h2 id="sched_exam_name" class="font-weight-bold mb-1" style="text-transform: uppercase;"></h2>
                    <h5 id="sched_exam_meta" class="text-muted mb-3"></h5>
                    
                    <div id="shift_timings_header" class="p-2 border bg-light d-inline-block rounded px-4">
                        <span class="mx-3"><strong>Shift 1:</strong> <span id="s1_time"></span></span>
                        <span class="mx-3"><strong>Shift 2:</strong> <span id="s2_time"></span></span>
                    </div>
                </div>

                <div class="table-responsive mt-4">
                    <table class="table table-bordered">
                        <thead class="bg-dark text-black text-center">
                            <tr>
                                <th width="20%">Date</th>
                                <th width="20%">Day</th>
                                <th>Subject</th>
                                <th width="15%">Shift</th>
                            </tr>
                        </thead>
                        <tbody id="scheduleDetailBody" class="text-center">
                            </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printSchedule()">
                    <i class="fa fa-print mr-2"></i> Print Date Sheet
                </button>
            </div>
        </div>
    </div>
</div>





<!----------------------------------------------------------------->


<script>
   $(document).ready(function() {
    // Listen for changes on all relevant filters
    $('#classes, select[name="medium"], #stream, #side').on('change', function() {
        fetchSubjects();
    });

    function fetchSubjects() {
        const clientSlug = "{{ $client }}";
        const classValues = $('#classes').val(); // selectpicker multiple returns an array
        const medium = $('select[name="medium"]').val();
        const stream = $('#stream').val();
        const side = $('#side').val();

        // If no classes are selected, clear subjects and exit
        if (!classValues || classValues.length === 0) {
            window.availableSubjects = [];
            // Optional: Uncomment below to clear table if classes are deselected
            // $('#subjectsContainer').empty(); 
            return;
        }

        $.ajax({
            url: `/api/getSubjects/${clientSlug}`,
            method: 'GET',
            data: { 
                classes: classValues, // Controller expects 'classes' array
                medium: medium,
                stream: stream,
                side: side
            },
            beforeSend: function() {
                $('#addSubjectButton').prop('disabled', true)
                    .html('<i class="fa fa-spinner fa-spin mr-1"></i> Syncing...');
            },
            success: function(subjects) {
                // Store subjects globally for the 'Add' button
                window.availableSubjects = subjects;
                console.log("Fetched " + subjects.length + " subjects for classes: " + classValues.join(', '));
            },
            error: function(err) {
                console.error("Subject Fetch Error:", err);
            },
            complete: function() {
                $('#addSubjectButton').prop('disabled', false)
                    .html('<i class="fa fa-plus-circle mr-1"></i> Add Subject');
            }
        });
    }

    // Add Subject Button
// Add Subject Button (with Row Copying logic)
$('#addSubjectButton').click(function() {
    if (!window.availableSubjects || window.availableSubjects.length === 0) {
        alert("Please select classes first.");
        return;
    }

    let $container = $('#subjectsContainer');
    let $lastRow = $container.find('tr:last');

    if ($lastRow.length > 0) {
        // --- COPY MODE ---
        // Clone the last row
        let $newRow = $lastRow.clone();

        // Reset the subject dropdown to empty (so they don't add the same subject twice)
        $newRow.find('select[name="subject_slug[]"]').val('');
        
        // Keep the other values (Grading, Max Marks, Date, Shift) as is 
        // because usually, multiple subjects share the same date/shift.
        
        $container.append($newRow);
    } else {
        // --- FRESH ROW MODE (First row only) ---
        let options = '<option value="">-- Select Subject --</option>';
        window.availableSubjects.forEach(sub => {
            options += `<option value="${sub.subject_slug}">${sub.subject_name}</option>`;
        });

        let freshRow = `
            <tr>
                <td>
                    <select name="subject_slug[]" class="form-control custom-select" required>
                        ${options}
                    </select>
                </td>
                <td>
                    <select name="grading[]" class="form-control custom-select">
                        <option value="YES">YES</option>
                        <option value="NO" selected>NO</option>
                    </select>
                </td>
                <td><input type="number" name="theory_marks[]" class="form-control" placeholder="100" required></td>
                <td><input type="date" name="exam_date[]" class="form-control" required></td>
                <td>
                    <select name="shift[]" class="form-control custom-select">
                        <option value="1">Shift 1</option>
                        <option value="2">Shift 2</option>
                    </select>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fa fa-times"></i></button>
                </td>
            </tr>
        `;
        $container.append(freshRow);
    }
});

    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
    });
    
    $('#examForm').on('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let subjects = [];

        // Loop through each row in the subjects table to build the array
        $('#subjectsContainer tr').each(function(index) {
            let row = $(this);
            subjects.push({
                subject: row.find('select[name="subject_slug[]"]').val(),
                is_grading: row.find('select[name="grading[]"]').val() === 'YES' ? 1 : 0,
                theory_marks: row.find('input[name="theory_marks[]"]').val(),
                date: row.find('input[name="exam_date[]"]').val(),
                shift: row.find('select[name="shift[]"]').val()
            });
        });

        // Convert the subjects array to a format Laravel can read as an input array
        subjects.forEach((sub, i) => {
            for (let key in sub) {
                formData.append(`subjects[${i}][${key}]`, sub[key]);
            }
        });

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if(response.success) {
                    alert(response.message);
                    location.reload(); // Refresh to see changes
                }
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON.errors || "Something went wrong";
                alert("Error: " + errorMsg);
            }
        });
    });
    
    
    //Fetch Exam
    function fetchRecentExams() {
    const clientSlug = "{{ $client }}";
    $.ajax({
        url: `/${clientSlug}/exam/exam_list`, // Adjust this to your actual route
        method: 'GET',
        success: function(response) {
            let rows = '';
            if (response.data && response.data.length > 0) {
                response.data.forEach(exam => {
                 // Inside fetchRecentExams success function, update the rows variable:
                        rows += `
                            <tr>
                                <td class="pl-3">
                                    <strong>${exam.exam_name}</strong><br>
                                    <small class="text-muted">${exam.start_date}</small>
                                </td>
                                <td>
                                    <span class="badge badge-light text-primary">${exam.for_classes}</span>
                                </td>
                              <td class="text-center">
                                
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-xs btn-outline-info view-schedule" data-id="${exam.id}" title="View Schedule">
                                            <i class="icon-copy fa fa-print" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="btn btn-xs btn-outline-primary edit-exam" data-id="${exam.id}" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-xs btn-outline-success duplicate-exam" data-id="${exam.id}" data-name="${exam.exam_name}" data-type="${exam.exam_type}" title="Duplicate">
                                            <i class="fa fa-copy"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                });
            } else {
                rows = '<tr><td colspan="3" class="text-center py-3">No exams found</td></tr>';
            }
            $('#examTable tbody').html(rows);
        },
        error: function(err) {
            console.error("Error fetching exams:", err);
        }
    });
}

// Call it on page load
fetchRecentExams();

//For Edit
// For Edit
$(document).on('click', '.edit-exam', function() {
    const examId = $(this).data('id');
    const clientSlug = "{{ $client }}";
    
    $.ajax({
        url: `/api/getDetailExamShedule/${clientSlug}`,
        method: 'GET',
        data: { exam_id: examId },
        success: function(response) {
            if (response.success) {
                const exam = response.exam;
                const schedule = response.schedule;

                // --- 1. PATCH BASIC INFORMATION ---
                $('#exam_id').val(exam.id);
                $('#exam_name').val(exam.exam_name);
                $('select[name="exam_type"]').val(exam.exam_type);
                $('select[name="status"]').val(exam.status);
                $('select[name="medium"]').val(exam.medium);
                $('#stream').val(exam.stream);
                $('#side').val(exam.side);
                $('#section').val(exam.section);
                $('#start_date').val(exam.start_date);
                $('#end_date').val(exam.end_date);
                $('select[name="board"]').val(exam.board);

                // --- 2. PATCH GLOBAL SETTINGS ---
                $('input[name="shift1_start_time"]').val(exam.shift1_start_time);
                $('input[name="shift1_end_time"]').val(exam.shift1_end_time);
                $('input[name="shift2_start_time"]').val(exam.shift2_start_time);
                $('input[name="shift2_end_time"]').val(exam.shift2_end_time);
                $('input[name="total_marks"]').val(exam.total_marks);

                // --- 3. PATCH MULTI-SELECT CLASSES ---
                if (exam.for_classes) {
                    let classArray = exam.for_classes.split(',');
                    $('#classes').selectpicker('val', classArray);
                }

                // --- 4. FETCH VALID SUBJECTS THEN BUILD TABLE ---
                // We fetch the subject list first to ensure the dropdowns have options
                $.ajax({
                    url: `/api/getSubjects/${clientSlug}`,
                    method: 'GET',
                    data: { 
                        classes: exam.for_classes.split(','), 
                        medium: exam.medium, 
                        stream: exam.stream, 
                        side: exam.side 
                    },
                    success: function(availableSubjects) {
                        window.availableSubjects = availableSubjects;
                        $('#subjectsContainer').empty();

                        schedule.forEach(item => {
                            let options = '<option value="">-- Select Subject --</option>';
                            availableSubjects.forEach(sub => {
                                let isSelected = (sub.subject_slug === item.subject_slug) ? 'selected' : '';
                                options += `<option value="${sub.subject_slug}" ${isSelected}>${sub.subject_name}</option>`;
                            });

                            let row = `
                                <tr>
                                    <td><select name="subject_slug[]" class="form-control" required>${options}</select></td>
                                    <td>
                                        <select name="grading[]" class="form-control">
                                            <option value="YES" ${item.is_grading == 1 ? 'selected' : ''}>YES</option>
                                            <option value="NO" ${item.is_grading == 0 ? 'selected' : ''}>NO</option>
                                        </select>
                                    </td>
                                    <td><input type="number" name="theory_marks[]" class="form-control" value="${item.theory_marks}"></td>
                                    <td><input type="date" name="exam_date[]" class="form-control" value="${item.date}"></td>
                                    <td>
                                        <select name="shift[]" class="form-control">
                                            <option value="1" ${item.shift == 1 ? 'selected' : ''}>Shift 1</option>
                                            <option value="2" ${item.shift == 2 ? 'selected' : ''}>Shift 2</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fa fa-times"></i></button>
                                    </td>
                                </tr>`;
                            $('#subjectsContainer').append(row);
                        });

                        // Update Button Text
                        $('#submitButton').text('Update Exam Settings').removeClass('btn-primary').addClass('btn-warning');
                        $('html, body').animate({ scrollTop: 0 }, 500);
                    }
                });
            }
        }
    });
});

function loadSubjectsThenSchedule(examId, classes, medium, stream, side) {
    const clientSlug = "{{ $client }}";

    // Step A: Load the list of valid subjects into window.availableSubjects
    $.ajax({
        url: `/api/getSubjects/${clientSlug}`,
        method: 'GET',
        data: { classes: classes, medium: medium, stream: stream, side: side },
        success: function(subjects) {
            window.availableSubjects = subjects; // Now the dropdown data is ready

            // Step B: Now fetch the specific schedule for this exam
            const scheduleUrl = `https://sniic.in/api/getExamShedule/${clientSlug}?exam_id=${examId}`;
            $.get(scheduleUrl, function(response) {
                if (response.success && response.data) {
                    $('#subjectsContainer').empty();

                    response.data.forEach(item => {
                        // Generate options using the freshly loaded window.availableSubjects
                        let options = '<option value="">-- Select Subject --</option>';
                        window.availableSubjects.forEach(sub => {
                            // Match by name or slug
                            let isSelected = (sub.subject_name === item.subjects || sub.subject_slug === item.subjects) ? 'selected' : '';
                            options += `<option value="${sub.subject_slug}" ${isSelected}>${sub.subject_name}</option>`;
                        });

                        let newRow = `
                            <tr>
                                <td><select name="subject_slug[]" class="form-control" required>${options}</select></td>
                                <td>
                                    <select name="grading[]" class="form-control">
                                        <option value="YES" ${item.is_grading == 1 ? 'selected' : ''}>YES</option>
                                        <option value="NO" ${item.is_grading != 1 ? 'selected' : ''}>NO</option>
                                    </select>
                                </td>
                                <td><input type="number" name="theory_marks[]" class="form-control" value="${item.theory_marks || 100}"></td>
                                <td><input type="date" name="exam_date[]" class="form-control" value="${item.date}"></td>
                                <td>
                                    <select name="shift[]" class="form-control">
                                        <option value="1" ${item.shift == "1" ? 'selected' : ''}>Shift 1</option>
                                        <option value="2" ${item.shift == "2" ? 'selected' : ''}>Shift 2</option>
                                    </select>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fa fa-times"></i></button>
                                </td>
                            </tr>`;
                        $('#subjectsContainer').append(newRow);
                    });

                    // Update UI State
                    $('#submitButton').text('Update Exam').removeClass('btn-primary').addClass('btn-warning');
                    $('html, body').animate({ scrollTop: $("#examForm").offset().top - 20 }, 500);
                }
            });
        }
    });
}


$(document).on('click', '.duplicate-exam', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');
    const type = $(this).data('type');

    // Populate modal fields
    $('#dup_original_id').val(id);
    $('#dup_exam_name').val(name + " (Copy)");
    $('#dup_exam_type').val(type);

    // Show modal
    $('#duplicateModal').modal('show');
});



// A. Open Modal Logic
$(document).on('click', '.duplicate-exam', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');
    const type = $(this).data('type');

    // Set values into the form inside the modal
    $('#dup_original_id').val(id);
    $('#dup_exam_name').val(name + " (Copy)");
    $('#dup_exam_type').val(type);

    // Show your modal
    $('#duplicateExamModal').modal('show');
});

// B. Submit Logic (Based on your preferred version)
$('#duplicateExamSubmit').on('click', function () {
    let $btn = $(this);
    let formData = $('#duplicateExamForm').serialize();

    $.ajax({
        // Updated to match your client-slug route pattern
        url: "/{{ $client }}/exam/duplicate", 
        type: "POST",
        data: formData + '&_token={{ csrf_token() }}',
        beforeSend: function() {
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
        },
        success: function (res) {
            if (res.success) {
                toastr.success(res.message, 'Success');
                $('#duplicateExamModal').modal('hide');
                
                // Refresh your exam list
                if (typeof fetchData === "function") fetchData(); 
                if (typeof fetchRecentExams === "function") fetchRecentExams();
            }
        },
        error: function (err) {
            let errorMsg = (err.responseJSON && err.responseJSON.errors) ? 
                           JSON.stringify(err.responseJSON.errors) : 
                           'Something went wrong';
            toastr.error(errorMsg, 'Error');
        },
        complete: function() {
            $btn.prop('disabled', false).html('<i class="fa fa-copy mr-1"></i> Create Duplicate');
        }
    });
});


// 1. Fetch and Display Schedule
$(document).on('click', '.view-schedule', function() {
    const examId = $(this).data('id');
    const clientSlug = "{{ $client }}";

    // Helper: Format Time to 12-hour AM/PM
    const formatTimeAMPM = (timeString) => {
        if (!timeString) return 'N/A';
        let [hours, minutes] = timeString.split(':');
        let ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12 || 12;
        return `${hours}:${minutes} ${ampm}`;
    };

    // Helper: Format Date to dd-mm-yyyy
    const formatDate = (dateString) => {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        // Use padStart to ensure leading zeros for days and months
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0'); 
        const year = date.getFullYear();
        return `${day}-${month}-${year}`;
    };

    $.ajax({
        url: `/api/getDetailExamShedule/${clientSlug}`,
        method: 'GET',
        data: { exam_id: examId },
        success: function(response) {
            if (response && response.success && response.exam) {
                const exam = response.exam;
                const rawSchedule = response.schedule || [];

                // 1. Populate Headers
                $('#sched_exam_name').text(exam.exam_name);
                $('#sched_exam_meta').text(`Classes: ${exam.class_names} | Session: ${exam.session}`);
                $('#s1_time').text(`${formatTimeAMPM(exam.shift1_start_time)} to ${formatTimeAMPM(exam.shift1_end_time)}`);
                $('#s2_time').text(`${formatTimeAMPM(exam.shift2_start_time)} to ${formatTimeAMPM(exam.shift2_end_time)}`);

                // 2. Group subjects by Date and Shift
                const grouped = rawSchedule.reduce((acc, curr) => {
                    // We keep the original date in the key for correct sorting, 
                    // but format it inside the object for display.
                    const key = `${curr.date}_${curr.shift}`;
                    if (!acc[key]) {
                        acc[key] = { 
                            ...curr, 
                            display_date: formatDate(curr.date), // Store formatted date
                            subjects: [] 
                        };
                    }
                    
                    let cleanName = curr.subject_slug.replace(/_/g, ' ');
                    acc[key].subjects.push(cleanName);
                    return acc;
                }, {});

                // 3. Generate Rows
                let rows = '';
                const sortedKeys = Object.keys(grouped).sort(); 

                if (sortedKeys.length > 0) {
                    sortedKeys.forEach(key => {
                        const item = grouped[key];
                        rows += `
                            <tr>
                                <td><strong>${item.display_date}</strong></td>
                                <td class="text-uppercase">${item.exam_day || ''}</td>
                                <td class="text-left pl-4 font-weight-bold">
                                    ${item.subjects.join(' / ')}
                                </td>
                                <td>${item.shift}</td>
                            </tr>`;
                    });
                } else {
                    rows = '<tr><td colspan="4" class="text-center">No schedule found.</td></tr>';
                }

                $('#scheduleDetailBody').html(rows);
                $('#viewScheduleModal').modal('show');
            }
        }
    });
});


// Highlight the row when any action button is clicked
$(document).on('click', '#examTable .btn', function() {
    // 1. Remove highlight from all rows in the table
    $('#examTable tbody tr').removeClass('table-active-highlight');
    
    // 2. Add highlight to the parent row of the clicked button
    $(this).closest('tr').addClass('table-active-highlight');
});

// Optional: Reset highlight when "Cancel" is clicked
$('#cancelButton').on('click', function() {
    $('#examTable tbody tr').removeClass('table-active-highlight');
    $('#examForm')[0].reset();
    $('#submitButton').text('Save Exam').removeClass('btn-warning').addClass('btn-primary');
});


});

function printSchedule() {
    const clientSlug = "{{ $client }}";
    const apiBase = "https://sniic.in/";

    $.ajax({
        url: `${apiBase}api/getSchoolInfo/${clientSlug}`,
        method: 'GET',
        success: function(response) {
            if (response.status === "success") {
                const school = response.school;
                const printContents = document.getElementById('printableSchedule').innerHTML;
                const printWindow = window.open('', '_blank', 'height=900,width=1000');

                const schoolHeader = `
                    <div style="display: flex; align-items: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; position: relative; z-index: 2;">
                        <div style="flex: 0 0 100px;">
                            <img src="${apiBase}${school.logo}" style="width: 100px; height: auto;">
                        </div>
                        <div style="flex: 1; text-align: center; padding-right: 100px;">
                            <h1 style="margin: 0; font-size: 26px; text-transform: uppercase; font-weight: bold;">${school.school_name}</h1>
                            <p style="margin: 2px 0; font-size: 14px; font-weight: 500;">${school.address}, ${school.city}, ${school.state} - ${school.zip}</p>
                            <p style="margin: 2px 0; font-size: 14px;">Contact: ${school.mobile_no} | Email: ${school.email}</p>
                        </div>
                    </div>
                `;

                const principalSignImg = school.principal_sign 
                    ? `<img src="${apiBase}${school.principal_sign}" style="height: 70px; width: auto; display: block; margin: 0 auto;">` 
                    : `<div style="height: 70px;"></div>`;

                const schoolFooter = `
                    <div style="margin-top: 50px; display: flex; justify-content: flex-end; position: relative; z-index: 2;">
                        <div style="text-align: center;">
                            ${principalSignImg}
                            <p style="border-top: 1px solid #000; width: 200px; padding-top: 5px; font-weight: bold; font-size: 16px;">Principal Signature</p>
                        </div>
                    </div>
                `;

                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Official Date Sheet</title>
                            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
                            <style>
                                body { 
                                    padding: 30px; 
                                    font-family: 'Times New Roman', Times, serif; 
                                    background-color: white !important;
                                }

                                /* Watermark Positioning - Logo ko thoda upar kiya (top: 45%) */
                                #watermark {
                                    position: fixed;
                                    top: 30%; 
                                    left: 50%;
                                    transform: translate(-50%, -50%);
                                    opacity: 0.12;
                                    z-index: 0;
                                    width: 80%; 
                                    text-align: center;
                                    pointer-events: none;
                                }
                                #watermark img { width: 550px; height: auto; }

                                /* Table Styling */
                                .table, .table td, #content-wrapper {
                                    background-color: transparent !important;
                                }

                                /* Header Text White and Background Dark */
                                .table thead th {
                                    background-color: #333 !important; 
                                    color: white !important;
                                    border: 2px solid #000 !important;
                                    text-align: center;
                                    -webkit-print-color-adjust: exact;
                                }

                                .table-bordered td {
                                    border: 2px solid #000 !important;
                                    background-color: transparent !important;
                                }

                                #content-wrapper {
                                    position: relative;
                                    z-index: 2;
                                }

                                @media print {
                                    #watermark { -webkit-print-color-adjust: exact; }
                                    .table thead th { 
                                        background-color: #333 !important; 
                                        color: white !important; 
                                    }
                                }
                            </style>
                        </head>
                        <body>
                            <div id="watermark">
                                <img src="${apiBase}${school.logo}">
                            </div>
                            <div id="content-wrapper">
                                ${schoolHeader}
                                ${printContents}
                                ${schoolFooter}
                            </div>
                        </body>
                    </html>
                `);

                printWindow.document.close();
                printWindow.focus();

                setTimeout(function() {
                    printWindow.print();
                    printWindow.close();
                }, 1000);
            }
        }
    });
}
</script>
@endsection