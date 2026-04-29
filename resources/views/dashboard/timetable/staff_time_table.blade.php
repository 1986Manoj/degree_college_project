@extends('layouts.dashboardapp')

@section('content')
<style>
    /* Add borders to the table cells */
    #staffTimeTable th, #staffTimeTable td {
        border: 1px solid black; /* Black border for both header and cells */
        padding: 8px; /* Optional: adds padding inside the cells */
    }

    /* Ensure table has no extra spacing between borders */
    #staffTimeTable {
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
                <h4 class="text-blue h4">Staff Time Table</h4>
            </div>
            <div class="pull-right">
                <!-- Dropdown for Class and Section -->
                <select id="staffSelect" class="form-control" style="display:inline-block; width:auto;">
                    <option value="">Select Staff</option>
                    <!-- Populate classes dynamically -->
                    @foreach($staffs as $staff)
                        <option value="{{ $staff->staff_id }}">{{ getFullName($staff->first_name,$staff->middle_name,$staff->last_name) }}({{$staff->staff_id}})</option>
                    @endforeach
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
            <img src="{{ asset(getSchoolPrincipalSignature($client)) }}" width="100" height="50" style="margin-right: 20px;">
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
            var selectedStaff = $('#staffSelect option:selected').text();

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
            printWindow.document.write('</head><body><br><br><br>');

            // Add logo and school info for the first table
            printWindow.document.write('<div style="text-align: center; margin: 0 10px;">'); // Added margin for left and right
            printWindow.document.write('<img src="{{ asset(getSchoolLogo($client)) }}" style="height: 60px; width: 60px; border-radius: 10px;">'); // Smaller logo
            printWindow.document.write('<div class="schoolname"><h2 style="margin: 0;">{{ getSchoolName($client) }}</h2></div>');
            printWindow.document.write('<div class="schooladdress"><p style="margin: 0;">{{ getSchoolAddress($client) }}<br>{{ getSchoolContact($client) }}</p></div>');
            printWindow.document.write('<br><br><div><h3 style="margin: 0;">Teacher: '+ selectedStaff+' </h3></div><br>');
            printWindow.document.write('</div>');

            // Add first table
            printWindow.document.write('<table id="staffTimeTable1" style="text-align: center;">');
            printWindow.document.write('<thead><tr bgcolor="#0a1f89" style="color: white;">');
            printWindow.document.write('<th>Prd #</th><th>Time</th><th>Monday</th><th>Tuesday</th><th>Wednesday</th><th>Thursday</th><th>Friday</th><th>Saturday</th>');
            printWindow.document.write('</tr></thead><tbody>');

            // Get rows from the main table and write to the print window
            $('#staffTimeTable tbody tr').each(function() {
                printWindow.document.write('<tr>' + $(this).html() + '</tr>');
            });

            printWindow.document.write('</tbody></table>');
            // Add the principal signature above the name for the first table
            printWindow.document.write('<div style="text-align: right; margin-top: 10px; margin-right: 10px; position: relative;">'); // Set position to relative for the container
            printWindow.document.write('<h6 style="font-size: 10px; margin: 0; padding-right: 10px;">Principal</h6>'); // Title first
            printWindow.document.write('<img src="{{ asset(getSchoolPrincipalSignature($client)) }}" width="100" height="50" style="margin: 0; display: inline-block; position: absolute; top: -15px; right: 0;">'); // Signature positioned above title
            printWindow.document.write('</div><br><br>');

            printWindow.document.close(); // Close the print window's document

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
                ordering:false,
            });

        // Show timetable button functionality
        $('#showTimetableButton').on('click', function() {
            var staffId = $('#staffSelect').val();

            if (staffId === '') {
                alert('Please select staff');
                return;
            }

            // AJAX Request to Fetch Data
            $.ajax({
                url: "/" + client + "/viewStaffTimeTable",
                type: "GET",
                data: {
                    staff_id: staffId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    dataTable.clear();
                    var periodList = response?.periods;
                    if (periodList && periodList.length > 0) {
                        // Populate DataTable with new data
                        $.each(periodList, function(index, period) {
                            dataTable.row.add([
                                period?.period,
                                convertTo12Hour(period?.start_time) + " - " + convertTo12Hour(period?.end_time),
                                period?.classes?.monday[0]?.subject ? (period?.classes?.monday[0]?.subject + "<br>" + (period?.classes?.monday[0]?.teacher ? '(' + period?.classes?.monday[0]?.class+'-'+period?.classes?.monday[0]?.section + ')' : '')) : 'Lunch Break',
                                period?.classes?.tuesday[0]?.subject ? (period?.classes?.tuesday[0]?.subject + "<br>" + (period?.classes?.tuesday[0]?.teacher ? '(' + period?.classes?.tuesday[0]?.class+'-'+period?.classes?.tuesday[0]?.section + ')' : '')) : 'Lunch Break',
                                period?.classes?.wednesday[0]?.subject ? (period?.classes?.wednesday[0]?.subject + "<br>" + (period?.classes?.wednesday[0]?.teacher ? '(' + period?.classes?.wednesday[0]?.class+'-'+period?.classes?.wednesday[0]?.section + ')' : '')) : 'Lunch Break',
                                period?.classes?.thursday[0]?.subject ? (period?.classes?.thursday[0]?.subject + "<br>" + (period?.classes?.thursday[0]?.teacher ? '(' + period?.classes?.thursday[0]?.class+'-'+period?.classes?.thursday[0]?.section + ')' : '')) : 'Lunch Break',
                                period?.classes?.friday[0]?.subject ? (period?.classes?.friday[0]?.subject + "<br>" + (period?.classes?.friday[0]?.teacher ? '(' + period?.classes?.friday[0]?.class+'-'+period?.classes?.friday[0]?.section + ')' : '')) : 'Lunch Break',
                                period?.classes?.saturday[0]?.subject ? (period?.classes?.saturday[0]?.subject + "<br>" + (period?.classes?.saturday[0]?.teacher ? '(' + period?.classes?.saturday[0]?.class+'-'+period?.classes?.saturday[0]?.section + ')' : '')) : 'Lunch Break',
                            ]).draw(false); // Prevent full redraw
                        });
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText); // Log any errors
                }
            });
        });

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
