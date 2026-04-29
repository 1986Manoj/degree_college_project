@extends('layouts.dashboardapp')


@section('content')


<style>
@media print {
    #prinAlltableContent canvas {
        display: none;
    }
}

</style>

@php
    $selectedClass = request()->segment(count(request()->segments()));
@endphp

<div class="row">
    <div class="col-sm-10">
        <div class="btn-group mb-15">
            @foreach ($classes as  $class)
            <button type="button" style="color: white;" class="btn @if($selectedClass == $class->class_slug) btn-success @else btn-light @endif"><a href="{{ route('printResult', ['client' => $client, 'class' => $class->class_slug]) }}"> {{ $class->class_name }} </a></button>
            @endforeach
        </div>
    </div>
    <div class="col-sm-2">
        <button onclick="printAll()" class="btn btn-primary"> <i class="icon-copy fa fa-print" aria-hidden="true"></i> Print  Result</button>
    </div>
</div>

<div id="prinAlltableContent">
@foreach ($results as $result)

    {{-- <button type="button" class="btn btn-light">1</button>
    <button type="button" class="btn btn-light">2</button>
    <button type="button" class="btn btn-success ">3</button>
    <button type="button" class="btn btn-light">4</button> --}}

@php
    $student = $result['student'];
    $class   = $result['class'];
    $chart   = $result['chart'];
@endphp

    
        <div class="row mb-10"  style="border: 1px solid black;">

            <div class="col-md-6">



                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="width:10%; vertical-align: middle; text-align: center;">
                            <img src="{{ asset(getSchoolLogo($client))}}" alt="Pic Preview" id="logoPreview" style="max-width: 100px; max-height: 100px;">
                        </td>
                        <td style="vertical-align: top; text-align: center;">
                            <h1 style="margin: 5px 0; font-family: Algerian, sans-serif; font-weight: 700; font-size: 30px; width: 100%;">
                                {{$school ? $school->school_name : ''}}
                            </h1>
                            <h6 style="margin: 3px 0;font-size: 16px">{{$school ? $school->address : ''}}</h6>
                            <h6 style="margin: 3px 0;font-size: 16px">{{$school ? $school->zip : ''}}</h6>
                            <h6 style="margin: 3px 0;font-size: 16px">{{$school ? $school->mobile_no : ''}}, {{$school ? $school->email : ''}}</h6>
                        </td>
                        <td style="width: 10%; vertical-align: middle; text-align: center;">
                            <img src="{{ asset('demo_pic/result_bg_pic.jpeg') }}" alt="Pic Preview" id="logoPreview" style="max-width: 120px; max-height: 120px;">
                        </td>
                    </tr>
                </table>
            <!-------------------End Profile Section ------------------->

            <!-----------------Student Profile Section ------------------------>

            <table style="width: 100%; border-collapse: collapse; border: 1px solid black;margin-top: 3px;margin-bottom: 3px;">
                <tr>
                    <td style="padding: 5px; font-weight: bold;">
                        <strong>Roll No.</strong>: {{ $student->roll_no }}
                    </td>
                    <td style="padding: 5px; font-weight: bold;">
                        <strong>Name</strong>: {{ getFullName($student->first_name,$student->middle_name,$student->last_name)}}
                    </td>

                    <td style="padding: 5px; font-weight: bold;">
                        <strong>Class</strong>: {{ $class->class_name }} {{ $student->side != 'ALL' ? '('.$student->side.')' : '' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 5px; font-weight: bold;">
                        <strong>Father Name</strong>: Mr.{{ $student->father_name }}
                    </td>
                    <td style="padding: 5px; font-weight: bold;">
                        <strong>Mother Name</strong>: Mrs.{{ $student->mother_name }}
                    </td>
                    <td style="padding: 5px; font-weight: bold;">
                        <strong>DOB</strong>: {{ $student->dob }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 5px; font-weight: bold;" colspan="3">
                        <strong>Address</strong>: {{ $student->address }}
                    </td>
                </tr>
            </table>

            <!-------------------End Profile Section ------------------->

                <table border="1" class="watermarked-table" style="width: 100%; border-collapse: collapse;margin-bottom: 3px;">
                    <tr style="font-weight: bold; height: 50px; background-color: gainsboro;">
                        <td colspan="10" style="text-align: center; font-size: 20px;">
                            ANNUAL PROGRESS REPORT CARD ( 2023-2024 )
                        </td>
                    </tr>

                    <tr style="font-weight: bold; font-size: 18px;">
                        <td style="width: 20%; text-align: center;">SUBJECTS</td>
                        <td style="text-align: center;">Term Test 1</td>
                        <td style="text-align: center;">Term 1 </td>
                        <td style="text-align: center;">Total</td>
                        <td style="text-align: center;">Term Test 2</td>
                        <td style="text-align: center;">Annual</td>
                        <td style="text-align: center;">Total</td>
                        <td style="text-align: center;">Grand Total</td>
                    </tr>

                        <!-- Add rows for subjects and their respective marks here -->
                        @php
                            $ut_1_or_internal_1_marks_Total        = 0;
                            $term_1_or_external_1_marks_Total      = 0;
                            $ut_2_or_internal_2_marks_Total        = 0;
                            $term_2_or_external_2_marks_Total      = 0;
                            $term1GrandTotal                       = 0;
                            $term2GrandTotal                       = 0;
                            $grandTotal                            = 0;
                            $utActualTotal                         = \App\Models\ReportCardSetting::getColumnSum($class->class_slug, $student->side , 'ut_or_internal_marks');
                            $termActualTotal                       = \App\Models\ReportCardSetting::getColumnSum($class->class_slug, $student->side , 'term_or_external_marks');
                            $rank                                  = \App\Models\ResultMark::calculateRank($class->class_slug, $student->roll_no);
                            if ($rank == '1st' || $rank == '2nd' || $rank == '3rd')
                            {
                                $rank = $rank;
                            }
                            else {
                                $rank ='';
                            }
                        @endphp

                    @foreach($result['result'] as $result)

                    @php
                        $term1Total                        = ($result['ut_1_or_internal_1_marks']+$result['term_1_or_external_1_marks']);
                        $term2Total                        = ($result['ut_2_or_internal_2_marks']+$result['term_2_or_external_2_marks']);
                        $term1term2Total                   = $term1Total + $term2Total;
                        $ut_1_or_internal_1_marks_Total    = $ut_1_or_internal_1_marks_Total + $result['ut_1_or_internal_1_marks'];
                        $term_1_or_external_1_marks_Total  = $term_1_or_external_1_marks_Total + $result['term_1_or_external_1_marks'];
                        $ut_2_or_internal_2_marks_Total    = $ut_2_or_internal_2_marks_Total + $result['ut_2_or_internal_2_marks'];
                        $term_2_or_external_2_marks_Total  = $term_2_or_external_2_marks_Total + $result['term_2_or_external_2_marks'];
                        $term1GrandTotal                   = $term1GrandTotal + $term1Total ;
                        $term2GrandTotal                   = $term2GrandTotal + $term2Total ;
                        $grandTotal                        = $grandTotal + $term1term2Total ;

                    @endphp
                    <tr>
                        <td style="padding-left: 5px;font-size: 17px; font-weight: bold; width: 300px;">{{ str_replace('_', ' ', $result['subject']) }}</td>
                        <td style="text-align: center; font-size: 16px; font-weight: bold;">{{ $result['ut_1_or_internal_1_marks'] }}</td>
                        <td style="text-align: center; font-size: 16px; font-weight: bold;">{{ $result['term_1_or_external_1_marks'] }}</td>
                        <td style="text-align: center; font-size: 16px; font-weight: bold;">{{ $term1Total }}</td>
                        <td style="text-align: center; font-size: 16px; font-weight: bold;">{{ $result['ut_2_or_internal_2_marks'] }}</td>
                        <td style="text-align: center; font-size: 16px; font-weight: bold;">{{ $result['term_2_or_external_2_marks'] }}</td>
                        <td style="text-align: center; font-size: 16px; font-weight: bold;">{{ $term2Total }}</td>
                        <td style="text-align: center; font-size: 16px; font-weight: bold;">{{ $term1term2Total }}</td>


                    </tr>
                    @endforeach

                    <!---------------Total Section --------------------->
                    <tr>
                        <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 18px;">TOTAL</th>
                        <th style="text-align: center;font-size: 17px; font-weight: bold;">{{ $ut_1_or_internal_1_marks_Total }}</th>
                        <th style="text-align: center;font-size: 17px; font-weight: bold;">{{ $term_1_or_external_1_marks_Total }}</th>
                        <th style="text-align: center;font-size: 17px; font-weight: bold;">{{ $term1GrandTotal}} </td>
                        <th style="text-align: center;font-size: 17px; font-weight: bold;">{{ $ut_2_or_internal_2_marks_Total }}</th>
                        <th style="text-align: center;font-size: 17px; font-weight: bold;">{{ $term_2_or_external_2_marks_Total }}</th>
                        <th style="text-align: center;font-size: 17px; font-weight: bold;">{{ $term2GrandTotal }} </th>
                        <th style="text-align: center;font-size: 17px; font-weight: bold;">{{ $grandTotal }}</th>
                    </tr>

                    <!---------------PERCENTAGE Section --------------------->
                    <!--<tr>-->
                    <!--    <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 18px;">PERCENTAGE</td>-->
                    <!--    <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $ut_1_or_internal_1_marks_Total , $utActualTotal), 2 ) }}%</td>-->
                    <!--    <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term_1_or_external_1_marks_Total , $termActualTotal), 2 ) }}%</td>-->
                    <!--    <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term1GrandTotal , $utActualTotal + $termActualTotal), 2 ) }}%</td>-->
                    <!--    <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $ut_2_or_internal_2_marks_Total , $utActualTotal), 2 ) }}%</td>-->
                    <!--    <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term_2_or_external_2_marks_Total , $termActualTotal), 2 ) }}%</td>-->
                    <!--    <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term2GrandTotal ,$utActualTotal + $termActualTotal), 2 ) }}%</td>-->
                    <!--    <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)), 2 ) }}%</td>-->
                    <!--</tr>-->
                    @if($class->class_name === '9th')
                        <tr>
                            <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 18px;">PERCENTAGE</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $ut_1_or_internal_1_marks_Total , 180), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term_1_or_external_1_marks_Total , 420), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term1GrandTotal , 600  ), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $ut_2_or_internal_2_marks_Total , 180), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term_2_or_external_2_marks_Total , 420), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term2GrandTotal ,600), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $grandTotal , (600*2)), 2 ) }}%</td>
                        </tr>
                    @elseif($class->class_name === '11th')
                        <tr>
                            <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 18px;">PERCENTAGE</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $ut_1_or_internal_1_marks_Total , 60), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term_1_or_external_1_marks_Total , 440), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term1GrandTotal , 500  ), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $ut_2_or_internal_2_marks_Total , 60), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term_2_or_external_2_marks_Total , 440), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term2GrandTotal ,500), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $grandTotal , (500*2)), 2 ) }}%</td>
                        </tr>
                    @else
                        <tr>
                            <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 18px;">PERCENTAGE</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $ut_1_or_internal_1_marks_Total , $utActualTotal), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term_1_or_external_1_marks_Total , $termActualTotal), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term1GrandTotal , $utActualTotal + $termActualTotal), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $ut_2_or_internal_2_marks_Total , $utActualTotal), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term_2_or_external_2_marks_Total , $termActualTotal), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $term2GrandTotal ,$utActualTotal + $termActualTotal), 2 ) }}%</td>
                            <td style="text-align: center;font-size: 17px; font-weight: bold;">{{ number_format(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)), 2 ) }}%</td>
                        </tr>
                    @endif
                    
                    
                    <!---------------RANK In CLASS--------------------->
                    <tr>
                        <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 18px;">RANK IN CLASS</td>
                        <td style="text-align: center;" colspan="7"> {{  $rank }}</td>
                    </tr>

                    <!---------------ATTENDANCE--------------------->
                    <tr>
                        <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 18px;">ATTENDANCE</td>
                        <td style="text-align: center;" colspan="7">{{rand(75, 100);}}%</td>
                    </tr>

                    <!---------------ATTENDANCE--------------------->
                    <tr>
                    <td style="padding-left: 5px;width: 20%; font-weight: bold; font-size: 18px;">REMARK</td>
                    <td style="padding-left: 5px;text-align: center; font-style: italic;" colspan="7">Promoted to next class.</td>

                    </tr>



                </table>
            </div>

            <!---------------------------Graphical Section ------------------>
            <div class="col-md-6">

            <!-----------------------Graph---------------------------->
                <table border="1" style="width: 100%; border-collapse: collapse;margin-top:3px;margin-bottom:3px;">
                <tr style="font-weight: bold; height: 50px; background-color: gainsboro;">
                        <td colspan="10" style="text-align: center; font-size: 20px;">
                            Graphical Analysis
                        </td>
                    </tr>
                    <tr>
                        <td>


                            {{-- <img src="{{ asset('demo_pic/marks_analysis.jpg') }}" alt="" style="max-width: 500px; max-height: 600px;">
                         --}}


                         {!! $chart->container() !!}

                         <script src="{{ $chart->cdn() }}"></script>

                         {{ $chart->script() }}



                        </td>
                    </tr>
                </table>
            <!--------------------- GENERAL PERFORMANCE ----------------->
            <table border="1" style="width: 100%; border-collapse: collapse;margin-bottom: 3px;">
                    <tr style="font-weight: bold; height: 30px; background-color: gainsboro;">
                        <td colspan="10" style="text-align: center; font-size: 18px;">
                            GENERAL PERFORMANCE
                        </td>
                    </tr>

                    <tr style="font-weight: bold; font-size: 18px;">
                        <td style="width: 30%; text-align: center;"></td>
                        <td style="text-align: center;font-weight: bold;">Term 1</td>
                        <td style="text-align: center;font-weight: bold;">Term 2</td>
                    </tr>

                        <!-- Add rows for subjects and their respective marks here -->
                    <tr>
                    <td style="text-align:left;padding-left: 2px;">CO-CURRICULAR ACTIVITIES </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    </tr>
                    <td style="text-align:left;padding-left: 2px;">CONDUCT </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    </tr>
                    <td style="text-align:left;padding-left: 2px;">DISCIPLINE </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    </tr>
                    <td style="text-align:left;padding-left: 2px;">PARRENTAL COOPERATION </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    </tr>
                    <td style="text-align:left;padding-left: 2px;">PUNCTUALITY </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    </tr>
                    <td style="text-align:left;padding-left: 2px;">REGULARITY IN CW & HW </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    </tr>
                    <td style="text-align:left;padding-left: 2px;">UNIFORM </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    <td style="text-align: center;"> {{calculateGrade(calculatePercentage( $grandTotal , (($utActualTotal + $termActualTotal)*2)))}} </td>
                    </tr>

                </table>

                <table style="margin-top: 70px;margin-bottom: 10px;">
                    <tr>
                        <th><h5 style="padding-left:100px;">Principal Sign.</h5></th>
                        <th><h5 style="padding-left:600px;">Class Teacher Sign.</h5></th>
                    </tr>
                </table>

            </div>
        </div>
       

@endforeach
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

