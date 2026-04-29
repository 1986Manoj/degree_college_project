@extends('layouts.dashboardapp')


@section('content')
    @php
        //  $students = [
        //     ['student_id' => 'SNIIC1001', 'name' => 'John Doe'],
        //     ['student_id' => 'SNIIC1002', 'name' => 'Jane Smith'],
        //     ['student_id' => 'SNIIC1003', 'name' => 'Alice Johnson'],
        //     // Add more students as needed
        // ];

    @endphp



    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
        integrity="sha512-ujaUvIKJwvYytLujbswEaWj8kvAx1kzqdHEFeq1dceG2wu6qVWrQ6PvBGq0ofyo3z0rCyVDtD6BN33y6n17lXg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .expand-header {
            background-color: #284e09;
            color: #ffffff;
            cursor: pointer;
        }

        .expand-header i {
            float: right;
            margin-top: 5px;
        }

        .student-main-tr {
            background-color: #082d52;
            color: #ffffff;
        }

        .student-tr {
            background-color: #164676;
            color: #ffffff;
        }

        .student-child-tr {
            background-color: #2e6195;
            color: #ffffff;
        }

        .student-fees-table {
            background-color: #b2d1f0;
            color: #120101;
        }

        .student-col {
            width: 200px !important;
        }

        .nowrap {
        white-space: nowrap;
    }


    </style>


    <div class="row">

        <div class="container mt-4 col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Class Fees</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered col-sm-12">
                            <thead>
                                <tr class="student-main-tr">
                                    <th class="student-col">Student</th>
                                    <th class="student-col">Total Fees</th>
                                    <th class="student-col">April</th>
                                    <th class="student-col">May</th>
                                    <th class="student-col">June</th>
                                    <th class="student-col">July</th>
                                    <th class="student-col">August</th>
                                    <th class="student-col">September</th>
                                    <th class="student-col">Octuber</th>
                                    <th class="student-col">November</th>
                                    <th class="student-col">December</th>
                                    <th class="student-col">January</th>
                                    <th class="student-col">February</th>
                                    <th class="student-col">March</th>
                                    <!-- Add more months here -->
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($feesDetailArray as $index => $student)
                                    <tr class="student-row student-tr" data-student-id="student{{$index}}">
                                        <td class="expand-header">
                                            <i class="icon-copy fa fa-eye" aria-hidden="true">{{$student['student']->roll_no}}</i>

                                        </td>
                                        <td>$200</td>
                                        <td>$100</td>
                                        <td>$100</td>
                                        <td>$0</td>
                                        <td>$100</td>
                                        <td>$100</td>
                                        <td>$0</td>
                                        <td>$100</td>
                                        <td>$100</td>
                                        <td>$0</td>
                                        <td>$100</td>
                                        <td>$100</td>
                                        <td>$0</td>
                                        <!-- Add more fee amounts for each month -->
                                    </tr>
                                    <tr class="fees-details" id="fees-student{{$index}}" style="display: none;">

                                        <!----------------Student Info Column ------>
                                        <td>
                                            <table class="table">
                                                <tr>
                                                    <th class="student-child-tr">Name</th>
                                                    <td class="nowrap">{{getFullName($student['student']->first_name,$student['student']->middle_name,$student['student']->last_name)}}</td>
                                                </tr>
                                                <tr>
                                                    <th class="student-child-tr">Class</th>
                                                    <td class="nowrap">{{$student['student']->schoolClass->class_name}} {{$student['student']->section}} </td>
                                                </tr>
                                                <tr>
                                                    <th class="student-child-tr">Father</th>
                                                    <td class="nowrap">{{$student['student']->father_name}}</td>
                                                </tr>
                                                <tr>
                                                    <th class="student-child-tr">Mobile</th>
                                                    <td class="nowrap">{{$student['student']->father_contact}}</td>
                                                </tr>
                                            </table>
                                        </td>
                                        <!----------------Fees Total Info Column ----------->
                                        @foreach ($student['monthsFees'] as $monthFees)

                                            <td>

                                               @if($monthFees['feesDetailForMonth'])

                                                <table class="table student-fees-table">


                                                    <tr>
                                                        <th>Rep. No</th>
                                                        <th>Fees</th>
                                                        <th>Amount</th>
                                                        <th>Submit</th>
                                                        <th>Discount</th>
                                                        <th>Balance</th>
                                                    </tr>
                                                  @foreach ($monthFees['feesDetailForMonth'] as $monthFee)


                                                    <tr>
                                                        <td>{{ $monthFee->receipt_no  }}</td>
                                                        <td>{{ $monthFee->fees_type  }}</td>
                                                        <td>{{ $monthFee->actual_fees  }}</td>
                                                        <td>{{ $monthFee->paid_amount  }}</td>
                                                        <td>{{ $monthFee->discount  }}</td>
                                                        <td>{{ $monthFee->due_amount  }}</td>
                                                    </tr>
                                                 @endforeach
                                                </table>
                                                @else
                                                 <h3>Pending</h3>
                                                @endif
                                            </td>

                                        @endforeach

                                        <!----------------Every Months Info------------------>
                                    </tr>
                                  @endforeach
                                <!-- Add more student rows here -->
                                <!-- Add more student rows here -->
                                <!-- Add more student rows here -->
                                <!-- Add more student rows here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // JavaScript function to toggle fees details visibility
        function toggleFees(studentId) {
            var feesRow = document.getElementById('fees-' + studentId);
            if (feesRow.style.display === 'none') {
                feesRow.style.display = 'table-row';
            } else {
                feesRow.style.display = 'none';
            }
        }

        // Add event listener to each student row to toggle fees details
        document.querySelectorAll('.student-row').forEach(function(element) {
            element.querySelector('.expand-header').addEventListener('click', function() {
                var studentId = element.dataset.studentId;
                toggleFees(studentId);
                var icon = element.querySelector('i');
                if (feesRow.style.display === 'none') {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-up');
                } else {
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                }
            });
        });
    </script>
@endsection
