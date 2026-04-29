@extends('layouts.dashboardapp')


@section('content')
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Custom styles */
        .noticeboard {
            max-width: 600px;
            margin: 0 auto;
            overflow: hidden;
            /* Hide overflow content */
        }

        .card-body {
            position: relative;
            /* Establish positioning context for the marquee */
            height: 200px;
            /* Set the height of the card body */
            overflow: hidden;
            /* Hide overflow content within the card body */
        }

        .marquee {
            position: absolute;
            /* Position the marquee text absolutely within the card body */
            top: 0;
            /* Align the marquee text to the top of the card body */
            left: 0;
            /* Align the marquee text to the left of the card body */
            width: 100%;
            /* Ensure the marquee text spans the entire width of the card body */
            animation: marquee 10s linear infinite;
            /* Adjust duration and timing function as needed */
        }

        @keyframes marquee {
            0% {
                transform: translateY(100%);
            }

            100% {
                transform: translateY(-100%);
            }
        }

        /* Add hover style to pause the animation */
        .marquee:hover {
            animation-play-state: paused;
        }
    </style>

<div class="row justify-content-center">
    <div class="col-xl-12 mb-30 text-left">
            <a href="#" class="btn btn-primary btn-sm" id="todaySchoolReport">
                <i class="fa fa-download me-2"></i>Today Dashboard Report
            </a>
    </div>
</div>

    <div class="row">
     
        <div class="col-xl-4 mb-30">
            <div class="card-box height-100-p widget-style1">
                <div class="d-flex flex-wrap align-items-center">

                    <div id="todayCollectionchart"></div> <!-- Paid Chart -->

                </div>
            </div>
        </div>
        <div class="col-xl-4 mb-30">
            <div class="card-box height-100-p widget-style1">
                <div class="d-flex flex-wrap align-items-center">

                    <div id="monthlyCollectionchart"></div> <!-- Paid Chart -->

                </div>
            </div>
        </div>
        <div class="col-xl-4 mb-30">
            <div class="card-box height-100-p widget-style1">
                <div class="d-flex flex-wrap align-items-center">

                    <div id="yearlyCollectionchart"></div> <!-- Paid Chart -->

                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-xl-4 mb-30">
            <div class="card-box height-100-p widget-style1">
                <div class="d-flex flex-wrap align-items-center">

                    <div id="profitLossPiechart"></div> <!-- Paid Chart -->

                </div>
            </div>
        </div>
        <div class="col-xl-8 mb-30">
            <div class="card-box height-100-p widget-style1">
                <div class="d-flex flex-wrap align-items-center">

                    <div id="monthlyDateWiseCollectionchart"></div> <!-- Paid Chart -->

                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12 mb-30">
            <div class="card-box height-100-p widget-style1">
                <div class="d-flex flex-wrap align-items-center">

                    <div id="yearlyMonthWiseCollectionchart"></div> <!-- Paid Chart -->

                </div>
            </div>
        </div>
    </div>


    {{-- <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-12 mb-30">
            <div class="col-lg-12 col-md-6 col-sm-12 mb-30">
                <h4 class="mb-20 h4">Today Fees Collection</h4>
                <div class="list-group">
                    <div class="list-group-item list-group-item-action">Total Tution Fees + Other Fees Collection<span
                            class="float-right font-weight-bold">₹{{ $todayTotalFeesCollection }} <a
                                href="{{ route('exportTodayTutionOtherReport', ['client' => $client]) }}"><span
                                    data-toggle="tooltip" title="Today Tution Fees + Other Fees Collection Report"> <i
                                        class="icon-copy ion-ios-list"></i></span></a></span></div>
                    <div class="list-group-item list-group-item-action">Total Transport Collection <span
                            class="float-right font-weight-bold">₹{{ $todayTotalTransport }}<a
                                href="{{ route('exportTodayTransportReport', ['client' => $client]) }}"><span
                                    data-toggle="tooltip" title="Today Transport Fees Collection Report"> <i
                                        class="icon-copy ion-ios-list"></i></span></a></span></div>
                    <a href="#" class="list-group-item list-group-item-action disabled active">Total Collection <span
                            class="float-right font-weight-bold">₹{{ $todayTotalCollection }}</span></a>
                    <a href="#" class="list-group-item list-group-item-action"
                        style="background-color: #F8A091;color:white;">Total Discount In Recp. <span
                            class="float-right font-weight-bold">₹{{ $todayTotalDiscount }}</span></a>
                    <a href="#" class="list-group-item list-group-item-action"
                        style="background-color: red;color:white;">Total Pending Amount In Recp. <span
                            class="float-right font-weight-bold">₹{{ $todayTotalPendingFees }}</span></a>

                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-12 mb-30">
            <div class="col-lg-12 col-md-6 col-sm-12 mb-30">

                <h4 class="mb-20 h4">Current Month Fees Collection</h4>
                <div class="list-group">
                    <div class="list-group-item list-group-item-action">For {{ $monthName }} Tution Fees + Other Fees
                        Collection <span class="float-right font-weight-bold">₹{{ $submitFeesForOnlyCurrentMonth }} <a
                                href="{{ route('exportCurrentMonthTutionOtherReport', ['client' => $client]) }}"><span
                                    data-toggle="tooltip" title="Current Month Tution Fees + Other Fees Collection Report">
                                    <i class="icon-copy ion-ios-list"></i></span></a></span></div>
                    <div class="list-group-item list-group-item-action">For {{ $monthName }} Transport Collection <span
                            class="float-right font-weight-bold">₹{{ $submitTransportFeesForOnlyCurrentMonth }}<a
                                href="{{ route('exportCurrentMonthTransportReport', ['client' => $client]) }}"><span
                                    data-toggle="tooltip" title="Current Month Transport Fees Collection Report"> <i
                                        class="icon-copy ion-ios-list"></i></span></a></span></div>
                    <a href="#" class="list-group-item list-group-item-action active">For {{ $monthName }} Total
                        Collection <span
                            class="float-right font-weight-bold">₹{{ $totalCollectionForCurrentMonthOnly }}</span></a>

                    <a href="#" class="list-group-item list-group-item-action">Total Tution Fees + Other Fees
                        Collection <span class="float-right font-weight-bold">₹{{ $currentMonthFeesCollection }}</span></a>
                    <a href="#" class="list-group-item list-group-item-action">Total Transport Collection <span
                            class="float-right font-weight-bold">₹{{ $currentMonthTotalTransport }}</span></a>
                    <a href="#" class="list-group-item list-group-item-action active">Total Collection <span
                            class="float-right font-weight-bold">₹{{ $currentMonthTotalCollection }}</span></a>


                    <a href="#" class="list-group-item list-group-item-action"
                        style="background-color: #F8A091;color:white;">Total Discount In Recp. <span
                            class="float-right font-weight-bold">₹{{ $currentMonthTotalDiscount }}</span></a>
                    <a href="#" class="list-group-item list-group-item-action"
                        style="background-color: red;color:white;">Total Pending Amount In Recp. <span
                            class="float-right font-weight-bold">₹{{ $currentMonthPendingFees }}</span></a>

                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-12 mb-30">
            <div class="col-lg-12 col-md-6 col-sm-12 mb-30">

                <h4 class="mb-20 h4">Current Session({{ $currentSession }}) Fees Collection</h4>
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action">Tution Fees + Other Fees Collection
                        <span class="float-right font-weight-bold">₹{{ $currentSessionFeesCollection }}</span></a>
                    <a href="#" class="list-group-item list-group-item-action">Total Transport Collection <span
                            class="float-right font-weight-bold">₹{{ $currentSessionTotalTransport }}</span></a>
                    <a href="#" class="list-group-item list-group-item-action active">Total Collection <span
                            class="float-right font-weight-bold">₹{{ $currentSessionTotalCollection }}</span></a>

                    <a href="#" class="list-group-item list-group-item-action"
                        style="background-color: red;color:white;">Tution Fees + Other Fees Balance <span
                            class="float-right font-weight-bold">₹{{ $currentSessionPendingFees }}</span></a>
                    <a href="#" class="list-group-item list-group-item-action"
                        style="background-color: red;color:white;">Total Transport Balance <span
                            class="float-right font-weight-bold">₹{{ $currentSessionPendingTransportFees }}</span></a>
                    <a href="#" class="list-group-item list-group-item-action active"
                        style="background-color: red;color:white;">Total Balance <span
                            class="float-right font-weight-bold">₹{{ $currentSessionTotalPendingFees }}</span></a>

                </div>
            </div>
        </div>
    </div> --}}

    {{-- <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-12 mb-30">
            <div class="col-lg-12 col-md-6 col-sm-12 mb-30">

                <h4 class="mb-20 h4">Attendance</h4>
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action">Today Present Staff <span
                            class="float-right font-weight-bold">{{ count($empAttendance) }} /
                            {{ $totalActiveStaffs }}</span></a>
                    <a href="#" class="list-group-item list-group-item-action">Today Present Student <span
                            class="float-right font-weight-bold">876/983</span></a>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-12 mb-30">
            <div class="col-lg-12 col-md-6 col-sm-12 mb-30">

                <h4 class="mb-20 h4">Student</h4>
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action">Total Old Student <span
                            class="float-right font-weight-bold">87</span></a>
                    <a href="#" class="list-group-item list-group-item-action">Total New Student <span
                            class="float-right font-weight-bold">877</span></a>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 col-sm-12 mb-30">
            <div class="col-lg-12 col-md-6 col-sm-12 mb-30">

                <h4 class="mb-20 h4">Current Month Expences</h4>
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action">Academic Expences <span
                            class="float-right font-weight-bold">₹87</span></a>
                    <a href="#" class="list-group-item list-group-item-action">Transport Expences <span
                            class="float-right font-weight-bold">₹877</span></a>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="row">
        <div class="col-sm-4">
            <div class="container noticeboard">
                <div class="card">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <span>Today Staff Attendance</span>
                        <span>
                            Total Present: <span id="totalPresent" class="font-weight-bold">0</span> |
                            Total Absent: <span id="totalAbsent" class="font-weight-bold">0</span>
                        </span>
                    </div>
                    <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                        <ul class="list-group list-group-flush" id="staffAttendanceList">
                            <!-- The list of staff attendance will be dynamically updated here -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-4">
            <div class="container noticeboard">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="mb-0">Today Student Attendance</span>
                            <div>
                                <select id="classSelect" class="form-select d-inline-block" aria-label="Select Class">
                                    <option value="ALL">All</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->class_slug }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <div>
                                Total Present: <span id="totalPresentStudent" class="font-weight-bold">0</span>
                            </div>
                            <div>
                                Total Absent: <span id="totalAbsentStudent" class="font-weight-bold">0</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                        <ul class="list-group list-group-flush" id="studentAttendanceList">
                            <!-- The list of student attendance will be dynamically updated here -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>




        <div class="col-sm-4">
            <div class="container noticeboard">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        Today Birthday's
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush marquee" id="eventsList">
                            <!-- This list will be dynamically updated -->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
        // JavaScript to toggle animation on hover
        const marquee = document.querySelector('.marquee');
        marquee.addEventListener('mouseover', () => {
            marquee.style.animationPlayState = 'paused';
        });
        marquee.addEventListener('mouseout', () => {
            marquee.style.animationPlayState = 'running';
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#loader').show();
            let todatData = [];
            let currentMonthData = [];
            let currentSessionData = [];

            var client = "{{ $client }}"; // Client from Blade template
            var staffId = "{{ $staffId }}";
            function fetchData() {

                // AJAX Request to Fetch Data
                $.ajax({
                    url: "/" + client + "/dashboardreport?staff_id="+staffId,
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        todatData[0] = response?.todayTuitionFees;
                        todatData[1] = response?.todayTransportFees;
                        todatData[2] = response?.todayOtherFees;
                        todatData[3] = response?.todayDiscount;
                        todatData[4] = response?.todayExpences;
                        todatData[5] = response?.todayTotalFees;


                        currentMonthData[0] = response?.currentMonthTuitionFees;
                        currentMonthData[1] = response?.currentMonthTransportFees;
                        currentMonthData[2] = response?.currentMonthOtherFees;
                        currentMonthData[3] = response?.currentMonthDiscount;
                        currentMonthData[4] = response?.currentMonthExpences;
                        currentMonthData[5] = response?.currentMonthTotalFees;


                        currentSessionData[0] = response?.currentSessionTuitionFees;
                        currentSessionData[1] = response?.currentSessionTransportFees;
                        currentSessionData[2] = response?.currentSessionOtherFees;
                        currentSessionData[3] = response?.currentSessionDiscount;
                        currentSessionData[4] = response?.currentSessionExpence;
                        currentSessionData[5] = response?.currentSessionTotalFees;

                        /*********************Monthly*****************************/

                        /********************************************************/


                        todayBalanceSheetRenderChart(todatData);
                        monthlyBalanceSheetRenderChart(currentMonthData);
                        yearlyBalanceSheetRenderChart(currentSessionData);
                        renderMonthlyChart(
                            response?.monthArray,
                            response?.tuitionFeesArray,
                            response?.transportFeesArray,
                            response?.otherFeesArray,
                            response?.discountFeesArray,
                            response?.totalExpencesArray,
                            response?.totalFeesArray,
                        );

                        renderYearlyChart(
                            response?.allMonths,
                            response?.currentsessionTuitionFeesArray,
                            response?.currentsessionTransportFeesArray,
                            response?.currentsessionOtherFeesArray,
                            response?.currentsessionDiscountFeesArray,
                            response?.currentsessionExpencesArray,
                            response?.currentsessionTotalFeesArray,
                        );
                        var totalcollection = response?.currentSessionTuitionFees + response
                            ?.currentSessionTransportFees + response?.currentSessionOtherFees;

                        profitLossChart(totalcollection, response?.currentSessionExpence);
                        //*************************Employee Attendance*************************//
                        var staffAttendanceList = $('#staffAttendanceList');
                        staffAttendanceList.empty(); // Clear the existing content
                        // Update total counts
                        $('#totalPresent').text(response?.staffAttendance?.total_present);
                        $('#totalAbsent').text(response?.staffAttendance?.total_absent);
                        // Check if there are employees in the response
                        if (response?.staffAttendance?.employees && response?.staffAttendance?.employees.length > 0) {
                            $.each(response?.staffAttendance?.employees, function(index, employee) {
                                // Determine the status (Present/Absent) and format entry/exit times if available
                                var status = employee.status === 'Present' ? 'Present' :
                                    'Absent';
                                var entryTime = employee.first_entry_time ? moment(employee
                                    .first_entry_time).format('H:mm A') : 'N/A';
                                var exitTime = employee.exit_time ? moment(employee.exit_time)
                                    .format('H:mm A') : 'N/A';

                                // Create the list item dynamically
                                var listItem = `
                                    <li class="list-group-item d-flex justify-content-between align-items-center ${index % 2 === 0 ? 'bg-light' : 'bg-white'}">
                                        <div>
                                            <strong>Employee ID:</strong> ${employee.empid}<br>
                                            <strong>Name:</strong> ${employee.name}<br>
                                            <strong>Status:</strong> ${status}<br>
                                            <strong>Entry Time:</strong> ${entryTime}<br>
                                            <strong>Exit Time:</strong> ${exitTime}
                                        </div>
                                        <span class="badge badge-${status === 'Present' ? 'primary' : 'danger'} badge-pill">${status}</span>
                                    </li>
                                `;
                                staffAttendanceList.append(listItem);
                            });
                        } else {
                            staffAttendanceList.append(
                                '<li class="list-group-item">No staff attendance data for today.</li>'
                                );
                        }

                        /*******************************************************************/
                        //*************************Student Attendance*************************//
                        var studentAttendanceList = $('#studentAttendanceList');
                        studentAttendanceList.empty(); // Clear the existing content
                        // Update total counts
                        $('#totalPresentStudent').text(response?.studentAttendance?.total_present);
                        $('#totalAbsentStudent').text(response?.studentAttendance?.total_absent);
                        // Check if there are employees in the response
                        if (response?.studentAttendance?.students && response?.studentAttendance?.students.length > 0) {
                            $.each(response?.studentAttendance?.students, function(index, student) {
                                // Determine the status (Present/Absent) and format entry/exit times if available
                                var status = student.status === 'Present' ? 'Present' :
                                    'Absent';
                                // var entryTime = student.first_entry_time ? moment(student
                                //     .first_entry_time).format('H:mm A') : 'N/A';
                                // var exitTime = employee.exit_time ? moment(student.exit_time)
                                //     .format('H:mm A') : 'N/A';

                                // Create the list item dynamically
                                var listItem = `
                                    <li class="list-group-item d-flex justify-content-between align-items-center ${index % 2 === 0 ? 'bg-light' : 'bg-white'}">
                                        <div>
                                            <strong>Roll No:</strong> ${student.roll_no}<br>
                                            <strong>Name:</strong> ${student.name}<br>
                                            <strong>Father:</strong> ${student.father}<br>
                                            <strong>Status:</strong> ${status}<br>
                                            <strong>Class:</strong> ${student.class}<br>
                                            <strong>Contact:</strong> ${student.contact}<br>
                                        </div>
                                        <span class="badge badge-${status === 'Present' ? 'primary' : 'danger'} badge-pill">${status}</span>
                                    </li>
                                `;
                                studentAttendanceList.append(listItem);
                            });
                        } else {
                            studentAttendanceList.append(
                                '<li class="list-group-item">No staff attendance data for today.</li>'
                                );
                        }

                        /********************************Today Birthday***********************************/

                            // Clear the current list
                            $('#eventsList').empty();

                            if (response?.birthdayList?.length > 0) {
                                // Loop through the response and append each item to the list
                                $.each(response?.birthdayList, function(index, item) {
                                    if(item.role == 'Student')
                                   {
                                    $('#eventsList').append(`
                                        <li class="list-group-item">
                                            <strong>Student:</strong> ${item.name} <br><strong>Roll No.:</strong> ${item.id ?? 'N/A'} <br><strong>Class:</strong> ${item.class ?? 'N/A'} <br>
                                        </li>
                                    `);
                                   }
                                   else
                                   {
                                    $('#eventsList').append(`
                                        <li class="list-group-item">
                                            <strong>Staff:</strong> ${item.name} <br> <strong>Staff ID:</strong> ${item.id ?? 'N/A'}
                                        </li>
                                    `);
                                   }
                                });
                            } else {
                                // If no birthdays, show a message
                                $('#eventsList').append(`<li class="list-group-item">No birthdays today.</li>`);
                            }


                        /*******************************************************************/

                        $('#loader').hide();
                    },
                    error: function(xhr) {
                        $('#loader').hide();
                        console.error(xhr.responseText); // Log any errors
                    }
                });
            }
            // Automatically fetch data when the page loads
            fetchData();
        });

        // Object to store the chart instances
        const charts = {};

        function todayBalanceSheetRenderChart(todayData) {
            var colors = ['#1ab7ea', '#0084ff', '#00e396', '#feb019', '#31ad1d', '#ff4560'];

            var options = {
                title: {
                    text: 'Today Fees Collection And Expenses Data', // Set dynamic title
                    align: 'center', // Align the title (e.g., 'left', 'center', 'right')
                    margin: 10, // Margin above the title
                    style: {
                        fontSize: '16px', // Font size of the title
                        color: '#333' // Color of the title
                    }
                },
                series: [{
                    data: todayData // Values for the bars (6 bars)
                }],
                chart: {
                    height: 350,
                    width: 500,
                    type: 'bar',
                     toolbar: {
                        show: false // Hide export toolbar
                    }
                },
                colors: colors,
                plotOptions: {
                    bar: {
                        columnWidth: '60%', // Adjusted to reduce bar width
                        distributed: true,
                        dataLabels: {
                            position: 'top' // Show labels at the top of each bar
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '12px',
                        colors: ['#333']
                    },
                    formatter: function(val) {
                        return "₹" + formatCurrency(val); // Format value with currency
                    }
                },
                tooltip: {
                    enabled: true, // Enable tooltips for better interactivity
                    y: {
                        formatter: function(val) {
                            return "₹" + formatCurrency(val); // Format tooltip values with currency
                        }
                    }
                },
                legend: {
                    show: false // Disable legend as it is not necessary
                },
                xaxis: {
                    categories: [
                        'Tuition Fees',
                        'Transport',
                        'Other Fees',
                        'Discount',
                        'Expenses',
                        'Total'
                    ],
                    labels: {
                        style: {
                            colors: colors,
                            fontSize: '12px'
                        }
                    }
                }
            };

            // Function to format currency (e.g., ₹1,000,000)
            function formatCurrency(value) {
                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            var chart = new ApexCharts(document.querySelector("#todayCollectionchart"), options);
            chart.render();
        }


        function monthlyBalanceSheetRenderChart(currentMonthData) {
            // Get the current date, month, and year
            const today = new Date();
            const currentYear = today.getFullYear();
            const currentMonth = today.getMonth(); // 0-indexed (0 = January, 1 = February, etc.)

            // Get the current month's name
            const monthNames = [
                "January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"
            ];
            const currentMonthName = monthNames[currentMonth];

            var colors = ['#1ab7ea', '#0084ff', '#00e396', '#feb019', '#31ad1d', '#ff4560'];

            var options = {
                title: {
                    text: `${currentMonthName} ${currentYear} Fees Collection And Expenses Data`, // Set dynamic title
                    align: 'center',
                    margin: 10,
                    style: {
                        fontSize: '16px',
                        color: '#333'
                    }
                },
                series: [{
                    data: currentMonthData // Values for the bars
                }],
                chart: {
                    height: 350,
                    width: 500,
                    type: 'bar',
                     toolbar: {
                        show: false // Hide export toolbar
                    }
                },
                colors: colors,
                plotOptions: {
                    bar: {
                        columnWidth: '60%', // Adjusted column width
                        distributed: true,
                        dataLabels: {
                            position: 'top' // Labels appear on top of the bars
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '12px',
                        colors: ['#333']
                    },
                    formatter: function(val) {
                        return "₹" + formatCurrency(val); // Format values with currency
                    }
                },
                tooltip: {
                    enabled: true, // Enable tooltips for better user interaction
                    y: {
                        formatter: function(val) {
                            return "₹" + formatCurrency(val); // Format tooltip values with currency
                        }
                    }
                },
                legend: {
                    show: false // No legend needed
                },
                xaxis: {
                    categories: [
                        'Tuition Fees',
                        'Transport',
                        'Other Fees',
                        'Discount',
                        'Expenses',
                        'Total'
                    ],
                    labels: {
                        style: {
                            colors: colors,
                            fontSize: '12px'
                        }
                    }
                }
            };

            // Function to format currency (e.g., ₹1,000,000)
            function formatCurrency(value) {
                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            // Render the chart
            var chart = new ApexCharts(document.querySelector("#monthlyCollectionchart"), options);
            chart.render();
        }


        function yearlyBalanceSheetRenderChart(currentSessionData, currentSession) {
            var colors = ['#1ab7ea', '#0084ff', '#00e396', '#feb019', '#31ad1d', '#ff4560'];

            var options = {
                title: {
                    text: `{{ getCurrentSession() }} Fees Collection And Expenses Data`, // Set dynamic title with session
                    align: 'center',
                    margin: 10,
                    style: {
                        fontSize: '16px',
                        color: '#333'
                    }
                },
                series: [{
                    data: currentSessionData // Values for the bars
                }],
                chart: {
                    height: 350,
                    width: 500,
                    type: 'bar',
                     toolbar: {
                        show: false // Hide export toolbar
                    }
                },
                colors: colors,
                plotOptions: {
                    bar: {
                        columnWidth: '75%',
                        distributed: true,
                        dataLabels: {
                            position: 'top' // Data labels at the top of the bars
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '12px',
                        colors: ['#333']
                    },
                    formatter: function(val) {
                        return "₹" + formatCurrency(val); // Format with currency
                    }
                },
                tooltip: {
                    enabled: true, // Enable tooltips
                    y: {
                        formatter: function(val) {
                            return "₹" + formatCurrency(val); // Tooltip currency formatting
                        }
                    }
                },
                legend: {
                    show: false
                },
                xaxis: {
                    categories: [
                        'Tuition Fees',
                        'Transport',
                        'Other Fees',
                        'Discount',
                        'Expenses',
                        'Total'
                    ],
                    labels: {
                        style: {
                            colors: colors,
                            fontSize: '12px'
                        }
                    }
                }
            };

            // Function to format currency (e.g., ₹1,000,000)
            function formatCurrency(value) {
                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            // Render the chart
            var chart = new ApexCharts(document.querySelector("#yearlyCollectionchart"), options);
            chart.render();
        }

        function renderMonthlyChart(dateCategories, tuitionFeesArray, transportFeesArray, otherFeesArray, discountFeesArray,
            totalExpencesArray) {
            // Get the current month and year
            const today = new Date();
            const currentYear = today.getFullYear();
            const currentMonth = today.getMonth(); // 0-indexed (0 = January, 1 = February, etc.)
            const currentDate = today.getDate(); // Get the current date

            // Get the current month's name
            const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September",
                "October", "November", "December"
            ];
            const currentMonthName = monthNames[currentMonth];

            // Chart options
            var options = {
                title: {
                    text: `${currentMonthName} Fees Collection Data`, // Set dynamic title
                    align: 'center', // Align the title (e.g., 'left', 'center', 'right')
                    margin: 10, // Margin above the title
                    style: {
                        fontSize: '16px', // Font size of the title
                        color: '#333' // Color of the title
                    }
                },
                series: [{
                        name: 'Tuition Fees',
                        data: tuitionFeesArray
                    }, {
                        name: 'Transport Fees',
                        data: transportFeesArray
                    }, {
                        name: 'Other Fees',
                        data: otherFeesArray
                    },
                    {
                        name: 'Discount',
                        data: discountFeesArray
                    },
                    {
                        name: 'Expenses',
                        data: totalExpencesArray
                    }
                ],
                chart: {
                    type: 'bar',
                    height: 350,
                    width: 1000,
                    stacked: true,
                    stackType: '100%', // Set to 100% stacking
                     toolbar: {
                        show: false // Hide export toolbar
                    }
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        legend: {
                            position: 'bottom',
                            offsetX: -10,
                            offsetY: 0
                        }
                    }
                }],
                xaxis: {
                    categories: dateCategories,
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    custom: function({
                        series,
                        dataPointIndex,
                        w
                    }) {
                        let tooltipText = '';
                        let total = 0; // To calculate the total

                        // Show all series data in the tooltip
                        for (let i = 0; i < series.length; i++) {
                            const value = series[i][dataPointIndex];

                            // Show all values in the tooltip
                            tooltipText +=
                                `<strong style="padding:5px;">${w.globals.seriesNames[i]}:</strong> ₹${value.toLocaleString('en-IN')}<br>`;

                            // Only sum Tuition, Transport, and Other Fees (indexes 0, 1, 2) for the total
                            if (i === 0 || i === 1 || i === 2) {
                                total += value;
                            }
                        }

                        // Add total at the end, only for Tuition, Transport, and Other Fees
                        tooltipText +=
                            `<hr><strong style="padding:5px;">Total (Tuition + Other + Transport):&nbsp;₹${total.toLocaleString('en-IN')}</strong>`;

                        return tooltipText; // Return the complete tooltip text
                    }
                }
            };

            // Render the chart
            var chart = new ApexCharts(document.querySelector("#monthlyDateWiseCollectionchart"), options);
            chart.render();
        }



        function renderYearlyChart(allMonths, tuitionFees, transportFees, otherFees, discountFees, expenses) {
            // Chart options
            var options = {
                series: [{
                        name: 'Tuition Fees',
                        data: tuitionFees
                    },
                    {
                        name: 'Other Fees',
                        data: otherFees
                    },
                    {
                        name: 'Discount Fees',
                        data: discountFees // Show discount as negative for stacking
                    },
                    {
                        name: 'Transport Fees',
                        data: transportFees
                    },
                    {
                        name: 'Expenses',
                        data: expenses // Show expenses as negative for stacking
                    }
                ],
                chart: {
                    type: 'bar',
                    height: 350,
                    width: 1600,
                    stacked: true, // Enable stacking
                     toolbar: {
                        show: false // Hide export toolbar
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        endingShape: 'rounded'
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb',
                        'Mar'
                    ], // School session from April to March
                },
                yaxis: {
                    title: {
                        text: '₹ (thousands)' // Currency label
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    custom: function({
                        series,
                        seriesIndex,
                        dataPointIndex
                    }) {
                        // Create a tooltip showing all values for the month
                        let tooltipText = `<strong>${options.xaxis.categories[dataPointIndex]}:</strong><br>`;

                        // Calculate the total collection (Tuition + Transport + Other) for the month
                        const tuition = series[0][dataPointIndex];
                        const other = series[1][dataPointIndex];
                        const transport = series[3][dataPointIndex];

                        const totalCollection = tuition + other + transport; // Calculate total collection

                        // Add the individual series values to the tooltip
                        for (let i = 0; i < series.length; i++) {
                            const value = series[i][dataPointIndex];
                            const sign = value < 0 ? "-" : ""; // Negative for discounts and expenses
                            tooltipText +=
                                `<strong>${options.series[i].name}:</strong> ₹${sign}${Math.abs(value).toLocaleString('en-IN')}<br>`;
                        }

                        // Add total collection at the end of the tooltip
                        tooltipText +=
                            `<hr><strong>Total Collection (Tuition + Transport + Other):</strong> ₹${totalCollection.toLocaleString('en-IN')}`;

                        return tooltipText;
                    }
                },
                title: {
                    text: 'School Fees Collection Data (April to March)', // Set dynamic title
                    align: 'center', // Align the title
                    margin: 10, // Margin above the title
                    style: {
                        fontSize: '16px', // Font size of the title
                        color: '#333' // Color of the title
                    }
                }
            };

            // Render the chart
            var chart = new ApexCharts(document.querySelector("#yearlyMonthWiseCollectionchart"), options);
            chart.render();
        }

        // Profit Loss Chart
        function profitLossChart(total, expences) {

            var options = {
                title: {
                    text: `Collection And Expences of {{ getCurrentSession() }}`, // Set dynamic title
                    align: 'center', // Align the title (e.g., 'left', 'center', 'right')
                    margin: 10, // Margin above the title
                    style: {
                        fontSize: '16px', // Font size of the title
                        color: '#333' // Color of the title
                    }
                },
                series: [total, expences],
                chart: {
                    width: 380,
                    type: 'pie',
                },
                labels: ['Total Collection', 'Expences'],
                legend: {
                    position: 'bottom' // Set the legend position at the bottom for all screen sizes
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200
                        }
                    }
                }]
            };

            var chart = new ApexCharts(document.querySelector("#profitLossPiechart"), options);
            chart.render();
        }
    </script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function () {
        var client = "{{ $client }}"; // Client from Blade template
        $('#classSelect').change(function () {
            var classId = $(this).val();
            if (classId) {
                $.ajax({
                    url: '/' + client + '/get_student_attendance/' + classId, // Adjust this URL based on your route
                    method: 'GET',
                    success: function (response) {
                        var studentAttendanceList = $('#studentAttendanceList');
                        studentAttendanceList.empty(); // Clear the existing content
                        // Update total counts
                        $('#totalPresentStudent').text(response?.total_present);
                        $('#totalAbsentStudent').text(response?.total_absent);
                        // Check if there are employees in the response
                        if (response?.students && response?.students.length > 0) {
                            $.each(response?.students, function(index, student) {
                                // Determine the status (Present/Absent) and format entry/exit times if available
                                var status = student.status === 'Present' ? 'Present' :
                                    'Absent';
                                // var entryTime = student.first_entry_time ? moment(student
                                //     .first_entry_time).format('H:mm A') : 'N/A';
                                // var exitTime = employee.exit_time ? moment(student.exit_time)
                                //     .format('H:mm A') : 'N/A';

                                // Create the list item dynamically
                                var listItem = `
                                    <li class="list-group-item d-flex justify-content-between align-items-center ${index % 2 === 0 ? 'bg-light' : 'bg-white'}">
                                        <div>
                                            <strong>Roll No:</strong> ${student.roll_no}<br>
                                            <strong>Name:</strong> ${student.name}<br>
                                            <strong>Father:</strong> ${student.father}<br>
                                            <strong>Status:</strong> ${status}<br>
                                            <strong>Class:</strong> ${student.class}<br>
                                            <strong>Contact:</strong> ${student.contact}<br>
                                        </div>
                                        <span class="badge badge-${status === 'Present' ? 'primary' : 'danger'} badge-pill">${status}</span>
                                    </li>
                                `;
                                studentAttendanceList.append(listItem);
                            });
                        } else {
                            studentAttendanceList.append(
                                '<li class="list-group-item">No staff attendance data for today.</li>'
                                );
                        }
                    },
                    error: function (xhr) {
                        // Handle error
                        console.error('Error fetching attendance:', xhr);
                    }
                });
            } else {
                // Clear the list and totals if no class is selected
                $('#studentAttendanceList').empty();
                $('#totalPresentStudent').text('0');
                $('#totalAbsentStudent').text('0');
            }
        });
        
        
        
        
        
            $(document).on("click", "#todaySchoolReport", function() {
                var clientId = "{{ $client }}"; // Replace with dynamic client ID

                // Get the current month and year
                var currentDate = new Date();
                var month = currentDate.toLocaleString('default', {
                    month: 'long'
                }); // Full month name (e.g., "April")
                var year = currentDate.getFullYear();

                // Construct the file name
                var filename = `todaySchoolReport.xlsx`;
                   $('#loader').show();
                $.ajax({
                    url: `/${clientId}/export/todaySchoolReport`,
                    type: "GET",
                    xhrFields: {
                        responseType: "blob"
                    },
                    success: function(data, status, xhr) {
                        var blob = new Blob([data], {
                            type: xhr.getResponseHeader("Content-Type")
                        });

                        var link = document.createElement("a");
                        link.href = window.URL.createObjectURL(blob);
                        link.download = filename; // Set dynamic filename
                        link.click();
                           $('#loader').hide();
                    },
                    error: function() {
                        alert("Download failed! Please try again.");
                    }
                });
            });
            
    });
</script>

@endsection
