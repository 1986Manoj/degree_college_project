@extends('layouts.dashboardapp')

@section('content')
    <style>
        /* Add borders to the table cells */
        #staffTimeTable th,
        #staffTimeTable td {
            border: 1px solid black;
            /* Black border for both header and cells */
            padding: 8px;
            /* Optional: adds padding inside the cells */
        }

        /* Ensure table has no extra spacing between borders */
        #staffTimeTable {
            border-collapse: collapse;
            /* Ensure borders collapse for a clean look */
        }


        @media print {
            #printButton {
                display: none;
                /* Hide the print button during print */
            }

            /* Optional: Adjust the print layout here */
        }
    </style>

    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Teacher Availability Timetable</h4>
                </div>
                {{-- <div class="pull-right">
                    <button class="btn btn-primary" id="printButton" style="margin-left: 10px;">Print Time Table</button>
                </div> --}}
            </div>

            <!-- Center-aligned table for logo and school details -->
            <table width="100%" style="margin: 0 auto;">
                <tr>
                    <td style="text-align: center; vertical-align: middle; width: 80px; border: none;">
                        <img src="{{ asset(getSchoolLogo($client)) }}"
                            style="height: 80px; width: 80px; border-radius: 15px;">
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; vertical-align: middle; padding-left: 20px; border: none;">
                        <div class="schoolname">
                            <h4 style="margin: 0;">{{ getSchoolName($client) }}</h4>
                        </div>
                        <div class="schooladdress">
                            <h6 style="margin: 0;">{{ getSchoolAddress($client) }}<br>{{ getSchoolContact($client) }}</h6>
                        </div>
                    </td>
                </tr>
            </table>

            <!-- Wrapping div for scrolling -->
            <div style="overflow-x: auto; max-width: 100%;">
                <table id="staffTimeTable" width="100%" style="text-align: center;">
                    <thead>

                        <tr bgcolor="#0a1f89" style="color: white;">
                            <th>Prd #</th>
                            <th>Time</th>
                            <th>Monday</th>
                            <th>Tuesday</th>
                            <th>Wednesday</th>
                            <th>Thursday</th>
                            <th>Friday</th>
                            <th>Saturday</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Dynamic Period Rows will be appended here -->
                    </tbody>
                </table>
            </div>

            <!-- Signature image aligned to the right, close to the table -->
            <div style="text-align: right; margin-top: 10px;">
                <img src="{{ asset('Signature/principal_signature.png') }}" width="100" height="50"
                    style="margin-right: 20px;">
                <h6 style="font-size: 16px; margin-bottom: 0; margin-right: 20px;">Principal</h6>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            var client = "{{ $client }}"; // Client from Blade template

            $('#printButton').on('click', function() {
                // Open a new window with a larger height to avoid scrollbars
                var printWindow = window.open('', '', 'height=800,width=1000');

                // Build the content for the print window
                printWindow.document.write('<html><head><title>Print Time Table</title>');
                printWindow.document.write('<style>');
                printWindow.document.write('body, html { margin: 0; padding: 0; font-size: 10px; } ');
                printWindow.document.write('@page { size: A4; margin: 0; }');
                printWindow.document.write('table { width: calc(100% - 20px); border-collapse: collapse; margin: 0 auto 20px; }');
                printWindow.document.write('th, td { border: 1px solid black; padding: 4px; text-align: center; font-size: 10px; } ');
                printWindow.document.write('.no-border { border: none; } ');
                printWindow.document.write('@media print { body { margin: 0; padding: 0; overflow: visible; } table { page-break-inside: avoid; } }');
                printWindow.document.write('</style>');
                printWindow.document.write('</head><body><br><br><br>');

                // Add logo and school info
                printWindow.document.write('<div style="text-align: center; margin: 0 10px;">');
                printWindow.document.write('<img src="{{ asset(getSchoolLogo($client)) }}" style="height: 60px; width: 60px; border-radius: 10px;">');
                printWindow.document.write('<div class="schoolname"><h2 style="margin: 0;">{{ getSchoolName($client) }}</h2></div>');
                printWindow.document.write('<div class="schooladdress"><p style="margin: 0;">{{ getSchoolAddress($client) }}<br>{{ getSchoolContact($client) }}</p></div>');
                printWindow.document.write('</div>');

                // Add the main table
                printWindow.document.write('<table id="staffTimeTable1" style="text-align: center;">');
                printWindow.document.write('<thead><tr bgcolor="#0a1f89" style="color: white;">');
                printWindow.document.write('<th>Prd #</th><th>Time</th><th>Monday</th><th>Tuesday</th><th>Wednesday</th><th>Thursday</th><th>Friday</th><th>Saturday</th>');
                printWindow.document.write('</tr></thead><tbody>');

                // Loop through each row of the main table
                $('#staffTimeTable tbody tr').each(function() {
                    // Extract the data for each cell
                    let rowData = [];
                    $(this).find('td').each(function() {
                        rowData.push($(this).html()); // Get cell HTML
                    });

                    // Write the extracted data to the print window
                    printWindow.document.write('<tr>');
                    printWindow.document.write(`<td>${rowData[0]}</td>`); // Period
                    printWindow.document.write(`<td>${rowData[1]}</td>`); // Time
                    printWindow.document.write(`<td>${rowData[2]}</td>`); // Monday
                    printWindow.document.write(`<td>${rowData[3]}</td>`); // Tuesday
                    printWindow.document.write(`<td>${rowData[4]}</td>`); // Wednesday
                    printWindow.document.write(`<td>${rowData[5]}</td>`); // Thursday
                    printWindow.document.write(`<td>${rowData[6]}</td>`); // Friday
                    printWindow.document.write(`<td>${rowData[7]}</td>`); // Saturday
                    printWindow.document.write('</tr>');
                });

                printWindow.document.write('</tbody></table>');

                // Add the principal signature above the name for the first table
                printWindow.document.write('<div style="text-align: right; margin-top: 10px; margin-right: 10px; position: relative;">');
                printWindow.document.write('<h6 style="font-size: 10px; margin: 0; padding-right: 10px;">Principal</h6>');
                printWindow.document.write('<img src="{{ asset('Signature/principal_signature.png') }}" width="100" height="50" style="margin: 0; display: inline-block; position: absolute; top: -15px; right: 0;">');
                printWindow.document.write('</div><br><br>');

                // Close the print window's document
                printWindow.document.close();

                // Wait for the content to load before printing
                printWindow.onload = function() {
                    printWindow.print(); // Trigger the print dialog
                };
            });

            var dataTable = $('#staffTimeTable').DataTable({
                searching: false, // Hide the search box
                paging: false, // Enable pagination
                info: false, // Hide the "Showing X to Y of Z entries"
                pageLength: 100,
                ordering: false,
            });

            function fetchList() {
                $.ajax({
                    url: "/" + client + "/teacherAvailabilityTimetable",
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        dataTable.clear(); // Clear existing data in the DataTable
                        var periodList = response?.free_teachers_period_wise;

                        if (periodList && periodList.length > 0) {
                            // Loop through each period
                            $.each(periodList, function(index, period) {
                                dataTable.row.add([
                                    // Highlight the period number (bold) and add background color
                                    `<strong style="background-color: yellow; padding: 3px;">${period?.period}</strong>`,
                                    // Highlight the time range
                                    `<strong style="color: blue;">${convertTo12Hour(period?.start_time)} - ${convertTo12Hour(period?.end_time)}</strong>`,
                                    // Create a subtable for each day
                                    `<div>${createSubtable(period?.days?.monday)}</div>`,
                                    `<div>${createSubtable(period?.days?.tuesday)}</div>`,
                                    `<div>${createSubtable(period?.days?.wednesday)}</div>`,
                                    `<div>${createSubtable(period?.days?.thursday)}</div>`,
                                    `<div>${createSubtable(period?.days?.friday)}</div>`,
                                    `<div>${createSubtable(period?.days?.saturday)}</div>`
                                ]).draw(false); // Add new row and prevent full redraw
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText); // Log errors for debugging
                    }
                });
            }

            // Function to create a subtable for the teachers (without IDs)
            function createSubtable(teacherArray) {
                if (!teacherArray || teacherArray.length === 0) {
                    return "None"; // Return if no teachers are available
                }

                // Sort teachers alphabetically
                const sortedTeachers = teacherArray.sort((a, b) => a.teacher_name.localeCompare(b.teacher_name));

                // Create subtable HTML
                let subtableHtml = `<table style="width: 100%; border-collapse: collapse; text-align: left;">`;
                subtableHtml += `<thead><tr style="background-color: #f0f0f0;"><th>No.</th><th>Teacher Name</th></tr></thead><tbody>`;

                // Populate subtable rows with numbering and teacher names only
                sortedTeachers.forEach((teacher, index) => {
                    subtableHtml += `<tr><td>${index + 1}</td><td>${teacher.teacher_name}</td></tr>`;
                });

                subtableHtml += `</tbody></table>`;
                return subtableHtml; // Return complete subtable HTML
            }

            fetchList();

            // Helper function to convert 24-hour time to 12-hour format with AM/PM
            function convertTo12Hour(time) {
                // Split the time into hours and minutes
                var timeParts = time.split(':');
                var hours = parseInt(timeParts[0], 10);
                var minutes = timeParts[1];

                // Determine AM or PM suffix
                var suffix = hours >= 12 ? 'PM' : 'AM';

                // Convert hours to 12-hour format
                hours = (hours % 12) || 12; // Convert 0 to 12 for midnight

                // Return formatted time string
                return hours + ':' + minutes + ' ' + suffix;
            }
        });
    </script>



@endsection
