@extends('layouts.dashboardapp') 

@section('content')

<style>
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
        width: 100% !important;
        min-height: 297mm;
        padding: 5mm; /* Reduced padding to give more room */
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
        overflow: hidden; /* Prevents chart from bleeding out */
    }

    table {
        border-collapse: collapse !important;
        width: 100% !important;
    }

    table, th, td {
        border: 1px solid black !important;
        padding: 5px;
    }

    button {
        display: none;
    }

    /* Target the chart container specifically for print */
    .chart-container {
        width: 95% !important; 
        margin: 0 auto !important;
        max-width: 95% !important;
    }

    .apexcharts-canvas, .apexcharts-svg {
        width: 100% !important;
        height: auto !important;
    }
}
</style>

<div class="row">
    <div class="col-md-12">
        <h4 class="text-blue h4">Print Result UnitTest</h4>

        <div id="prinAlltableContent">

            @foreach ($students as $student)

            @php
                $isHighSchool = in_array($student->schoolClass->class_slug, ['9', '10', 'NINE', 'TEN', 'class-9', 'class-10']);
            @endphp

            <div class="student-page">

                {{-- School Header --}}
                <table style="width:100%; border-collapse: collapse;">
                    <tr>
                        <td style="width:10%; text-align:center; vertical-align:middle;">
                            <img src="{{ asset(getSchoolLogoByClass($client,$student->class)) }}" alt="Logo" style="max-width:150px; max-height:150px;">
                        </td>
                        <td style="text-align:center; vertical-align:top;">
                            <h1 style="margin:5px 0; font-family:Algerian, sans-serif; font-weight:700; font-size:60px;">
                                {{ getSchoolNameByClass($client, $student->class)}}
                            </h1>
                            <h6 style="margin:3px 0; font-size:24px;">{{ $school ? $school->address : '' }} {{ $school ? $school->zip : '' }}</h6>
                            <h6 style="margin:3px 0; font-size:24px;">{{ $school ? $school->mobile_no : '' }}, {{ $school ? $school->email : '' }}</h6>
                        </td>
                    </tr>
                </table>

                {{-- Student Info --}}
                <table style="width:100%; border-collapse:collapse; border:1px solid black; margin-top:3px; margin-bottom:3px; font-size:28px; line-height:1.2;">
                    <tr>
                        <td style="padding:4px 6px; font-weight:bold;">Roll No.: {{ $student->roll_no }}</td>
                    </tr>
                    <tr>
                        <td style="padding:4px 6px; font-weight:bold;">Name: {{ toTitleCase($student->student_full_name) }}</td>
                        <td style="padding:4px 6px; font-weight:bold;">Class: {{ $student->schoolClass->class_name }} {{ $student->section }}</td>
                    </tr>
                    <tr>
                        <td style="padding:4px 6px; font-weight:bold;">Father Name: Mr.{{ toTitleCase($student->father_name) }}</td>
                        <td style="padding:4px 6px; font-weight:bold;">Mother Name: Mrs.{{ toTitleCase($student->mother_name) }}</td>
                    </tr>
                </table>

                <table border="1" style="width:100%; border-collapse: collapse; margin-bottom:3px;">
                    <tr style="font-weight:bold; height:100px; background-color:gainsboro;">
                        <td colspan="10" style="text-align:center; font-size:40px;">
                            {{$selectedExam->exam_name}} PROGRESS REPORT CARD - {{getCurrentSession()}}
                        </td>
                    </tr>
                </table>

                {{-- Marks Table --}}
                <table border="1" style="width:100%; border-collapse: collapse; text-align:center; font-size:26px;">
                    <tr style="background:#ddd; font-weight:bold;">
                        <th rowspan="2">SUBJECT</th>
                        @if($isHighSchool)
                            <th colspan="2">UNIT TEST</th>
                        @endif
                        <th colspan="2">HALF YEARLY</th>
                        <th rowspan="2">TOTAL</th>
                        <th rowspan="2">GRAND TOTAL</th>
                    </tr>
                    <tr style="background:#eee; font-weight:bold;">
                        @if($isHighSchool)
                            <th>MAX</th>
                            <th>OBT.</th>
                        @endif
                        <th>MAX</th>
                        <th>OBT.</th>
                    </tr>

                    @php
                        $overallGrandTotal = 0;
                        $overallMaxTotal   = 0;
                        $hasFailedSubject  = false;
                    @endphp

                    @foreach ($groupedSubjects as $group)
                        @php
                            $subjectGrandTotal = 0;
                            $subjectMaxTotal   = 0;
                            $rowCount = count($group['parts']);
                        @endphp

                        @foreach ($group['parts'] as $index => $part)
                            @php
                                $mark = $student->examMarks->where('subject_slug', $part)->first();
                                $wMax = $mark->theory_max_marks ?? 0;
                                $w    = $mark->theory_obtain_marks ?? 0;
                                $pMax = $isHighSchool ? ($mark->practical_max_marks ?? 0) : 0;
                                $p    = $isHighSchool ? ($mark->practical_obtain_marks ?? 0) : 0;
                                $rowObtained = $w + $p;
                                $rowMax      = $wMax + $pMax;
                                $subjectGrandTotal += $rowObtained;
                                $subjectMaxTotal   += $rowMax;
                            @endphp
                            <tr>
                                @if($index == 0)
                                    <td rowspan="{{ $rowCount }}" style="font-weight:bold; vertical-align:middle;">
                                        @php $label = strtoupper($group['label']); @endphp
                                        {{ 
                                            $label === 'SOCIAL_SCIENCE' ? 'SOCIAL SCIENCE' : 
                                            ($label === 'AGRICULTURE_HOME_SCIENCE' ? 'AGRICULTURE/HOME SCIENCE' : 
                                            ($label === 'MATHEMATICS_HOME_SCIENCE' ? 'MATHEMATICS / HOME SCIENCE' : 
                                            ($label === 'AGRICULTURE_ART' ? 'AGRICULTURE / ART' : $label)))
                                        }}
                                    </td>
                                @endif
                                @if($isHighSchool)
                                    <td>{{ $pMax ?: '-' }}</td>
                                    <td>{{ $p ?: '-' }}</td>
                                @endif
                                <td>{{ $wMax ?: '-' }}</td>
                                <td>{{ $w ?: '-' }}</td>
                                <td>{{ $rowObtained ?: '-' }}</td>
                                @if($index == 0)
                                    <td rowspan="{{ $rowCount }}" style="font-weight:bold; vertical-align:middle;">
                                        @php
                                            $grpTotal = 0;
                                            foreach($group['parts'] as $p_slug){
                                                $m = $student->examMarks->where('subject_slug', $p_slug)->first();
                                                $grpTotal += ($m->theory_obtain_marks ?? 0) + ($isHighSchool ? ($m->practical_obtain_marks ?? 0) : 0);
                                            }
                                        @endphp
                                        {{ $grpTotal }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        @php
                            $subjectPercentage = $subjectMaxTotal > 0 ? ($subjectGrandTotal / $subjectMaxTotal) * 100 : 0;
                            if ($subjectPercentage < 33) { $hasFailedSubject = true; }
                            $overallGrandTotal += $subjectGrandTotal;
                            $overallMaxTotal   += $subjectMaxTotal;
                        @endphp
                    @endforeach

                    @php $footerColspan = $isHighSchool ? 6 : 4; @endphp

                    <tr style="background:#cfc; font-weight:bold;">
                        <td colspan="{{ $footerColspan }}" style="text-align:right; padding-right:20px;">TOTAL (OBT / MAX)</td>
                        <td>{{ $overallGrandTotal }} / {{ $overallMaxTotal }}</td>
                    </tr>
                    <tr style="background:#ffc; font-weight:bold;">
                        <td colspan="{{ $footerColspan }}" style="text-align:right; padding-right:20px;">PERCENTAGE</td>
                        <td>{{ $overallMaxTotal > 0 ? number_format(($overallGrandTotal / $overallMaxTotal) * 100, 2).'%' : '-' }}</td>
                    </tr>
                    <tr style="background:#d0e0ff; font-weight:bold;">
                        <td colspan="{{ $footerColspan }}" style="text-align:right; padding-right:20px;">RANK</td>
                        <td>{{ $ranks[$student->roll_no] ?? '-' }}</td>
                    </tr>
                    <tr style="height:40px;">
                        <td colspan="{{ $footerColspan }}" style="text-align:right; font-weight:bold;">RESULT</td>
                        <td>
                            @if($hasFailedSubject) <span style="color:red; font-weight:bold;">Fail</span>
                            @else {{ ($overallMaxTotal > 0 && ($overallGrandTotal / $overallMaxTotal) * 100 >= 33) ? 'Pass' : 'Fail' }}
                            @endif
                        </td>
                    </tr>
                </table>

                {{-- Chart Container with defined width for print safety --}}
                <div class="chart-container" style="width:98%; margin: 10px auto;">
                    <div id="chart-{{ $student->roll_no }}"></div>
                </div>

                <center>
                    <br><br><br>
                    <table width="100%" style="border:none !important;">
                        <tr style="border:none !important;">
                            <th style="border:none !important;">Principal</th>
                            <th style="border:none !important;">Class Teacher</th>
                            <th style="border:none !important;">Guardian</th>
                        </tr>
                    </table>
                </center>
            </div>
            <hr>
            @endforeach

        </div>

        <a href="{{ route(request()->route()->getName(), array_merge(request()->route()->parameters(), request()->query(), ['view_type' => 'topper_list'])) }}" class="btn btn-info no-print mt-3">
            View Topper List
        </a>

        <button type="button" id="printAllBtn" onclick="printAll()" class="btn btn-success no-print mt-3">
            Print All Results
        </button>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    function printAll() {
        var printableContent = document.getElementById('prinAlltableContent').cloneNode(true);
        var printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>Print Results</title></head><body>');
        printWindow.document.body.appendChild(printableContent);
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.print();
    }

    @foreach($students as $student)
        var options{{ $student->roll_no }} = {
            chart: { 
                type: 'bar', 
                height: 500,
                width: 1100,
                toolbar: { show: false } 
            },
            series: [{
                name: 'Percentage',
                data: {!! json_encode($charts[$student->roll_no]['values']) !!}
            }],
            xaxis: { 
                categories: {!! json_encode($charts[$student->roll_no]['labels']) !!},
                labels: { style: { fontSize: '12px' } }
            },
            dataLabels: { enabled: true, formatter: (val) => val + "%" },
            colors: ['#1E90FF'],
        };
        new ApexCharts(document.querySelector("#chart-{{ $student->roll_no }}"), options{{ $student->roll_no }}).render();
    @endforeach
</script>

@endsection