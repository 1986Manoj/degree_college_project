@extends('layouts.dashboardapp')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Transport Enable Student Report</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 d-flex justify-content-end mb-2">
                    <button id="exportCSVButton" type="button" class="btn btn-primary"><i
                            class="icon-copy fi-page-export-csv"></i>Export</button>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 mb-30">
                    <div class="card-box height-100-p widget-style1">
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="progress-data">
                                <div id="paidChart" style="width: 100px; height: 100px;"></div> <!-- Paid Chart -->
                            </div>
                            <div class="widget-data">
                                <div class="h4 ml-50 pl-5" id="totalSubmitFees" style="color:#40660d;">₹0</div>
                                <div class="weight-600 font-14 pl-5" style="color:#40660d;">Paid Fees</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 mb-30">
                    <div class="card-box height-100-p widget-style1">
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="progress-data">
                                <div id="dueChart" style="width: 100px; height: 100px;"></div> <!-- Due Chart -->
                            </div>
                            <div class="widget-data">
                                <div class="h4 mb-0 pl-5" id="totalDueFees" style="color:#FF0000;">₹0</div>
                                <div class="weight-600 font-14 pl-5" style="color:#FF0000;">Due Fees</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 mb-30" id="expStatus">
                    <div class="card-box height-100-p widget-style1">
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="progress-data">
                                <div id="expChart" style="width: 100px; height: 100px;"></div> <!-- Paid Chart -->
                            </div>
                            <div class="widget-data">
                                <div class="h4 ml-50 pl-5" id="transportExp" style="color:#5a058a;">₹0</div>
                                <div class="weight-600 font-14 pl-5" style="color:#5a058a;">Total Transport
                                    Expences({{ getCurrentSession() }})</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!------------------------Filter-------------------------->
            <div class="row">

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Class</label>
                        <select name="class" id="class" class="form-control">
                            <option value="ALL">All</option>
                            @foreach ($schoolclasses as $class)
                                <option value='{{ $class->class_slug }}'>{{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Route</label>
                        <select id="routeID" name="routeID" class="form-control w-100">
                            <option value="ALL">All</option>
                            @foreach ($uniqueRoutes as $rout)
                                <option value="{{ $rout }}">{{ $rout }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Vehicle</label>
                        <select id="vehicleID" name="vehicleID" class="form-control w-100">
                            <option value="ALL">All</option>
                            @foreach ($vehicles as $vehicle)
                                @php
                                    $driver = $vehicle->driverdetail;
                                @endphp
                                <option value="{{ $vehicle->vehicle_no }}">
                                    {{ $vehicle->vehicle_no }}-{{ $driver ? getFullName($driver->first_name, $driver->middle_name, $driver->last_name) : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="row">
                        <div class="col-md-4" style="margin-top: 30px;">
                            <button type="button" id="searchButton" class="btn btn-primary"><i
                                    class="icon-copy fa fa-search" aria-hidden="true"></i>Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-------------------------------------------------->
            <table id="studentsTable" class="table table-striped table-bordered" data-order='[[0, "desc"]]'
                data-page-length="10" data-info="true" data-paging="true">
                <thead>
                    <tr>
                        <th>Roll No</th>
                        <th>Name</th>
                        <th>Father Name</th>
                        <th>Class</th>
                        <th>Contact No</th>
                        <th>Address</th>
                        <th>Transport Paid Months</th>
                        <th>Pick Station</th>
                        <th>Rout</th>
                        <th>Viehicle No</th>
                        <th>Driver Name</th>
                        <th>Monthly Fees</th>
                        <th>Submit Fees</th>
                        <th>Balance Fees</th>
                        <th>Fees Paid Status</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            var client = "{{ $client }}"; // Client from Blade template
            console.log("Client :", client);
            // Initialize DataTable
            var dataTable = $('#studentsTable').DataTable({
                searching: true, // Enable the search box
                paging: true, // Enable pagination
                info: false, // Hide the "Showing X to Y of Z entries"
                pageLength: 10, // Set the default number of rows
                order: [
                    [0, 'desc']
                ], // Set default order on the "upload Date" column
            });

            fetchData();
            /*************************fetch vehicles*********************************/
            function fetchData() {
                var vehicleID = $('#vehicleID').val();
                var routeID = $('#routeID').val();
                var className = $('#class').val();

                if (vehicleID != 'ALL' || routeID != 'ALL' || className != 'ALL') {
                    $('#expStatus').hide();
                } else {
                    $('#expStatus').show();
                }
                $('#loader').show();
                $.ajax({
                    url: "/" + client + "/fetchtransportEnableStudentRecords",
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}",
                        vehicleID: vehicleID,
                        routeID: routeID,
                        class: className
                    },
                    success: function(response) {
                        // Clear existing data in DataTable
                        dataTable.clear();

                        // Check if response data is not empty
                        if (response.data.length > 0) {
                            // Populate DataTable with new data

                            $.each(response.data, function(index, student) {
                                // Add each row to the DataTable
                                dataTable.row.add([
                                    student.roll_no,
                                    student.full_name,
                                    student.father_name,
                                    student.class,
                                    student.contact_no,
                                    student.address,
                                    '(' + student.paid_months + ')/(' + student
                                    .transport_active_months + ')',
                                    student.pick_station,
                                    student.route,
                                    student.alloted_vehicle,
                                    student.driver,
                                    student.monthly_fees ? '₹' + student.monthly_fees :
                                    '',
                                    '₹' + student.paid_amount,
                                    '₹' + student.due_amount,
                                    student.status

                                ]).draw(false); // Prevent full redraw
                            });

                            $("#totalSubmitFees").text('₹' + response?.total_paid_amount);
                            $("#totalDueFees").text('₹' + response?.total_due_amount);
                            $("#transportExp").text('₹' + response?.totalExpences);

                            // Example: Dynamically set the chart value and label for paid and due
                            renderChart('paidChart', response.paidPer, response.paidPer + '%',
                                '#00FF00'); // Call the function for the paid chart
                            renderChart('dueChart', response.duePer, response.duePer + '%',
                            '#FF0000'); // Call the function for the due chart
                            renderChart('expChart', response.profitPer, response.profitPer + '%',
                                '#a54bf5'); // Call the function for the due chart
                            $('#loader').hide();
                        } else {
                            vehicleList = [];
                            dataTable.draw();
                            $('#loader').hide();
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText); // Log any errors
                        $('#loader').hide();
                    }
                });
            }
            /*********************************Generate Chart***************************************/
            // Handle Search Button Click
            $('#searchButton').on('click', function(e) {
                e.preventDefault();
                fetchData(); // Fetch data on search button click
            });

        });
    </script>

    <!--------------------------------Export Inventory--------------------------------------------->
    <script>
        // On button click, trigger the CSV download
        document.getElementById('exportCSVButton').addEventListener('click', function() {
            // Construct the URL with query parameters for filtering
            var vehicleID = document.getElementById('vehicleID').value;
            var routeID = document.getElementById('routeID').value;
            var className = document.getElementById('class').value;

            var exportUrl = '{{ route('transport.export', $client) }}' +
                '?vehicleID=' + vehicleID +
                '&routeID=' + routeID +
                '&class=' + className;
            // Redirect to the URL, triggering the CSV download
            window.location.href = exportUrl;
        });
    </script>

    <script>
        // Object to store the chart instances
        const charts = {};

        // General method to render a radial bar chart
        // General method to render a radial bar chart
        function renderChart(chartId, dataValue, label, color) {
            // Remove previous chart if it exists
            if (charts[chartId]) {
                charts[chartId].destroy();
            }

            // Define the chart options
            const options = {
                series: [dataValue], // Dynamic value
                chart: {
                    height: 150,
                    width: 150,
                    type: 'radialBar',
                },
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: '50%', // Hollow in the middle
                        },
                        dataLabels: {
                            name: {
                                show: true, // Show the label
                            },
                            value: {
                                show: false, // Hide the value (dataValue)
                            }
                        },
                        track: {
                            background: '#e0e0e0', // Track background
                        },
                        // Define the colors specifically for the radial bar
                        dataLabels: {
                            name: {
                                show: true,
                            },
                            value: {
                                show: false,
                            },
                        },
                    },
                },
                fill: {
                    // Ensure the fill color is applied here
                    colors: [color],
                },
                labels: [label], // Dynamic label
            };

            // Create the chart instance and render it
            charts[chartId] = new ApexCharts(document.querySelector(`#${chartId}`), options);
            charts[chartId].render();
        }
    </script>
@endsection
