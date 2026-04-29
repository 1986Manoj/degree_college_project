@extends('layouts.dashboardapp')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    /* Ensure Select2 fits the height of your other form controls */
    .select2-container .select2-selection--multiple {
        min-height: 38px;
        border: 1px solid #ced4da;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        #prinAlltableContent, #prinAlltableContent * {
            visibility: visible;
        }

        #prinAlltableContent {
            position: absolute;
            left: 0;
            top: 0;
            width: 210mm;
            min-height: 297mm;
            padding: 10mm;
            margin: 0 auto;
            box-sizing: border-box;
            background: white;
        }

        .student-page {
            page-break-after: always;
            border: 2px solid black;
            padding: 10px;
            margin-bottom: 20px;
            box-sizing: border-box;
        }

        table {
            border-collapse: collapse !important;
            width: 100%;
        }

        table, th, td {
            border: 1px solid black !important;
            padding: 5px;
        }

        button {
            display: none;
        }
    }
</style>

<div class="row">
    <div class="col-md-12">
        <h4 class="text-blue h4">Print Result</h4>

        <form action="{{ route('print.new.result', ['client' => $client, 'class' => $class]) }}" method="GET">
            <div class="row">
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

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Classes</label>
                        <select id="class-select" name="class" class="form-control">
                            <option value="">Select Class</option>
                            @foreach ($classes as $class)
                                <option value='{{ $class->class_slug }}'>{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Section</label>
                        <select id="section-select" name="section" class="form-control">
                            <option value="">-Select-</option>
                            @foreach ($sections as $section)
                                <option value="{{ $section['value'] }}" {{ request('section') == $section['value'] ? 'selected' : '' }}>
                                    {{ $section['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2">
                    <label>Medium</label>
                    <select name="medium" id="medium" class="form-control">
                        <option value="All">All</option>
                        @foreach ($mediums as $medium)
                            <option value="{{ $medium['value'] }}" {{ request('medium') == $medium['value'] ? 'selected' : '' }}>
                                {{ $medium['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-2">
                    <label>Stream</label>
                    <select name="stream" class="form-control">
                        @foreach ($streams as $stream)
                            <option value="{{ $stream['value'] }}" {{ request('stream') == $stream['value'] ? 'selected' : '' }}>
                                {{ $stream['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Side</label>
                    <select name="side" class="form-control">
                        <option value="all" {{ request('side') == 'all' ? 'selected' : '' }}>All</option>
                        @foreach ($sides as $side)
                            <option value="{{ $side['value'] }}" {{ request('side') == $side['value'] ? 'selected' : '' }}>
                                {{ $side['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 col-sm-12">
                    <div class="form-group">
                        <label>Select Exams (Multiple)</label>
                        <select id="exam-select" name="exam_id[]" class="form-control select2" multiple="multiple">
                            </select>
                    </div>
                </div>

                <div class="col-md-2 d-flex align-items-end mb-3">
                    <button type="submit" class="btn btn-primary w-100">Generate Result</button>
                </div>

                <div class="col-md-2 d-flex align-items-end mb-3">
                    <button type="button" class="btn btn-success w-100">Download Topper List</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize Select2
        $('#exam-select').select2({
            placeholder: "Choose one or more exams",
            allowClear: true,
            width: '100%'
        });

        var client = "{{ $client }}";

        $('#class-select, #session, #medium').on('change', function() {
            var selectedClass = $('#class-select').val();
            var medium = $('#medium').val();
            var session = $('#session').val();

            if (selectedClass) {
                // Show loading state in Select2
                $('#exam-select').empty().append('<option disabled>Loading...</option>').trigger('change');

                $.ajax({
                    url: '/api/exam_list_by_class/' + client,
                    method: 'GET',
                    data: {
                        class: selectedClass,
                        session: session,
                        medium: medium,
                    },
                    success: function(response) {
                        $('#exam-select').empty(); // Clear existing options
                        
                        if (response && response.data && response.data.length > 0) {
                            response.data.forEach(function(exam) {
                                // Create a new option and append it
                                var newOption = new Option(exam.exam_name, exam.id, false, false);
                                $('#exam-select').append(newOption);
                            });
                        } else {
                            // If no exams, you might want to show a message
                            console.log("No exams found");
                        }
                        // Always trigger change to refresh Select2 UI
                        $('#exam-select').trigger('change');
                    },
                    error: function(xhr) {
                        console.error('Error fetching exams:', xhr);
                        $('#exam-select').empty().trigger('change');
                    }
                });
            } else {
                $('#exam-select').empty().trigger('change');
            }
        });
    });
</script>

@endsection