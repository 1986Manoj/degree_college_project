@extends('layouts.dashboardapp')

@section('content')
    <style>
        .highlight {
            background-color: #d1ecf1;
            /* A light blue background */
            color: #0c5460;
            /* Darker text color */
        }
  
    /* CSS to ensure table looks good on paper */
    @media print {
        #printableArea {
            padding: 0 !important;
            margin: 0 !important;
        }
        table {
            width: 100% !important;
            border: 1px solid #000 !important;
        }
        th, td {
            border: 1px solid #000 !important;
            padding: 10px !important;
        }
    }
</style>

    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Create Exams</h4>
                </div>
                <div class="pull-right">
                    <h6 class="text-blue h6" id="date_sheet" data-toggle="modal" data-target="#bd-example-modal-lg"
                        style="display:none;">Print Exam Date Sheet &nbsp;<i class="icon-copy fi-print"></i></h6>
                </div>
            </div>

            <div class="row">
                <!-- Form Section on the left (9 columns) -->
                <div class="col-md-9 col-sm-12">
                    <form id="examForm" method="POST" action="{{ route('exams.store', ['client' => $client]) }}">
                        @csrf

                        <!-- Exam Details (Basic Info) -->
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label>Exam Name</label>
                                    <input id="exam_id" type="hidden" name="exam_id" class="form-control">
                                    <input id="exam_name" type="text" name="exam_name" required class="form-control">
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label>Exam Type</label>
                                    <select name="exam_type" class="form-control">
                                        @foreach (config('constants.Exam_TYPE', []) as $exams)
                                            <option value='{{ $exams['value'] }}'>{{ $exams['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value='ACTIVE'>ACTIVE</option>
                                        <option value='INACTIVE'>INACTIVE</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Class & Board Info -->
                        <div class="row">
                            <div class="col-md-2 col-sm-12">
                                <div class="form-group">
                                    <label>Class</label>
                                    <select name="classes[]" id='classes' class="selectpicker form-control" multiple data-size="5"
                                        data-style="btn-outline-secondary" data-actions-box="true">
                                        @foreach ($schoolclasses as $class)
                                            <option value='{{ $class->class_slug }}'>{{ $class->class_name }}</option>
                                        @endforeach
                                    </select>

                                    @error('classes')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            
                            
                         <div class="col-md-2 col-sm-12">
                            <div class="form-group">
                                <label>Section</label>
                              <select name="section" id="section" class="form-control">
                                    @foreach ($sections as $section)
                                        <option value='{{ $section['value'] }}'>
                                            {{ $section['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label>Medium</label>
                                  <select name="medium" class="form-control" required>
                                    @foreach ($mediums as $medium)
                                        <option value='{{ $medium['value'] }}'
                                            @if (old('medium') == $medium['value']) selected @endif>{{ $medium['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label>Stream</label>
                               <select name="stream" id="stream" class="form-control">
                                    @foreach ($streams as $stream)
                                        <option value='{{ $stream['value'] }}'>{{ $stream['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label>Side</label>
                               <select name="side" id="side" class="form-control">
                                    @foreach ($sides as $side)
                                        <option value='{{ $side['value'] }}'
                                            @if (old('side') == $side['value']) selected @endif>{{ $side['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>


                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label>Board</label>
                                    <select name="board" class="form-control">
                                        @foreach (config('constants.BOARDS') as $group)
                                            <option value="{{ $group['value'] }}"
                                                {{ $group['value'] == 'UPMSP' ? 'selected' : '' }}>
                                                {{ $group['label'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-2 col-sm-12">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input id="start_date" type="date" name="start_date" required class="form-control">
                                </div>
                            </div>

                            <div class="col-md-2 col-sm-12">
                                <div class="form-group">
                                    <label>End Date</label>
                                    <input id="end_date" type="date" name="end_date" required class="form-control">
                                </div>
                            </div>
                            
                            
                              <div class="col-md-2 col-sm-12">
                                <div class="form-group">
                                    <label>Shift1 Start Time</label>
                                    <input id="shift1_start_time" type="time" name="shift1_start_time" required class="form-control">
                                </div>
                            </div>
                            
                            <div class="col-md-2 col-sm-12">
                                <div class="form-group">
                                    <label>Shift1 End Time</label>
                                    <input id="shift1_end_time" type="time" name="shift1_end_time" required class="form-control">
                                </div>
                            </div>
                            
                                    
                              <div class="col-md-2 col-sm-12">
                                <div class="form-group">
                                    <label>Shift2 Start Time</label>
                                    <input id="shift2_start_time" type="time" name="shift2_start_time" required class="form-control">
                                </div>
                            </div>
                            
                            <div class="col-md-2 col-sm-12">
                                <div class="form-group">
                                    <label>Shift2 End Time</label>
                                    <input id="shift2_end_time" type="time" name="shift2_end_time" required class="form-control">
                                </div>
                            </div>
                            
                               <div class="col-md-2 col-sm-12">
                                <div class="form-group">
                                    <label>Total Marks</label>
                                    <input id="total_marks" type="number" name="total_marks" required class="form-control">
                                </div>
                            </div>
                            
                            
                            

                        </div>
                        <div class="row" id="subject_detail_section">
                            <div class="col-md-12 col-sm-12">
                                <!-- Dynamic Subform for Adding Subjects -->
                                <h5 class="mt-4">Subjects Included in this Exam</h5>
                                <table class="table table-bordered" id="subjectsTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 300px;">Subject</th>
                                            <th>Grading System</th>
                                            <th style="width: 100px;">Theory Marks</th>
                                            <th style="width: 100px;">Practical Marks</th>
                                            <th>Date</th>
                                            <!--<th>Start Time</th>-->
                                            <!--<th>End Time</th>-->
                                               <th>Shift</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="subjectsContainer">
                                        <!-- Dynamic rows will be added here -->
                                    </tbody>
                                </table>

                                <button type="button" class="btn btn-success" id="addSubjectButton">Add Subject</button>
                            </div>
                        </div>
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary mt-2" id="submitButton">Add Exam</button>
                            <button type="button" class="btn btn-secondary mt-2" id="cancelButton">Cancel</button>
                        </div>

                    </form>
                </div>

                <div class="col-md-3 col-sm-12">
                    <table class="table" id="examTable">
                        <thead>
                            <tr>
                                <th>Exam Name</th>
                                <th>For Classes</th>
                                <!--<th>Start Date</th>-->
                                <th>Duplicate</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Optional: Adjust button size or styling */
        .moveUpButton,
        .moveDownButton {
            font-size: 24px;
            /* Adjust size of icons */
        }

        .subject-select {
            min-width: 150px;
            /* Minimum width for select dropdown */
        }

        .centered {
            text-align: center;
            /* Center align the text */
        }
    </style>

    <script>
$(document).ready(function () {

    var client = "{{ $client }}";
    let subjectIndex = 0;
    var selectedRow = null;

    /*-----------------------------------
     SUBMIT FORM (AJAX)
    -----------------------------------*/
   $('#examForm').on('submit', function (e) {
    e.preventDefault();
    $('#loader').show();

    let examId = $('#exam_id').val();

    // Serialize the form data
    let formData = $(this).serializeArray();

    // Push exam ID if present
    if (examId) formData.push({ name: 'exam_id', value: examId });

    // Add shift times explicitly from the input fields
    formData.push(
        { name: 'shift1_start_time', value: $('#shift1_start_time').val() },
        { name: 'shift1_end_time', value: $('#shift1_end_time').val() },
        { name: 'shift2_start_time', value: $('#shift2_start_time').val() },
        { name: 'shift2_end_time', value: $('#shift2_end_time').val() },
        { name: 'total_marks', value: $('#total_marks').val() }
    );

    $.ajax({
        url: $(this).attr('action'),
        type: 'POST',
        data: $.param(formData),
        success: function (res) {
            toastr.success(res.message, 'Success');
            resetForm();
            fetchData();
            $('#loader').hide();
        },
        error: function () { $('#loader').hide(); }
    });
});


    /*-----------------------------------
     SUBJECT OPTIONS
    -----------------------------------*/
    var subjectsOptions = ` 
        <option value="">--Select--</option>
        @foreach ($subjects as $subject)
            <option value="{{ $subject->slug }}">{{ $subject->subject_name }}</option>
        @endforeach
    `;

    /*-----------------------------------
     ADD SUBJECT ROW
    -----------------------------------*/
    $('#addSubjectButton').on('click', function () {

        let firstRowTheory = '';
        let firstRowPractical = '';
        let firstRowDate = '';

        if ($('#subjectsContainer tr:first').length) {
            let firstRow = $('#subjectsContainer tr:first');
            firstRowTheory = firstRow.find('input[name$="[theory_marks]"]').val();
            firstRowPractical = firstRow.find('input[name$="[practical_marks]"]').val();
            firstRowDate = firstRow.find('input[name$="[date]"]').val();
        }

        let newRow = `
        <tr>
            <td>
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-link moveUpButton me-2">
                        <i class="icon-copy fi-arrow-up"></i>
                    </button>
                    <button type="button" class="btn btn-link moveDownButton me-2">
                        <i class="icon-copy fi-arrow-down"></i>
                    </button>
                    <select name="subjects[${subjectIndex}][subject]" class="form-control subject-select">
                        ${subjectsOptions}
                    </select>
                </div>
            </td>

            <td>
                <select name="subjects[${subjectIndex}][is_grading]" class="form-control">
                    <option value="0">No</option>
                    <option value="1">Yes</option>
                </select>
            </td>

            <td>
                <input type="number" name="subjects[${subjectIndex}][theory_marks]" class="form-control" value="${firstRowTheory}" required>
            </td>

            <td>
                <input type="number" name="subjects[${subjectIndex}][practical_marks]" class="form-control" value="${firstRowPractical}" required>
            </td>

            <td>
                <input type="date" name="subjects[${subjectIndex}][date]" class="form-control" value="${firstRowDate}" required>
            </td>

            <td>
                <select name="subjects[${subjectIndex}][shift]" class="form-control">
                    <option value="1" selected>SHIFT1</option>
                    <option value="2">SHIFT2</option>
                </select>
            </td>

            <td>
                <button type="button" class="btn btn-danger removeSubjectButton">Remove</button>
            </td>
        </tr>`;

        $('#subjectsContainer').append(newRow);
        subjectIndex++;
        refreshElements();
    });

    /*-----------------------------------
     EVENT HELPERS
    -----------------------------------*/
    function refreshElements() {
        attachEventListeners();
    }

    function attachEventListeners() {

        $('.removeSubjectButton').off().on('click', function () {
            $(this).closest('tr').remove();
        });

        $('.moveUpButton').off().on('click', function () {
            let row = $(this).closest('tr');
            row.prev().before(row);
        });

        $('.moveDownButton').off().on('click', function () {
            let row = $(this).closest('tr');
            row.next().after(row);
        });
    }

    /*-----------------------------------
     RESET FORM
    -----------------------------------*/
    function resetForm() {
        $('#examForm')[0].reset();
        $('#subjectsContainer').empty();
        $('#exam_id').val('');
        subjectIndex = 0;
        $('#submitButton').text('Add Exam');
    }

    /*-----------------------------------
     DATA TABLE
    -----------------------------------*/
    var dataTable = $('#examTable').DataTable({
        searching: false,
        paging: false,
        info: false,
        // order: [[1, 'desc']]
    });

    var dateSheetTable = $('#dateSheetTable').DataTable({
        searching: false,
        paging: false,
        info: false,
        ordering: false
    });

    fetchData();

function fetchData() {
    $.get("/" + client + "/exam/exam_list", function (res) {
        dataTable.clear();
        $('#date_sheet').hide();

        $.each(res.data, function (i, exam) {
            let row = dataTable.row.add([
                exam.exam_name,
                exam.for_classes,
                `<button type="button" class="btn btn-info btn-sm duplicateExamBtn" data-exam-id="${exam.id}">Duplicate</button>`
            ]).draw(false).node();

            $(row).on('click', function () {
                fetchExamDetails(exam.id);
                fetchExamSchedule(exam.id);
                highlightSelectedRow($(this));
            });
        });
    });
}


// Delegated click event for dynamically added buttons
$('#examTable').on('click', '.duplicateExamBtn', function () {
    let examId = $(this).data('exam-id');
    $('#original_exam_id').val(examId);
    $('#duplicate_exam_name').val('');
    $('#duplicate_exam_type').val('');
    $('#duplicateExamModal').modal('show');
});



$('#duplicateExamSubmit').on('click', function () {
    let formData = $('#duplicateExamForm').serialize();

    $.ajax({
        url: "/{{ $client }}/exam/duplicate", // Create a new route in Laravel
        type: "POST",
        data: formData + '&_token={{ csrf_token() }}',
        success: function (res) {
            if (res.success) {
                toastr.success(res.message, 'Success');
                $('#duplicateExamModal').modal('hide');
                fetchData(); // Refresh exam list
            }
        },
        error: function (err) {
            toastr.error(err.responseJSON.message || 'Something went wrong');
        }
    });
});



    /*-----------------------------------
     FETCH EXAM DETAILS (EDIT)
    -----------------------------------*/
    function fetchExamDetails(examId) {

        $('#loader').show();

        $.get("/" + client + "/exam/" + examId + "/details", function (res) {

            if (!res.success) return;
            
            

            $('#exam_id').val(res.exam.exam_id);
            $('#exam_name').val(res.exam.exam_name);
            $('select[name="exam_type"]').val(res.exam.exam_type);
            $('select[name="status"]').val(res.exam.status);
            $('select[name="board"]').val(res.exam.board);
            $('input[name="start_date"]').val(res.exam.start_date);
            $('input[name="end_date"]').val(res.exam.end_date);
            $('select[name="section"]').val(res.exam.section);
            $('select[name="medium"]').val(res.exam.medium);
            $('select[name="stream"]').val(res.exam.stream);
            $('select[name="side"]').val(res.exam.side);
            // Disable fields if end_date is in the past
            const currentDate = new Date();
            const endDate = new Date(res.exam.end_date);
            
            $('#submitButton').text('Update');
            $('#print_exam_name').text(res.exam.exam_name);
            $('#print_for_class').text(res.exam.class_names);
            $('#print_shift1_timing').text(res.exam.shift1);
             $('#print_shift2_timing').text(res.exam.shift2);

            // Patch the classes multi-select field
            var forClasses = res.exam.for_classes.split(
                ','); // Split the string by commas into an array
            $('select[name="classes[]"]').val(
                forClasses); // Set the multi-select with the array values
            $('select[name="classes[]"]').selectpicker(
                'refresh'); // If using Bootstrap selectpicker
           
            $('#shift1_start_time').val(res.exam.shift1_start_time);
            $('#shift1_end_time').val(res.exam.shift1_end_time);
            $('#shift2_start_time').val(res.exam.shift2_start_time);
            $('#shift2_end_time').val(res.exam.shift2_end_time);
            $('#total_marks').val(res.exam.total_marks);

            $('#subjectsContainer').empty();

            $.each(res.exam.subjects, function (i, subject) {

                let row = `
                <tr>
                    <td>
                        <select name="subjects[${i}][subject]" class="form-control subject-select">
                            ${subjectsOptions.replace(
                                `value="${subject.subject_id}"`,
                                `value="${subject.subject_id}" selected`
                            )}
                        </select>
                    </td>

                    <td>
                        <select name="subjects[${i}][is_grading]" class="form-control">
                            <option value="0" ${subject.is_grading == 0 ? 'selected' : ''}>No</option>
                            <option value="1" ${subject.is_grading == 1 ? 'selected' : ''}>Yes</option>
                        </select>
                    </td>

                    <td>
                        <input type="number" name="subjects[${i}][theory_marks]" class="form-control" value="${subject.theory_max_marks}">
                    </td>

                    <td>
                        <input type="number" name="subjects[${i}][practical_marks]" class="form-control" value="${subject.practical_max_marks}">
                    </td>

                    <td>
                        <input type="date" name="subjects[${i}][date]" class="form-control" value="${subject.exam_date}">
                    </td>

                    <td>
                        <select name="subjects[${i}][shift]" class="form-control">
                            <option value="1" ${subject.shift === '1' ? 'selected' : ''}>SHIFT1</option>
                            <option value="2" ${subject.shift === '2' ? 'selected' : ''}>SHIFT2</option>
                        </select>
                    </td>

                    <td>
                        <button type="button" class="btn btn-danger removeSubjectButton">Remove</button>
                    </td>
                </tr>`;

                $('#subjectsContainer').append(row);
            });

            subjectIndex = res.exam.subjects.length;
            refreshElements();
            $('#loader').hide();
        });
    }

    /*-----------------------------------
     FETCH DATE SHEET
    -----------------------------------*/
    function fetchExamSchedule(examId) {

        $('#loader').show();

        $.get("/api/getExamShedule/" + client, { exam_id: examId }, function (res) {

            dateSheetTable.clear();

            $.each(res.data, function (i, s) {
                let startTime = s.shift === 'SHIFT1' ? $('#shift1_start_time').val() : $('#shift2_start_time').val();
                let endTime   = s.shift === 'SHIFT1' ? $('#shift1_end_time').val()   : $('#shift2_end_time').val();

                dateSheetTable.row.add([
                    formatDate(s.date),
                    s.exam_day,
                    s.subjects,
                    s.shift,
                ]).draw(false);
            });

            $('#loader').hide();
        });
    }

    /*-----------------------------------
     HELPERS
    -----------------------------------*/
    function highlightSelectedRow(row) {
        if (selectedRow) selectedRow.removeClass('highlight');
        row.addClass('highlight');
        selectedRow = row;
        $('#date_sheet').show();
    }

    function formatDate(date) {
        if (!date) return '';
        let p = date.split('-');
        return `${p[2]}-${p[1]}-${p[0]}`;
    }

});
</script>


    <!----------------------------------------------Date Sheet Modal ------------------------->
<div class="modal fade bs-example-modal-lg" id="bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Exam Date Sheet Preview</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            
            <div class="modal-body" id="printableArea" style="padding: 30px; font-family: 'Segoe UI', Arial, sans-serif;">
                <div style="display: flex; align-items: center; justify-content: center; border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 20px;">
                    <img src="{{ asset(getSchoolLogo($client)) }}" style="height: 100px; width: 100px; border-radius: 10px; margin-right: 20px;">
                    <div style="text-align: center;">
                        <h2 style="margin: 0; text-transform: uppercase; font-weight: bold; color: #000;">{{ getSchoolName($client) }}</h2>
                        <h6 style="margin: 5px 0; font-size: 14px;">{{ getSchoolAddress($client) }}</h6>
                        <h6 style="margin: 0; font-size: 14px; font-weight: bold;">Contact: {{ getSchoolContact($client) }}</h6>
                    </div>
                </div>

                <div style="text-align: center; margin-bottom: 20px;">
                    <h4 style="margin: 0; font-weight: bold; text-decoration: underline; text-transform: uppercase;">
                        <span id="print_exam_name"></span> - EXAMINATION ({{ getCurrentSession() }})
                    </h4>
                    
                    <div style="margin-top: 12px; display: flex; justify-content: center; gap: 30px; flex-wrap: wrap;">
                        <span style="font-size: 17px; font-weight: bold; border: 1px solid #ddd; padding: 5px 15px; border-radius: 5px; background: #f9f9f9;">
                            CLASS: <span id="print_for_class" style="color: #007bff;"></span>
                        </span>
                    </div>

                    <div style="margin-top: 15px; display: flex; justify-content: center; gap: 20px;">
                        <div style="padding: 8px 15px; border: 1px dashed #666; background: #fff;">
                            <strong style="color: #d9534f;">SHIFT 1:</strong> <span id="print_shift1_timing">--:--</span>
                        </div>
                        <div style="padding: 8px 15px; border: 1px dashed #666; background: #fff;">
                            <strong style="color: #5bc0de;">SHIFT 2:</strong> <span id="print_shift2_timing">--:--</span>
                        </div>
                    </div>
                </div>

                <table width="100%" border="1" id="dateSheetTable" style="border-collapse: collapse; text-align: center; font-size: 15px; margin-top: 10px;">
                    <thead style="background-color: #f2f2f2;">
                        <tr>
                            <th style="padding: 10px; border: 1px solid #000; width: 20%;">Date</th>
                            <th style="padding: 10px; border: 1px solid #000; width: 15%;">Day</th>
                            <th style="padding: 10px; border: 1px solid #000; width: 45%;">Subject</th>
                            <th style="padding: 10px; border: 1px solid #000; width: 20%;">Exam Shift</th>
                        </tr>
                    </thead>
                    <tbody style="font-weight: 500;">
                        </tbody>
                </table>

                <div style="margin-top: 60px; display: flex; justify-content: flex-end;">
                    <div style="text-align: center; width: 220px; position: relative;">
                        <img src="{{asset(getSchoolPrincipalSignatureByClass($client, 'TEN'))}}" width="150" height="150" style="display: block; margin: 0 auto -20px auto; position: relative; z-index: 1;">
                        <div style="border-top: 2px solid #000; padding-top: 5px; font-weight: bold; font-size: 16px; position: relative; z-index: 2;">
                            Principal Signature
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printLandscapeSheet()">
    <i class="fa fa-print"></i> Print Date Sheet
</button>
            </div>
        </div>
    </div>
</div>
    
  <div class="modal fade" id="duplicateExamModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Duplicate Exam</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="duplicateExamForm">
          <input type="hidden" name="original_exam_id" id="original_exam_id">
          <div class="form-group">
            <label>Exam Name</label>
            <input type="text" name="exam_name" id="duplicate_exam_name" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Exam Type</label>
            <select name="exam_type" id="duplicate_exam_type" class="form-control" required>
              @foreach (config('constants.Exam_TYPE', []) as $exams)
                <option value='{{ $exams['value'] }}'>{{ $exams['label'] }}</option>
              @endforeach
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" id="duplicateExamSubmit" class="btn btn-primary">Duplicate</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>


<script>
function printLandscapeSheet() {
    var content = document.getElementById('printableArea').innerHTML;
    var printWindow = window.open('', '', 'height=900,width=1200');

    printWindow.document.write('<html><head><title>Exam Schedule - Landscape</title>');
    printWindow.document.write('<style>');
    printWindow.document.write(`
        @page {
            size: A4 landscape;
            margin: 8mm; /* Balanced margin for printers */
        }
        
        body, html { 
            height: 100%;
            margin: 0; 
            padding: 0; 
            font-family: Arial, sans-serif;
            -webkit-print-color-adjust: exact !important; 
            print-color-adjust: exact !important;
        }

        /* The Main Container that forces 1-page layout */
        .landscape-wrapper {
            display: flex;
            flex-direction: column;
            height: 95vh; /* Uses full vertical height of the page */
            width: 100%;
        }

        /* 1. INCREASED HEADER */
        .school-header-box {
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 4px solid #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        #printableArea img {
            height: 110px !important; /* Larger Logo */
            width: 110px !important;
            margin-right: 25px !important;
        }

        h2 { font-size: 42px !important; margin: 0 !important; font-family: Algerian, serif !important; }
        h4 { font-size: 22px !important; margin: 5px 0 !important; }
        h6 { font-size: 16px !important; margin: 0 !important; }

        /* 2. EXPANDED TABLE */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            flex-grow: 1; /* Makes table expand to fill space */
            margin-bottom: 10px;
        }
        
        th, td { 
            border: 2px solid #000 !important; 
            padding: 8px !important; 
            text-align: center; 
            font-size: 18px !important; /* Larger text for readability */
        }

        th { background-color: #eee !important; font-weight: bold; }

        /* 3. SIGNATURE AT THE BOTTOM */
        .signature-container {
            margin-top: auto; /* Pushes to the absolute bottom */
            display: flex;
            justify-content: flex-end;
            padding-bottom: 10px;
        }

        .sig-box {
            text-align: center;
            width: 250px;
        }

        /* Watermark */
        .landscape-wrapper::before {
            content: "";
            position: fixed;
            top: 55%; left: 50%;
            transform: translate(-50%, -50%);
            width: 450px; height: 450px;
            background-image: url('${$('#printableArea img').first().attr('src')}');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            opacity: 0.1;
            z-index: -1;
        }
    `);
    printWindow.document.write('</style></head><body>');
    
    // We wrap your original content but strip existing inline margins that cause gaps
    printWindow.document.write('<div class="landscape-wrapper">');
    printWindow.document.write(content.replace(/margin-top:\s?50px/g, 'margin-top: 10px'));
    printWindow.document.write('</div>');
    
    printWindow.document.write('</body></html>');
    printWindow.document.close();

    setTimeout(function() {
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    }, 500);
}
</script>

@endsection
