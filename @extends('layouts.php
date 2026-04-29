@extends('layouts.dashboardapp')

@section('content')

<style>
    @media print {
        body * {
            visibility: hidden;
        }

        #prinAlltableContent,
        #prinAlltableContent * {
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

        /* Each student starts on a new page */
        .student-page {
            page-break-after: always;
            /* ensures new page after each student */
            border: 2px solid black;
            /* optional border */
            padding: 10px;
            margin: 0;
            box-sizing: border-box;
        }

        .student-page:last-child {
            page-break-after: auto;
            /* prevents blank last page */
        }

        table {
            border-collapse: collapse !important;
            width: 100%;
        }

        table,
        th,
        td {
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

        <!-- Filter Form -->
        <form action="{{ route('print.result', ['client' => $client, 'class' => $class]) }}" method="GET">
            <div class="row">
                <!-- Exam Type -->
                <div class="col-md-3">
                    <label>Exam Type</label>
                    <select name="exam_type" class="form-control">
                        <option value="">--Select--</option>
                        @foreach (config('constants.Exam_TYPE', []) as $exams)
                        <option value="{{ $exams['value'] }}" {{ request('exam_type') == $exams['value'] ? 'selected' : '' }}>
                            {{ $exams['label'] }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Class -->
                <div class="col-md-3">
                    <label>Class</label>
                    <select name="class" class="form-control">
                        <option value="">--Select--</option>
                        @foreach ($schoolclasses as $classItem)
                        <option value="{{ $classItem->class_slug }}" {{ request('class') == $classItem->class_slug ? 'selected' : '' }}>
                            {{ $classItem->class_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Section -->
                <div class="col-md-3">
                    <label>Section</label>
                    <select name="section" class="form-control">
                        @foreach ($sections as $section)
                        <option value="{{ $section['value'] }}" {{ request('section') == $section['value'] ? 'selected' : '' }}>
                            {{ $section['label'] }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Medium -->
                <div class="col-md-3">
                    <label>Medium</label>
                    <select name="medium" class="form-control">
                        @foreach ($mediums as $medium)
                        <option value="{{ $medium['value'] }}" {{ request('medium') == $medium['value'] ? 'selected' : '' }}>
                            {{ $medium['label'] }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Stream & Side -->
            <div class="row mt-3">
                <div class="col-md-3">
                    <label>Stream</label>
                    <select name="stream" class="form-control">
                        @foreach ($streams as $stream)
                        <option value="{{ $stream['value'] }}" {{ request('stream') == $stream['value'] ? 'selected' : '' }}>
                            {{ $stream['label'] }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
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

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Generate Result</button>
                </div>
            </div>
        </form>

        <!-- Printable Area -->
        <div id="prinAlltableContent">

            @foreach ($studentChunks as $chunkIndex => $chunk)
            <div class="student-group page-break">
                <h3 class="text-center my-3">Students Group {{ $chunkIndex + 1 }}</h3>

                @foreach ($chunk as $student)
                <div class="student-page">
                    <!-- School Header -->
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="width:10%; text-align:center; vertical-align:middle;">
                                <img src="{{ asset(getSchoolLogo($client)) }}" alt="Logo" style="max-width:150px; max-height:150px;">
                            </td>
                            <td style="text-align:center; vertical-align:top;">
                                <h1 style="margin:5px 0; font-family:Algerian, sans-serif; font-weight:700; font-size:60px;">
                                    {{ $school ? $school->school_name : '' }}
                                </h1>
                                <h6 style="margin:3px 0; font-size:22px;">{{ $school ? $school->address : '' }}</h6>
                                <h6 style="margin:3px 0; font-size:22px;">{{ $school ? $school->zip : '' }}</h6>
                                <h6 style="margin:3px 0; font-size:22px;">{{ $school ? $school->mobile_no : '' }}, {{ $school ? $school->email : '' }}</h6>
                            </td>
                            <td style="width:10%; text-align:center; vertical-align:middle;">
                                <img src="{{ asset(getSchoolLogo($client)) }}" alt="Logo" style="max-width:150px; max-height:150px;">
                            </td>
                        </tr>
                    </table>

                    <!-- Student Info -->
                    <table style="width:100%; border-collapse:collapse; border:1px solid black; margin-top:3px; margin-bottom:3px;">
                        <tr>
                            <!--<td style="padding:5px; font-weight:bold;">Roll No.: {{ $student->roll_no }}</td>-->
                            <td style="padding:5px; font-weight:bold;">Name: {{ $student->student_full_name }}</td>
                            <td style="padding:5px; font-weight:bold;">Class: {{ $student->schoolClass->class_name}} {{ $student->section}} {{ $student->side != 'ALL' ? '('.$student->side.')' : '' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:5px; font-weight:bold;">Father Name: {{ $student->father_name }}</td>
                            <td style="padding:5px; font-weight:bold;">Mother Name: {{ $student->mother_name }}</td>
                            <!--<td style="padding:5px; font-weight:bold;">-->
                            <!--    DOB: {{ \Carbon\Carbon::parse($student->dob)->format('d-m-Y') }}-->
                            <!--</td>-->
                        </tr>
                        <!--<tr>-->
                        <!--    <td style="padding:5px; font-weight:bold;" colspan="3">Address: {{ $student->address }}</td>-->
                        <!--</tr>-->
                    </table>



                    <!---------Report Section----------------------->
                    <table border="1" class="watermarked-table" style="width: 100%; border-collapse: collapse;margin-bottom: 3px;">
                        <tr style="font-weight: bold; height: 50px; background-color: gainsboro;">
                            <td colspan="10" style="text-align: center; font-size: 20px;">
                                QUARTERLY PROGRESS REPORT CARDD ( 2025-2026 )
                            </td>
                        </tr>
                    </table>
                    <!-------------End Report Section-------------------->



                    @php
                    // convenient shortcut for current student's exam data
                    $examData = $markssubjects[$student->roll_no] ?? ['subjects' => [], 'grand_total_max' => 0, 'grand_total_marks' => 0, 'percentage' => 0, 'rank' => '-'];
                    $subjectsForStudent = $examData['subjects'] ?? [];
                    @endphp

                    <table style="width: 100%; border-collapse: collapse; border: 1px solid black; margin-bottom: 10px;">
                        <thead>
                            <!-- Main Header Row -->
                            <tr style="background-color: #f2f2f2; text-align: center;">
                                <th rowspan="2" style="border: 1px solid black; padding: 8px;">Subject</th>

                                @foreach($subjectsForStudent as $subject)
                                @if(count($subject['subheaders']) > 0)
                                <th colspan="{{ count($subject['subheaders']) }}" style="border: 1px solid black; padding: 8px;">
                                    {{ trim(preg_replace('/oral/i', '', $subject['name'])) }}
                                </th>
                                @else
                                <th rowspan="2" style="border: 1px solid black; padding: 8px;">{{ $subject['name']  }}</th>
                                @endif
                                @endforeach

                                <th rowspan="2" style="border: 1px solid black; padding: 8px;">Grand Total</th>
                            </tr>

                            <!-- Subheader Row -->
                            <tr style="background-color: #f9f9f9; text-align: center;">
                                @foreach($subjectsForStudent as $subject)
                                @foreach($subject['subheaders'] as $subheader)
                                <th style="border: 1px solid black; padding: 8px;">{{ $subheader }}</th>
                                @endforeach
                                @endforeach
                            </tr>

                            <!-- Max Marks Row -->
                            <tr style="background-color: #e9e9e9; text-align: center;">
                                <th style="border: 1px solid black; padding: 8px;">Max Marks</th>
                                @foreach($subjectsForStudent as $subject)
                                @foreach($subject['max_marks'] as $mark)
                                <th style="border: 1px solid black; padding: 8px;">{{ $mark }}</th>
                                @endforeach
                                @endforeach
                                <th style="border: 1px solid black; padding: 8px;">
                                    {{ $examData['grand_total_max'] ?? collect($subjectsForStudent)->reduce(function($carry, $subject) {
                    return $carry + array_sum($subject['max_marks']);
                }, 0) }}
                                </th>
                            </tr>

                            <!-- Obtain Marks Row -->
                            <tr style="background-color: #fefefe; text-align: center;">
                                <th style="border: 1px solid black; padding: 8px;">Obtain Marks</th>
                                @foreach($subjectsForStudent as $subject)
                                @foreach($subject['marks'] as $mark)
                                <th style="border: 1px solid black; padding: 8px;">{{ $mark }}</th>
                                @endforeach
                                @endforeach
                                <th style="border: 1px solid black; padding: 8px;">
                                    {{ $examData['grand_total_marks'] ?? collect($subjectsForStudent)->reduce(function($carry, $subject) {
                    return $carry + array_sum($subject['marks']);
                }, 0) }}
                                </th>
                            </tr>

                            <!-- Percentage Row -->
                            <tr style="background-color: #f9f9f9; text-align: center; font-weight: bold;">
                                <th colspan="{{ collect($subjectsForStudent)->reduce(function($carry, $subject) {
                return $carry + max(1, count($subject['subheaders']));
            }, 0) + 1 }}" style="border: 1px solid black; padding: 8px; text-align: right;">
                                    Percentage
                                </th>
                                <th style="border: 1px solid black; padding: 8px;">
                                    {{ number_format($examData['percentage'] ?? 0, 2) }}%
                                </th>
                            </tr>

                            <!-- Rank Row -->
                            <tr style="background-color: #e9e9e9; text-align: center; font-weight: bold;">
                                <th colspan="{{ collect($subjectsForStudent)->reduce(function($carry, $subject) {
                return $carry + max(1, count($subject['subheaders']));
            }, 0) + 1 }}" style="border: 1px solid black; padding: 8px; text-align: right;">
                                    Rank in Class
                                </th>
                                <th style="border: 1px solid black; padding: 8px;">
                                    {{ $ranks[$student->roll_no ] ?? '-' }}
                                </th>
                            </tr>

                            <!-- Rank Row -->
                            <tr style="background-color: #e9e9e9; text-align: center; font-weight: bold;">
                                <th colspan="{{ collect($subjectsForStudent)->reduce(function($carry, $subject) {
                return $carry + max(1, count($subject['subheaders']));
            }, 0) + 1 }}" style="border: 1px solid black; padding: 8px; text-align: right;">
                                    Result
                                </th>
                                <th style="border: 1px solid black; padding: 8px;">

                                </th>
                            </tr>
                        </thead>
                    </table>

                    <h4>Total Marks by Subject</h4>
                    <div>
                        {!! $charts[$student->roll_no]->container() !!}
                    </div>
                    <center>
                        <br>
                        <br>
                        <br>
                        <br>
                        <table width="100%">
                            <tr>
                                <th><span style="margin-left:100px;">Checked By</span></th>
                                <th>Pricipal</th>
                            </tr>
                        </table>
                    </center>




                </div>
                <hr>
                @endforeach
            </div>
            @endforeach

        </div>

        {{-- ApexCharts Library --}}
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

        {{-- Render chart scripts --}}
        @foreach($students as $student)
        {!! $charts[$student->roll_no]->script() !!}
        @endforeach

        <!-- Print Button -->
        @if($students->count())
        <!-- Print All -->
        <button type="button" id="printAllBtn" onclick="printAll()" class="btn btn-success no-print mt-3">
            Print All Results
        </button>

        <!-- Inside each student card (place near top of .student-page) -->
        <button type="button" class="btn btn-primary btn-sm print-student no-print" data-roll="{{ $student->roll_no }}">
            Print This Student
        </button>

        @endif

    </div>
</div>

<script>
    function printAll() {
        // Clone the modal body content
        var printableContent = document.getElementById('prinAlltableContent').cloneNode(true);

        // Create a new window and append the cloned content
        var printWindow = window.open('', '_blank');
        printWindow.document.body.appendChild(printableContent);

        // Trigger the print functionality
        printWindow.print();
    }
</script>
@endsection