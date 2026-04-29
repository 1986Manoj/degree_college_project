@extends('layouts.dashboardapp')

@section('content')
    <style>
        #staffTimeTable th,
        #staffTimeTable td {
            border: 1px solid black;
            padding: 8px;
            font-size: 12px; /* Reduced font size to fit the content */
            text-align: center; /* Center align content for better fit */
        }

        #staffTimeTable {
            border-collapse: collapse;
            width: 100%; /* Full width for the table */
            table-layout: auto; /* Auto to adjust width based on content */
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

        /* Ensure the table fits within the page when printing */
        @media print {
            body {
                margin: 0;
                padding: 0;
                font-size: 10px; /* Scale down font size for printing */
            }

            #printButton {
                display: none; /* Hide the print button in print view */
            }

            .table-wrapper {
                overflow: visible;
            }

            #staffTimeTable {
                width: 100%;
                page-break-before: always;
                page-break-inside: avoid;
            }

            /* Ensure the table doesn't break into multiple pages */
            table {
                width: 100%;
                page-break-inside: avoid;
            }

            th, td {
                padding: 4px;
                font-size: 10px; /* Further reduce padding and font size */
            }

            .subtable-entry {
                padding: 2px;
                font-size: 8px; /* Smaller font size for subtable entries */
            }

            /* Adjust for the page size */
            @page {
                size: A4 landscape; /* Landscape orientation for wide tables */
                margin: 10mm;
            }

            /* Scale everything down to fit within the page */
            html, body {
                transform: scale(0.8); /* Scale the content to fit the page */
                transform-origin: top left; /* Ensure scaling from the top-left corner */
                width: 100%;
                height: 100%;
            }

            /* Make sure the content does not overflow */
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
                    <h4 class="text-blue h4">Time Table Class Wise</h4>
                </div>
                <div class="pull-right">
                    <button id="printButton" class="btn btn-primary" onclick="printTimeTable()">Print Time Table</button>
                </div>
            </div>
            <div class="table-wrapper" id="timeTableSection">
                       @include('layouts.school_header', ['client' => $client])

                <table id="staffTimeTable">
                    <thead>
                        <tr bgcolor="#0a1f89" style="color: white;">
                            <th>Class/Period</th>
                            <!-- Add period headers dynamically -->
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
                    url: "/" + client + "/getTimeTablePeriodWise",
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        var periodList = response?.busy_teachers_period_wise;
                        var classesData = response?.classes_with_periods;

                        if (periodList && periodList.length > 0) {
                            var headersRow = $('#staffTimeTable thead tr');
                            periodList.forEach(function(period) {
                                headersRow.append(
                                    `<th>${period.period}<br>${convertTo12Hour(period.start_time)} - ${convertTo12Hour(period.end_time)}</th>`
                                );
                            });

                            if (classesData && classesData.length > 0) {
                                $('#staffTimeTable tbody').empty();

                                classesData.forEach(function(classItem) {
                                    var row = `<tr><td><strong>${classItem.class_name}</strong></td>`;

                                    periodList.forEach(function(period) {
                                        var periodData = classItem.periods[period.period] || [];
                                        row += `<td>${createSubtable(periodData) == "Lunch Break" ? "<h6 style='color:red;'>"+createSubtable(periodData)+"</h6>" : createSubtable(periodData) }</td>`;
                                    });

                                    row += `</tr>`;
                                    $('#staffTimeTable tbody').append(row);
                                });
                            } else {
                                $('#staffTimeTable tbody').append('<tr><td colspan="' + (periodList.length + 1) + '">No class data available</td></tr>');
                            }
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

                const sortedTeachers = filteredTeachers.sort((a, b) => a.teacher_name.localeCompare(b.teacher_name));

                return sortedTeachers.map((teacher, index) => `
                    <div class="subtable-entry"><b>${teacher.teacher_name} (${teacher.subject ?? 'ALL Subjects'})</b></div>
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
