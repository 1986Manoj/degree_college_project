@extends('layouts.dashboardapp')

@section('content')
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <style>
        /* Ensure legends do not overlap bars when printing */
        @media print {
            .apexcharts-legend {
                position: relative !important;
                bottom: -50px !important;
                /* Move legend below */
                text-align: center !important;
            }

            #chart-container {
                page-break-before: always;
            }

            .print-button {
                display: none;
                /* Hide print button in print view */
            }

        }

        /*#watermark {*/
        /*    position: absolute;*/
        /*    top: -18%;*/
        /*    left: 50%;*/
        /*    transform: translateX(-50%);*/
        /*    width: 100%;*/
        /*    height: 100%;*/
        /*    background: url('{{ asset('demo_pic/result_bg_pic.jpeg') }}') no-repeat center;*/
        /*    background-size: 40%;*/
        /*    opacity: 0.2;*/
        /*    pointer-events: none;*/
            /* Prevents blocking clicks */
        /*    z-index: -1;*/
            /* Keeps it behind other elements */
        /*}*/

        #watermark_footer {
            position: absolute;
            top: 28%;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            height: 100%;
            background: url('{{ asset('demo_pic/result_bg_pic.jpeg') }}') no-repeat center;
            background-size: 40%;
            opacity: 0.2;
            pointer-events: none;
            /* Prevents blocking clicks */
            z-index: -1;
            /* Keeps it behind other elements */
        }
    </style>

    <div class="col-sm-2">
        <button onclick="printAll()" class="btn btn-primary"> <i class="icon-copy fa fa-print" aria-hidden="true"></i> Print
            Result</button>
    </div>
    {{-- <div id="printContainer" style="display: none;"></div> --}}
    @foreach ($studentResults as $result)
        @php
            $student = $result['student'];
            $selectedSession = $result['selectedSession'];
            $studentSubjects = $result['studentSubjects'];
            $examData = $result['examData'];
            $examResults = $result['examResults'];
            $chart = $result['chart'];
            $gradingSubjects = $result['gradingSubjects'];
            $classes = json_decode($school->primary_classes, true);
            
              $watermarkImage = ($school && in_array($student->class, $classes)) 
        ? asset(getSchoolPrimaryLogo($client)) 
        : asset(getSchoolSeniorLogo($client)); // fallback if needed
        @endphp

        <div class="prinAlltableContent" style="border: 10px double black; position: relative;">
            
            
            <div id="watermark" style="background: url('{{ asset($watermarkImage) }}') no-repeat center;
    background-size: 40%;
    position: absolute;
    top: -18%;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    height: 100%;
    opacity: 0.2;
    pointer-events: none;
    z-index: -1;">
</div>

            <div class="row mb-10" style="position: relative; z-index: 1;">

                <div class="col-md-12">

                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <!-- Left Logo -->
                            <td style="width: 15%; vertical-align: middle; text-align: center;">
                                 @if($school && in_array($student->class, $classes))
                             <img src="{{ asset(getSchoolPrimaryLogo($client)) }}" alt="Pic Preview" id="logoPreview"
                                    style="max-width: 200px; max-height: 200px;">
                                    @else
                                           <img src="{{ asset(getSchoolSeniorLogo($client)) }}" alt="Pic Preview" id="logoPreview"
                                    style="max-width: 200px; max-height: 200px;">
                                    @endif
                               
                            </td>

                            <!-- School Information -->
                            <td style="vertical-align: top; text-align: center;">
                                <div
                                    style="margin: 5px 0; font-family: Algerian, sans-serif; font-size: 50px; font-weight: 700;">

                                    
                         @if($school && in_array($student->class, $classes))
                            {{ $school ? $school->primary_school_name : '' }}
                                    @else
                                           {{$school ? $school->senior_school_name : ''}}
                                    @endif
                                                                    </div>
                                <div style="margin: 3px 0; font-size: 25px; font-weight: 600;">
                                    <b> {{ $school ? $school->address : '' }}</b>
                                </div>
                                <div style="margin: 3px 0; font-size: 25px; font-weight: 600;">
                                    <b> {{ $school ? $school->zip : '' }}</b>
                                </div>
                                <div style="margin: 3px 0; font-size: 25px; font-weight: 600;">
                                    <b> {{ $school ? $school->mobile_no : '' }}, {{ $school ? $school->email : '' }}</b>
                                </div>
                            </td>

                            <!-- Right Logo -->
                            <td style="width: 15%; vertical-align: middle; text-align: center;">
                                <img src="{{ asset('demo_pic/result_bg_pic.jpeg') }}" alt="Pic Preview" id="logoPreview"
                                    style="max-width: 200px; max-height: 200px;">
                            </td>
                        </tr>
                    </table>

                    <!-------------------End Profile Section ------------------->

                    <!-----------------Student Profile Section ------------------------>

                    <table
                        style="width: 100%; border-collapse: collapse; border: 1px solid black;margin-top: 3px;margin-bottom: 3px; font-size: 25px;">
                        <tr>
                            <td style="padding: 5px; font-weight: bold;">
                                <strong>Roll No.</strong>: {{ $student->roll_no }}
                            </td>
                            <td style="padding: 5px; font-weight: bold;">
                                <strong>Name</strong>:
                                {{ getFullName($student->first_name, $student->middle_name, $student->last_name) }}
                            </td>

                            <td style="padding: 5px; font-weight: bold;">
                                <strong>Class</strong>: {{ $student->schoolClass->class_name }}
                                {{ $student->side != 'ALL' ? '(' . $student->side . ')' : '' }}
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px; font-weight: bold;">
                                <strong>Father Name</strong>: {{ $student->father_name }}
                            </td>
                            <td style="padding: 5px; font-weight: bold;">
                                <strong>Mother Name</strong>: {{ $student->mother_name }}
                            </td>
                            <td style="padding: 5px; font-weight: bold;">
                                <strong>DOB</strong>: {{ \Carbon\Carbon::parse($student->dob)->format('d/m/Y') }}
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 5px; font-weight: bold;" colspan="3">
                                <strong>Address</strong>: {{ $student->address }}
                            </td>
                        </tr>
                    </table>

                    <!-------------------End Profile Section ------------------->

                    <table border="1" class="watermarked-table"
                        style="width: 100%; border-collapse: collapse;margin-bottom: 3px;height:800px;">
                        <tr style="font-weight: bold; height: 50px; background-color: gainsboro;">
                            <td colspan="10" style="text-align: center; font-size: 30px;">
                                ANNUAL PROGRESS REPORT CARD ( {{ $selectedSession }} )
                            </td>
                        </tr>

                        <tr style="font-weight: bold; font-size: 25px;">
                            <td style="width: 20%; text-align: center;">SUBJECTS</td>
                            <td style="text-align: center;">
                                {{ $examData[0]['exam'] }}<br>({{ $examData[0]['max-marks'] }})
                            </td>
                            <td style="text-align: center;">
                                {{ $examData[1]['exam'] }}<br>({{ $examData[1]['max-marks'] }})
                            </td>
                            <td style="text-align: center;">
                                Total<br>({{ $examData[0]['max-marks'] + $examData[1]['max-marks'] }})</td>
                            <td style="text-align: center;">
                                {{ $examData[2]['exam'] }}<br>({{ $examData[2]['max-marks'] }})
                            </td>
                            <td style="text-align: center;">
                                {{ $examData[3]['exam'] }}<br>({{ $examData[3]['max-marks'] }})
                            </td>
                            <td style="text-align: center;">
                                Total<br>({{ $examData[2]['max-marks'] + $examData[3]['max-marks'] }})</td>
                            <td style="text-align: center;">Grand
                                Total<br>({{ $examData[0]['max-marks'] + $examData[1]['max-marks'] + $examData[2]['max-marks'] + $examData[3]['max-marks'] }})
                            </td>
                        </tr>

                        <!-- Add rows for subjects and their respective marks here -->
                        @php
                            $subjectsCountForTotal = count($studentSubjects) - count($gradingSubjects);
                            $unitTest1Total = $examResults[$examData[0]['exam_slug']]['Total'];
                            $termTest1Total = $examResults[$examData[1]['exam_slug']]['Total'];
                            $term1Total =
                                $examResults[$examData[0]['exam_slug']]['Total'] +
                                $examResults[$examData[1]['exam_slug']]['Total'];
                            $unitTest2Total = $examResults[$examData[2]['exam_slug']]['Total'];
                            $termTest2Total = $examResults[$examData[3]['exam_slug']]['Total'];
                            $term2Total =
                                $examResults[$examData[2]['exam_slug']]['Total'] +
                                $examResults[$examData[3]['exam_slug']]['Total'];
                            $grandTotal =
                                $examResults[$examData[0]['exam_slug']]['Total'] +
                                $examResults[$examData[1]['exam_slug']]['Total'] +
                                ($examResults[$examData[2]['exam_slug']]['Total'] +
                                    $examResults[$examData[3]['exam_slug']]['Total']);
                            $unitTest1ActualTotal = $examResults[$examData[0]['exam_slug']]['totalTheoryMaxMarks'];
                            $termTest1TotalActualTotal = $examResults[$examData[1]['exam_slug']]['totalTheoryMaxMarks'];
                            $term1ActualTotal = $unitTest1ActualTotal + $termTest1TotalActualTotal;

                            $unitTest2ActualTotal =  $examResults[$examData[2]['exam_slug']]['totalTheoryMaxMarks'];
                            $termTest2ActualTotal =  $examResults[$examData[3]['exam_slug']]['totalTheoryMaxMarks'];
                            $term2ActualTotal = $unitTest2ActualTotal +  $termTest2ActualTotal;

                            $GrandActualTotal = $term1ActualTotal + $term2ActualTotal;


                            //Calculate Percentage
                            $unitTest1TotalPer = number_format(
                                calculatePercentage(
                                    $examResults[$examData[0]['exam_slug']]['Total'],
                                    $unitTest1ActualTotal,
                                ),
                                2,
                            );
                            $termTest1TotalPer = number_format(
                                calculatePercentage(
                                    $examResults[$examData[1]['exam_slug']]['Total'],
                                    $termTest1TotalActualTotal,
                                ),
                                2,
                            );
                            $term1TotalPer = number_format(calculatePercentage($term1Total, $term1ActualTotal), 2);
                            $unitTest2TotalPer = number_format(
                                calculatePercentage(
                                    $examResults[$examData[2]['exam_slug']]['Total'],
                                    $unitTest2ActualTotal,
                                ),
                                2,
                            );
                            $termTest2TotalPer = number_format(
                                calculatePercentage(
                                    $examResults[$examData[3]['exam_slug']]['Total'],
                                    $termTest2ActualTotal,
                                ),
                                2,
                            );
                            $term2Total = number_format(calculatePercentage($term2Total, $term2ActualTotal), 2);
                            $grandTotal = number_format(calculatePercentage($grandTotal, $GrandActualTotal), 2);

                          
                        @endphp

                        @foreach ($studentSubjects as $subject)
                          
                            <tr>
                                <td style="padding-left: 5px;font-size: 25px; font-weight: bold; width: 300px;">
                                    {{ slug_to_title_case($subject) }}
                                </td>
                                <td style="text-align: center; font-size: 22px; font-weight: bold;">
                                    {{ $examResults[$examData[0]['exam_slug']][$subject] }}</td>
                                <td style="text-align: center; font-size: 22px; font-weight: bold;">
                                    {{ $examResults[$examData[1]['exam_slug']][$subject] }}</td>
                                <td style="text-align: center; font-size: 22px; font-weight: bold;">
                                    @php
                                        $val1 = $examResults[$examData[0]['exam_slug']][$subject] ?? null;
                                        $val2 = $examResults[$examData[1]['exam_slug']][$subject] ?? null;

                                    @endphp

                                    @if (is_numeric($val1) && is_numeric($val2))
                                        {{ $val1 + $val2 }}
                                    @else
                                        {{ '-' }}
                                    @endif
                                </td>
                                <td style="text-align: center; font-size: 22px; font-weight: bold;">
                                    {{ $examResults[$examData[2]['exam_slug']][$subject] }}</td>
                                <td style="text-align: center; font-size: 22px; font-weight: bold;">
                                    {{ $examResults[$examData[3]['exam_slug']][$subject] }}</td>
                                <td style="text-align: center; font-size: 22px; font-weight: bold;">
                                    @php
                                        $val1 = $examResults[$examData[2]['exam_slug']][$subject] ?? null;
                                        $val2 = $examResults[$examData[3]['exam_slug']][$subject] ?? null;
                                    @endphp

                                    @if (is_numeric($val1) && is_numeric($val2))
                                        {{ $val1 + $val2 }}
                                    @else
                                        {{ '-' }}
                                    @endif
                                </td>
                                <td style="text-align: center; font-size: 22px; font-weight: bold;">
                                    @php
                                        $val1 = $examResults[$examData[0]['exam_slug']][$subject] ?? null;
                                        $val2 = $examResults[$examData[1]['exam_slug']][$subject] ?? null;
                                        $val3 = $examResults[$examData[2]['exam_slug']][$subject] ?? null;
                                        $val4 = $examResults[$examData[3]['exam_slug']][$subject] ?? null;
                                    @endphp

                                    @if (is_numeric($val1) && is_numeric($val2) && is_numeric($val3) && is_numeric($val4))
                                        {{ $val1 + $val2 + $val3 + $val4 }}
                                    @else
                                        {{ '-' }}
                                    @endif

                                </td>


                            </tr>
                        @endforeach

                        <!---------------Total Section --------------------->
                        <tr>
                            <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 25px;">
                                {{ slug_to_title_case('TOTAL') }}</th>
                            <th style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $examResults[$examData[0]['exam_slug']]['Total'] }} /  {{ $unitTest1ActualTotal }}</th>
                            <th style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $examResults[$examData[1]['exam_slug']]['Total'] }}  /  {{ $termTest1TotalActualTotal }}</th>
                            <th style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $examResults[$examData[0]['exam_slug']]['Total'] + $examResults[$examData[1]['exam_slug']]['Total'] }} / {{$term1ActualTotal}}
                                </td>
                            <th style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $examResults[$examData[2]['exam_slug']]['Total'] }} /  {{ $unitTest2ActualTotal }}</th>
                            <th style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $examResults[$examData[3]['exam_slug']]['Total'] }} /  {{ $termTest2ActualTotal }}</th>
                            <th style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $examResults[$examData[2]['exam_slug']]['Total'] + $examResults[$examData[3]['exam_slug']]['Total'] }}  / {{$term2ActualTotal}}
                            </th>
                            <th style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $examResults[$examData[0]['exam_slug']]['Total'] + $examResults[$examData[1]['exam_slug']]['Total'] + ($examResults[$examData[2]['exam_slug']]['Total'] + $examResults[$examData[3]['exam_slug']]['Total']) }} /{{$GrandActualTotal}}
                            </th>
                        </tr>

                        <!---------------PERCENTAGE Section --------------------->
                        <tr>
                            <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 25px;">
                                {{ slug_to_title_case('PERCENTAGE') }}</td>
                            <td style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $unitTest1TotalPer }}%
                            </td>
                            <td style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $termTest1TotalPer }}%
                            </td>
                            <td style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $term1TotalPer }}%
                            </td>
                            <td style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $unitTest2TotalPer }}%
                            </td>
                            <td style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $termTest2TotalPer }}%
                            </td>
                            <td style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $term2Total }}%
                            </td>
                            <td style="text-align: center;font-size: 23px; font-weight: bold;">
                                {{ $grandTotal }}%
                            </td>
                        </tr>

                        <!---------------RANK In CLASS--------------------->
                        <tr>
                            <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 25px;">
                                {{ slug_to_title_case('RANK IN CLASS') }}</td>
                            <td style="text-align: center;font-weight: bold; font-size: 23px;" colspan="7">
                                {{ $ranked[$student->roll_no] }}</td>
                        </tr>

                        <!---------------ATTENDANCE--------------------->
                        <tr>
                            <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 25px;">
                                {{ slug_to_title_case('ATTENDANCE') }}</td>
                            <td style="text-align: center;font-weight: bold; font-size: 23px;" colspan="7">
                                {{ rand(75, 100) }}%</td>
                        </tr>

                        <!---------------ATTENDANCE--------------------->
                        <tr>
                            <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 25px;">
                                {{ slug_to_title_case('Result') }}</td>
                            <td style="padding-left: 5px;text-align: center; font-weight: bold; font-size: 23px;"
                                colspan="7">Passed And Promoted to next
                                class.</td>
                        </tr>
                        
                              <!---------------Remark--------------------->
                                         <tr>
                            <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 25px;">
                                Remark's</td>
                            <td style="padding-left: 5px;text-align: left; font-weight: bold; font-size: 23px;"
                                colspan="7">
                               @if($grandTotal <=50)

                               Focus on areas needing improvement while acknowledging any positive efforts.


                               @elseif ($grandTotal >50 && $grandTotal<=60)

                                1. The student demonstrates a good understanding of basic concepts and is making progress.<br>

                                2. Continued effort and engagement in class activities will help improve understanding and strengthen academic performance.


                               @elseif ($grandTotal >60 && $grandTotal<=75)

                               1. Demonstrates a strong understanding of the material and consistently applies knowledge to assignments.<br>

                               2. Shows good effort and dedication to academic work. May benefit from exploring further learning opportunities.

                               @else

                                1. Demonstrates a deep understanding of the subject matter and consistently exceeds expectations.<br>

                                2. Exhibits a strong academic aptitude and a genuine passion for learning.

                               @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="row mb-10">
                <!---------------------------Graphical Section ------------------>
                <div class="col-md-12">

                    <!-----------------------Graph---------------------------->
                    <table border="1"
                        style="width: 100%; border-collapse: collapse;margin-top:3px;margin-bottom:3px;height:700px;">
                        <tr style="font-weight: bold; height: 50px; background-color: gainsboro;">
                            <td colspan="10" style="text-align: center; font-size: 25px;font-weight: bold; ">
                                Graphical Analysis
                            </td>
                        </tr>
                        <tr>
                            <td>
                                {!! $chart->container() !!}

                                <script src="{{ $chart->cdn() }}"></script>

                                {{ $chart->script() }}

                            </td>
                        </tr>
                    </table>
                    <!--------------------- GENERAL PERFORMANCE ----------------->
                    {{-- <div id="watermark_footer"></div> --}}
                    <table border="1" style="width: 100%; border-collapse: collapse;margin-bottom: 3px; height: 300px;">
                        <tr style="font-weight: bold; height: 30px; background-color: gainsboro;">
                            <td colspan="10" style="text-align: center; font-size: 30px;">
                                GENERAL PERFORMANCE
                            </td>
                        </tr>

                        <tr style="font-weight: bold; font-size: 25px;">
                            <td style="width: 30%; text-align: center;"></td>
                            <td style="text-align: center;font-weight: bold;">Term 1</td>
                            <td style="text-align: center;font-weight: bold;">Term 2</td>
                        </tr>

                        <!-- Add rows for subjects and their respective marks here -->
                        <tr>
                            <th style="text-align:left;padding-left: 2px;font-weight: bold;">CO-CURRICULAR ACTIVITIES </th>
                            <td style="text-align: center;font-size: 25px;">
                                {{ calculateGrade($grandTotal) }}
                            </td>
                            <td style="text-align: center;font-size: 25px;">
                                {{ calculateGrade($grandTotal) }}
                            </td>
                        </tr>
                        <td style="text-align:left;padding-left: 2px;font-weight: bold;">CONDUCT </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }}
                        </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        </tr>
                        <td style="text-align:left;padding-left: 2px;font-weight: bold;">DISCIPLINE </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        </tr>
                        <td style="text-align:left;padding-left: 2px;font-weight: bold;">PARRENTAL COOPERATION </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        </tr>
                        <td style="text-align:left;padding-left: 2px;font-weight: bold;">PUNCTUALITY </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        </tr>
                        <td style="text-align:left;padding-left: 2px;font-weight: bold;">REGULARITY IN CW & HW </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        </tr>
                        <td style="text-align:left;padding-left: 2px;font-weight: bold;">UNIFORM </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        <td style="text-align: center;font-size: 25px;">
                            {{ calculateGrade($grandTotal) }} </td>
                        </tr>

                    </table>

                    <table style="margin-top: 100px;margin-bottom: 10px;">
                        <tr>
                                <th>
                                <h5 style="padding-left:100px;">Class Teacher Sign.</h5>
                            </th>
                            <th>
                                <h5 style="padding-left:1200px;">Principal Sign.</h5>
                            </th>
                        
                        </tr>
                    </table>

                </div>
            </div>
        </div>

        @endforeach
       <!-- html2canvas -->
 <!-- Hidden container to hold generated images -->
    <div id="printContainer" style="display: none;"></div>

    <!-- Loading overlay -->
    <div id="printLoader"
        style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,0.9);z-index:9999;text-align:center;font-size:24px;padding-top:20%;">
        Preparing your print... Please wait.
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <script>
        async function printAll() {
            const sections = document.querySelectorAll('.prinAlltableContent');
            const chunkSize = 1;
            let chunks = [];

            // Split into chunks of 5
            for (let i = 0; i < sections.length; i += chunkSize) {
                chunks.push(Array.from(sections).slice(i, i + chunkSize));
            }

            document.getElementById('printLoader').style.display = 'block';

            for (let chunkIndex = 0; chunkIndex < chunks.length; chunkIndex++) {
                const chunk = chunks[chunkIndex];
                const images = [];

                for (let section of chunk) {
                    const canvas = await html2canvas(section, {
                        scale: 1.2,
                        allowTaint: true,
                        useCORS: true
                    });
                    const imgData = canvas.toDataURL('image/png');
                    images.push(`<img src="${imgData}" style="width:100%; margin-bottom: 20px;">`);
                }

                // Create HTML for the current chunk
                const htmlContent = `
                <html>
                    <head>
                        <title>Print Batch ${chunkIndex + 1}</title>
                        <style>
                            @media print {
                                img {
                                    width: 100%;
                                    page-break-after: always;
                                }
                                body {
                                    margin: 0;
                                }
                            }
                            body {
                                margin: 0;
                                padding: 0;
                                text-align: center;
                            }
                        </style>
                    </head>
                    <body>
                        ${images.join('')}
                    </body>
                </html>
            `;

                // Open print window for current chunk
                const printWindow = window.open('', '_blank');
                printWindow.document.write(htmlContent);
                printWindow.document.close();

                // Wait for content to load
                await new Promise((resolve) => {
                    printWindow.onload = () => {
                        printWindow.focus();
                        printWindow.print();

                        // Wait for user to finish print (short timeout for smoother UX)
                        const waitInterval = setInterval(() => {
                            if (printWindow.closed) {
                                clearInterval(waitInterval);
                                resolve();
                            }
                        }, 10);
                    };
                });
            }

            document.getElementById('printLoader').style.display = 'none';
            alert('All print batches completed!');
        }
    </script>
@endsection

