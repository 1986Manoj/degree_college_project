@extends('layouts.dashboardapp')

@section('content')
    <style>
        #staffTimeTable th,
        #staffTimeTable td {
            border: 1px solid black;
            padding: 8px;
            font-size: 12px;
            text-align: center;
        }

        #staffTimeTable {
            border-collapse: collapse;
            width: 100%;
            table-layout: auto;
        }

        #staffTimeTable thead th {
            background-color: #0a1f89;
            color: white;
        }

        #staffTimeTable tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .table-wrapper {
            width: 100%;
            overflow: visible;
            position: relative;
        }

        @media print {
            body {
                margin: 0;
                padding: 0;
                font-size: 10px;
            }

            #printButton {
                display: none;
            }

            .table-wrapper {
                overflow: visible;
            }

            #staffTimeTable {
                width: 100%;
                page-break-before: always;
                page-break-inside: avoid;
            }

            table {
                width: 100%;
                page-break-inside: avoid;
            }

            th,
            td {
                padding: 4px;
                font-size: 10px;
            }

            .subtable-entry {
                padding: 2px;
                font-size: 8px;
            }

            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            html,
            body {
                transform: scale(0.8);
                transform-origin: top left;
                width: 100%;
                height: 100%;
            }

            .table-wrapper {
                width: 100%;
                overflow: hidden;
            }
        }

        #printButton {
            margin-bottom: 10px;
        }
    </style>

    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Time Table </h4>
                </div>
                <div class="pull-right">
                    <button id="printButton" class="btn btn-primary" onclick="printTimeTable()">Print Time Table</button>
                </div>
            </div>
            <div class="table-wrapper" id="timeTableSection">
                 @include('layouts.school_header', ['client' => $client])
                 <h4 class="h4" style='text-align:center;'>Time Table </h4>
                <table id="staffTimeTable">
                    <thead>
                        <tr>
                            <th>Periods/Class</th>
                            <!-- Add class headers dynamically -->
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Dynamic rows will be appended here by jQuery -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            var client = "{{ $client }}";

            function fetchList() {
                $.ajax({
                    url: "/" + client + "/getTimeTableClassWise",
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        var periodList = response?.busy_teachers_period_wise;
                        var classesData = response?.classes_with_periods;
                        var availableTeachers = response?.free_teachers_period_wise;

                        if (periodList && periodList.length > 0 && classesData && classesData.length >
                            0) {
                            // Create the header row with classes
                            var theadRow = `<tr><th>Periods/Class</th>`;
                            classesData.forEach(function(classItem) {
                                theadRow += `<th>${classItem.class_name}</th>`;
                            });
                            theadRow += `<th>Available Teachers</th></tr>`;
                            $('#staffTimeTable thead').html(theadRow);

                            // Create table body rows with periods as the first column
                            $('#staffTimeTable tbody').empty();

                            periodList.forEach(function(period) {
                                var row =
                                    `<tr><td><strong>${period.period}<br>${convertTo12Hour(period.start_time)} - ${convertTo12Hour(period.end_time)}</strong></td>`;

                                // Variable to check if the current period is lunch break
                                var isLunchBreak = false;

                                classesData.forEach(function(classItem) {
                                    var periodData = classItem.periods[period.period] ||
                                        [];
                                    var periodContent = createSubtable(periodData);

                                    // Check if the period is a lunch break
                                    if (periodContent === "Lunch Break") {
                                        isLunchBreak = true;
                                        row +=
                                            `<td><h6 style='color:red;'>${periodContent}</h6></td>`;
                                    } else {
                                        row += `<td>${periodContent}</td>`;
                                    }
                                });

                                // Append available teachers for the current period only if it's not a lunch break
                                if (!isLunchBreak) {
                                    var periodIndex = period.period;
                                    var availableTeachersList = (availableTeachers[
                                        periodIndex] || []).map(function(teacher) {
                                        return `<ul><li><b>${teacher}</b></li></ul>`;
                                    }).join('');

                                    row +=
                                        `<td>${availableTeachersList || 'No available teachers'}</td>`;
                                } else {
                                    row +=
                                        `<td style="color: grey;">Not applicable during Lunch Break</td>`;
                                }

                                row += `</tr>`;
                                $('#staffTimeTable tbody').append(row);
                            });

                        } else {
                            $('#staffTimeTable tbody').append(
                                '<tr><td colspan="2">No data available</td></tr>');
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            }

            function convertTo12Hour(time) {
                let [hours, minutes] = time.split(':');
                let suffix = hours >= 12 ? 'PM' : 'AM';
                hours = ((hours % 12) || 12).toString();
                return `${hours}:${minutes} ${suffix}`;
            }

            function createSubtable(teacherArray) {
                if (!teacherArray || teacherArray.length === 0) return "Lunch Break";

                const uniqueCombinations = new Set();
                const filteredTeachers = teacherArray.filter(teacher => {
                    const combinationKey = `${teacher.teacher_id}-${teacher.subject}`;
                    if (uniqueCombinations.has(combinationKey)) {
                        return false;
                    } else {
                        uniqueCombinations.add(combinationKey);
                        return true;
                    }
                });

                const sortedTeachers = filteredTeachers.sort((a, b) => a.teacher_name.localeCompare(b
                .teacher_name));
                return sortedTeachers.map(teacher => `
                <div class="subtable-entry">${teacher.teacher_name} (${teacher.subject ?? 'ALL Subjects'})</div>
            `).join('');
            }

            fetchList();
        });

        function printTimeTable() {
            var printSection = document.getElementById('timeTableSection').innerHTML;
            var newWindow = window.open('', '', 'height=600,width=800');
            newWindow.document.write('<html><head><title>Print Time Table</title>');
            newWindow.document.write('<style>');
            newWindow.document.write('table { border-collapse: collapse; width: 100%; }');
            newWindow.document.write('th, td { border: 1px solid black; padding: 8px; font-size: 12px; }');
            newWindow.document.write('</style></head><body>');
            newWindow.document.write(printSection);
            newWindow.document.write('</body></html>');
            newWindow.document.close();
            newWindow.print();
        }
    </script>
@endsection
