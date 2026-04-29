@extends('layouts.dashboardapp')

@section('content')
<style>
    /* Add borders to the table cells */
    #studentTimeTable th, #studentTimeTable td {
        border: 1px solid black; /* Black border for both header and cells */
        padding: 8px; /* Optional: adds padding inside the cells */
    }

    /* Ensure table has no extra spacing between borders */
    #studentTimeTable {
        border-collapse: collapse; /* Ensure borders collapse for a clean look */
    }

 
    @media print {
        #printButton {
            display: none; /* Hide the print button during print */
        }
        /* Optional: Adjust the print layout here */
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Student Time Table</h4>
            </div>
            <div class="pull-right">
                <!-- Dropdown for Class and Section -->
                <select id="classSelect" class="form-control" style="display:inline-block; width:auto;">
                    <option value="">Select Class</option>
                    <!-- Populate classes dynamically -->
                    @foreach($classes as $class)
                        <option value="{{ $class->class_slug }}">{{ $class->class_name }}</option>
                    @endforeach
                </select>
                <select id="sectionSelect" class="form-control" style="display:inline-block; width:auto; margin-left: 10px;">
                    <!-- Populate sections dynamically -->
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>
                    {{-- <option value="F">F</option>
                    <option value="G">G</option>
                    <option value="H">H</option> --}}
                </select>
                <button class="btn btn-primary" id="showTimetableButton" style="margin-left: 10px;">Show Timetable</button>
                <button class="btn btn-primary" id="printButton" style="margin-left: 10px;">Print Time Table</button>
            </div>
        </div>

        <!-- Center-aligned table for logo and school details -->
        <table width="100%" style="margin: 0 auto;">
            <tr>
                <td style="text-align: center; vertical-align: middle; width: 80px; border: none;">
                    <img src="{{ asset(getSchoolLogo($client)) }}" style="height: 80px; width: 80px; border-radius: 15px;">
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
            <table id="studentTimeTable" width="100%" style="text-align: center;">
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
            <img src="{{ asset('Signature/principal_signature.png') }}" width="100" height="50" style="margin-right: 20px;">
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
            var selectedClass = $('#classSelect option:selected').text();
            var selectedSection = $('#sectionSelect option:selected').text();
            // Build the content for the print window
            printWindow.document.write('<html><head><title>Print Time Table</title>');
            printWindow.document.write('<style>');
            printWindow.document.write('body, html { margin: 0; padding: 0; font-size: 10px; } ');  // Reduce font size to fit two timetables
            printWindow.document.write('@page { size: A4; margin: 0; }'); // Set page size to A4 with no margins
            printWindow.document.write('table { width: calc(100% - 20px); border-collapse: collapse; margin: 0 auto 20px; }'); // Full width tables with spacing
            printWindow.document.write('th, td { border: 1px solid black; padding: 4px; text-align: center; font-size: 10px; } '); // Reduce padding and font size
            printWindow.document.write('.no-border { border: none; } ');
            printWindow.document.write('@media print {');
            printWindow.document.write('  body { margin: 0; padding: 0; overflow: visible; }'); // Prevent scrollbars in print
            printWindow.document.write('  table { page-break-inside: avoid; }');  // Ensure tables do not break across pages
            printWindow.document.write('}');
            printWindow.document.write('</style>');
            printWindow.document.write('</head><body>');

            // Add logo and school info for the first table
            printWindow.document.write('<div style="text-align: center; margin: 0 10px;">'); // Added margin for left and right
            printWindow.document.write('<img src="{{ asset(getSchoolLogo($client)) }}" style="height: 60px; width: 60px; border-radius: 10px;">'); // Smaller logo
            printWindow.document.write('<div class="schoolname"><h2 style="margin: 0;">{{ getSchoolName($client) }}</h2></div>');
            printWindow.document.write('<div class="schooladdress"><p style="margin: 0;">{{ getSchoolAddress($client) }}<br>{{ getSchoolContact($client) }}</p></div>');
            printWindow.document.write('<div><h4 style="margin: 0;">Class : '+ selectedClass+' '+ selectedSection +' </h4></div>');
            printWindow.document.write('</div>');

            // Add first table
            printWindow.document.write('<table id="studentTimeTable1" style="text-align: center;">');
            printWindow.document.write('<thead><tr bgcolor="#0a1f89" style="color: white;">');
            printWindow.document.write('<th>Prd #</th><th>Time</th><th>Monday</th><th>Tuesday</th><th>Wednesday</th><th>Thursday</th><th>Friday</th><th>Saturday</th>');
            printWindow.document.write('</tr></thead><tbody>');

            // Get rows from the main table and write to the print window
            $('#studentTimeTable tbody tr').each(function() {
                printWindow.document.write('<tr>' + $(this).html() + '</tr>');
            });

            printWindow.document.write('</tbody></table>');
            // Add the principal signature above the name for the first table
            printWindow.document.write('<div style="text-align: right; margin-top: 10px; margin-right: 10px; position: relative;">'); // Set position to relative for the container
            printWindow.document.write('<h6 style="font-size: 10px; margin: 0; padding-right: 10px;">Principal</h6>'); // Title first
            printWindow.document.write('<img src="{{ asset('Signature/principal_signature.png') }}" width="100" height="50" style="margin: 0; display: inline-block; position: absolute; top: -15px; right: 0;">'); // Signature positioned above title
            printWindow.document.write('</div><br><br>');



            // Add logo and school info for the second table
            printWindow.document.write('<div style="text-align: center; margin: 0 10px;">'); // Added margin for left and right
            printWindow.document.write('<img src="{{ asset(getSchoolLogo($client)) }}" style="height: 60px; width: 60px; border-radius: 10px;">'); // Smaller logo
            printWindow.document.write('<div class="schoolname"><h2 style="margin: 0;">{{ getSchoolName($client) }}</h2></div>');
            printWindow.document.write('<div class="schooladdress"><p style="margin: 0;">{{ getSchoolAddress($client) }}<br>{{ getSchoolContact($client) }}</p></div>');
            printWindow.document.write('<div><h4 style="margin: 0;">Class : '+ selectedClass+' '+ selectedSection +' </h4></div>');
            printWindow.document.write('</div>');

            // Add second table
            printWindow.document.write('<table id="studentTimeTable2" style="text-align: center;">');
            printWindow.document.write('<thead><tr bgcolor="#0a1f89" style="color: white;">');
            printWindow.document.write('<th>Prd #</th><th>Time</th><th>Monday</th><th>Tuesday</th><th>Wednesday</th><th>Thursday</th><th>Friday</th><th>Saturday</th>');
            printWindow.document.write('</tr></thead><tbody>');

            // Add the same content again for the second table (you can replace it with another dataset if needed)
            $('#studentTimeTable tbody tr').each(function() {
                printWindow.document.write('<tr>' + $(this).html() + '</tr>');
            });

            printWindow.document.write('</tbody></table>');

                    // Add the principal signature above the name for the first table
            printWindow.document.write('<div style="text-align: right; margin-top: 10px; margin-right: 10px; position: relative;">'); // Set position to relative for the container
            printWindow.document.write('<h6 style="font-size: 10px; margin: 0; padding-right: 10px;">Principal</h6>'); // Title first
            printWindow.document.write('<img src="{{ asset('Signature/principal_signature.png') }}" width="100" height="50" style="margin: 0; display: inline-block; position: absolute; top: -15px; right: 0;">'); // Signature positioned above title
            printWindow.document.write('</div>');

            printWindow.document.write('</body></html>');
            printWindow.document.close(); // Close the print window's document

            // Wait for the content to load before printing
            printWindow.onload = function() {
                printWindow.print(); // Trigger the print dialog
            };
        });

        var dataTable = $('#studentTimeTable').DataTable({
                searching: false, // Hide the search box
                paging: false, // Enable pagination
                info: false, // Hide the "Showing X to Y of Z entries"
                pageLength: 100,
                ordering:false,
            });

        // Show timetable button functionality
        $('#showTimetableButton').on('click', function() {
            var classId = $('#classSelect').val();
            var sectionId = $('#sectionSelect').val();



            if (classId === '' || sectionId === '') {
                alert('Please select both Class and Section.');
                return;
            }

            // AJAX Request to Fetch Data
            $.ajax({
                url: "/" + client + "/studentTimeTableClassWise",
                type: "GET",
                data: {
                    class_id: classId,
                    section_id: sectionId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    dataTable.clear();
                    var periodList = response?.periods;
                    if (periodList && periodList.length > 0) {
                        // Populate DataTable with new data
                        $.each(periodList, function(index, period) {
                            dataTable.row.add([
                                index + 1,
                                convertTo12Hour(period?.start_time) + " - " + convertTo12Hour(period?.end_time),
                                // Handle Monday classes
                                getClassInfo(period?.classes?.monday, 'Lunch Break'),
                                // Handle Tuesday classes
                                getClassInfo(period?.classes?.tuesday, 'Lunch Break'),
                                // Handle Wednesday classes
                                getClassInfo(period?.classes?.wednesday, 'Lunch Break'),
                                // Handle Thursday classes
                                getClassInfo(period?.classes?.thursday, 'Lunch Break'),
                                // Handle Friday classes
                                getClassInfo(period?.classes?.friday, 'Lunch Break'),
                                // Handle Saturday classes
                                getClassInfo(period?.classes?.saturday, 'Lunch Break'),
                            ]).draw(false); // Prevent full redraw
                        });
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText); // Log any errors
                }
            });
        });


        // Function to get class information
        function getClassInfo(classes, defaultMessage) {
            if (!classes || classes.length === 0) {
                return defaultMessage;
            }
            return classes.map(cls =>
                cls.subject + (cls.teacher ? ` (${cls.teacher})` : '')
            ).join(' / ');
        }
        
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
