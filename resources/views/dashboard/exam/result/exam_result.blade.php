@extends('layouts.dashboardapp')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<style>
    /* DYNAMIC PRINT CONTROLS VARIABLE */
    :root {
        --card-width: 310mm;
        --card-height: 420mm;
        --content-zoom: 1;
        --margin-top: 10mm;
        --margin-bottom: 10mm;
        --margin-left: 10mm;
        --margin-right: 10mm;

        /* NEW DYNAMIC CONTROLS FOR SECTIONS */
        --school-name-font: 32px;
        --school-name-color: #000000;
        --student-info-font: 15px;
        --table-font-size: 13px;
        --table-row-padding: 8px;
        --table-width-percent: 100%;
        --chart-height-dyn: 160px;

        /* STUDENT INFO DYNAMIC COLORS */
        --student-info-bg: #f8f9fa;
        --student-info-text: #000000;

        /* Principal Signature */
        --principal-sign-height: 60px;
        --principal-sign-width: 100px;
    }

    .result-container {
        background-color: #525659;
        padding: 40px 0;
        min-height: 100vh;
        font-family: 'Times New Roman', Times, serif;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .print-controls {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        z-index: 10000;
        display: flex;
        flex-direction: column;
        gap: 12px;
        border: 2px solid #d32f2f;
        max-height: 90vh;
        overflow-y: auto;
        width: 220px;
    }

    .print-controls label { font-family: sans-serif; font-size: 11px; font-weight: bold; color: #333; text-transform: uppercase; }
    .print-controls input { padding: 4px; border: 1px solid #ccc; border-radius: 4px; width: 100%; }

    .btn-print {
        background-color: #d32f2f;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 50px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.4);
        margin-top: 10px;
    }

    .student-card {
        background: #fff !important;
        width: var(--card-width);
        height: var(--card-height);
        margin-top: var(--margin-top);
        margin-bottom: var(--margin-bottom);
        margin-left: var(--margin-left);
        margin-right: var(--margin-right);
        padding: 10mm;
        position: relative;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        border: 12px solid transparent;
        border-image-source: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Crect x='2' y='2' width='26' height='26' stroke='black' stroke-width='1.5'/%3E%3Crect x='5' y='5' width='20' height='20' stroke='black' stroke-width='0.8'/%3E%3Crect x='8' y='8' width='14' height='14' stroke='black' stroke-width='1.5'/%3E%3C/svg%3E");
        border-image-slice: 10;
        border-image-repeat: round;
        page-break-after: always;
        overflow: hidden;
        transform: scale(var(--content-zoom));
        transform-origin: top center;
    }

    .watermark-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(0deg);
        width: 450px;
        opacity: 0.20;
        z-index: 0;
        pointer-events: none;
    }

    .content-layer {
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .student-info-wrapper {
        background-color: var(--student-info-bg) !important;
        padding: 10px;
        margin-bottom: 15px;
        border-left: 5px solid #000;
        -webkit-print-color-adjust: exact !important;
    }

    .student-info-table { width: 100%; border-collapse: collapse; }
    .student-info-table td {
        padding: 6px 5px;
        font-size: var(--student-info-font);
        color: var(--student-info-text) !important;
    }
    .label-text { font-weight: bold; width: 150px; display: inline-block; }

    .table-result { width: var(--table-width-percent); border-collapse: collapse; margin-top: 10px; background: transparent; }
    .table-result th {
        background-color: rgba(242, 242, 242, 0.8) !important;
        padding: var(--table-row-padding) 5px;
        border: 2px solid #000 !important;
        font-size: var(--table-font-size);
        text-align: center;
        font-weight: bold;
    }
    .table-result td {
        border: 2px solid #000 !important;
        padding: var(--table-row-padding) 5px;
        text-align: center;
        font-size: var(--table-font-size);
        color: #000 !important;
        font-weight: bold;
    }

    .group-total-row td {
        background-color: rgba(200, 200, 200, 0.3) !important;
        font-weight: bold;
    }

    .chart-container {
        margin: 15px 0;
        height: var(--chart-height-dyn);
        width: 100%;
        border: 1.5pt solid #000;
        padding: 5px;
        box-sizing: border-box;
        background: rgba(255, 255, 255, 0.7);
    }

    .signature-section {
        margin-top: 40px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        padding-bottom: 10px;
    }

    .sign-box { text-align: center; width: 30%; }
    .sign-image-space { height: var(--principal-sign-height); display: flex; align-items: center; justify-content: center; }
    .sign-title { width: 100%; border-top: 2px solid #000; padding-top: 5px; font-weight: bold; font-size: 14px; }


</style>

<div class="print-controls no-print">
    <h4 style="margin:0; font-family:sans-serif;">Page Setup</h4>
    <div style="display:flex; gap:5px;">
        <div><label>Width(mm)</label><input type="number" id="inpWidth" value="310" oninput="changePageLayout()"></div>
        <div><label>Height(mm)</label><input type="number" id="inpHeight" value="420" oninput="changePageLayout()"></div>
    </div>

    <label>Info Section BG</label>
    <input type="color" id="infoBg" value="#f8f9fa" oninput="changePageLayout()">

    <label>Info Font Color</label>
    <input type="color" id="infoText" value="#000000" oninput="changePageLayout()">

    <hr style="border:0; border-top:1px solid #eee; margin:5px 0;">

    <label>Margins (Outer)</label>
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:5px;">
        <div><label>Top</label><input type="number" id="mTop" value="1.5" oninput="changePageLayout()"></div>
        <div><label>Bottom</label><input type="number" id="mBottom" value="0.5" oninput="changePageLayout()"></div>
        <div><label>Left</label><input type="number" id="mLeft" value="1.5" oninput="changePageLayout()"></div>
        <div><label>Right</label><input type="number" id="mRight" value="0.5" oninput="changePageLayout()"></div>
    </div>
    <hr style="border:0; border-top:1px solid #eee; margin:5px 0;">

    <label>School Font Size</label>
    <input type="number" id="schFont" value="32" oninput="changePageLayout()">

    <label>School Font Color</label>
    <input type="color" id="schColor" value="#000000" oninput="changePageLayout()">

    <label>Student Info Font</label>
    <input type="number" id="stdFont" value="15" oninput="changePageLayout()">

    <label>Table Width (%)</label>
    <input type="range" id="tWidth" min="50" max="100" value="100" oninput="changePageLayout()">

    <label>Table Font Size</label>
    <input type="number" id="tFont" value="13" oninput="changePageLayout()">

    <label>Row Height (Padding)</label>
    <input type="number" id="tPadding" value="8" oninput="changePageLayout()">

    <label>Chart Height (px)</label>
    <input type="number" id="cHeight" value="160" oninput="changePageLayout()">

    <label>Content Zoom:</label>
    <input type="range" id="inpZoom" min="0.5" max="1.5" step="0.05" value="1" oninput="changePageLayout()">

    <hr style="border:0; border-top:1px solid #eee; margin:5px 0;">
    <label>Sign Height (px)</label>
    <input type="number" id="pSignHeight" value="60" oninput="changePageLayout()">
    <label>Sign Width (px)</label>
    <input type="number" id="pSignWidth" value="100" oninput="changePageLayout()">

</div>

<div class="result-container">
    <div class="no-print student-nav-controls" style="background: white; padding: 10px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 20px; justify-content: center;">
        <div>
            <strong>Student:</strong>
            <span id="current-student-idx">1</span> of <span id="total-students-display">{{ count($students) }}</span>
        </div>
        <div style="display: flex; gap: 10px;">
            <button id="prev-student" class="btn-print" style="font-size: 14px; padding: 8px 16px;">&laquo; Previous</button>
            <button id="next-student" class="btn-print" style="font-size: 14px; padding: 8px 16px;">Next &raquo;</button>
        </div>

        <div style="display: flex; align-items: center; gap: 10px; border-left: 1px solid #ddd; padding-left: 20px;">
            <strong style="font-family: sans-serif; font-size: 14px;">Print Mode:</strong>
            <label style="font-family: sans-serif; font-size: 14px; cursor: pointer;">
                <input type="radio" name="printMode" value="single" checked> Single
            </label>
            <label style="font-family: sans-serif; font-size: 14px; cursor: pointer;">
                <input type="radio" name="printMode" value="all"> All
            </label>
        </div>

        <button onclick="handlePrint()" class="btn-print">
            <i class="fa fa-print"></i> PRINT
        </button>
    </div>

    @foreach($students as $student)
    <div class="student-card student-card-item" style="display: {{ $loop->first ? 'flex' : 'none' }};">
        @if($school->logo)
            <img src="{{ asset($school->logo) }}" class="watermark-overlay">
        @endif

        <div class="content-layer">
            <table width="100%" style="border-bottom: 4px double #000; margin-bottom: 15px;">
                <tr>
                    <td width="100">@if($school->logo)<img src="{{ asset($school->logo) }}" width="100">@endif</td>
                    <td style="text-align: center;">
             <h1 style="font-size: var(--school-name-font); font-weight: bold; margin: 0; text-transform: uppercase; color: var(--school-name-color);">
    {{ $schoolName }}
</h1>
                        <div style="font-size: 14px; margin-top: 5px; color:#000;">
                            {{ $school->address }}, {{ $school->city }}, {{ $school->state }}<br>
                            <strong>Ph:</strong> {{ $school->mobile_no }} | <strong>Email:</strong> {{ $school->email }}
                        </div>
                    </td>
                </tr>
            </table>

            <div class="student-info-wrapper">
                <table class="student-info-table">
                    <tr>
                        <td width="55%"><span class="label-text">STUDENT NAME:</span> <strong>{{ strtoupper($student->student_full_name) }}</strong></td>
                        <td width="45%"><span class="label-text">ROLL NO:</span> <strong>{{ $student->roll_no }}</strong></td>
                    </tr>
                    <tr>
                        <td><span class="label-text">FATHER'S NAME:</span> <strong>{{ strtoupper($student->father_name) }}</strong></td>
                        <td><span class="label-text">CLASS & SEC:</span> <strong>{{ getClassName($student->class) }} - {{ $student->section }}</strong></td>
                    </tr>
                    <tr>
                        <td><span class="label-text">MOTHER'S NAME:</span> <strong>{{ strtoupper($student->mother_name) }}</strong></td>
                        <td><span class="label-text">DATE OF BIRTH:</span> <strong>{{ \Carbon\Carbon::parse($student->dob)->format('d-M-Y') }}</strong></td>
                    </tr>
                    <tr>
                        <td><span class="label-text">SESSION:</span> <strong>2025-2026</strong></td>
                        <td><span class="label-text">ISSUE DATE:</span> <strong>31st March 2026</strong></td>
                    </tr>
                </table>
            </div>

            <table class="table-result">
                <thead>
                    <tr>
                        <th rowspan="2">GROUPS</th>
                        <th rowspan="2">SUBJECTS</th>
                        @foreach($selectedExams as $exam)
                            <th colspan="2">{{ strtoupper($exam->exam_name) }}</th>
                        @endforeach
                        <th colspan="2">TOTAL</th>
                    </tr>
                    <tr>
                        @foreach($selectedExams as $exam)
                            <th>MAX</th><th>OBT</th>
                        @endforeach
                        <th>MAX</th><th>OBT</th>
                    </tr>
                </thead>
                <tbody>
                @php
                    $grandMax = 0; $grandObt = 0; $subjNames = []; $chartData = []; $examTotals = [];
                @endphp
                @foreach($student->stu_subjects as $group)
                    @php
                        $subjectCount = count($group['subjects']);
                        $groupTotalMax = 0; $groupTotalObt = 0;
                        $groupExamSums = [];
                    @endphp

                    @foreach($group['subjects'] as $index => $sub)
                        @php $rowMax = 0; $rowObt = 0; @endphp
                        @if(!in_array($sub['subject_name'], $subjNames))
                             @php $subjNames[] = $sub['subject_name']; @endphp
                        @endif
                        <tr>
                            @if($index === 0)
                                <td rowspan="{{ $subjectCount > 1 ? $subjectCount + 1 : $subjectCount }}">
                                    {{ $group['group_name'] }}
                                </td>
                            @endif
                            <td>{{ $sub['subject_name'] }}</td>
                            @foreach($selectedExams as $exam)
                                @php
                                    $m = $student->marks_map[$exam->id][$sub['subject_slug']] ?? null;
                                    $mx = ($m->theory_max_marks ?? 0) + ($m->practical_max_marks ?? 0);
                                    $ob = ($m->theory_obtain_marks ?? 0) + ($m->practical_obtain_marks ?? 0);
                                    $rowMax += $mx; $rowObt += $ob;
                                    $groupExamSums[$exam->id]['max'] = ($groupExamSums[$exam->id]['max'] ?? 0) + $mx;
                                    $groupExamSums[$exam->id]['obt'] = ($groupExamSums[$exam->id]['obt'] ?? 0) + $ob;
                                    $examTotals[$exam->id]['obt'] = ($examTotals[$exam->id]['obt'] ?? 0) + $ob;
                                    $chartData[$exam->exam_name][] = $mx > 0 ? round(($ob/$mx)*100, 1) : 0;
                                @endphp
                                <td>{{ $mx }}</td><td>{{ $ob }}</td>
                            @endforeach
                            <td>{{ $rowMax }}</td><td>{{ $rowObt }}</td>
                        </tr>
                        @php
                            $groupTotalMax += $rowMax; $groupTotalObt += $rowObt;
                        @endphp
                    @endforeach

                    @if($subjectCount > 1)
                    <tr class="group-total-row">
                        <td style="text-align: right; padding-right: 10px; background-color: #f9f9f9 !important;">
                            <strong>{{ $group['group_name'] }} Total:</strong>
                        </td>
                        @foreach($selectedExams as $exam)
                            <td style="background-color: #f9f9f9 !important;"><strong>{{ $groupExamSums[$exam->id]['max'] }}</strong></td>
                            <td style="background-color: #f9f9f9 !important;"><strong>{{ $groupExamSums[$exam->id]['obt'] }}</strong></td>
                        @endforeach
                        <td style="background-color: #f9f9f9 !important;"><strong>{{ $groupTotalMax }}</strong></td>
                        <td style="background-color: #f9f9f9 !important;"><strong>{{ $groupTotalObt }}</strong></td>
                    </tr>
                    @endif
                     @php $grandMax += $groupTotalMax; $grandObt += $groupTotalObt; @endphp
                @endforeach
                </tbody>
                <tfoot>
                    <tr style="background-color: rgba(238, 238, 238, 0.7) !important;">
                        <td colspan="2">GRAND TOTAL</td>
                        @foreach($selectedExams as $exam)
                            <td> {{ $exam->total_marks }}</td><td>{{ $examTotals[$exam->id]['obt'] }}</td>
                        @endforeach
                        @php
                            $grandMax = $selectedExams->sum('total_marks');
                        @endphp

                        <td>{{ $grandMax }}</td><td>{{ $grandObt }}</td>
                    </tr>
                    <tr style="background-color: rgba(238, 238, 238, 0.7) !important;">
                        <td colspan="2">PERCENTAGE (%)</td>
                        @foreach($selectedExams as $exam)
                            @php
                                $eMax = $exam->total_marks ?? 0;
                                $eObt = $examTotals[$exam->id]['obt'] ?? 0;
                                $ePerc = $eMax > 0 ? round(($eObt / $eMax) * 100, 2) : 0;
                            @endphp
                            <td colspan="2">{{ $ePerc }}%</td>
                        @endforeach
                        <td colspan="2">{{ $grandMax > 0 ? round(($grandObt / $grandMax) * 100, 2) : 0 }}%</td>
                    </tr>
                </tfoot>
            </table>

            @php
                $overallPercentage = $grandMax > 0 ? ($grandObt / $grandMax) * 100 : 0;
                if($overallPercentage >= 90) $grade = 'A+';
                elseif($overallPercentage >= 80) $grade = 'A';
                elseif($overallPercentage >= 70) $grade = 'B+';
                elseif($overallPercentage >= 60) $grade = 'B';
                elseif($overallPercentage >= 50) $grade = 'C';
                elseif($overallPercentage >= 33) $grade = 'D';
                else $grade = 'E';
            @endphp

            <table class="table-result" style="margin-top: 15px;">
                <thead>
                    <tr>
                        <th width="33.3%">ATTENDANCE GRADE</th>
                        <th width="33.3%">COPY NEATNESS GRADE</th>
                        <th width="33.3%">DISCIPLINE GRADE</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><div style="font-size: 18px; font-weight: bold;">{{ $grade }}</div></td>
                        <td><div style="font-size: 18px; font-weight: bold;">{{ $grade }}</div></td>
                        <td><div style="font-size: 18px; font-weight: bold;">{{ $grade }}</div></td>
                    </tr>
                </tbody>
            </table>

            <div class="chart-container">
                <canvas id="chart-{{ $student->id }}"></canvas>
            </div>

            <div style="border: 2px solid #000; padding: 12px; margin-top: 10px; text-align: center; font-weight: bold; font-size: 16px; background: rgba(255,255,255,0.8);">
                RESULT: {{ ($grandMax > 0 && ($grandObt/$grandMax)*100 >= 33) ? 'QUALIFIED' : 'DETRAINED' }}
                &nbsp;&nbsp; | &nbsp;&nbsp; RANK: {{ $ranks[$student->roll_no] ?? 'N/A' }}
                &nbsp;&nbsp; | &nbsp;&nbsp; FINAL GRADE: {{ $grade }}
            </div>

            <div class="signature-section">
                <div class="sign-box"><div class="sign-image-space"></div><div class="sign-title">Parent Signature</div></div>
                <div class="sign-box"><div class="sign-image-space"></div><div class="sign-title">Class Teacher</div></div>
                <div class="sign-box">
                   <div class="sign-image-space">
                        @if($school->principal_sign)<img src="{{ asset($school->principal_sign) }}" style="height: var(--principal-sign-height); width: var(--principal-sign-width);">@endif
                    </div>
                    <div class="sign-title">Principal Signature</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Note: This script block is INSIDE the student loop.
        // It defines a UNIQUE function for each student to initialize their chart.
        function initChart_{{ $student->id }}() {
            const canvas = document.getElementById('chart-{{ $student->id }}');
            // Check if the chart instance already exists on the canvas element
            if (!canvas || canvas.chartInstance) {
                return;
            }

            const ctx = canvas.getContext('2d');
            const examColors = [
                'rgba(255, 99, 132, 0.85)', 'rgba(54, 162, 235, 0.85)', 'rgba(255, 206, 86, 0.85)',
                'rgba(75, 192, 192, 0.85)', 'rgba(153, 102, 255, 0.85)', 'rgba(255, 159, 64, 0.85)'
            ];

            canvas.chartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($subjNames) !!},
                    datasets: [
                        @php $colorIndex = 0; @endphp
                        @foreach($chartData as $examName => $values)
                        {
                            label: '{{ $examName }} (%)',
                            data: {!! json_encode($values) !!},
                            backgroundColor: examColors[{{ $colorIndex }} % examColors.length],
                            borderColor: '#000',
                            borderWidth: 1.5
                        },
                        @php $colorIndex++; @endphp
                        @endforeach
                    ]
                },
                plugins: [ChartDataLabels],
                options: {
                    devicePixelRatio: 3,
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', labels: { font: { weight: 'bold', size: 11 }, color: '#000' } },
                        datalabels: {
                            anchor: 'end', align: 'top',
                            formatter: (value) => value, // Shows only number, no %
                            font: { weight: 'bold', size: 10 },
                            color: '#000'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 110,
                            ticks: { font: { weight: 'bold' }, color: '#000' }
                        },
                        x: {
                            ticks: { font: { weight: 'bold', size: 10 }, color: '#000' }
                        }
                    }
                }
            });
        }
    </script>
    @endforeach


</div>

<script>
    function changePageLayout() {
        const root = document.documentElement;

        root.style.setProperty('--student-info-bg', document.getElementById('infoBg').value);
        root.style.setProperty('--student-info-text', document.getElementById('infoText').value);
        root.style.setProperty('--card-width', document.getElementById('inpWidth').value + 'mm');
        root.style.setProperty('--card-height', document.getElementById('inpHeight').value + 'mm');
        root.style.setProperty('--content-zoom', document.getElementById('inpZoom').value);
        root.style.setProperty('--margin-top', document.getElementById('mTop').value + 'mm');
        root.style.setProperty('--margin-bottom', document.getElementById('mBottom').value + 'mm');
        root.style.setProperty('--margin-left', document.getElementById('mLeft').value + 'mm');
        root.style.setProperty('--margin-right', document.getElementById('mRight').value + 'mm');
        root.style.setProperty('--school-name-font', document.getElementById('schFont').value + 'px');
        root.style.setProperty('--school-name-color', document.getElementById('schColor').value);
        root.style.setProperty('--student-info-font', document.getElementById('stdFont').value + 'px');
        root.style.setProperty('--table-width-percent', document.getElementById('tWidth').value + '%');
        root.style.setProperty('--table-font-size', document.getElementById('tFont').value + 'px');
        root.style.setProperty('--table-row-padding', document.getElementById('tPadding').value + 'px');
        root.style.setProperty('--chart-height-dyn', document.getElementById('cHeight').value + 'px');

        root.style.setProperty('--principal-sign-height', document.getElementById('pSignHeight').value + 'px');
        root.style.setProperty('--principal-sign-width', document.getElementById('pSignWidth').value + 'px');
    }

    // New function to print just the current student
    function printCurrentStudent() {
        const activeCard = document.querySelector('.student-card-item[style*="display: flex"]');
        if (!activeCard) return;

        const marginTop = document.getElementById('mTop').value + 'mm';
        const marginBottom = document.getElementById('mBottom').value + 'mm';
        const marginLeft = document.getElementById('mLeft').value + 'mm';
        const marginRight = document.getElementById('mRight').value + 'mm';

        activeCard.classList.add('printing-now');

        const style = document.createElement('style');
        style.id = 'dynamic-print-style';
        style.innerHTML = `
            @media print {
                @page {
                    size: auto;
                    margin: ${marginTop} ${marginRight} ${marginBottom} ${marginLeft};
                }
                /* Reset the container that was causing the extra page */
                .result-container {
                    min-height: auto !important;
                    padding: 0 !important;
                }
                .no-print, .print-controls { display: none !important; }
                body * { visibility: hidden !important; }
                .student-card.printing-now, .student-card.printing-now * {
                    visibility: visible !important;
                }
                .student-card.printing-now {
                    position: static !important;
                    width: 100% !important;
                    height: auto !important;
                    margin: 0 !important;
                    border: 12px solid #000 !important;
                    border-image: none !important;
                    page-break-after: auto !important;
                    box-sizing: border-box;
                }
            }
        `;
        document.head.appendChild(style);

        const cleanup = () => {
            activeCard.classList.remove('printing-now');
            style.remove();
            window.removeEventListener('afterprint', cleanup);
        };

        window.addEventListener('afterprint', cleanup);

        window.print();
    }

    function printAllStudents() {
        const studentCards = document.querySelectorAll('.student-card-item');
        const currentIndex = Array.from(studentCards).findIndex(card => card.style.display === 'flex');

        // Before printing, ensure all charts are visible and initialized.
        studentCards.forEach(card => {
            const canvas = card.querySelector('canvas[id^="chart-"]');
            if (canvas) {
                const studentId = canvas.id.replace('chart-', '');
                const initFn = window['initChart_' + studentId];
                if (typeof initFn === 'function') {
                    // Make the card visible *before* initializing the chart for dimension calculation.
                    card.style.display = 'flex';
                    initFn();
                }
            }
        });

        // The rest of the original print logic remains, which injects print-specific styles
        const marginTop = document.getElementById('mTop').value + 'mm';
        const marginBottom = document.getElementById('mBottom').value + 'mm';
        const marginLeft = document.getElementById('mLeft').value + 'mm';
        const marginRight = document.getElementById('mRight').value + 'mm';

        const style = document.createElement('style');
        style.id = 'dynamic-print-style';
        style.innerHTML = `
            @media print {
                @page {
                    size: auto;
                    margin: ${marginTop} ${marginRight} ${marginBottom} ${marginLeft};
                }
                .no-print, .print-controls { display: none !important; }
                body * { visibility: hidden !important; }
                .result-container, .result-container * { visibility: visible !important; }
                .student-card-item { display: flex !important; }
                .student-card {
                    width: 100% !important; height: auto !important; margin: 0 !important;
                    border: 12px solid #000 !important; box-sizing: border-box;
                    -webkit-print-color-adjust: exact !important; border-image: none !important;
                    page-break-inside: avoid !important; page-break-after: always !important;
                }
                .student-card:last-of-type { page-break-after: auto !important; }
                .student-info-wrapper { background-color: var(--student-info-bg) !important; }
                .student-info-table td { color: var(--student-info-text) !important; }
            }
        `;
        document.head.appendChild(style);

        const cleanup = () => {
            style.remove();
            // Restore the view to how it was before printing
            studentCards.forEach((card, index) => {
                card.style.display = (index === currentIndex) ? 'flex' : 'none';
            });
            window.removeEventListener('afterprint', cleanup);
        };

        window.addEventListener('afterprint', cleanup);

        window.print();
    }

    function handlePrint() {
        const printMode = document.querySelector('input[name="printMode"]:checked').value;
        if (printMode === 'single') {
            printCurrentStudent();
        } else {
            printAllStudents();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const studentCards = document.querySelectorAll('.student-card-item');
        const totalStudents = studentCards.length;
        const navControls = document.querySelector('.student-nav-controls');

        if (totalStudents < 2) {
            if(navControls) navControls.style.display = 'none';
        }

        const prevBtn = document.getElementById('prev-student');
        const nextBtn = document.getElementById('next-student');
        const currentStudentIdxEl = document.getElementById('current-student-idx');

        let currentIndex = 0; // The first one is visible by default

        function showStudent(index) {
            if (index < 0 || index >= totalStudents) return;

            studentCards[currentIndex].style.display = 'none';
            const nextCard = studentCards[index]
            nextCard.style.display = 'flex';

            // --- LAZY-LOAD CHART ---
            const canvas = nextCard.querySelector('canvas[id^="chart-"]');
            if (canvas) {
                const studentId = canvas.id.replace('chart-', '');
                const initFn = window['initChart_' + studentId];
                if (typeof initFn === 'function') {
                    initFn(); // Initialize the chart if it hasn't been already
                }
            }
            // -----------------------

            currentStudentIdxEl.textContent = index + 1;
            prevBtn.disabled = index === 0;
            nextBtn.disabled = index === totalStudents - 1;
            currentIndex = index;
        }

        prevBtn.addEventListener('click', () => showStudent(currentIndex - 1));
        nextBtn.addEventListener('click', () => showStudent(currentIndex + 1));

        // Initial state
        if (totalStudents > 0) {
            const firstCard = studentCards[0];
            const firstCanvas = firstCard.querySelector('canvas[id^="chart-"]');
            if (firstCanvas) {
                const firstStudentId = firstCanvas.id.replace('chart-', '');
                const firstInitFn = window['initChart_' + firstStudentId];
                if (typeof firstInitFn === 'function') {
                    firstInitFn(); // Initialize chart for the first student
                }
            }
        }
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex >= totalStudents - 1;
    });
</script>
@endsection
