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
        width: 100% !important; /* full page width */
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
        width: 100% !important;
    }

    table, th, td {
        border: 1px solid black !important;
        padding: 5px;
    }

    button {
        display: none;
    }

    /* Make ApexCharts fully responsive in print */
    .apexcharts-canvas, .apexcharts-svg {
        width: 100% !important;
        height: auto !important;
        max-width: 100% !important;
    }
}
</style>

<div class="row">
    <div class="col-md-12">
        <h4 class="text-blue h4">Print Result UnitTest</h4>

        <div id="prinAlltableContent">

            @foreach ($students as $student)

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
                        <!--<td style="width:10%; text-align:center; vertical-align:middle;">-->
                        <!--    <img src="{{ asset(getSchoolLogoByClass($client,$student->class)) }}" alt="Logo" style="max-width:150px; max-height:150px;">-->
                        <!--</td>-->
                    </tr>
                </table>

                {{-- Student Info --}}
               <table style="width:100%; border-collapse:collapse; border:1px solid black; 
             margin-top:3px; margin-bottom:3px; font-size:28px; line-height:1.2;">
    <tr>
        <td style="padding:4px 6px; font-weight:bold;">Roll No.: {{ $student->roll_no }}</td>
    </tr>
    <tr>
        <td style="padding:4px 6px; font-weight:bold;">
            Name: {{ toTitleCase($student->student_full_name) }}
        </td>
        <td style="padding:4px 6px; font-weight:bold;">
            Class: {{ $student->schoolClass->class_name }} {{ $student->section }} 
            {{ $student->side != 'ALL' ? '('.$student->side.')' : '' }}
        </td>
    </tr>
    <tr>
        <td style="padding:4px 6px; font-weight:bold;">
            Father Name: {{ toTitleCase($student->father_name) }}
        </td>
        <td style="padding:4px 6px; font-weight:bold;">
            Mother Name: {{ toTitleCase($student->mother_name) }}
        </td>
    </tr>
</table>


                {{-- Report Section --}}
                <table border="1" class="watermarked-table" style="width:100%; border-collapse: collapse; margin-bottom:3px;">
                    <tr style="font-weight:bold; height:100px; background-color:gainsboro;">
                        <td colspan="10" style="text-align:center; font-size:40px;">
                            {{$selectedExam->exam_name}} Progress Report Card - 2025-2026 
                        </td>
                    </tr>
                </table>

                {{-- Marks Table --}}
                <table border="1" style="width:100%; border-collapse: collapse; text-align:center; font-size:26px;">
                    <tr style="background:#ddd; font-weight:bold;">
                        <th rowspan="2">Subject</th>
                        <th rowspan="2">Part</th>
                        <th colspan="2">WRITTEN</th>
                        <th colspan="2">ORAL</th>
                        <th>TOTAL</th>
                        <th rowspan="2">Grand Total</th>
                    </tr>
                    <tr style="background:#eee; font-weight:bold;">
                        <th>Max</th>
                        <th>OBT.</th>
                        <th>Max</th>
                        <th>OBT.</th>
                        <th>T</th>
                    </tr>

                    @php
                        $overallGrandTotal = 0;
                        $overallMaxTotal = 0;
                    @endphp

                    @foreach ($groupedSubjects as $group)
                        @php
                            $subjectGrandTotal = 0;
                            $subjectMaxTotal = 0;
                            $rowCount = count($group['parts']);
                        @endphp

                        @foreach ($group['parts'] as $index => $part)
                            @php
                                $mark = $student->examMarks->where('subject_slug', $part)->first();
                                $wMax = $mark->theory_max_marks ?? 0;
                                $oMax = $mark->practical_max_marks ?? 0;
                                $w = $mark->theory_obtain_marks ?? 0;
                                $o = $mark->practical_obtain_marks ?? 0;
                                $tMax = $wMax + $oMax;
                                $t = $w + $o;
                                $subjectGrandTotal += $t;
                                $subjectMaxTotal += $tMax;

                                $partLabel = "-";
                                if (preg_match('/.+_([IVX]+)/', $part, $m)) {
                                    $partLabel = $m[1];
                                }
                            @endphp

                            <tr>
                                @if($index == 0)
                                    <td rowspan="{{ $rowCount }}" style="font-weight:bold; vertical-align:middle;">
                                        {{ strtoupper($group['label'])=='SOCIAL_SCIENCE' ? 'SOCIAL SCIENCE': strtoupper($group['label']) }}
                                    </td>
                                @endif
                                <td>{{ $partLabel }}</td>
                                <td>{{ $wMax ?: '-' }}</td>
                                <td>{{ $w ?: '-' }}</td>
                                <td>{{ $oMax ?: '-' }}</td>
                                <td>{{ $o ?: '-' }}</td>
                                <td>{{ $t ?: '-' }}</td>
                                @if($index == 0)
                                    <td rowspan="{{ $rowCount }}" style="font-weight:bold; vertical-align:middle;">
                                        {{ $subjectGrandTotal }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach

                        @php
                            $overallGrandTotal += $subjectGrandTotal;
                            $overallMaxTotal += $subjectMaxTotal;
                        @endphp
                    @endforeach

                    <tr style="background:#cfc; font-weight:bold;">
                        <td colspan="7" style="text-align:right; padding-right:20px;">TOTAL (OBT / MAX)</td>
                        <td>{{ $overallGrandTotal }} / {{ $overallMaxTotal }}</td>
                    </tr>

                    <tr style="background:#ffc; font-weight:bold;">
                        <td colspan="7" style="text-align:right; padding-right:20px;">PERCENTAGE</td>
                        <td>
                            @if($overallMaxTotal > 0)
                                {{ number_format(($overallGrandTotal / $overallMaxTotal) * 100, 2) }}%
                            @else
                                -
                            @endif
                        </td>
                    </tr>

                    <tr style="background:#d0e0ff; font-weight:bold;">
                        <td colspan="7" style="text-align:right; padding-right:20px;">RANK</td>
                        <td>{{ $ranks[$student->roll_no] }}</td>
                    </tr>

                    <tr style="height:40px;">
                        <td colspan="7" style="text-align:right; font-weight:bold;">RESULT</td>
                        <td>
                            
                                @if($overallMaxTotal > 0)
                                {{ (number_format(($overallGrandTotal / $overallMaxTotal) * 100, 2))>33 ?'Pass' : 'Fail' }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                </table>

                {{-- Chart --}}
                <div id="chart-{{ $student->roll_no }}" style="width:100%; height:350px;"></div>
                
                
                
                 <center>
                        <br>
                        <br>
                        <br>
                        <br>
                             <br>
                        <br>
                        <br>
                        <br>
                        <table width="100%">
                            <tr>
                                <th></th>
                                <th></th>
                            </tr>
                            <tr>
                                <th><span>Checked By</span></th>
                                
                                
                                <th>Head Master</th>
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

<script>
    function printAll() {
        var printableContent = document.getElementById('prinAlltableContent').cloneNode(true);
        var printWindow = window.open('', '_blank');
        printWindow.document.body.appendChild(printableContent);
        printWindow.print();
    }
</script>

{{-- ApexCharts --}}
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // Store all chart instances
    window.allCharts = [];

    @foreach($students as $student)
        var options{{ $student->roll_no }} = {
            chart: {
                type: 'bar',
                height: 450,
                width: 1200,
                toolbar: { show: false },
            },
            series: [{
                name: 'Percentage',
                data: {!! json_encode($charts[$student->roll_no]['values']) !!}
            }],
            xaxis: {
                categories: {!! json_encode($charts[$student->roll_no]['labels']) !!}
            },
            dataLabels: {
                enabled: true,
                formatter: function(val) { return val + "%"; }
            },
            colors: ['#1E90FF'],
            responsive: [{
                breakpoint: 768,
                options: { chart: { height: 300 } }
            }]
        };

        var chart{{ $student->roll_no }} = new ApexCharts(
            document.querySelector("#chart-{{ $student->roll_no }}"),
            options{{ $student->roll_no }}
        );
        chart{{ $student->roll_no }}.render();
        window.allCharts.push(chart{{ $student->roll_no }});
    @endforeach

    // Make charts responsive during print
    window.addEventListener('beforeprint', () => {
        window.allCharts.forEach(chart => chart.updateOptions({}, false, true));
    });
</script>

@endsection
