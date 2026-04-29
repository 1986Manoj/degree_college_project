@extends('layouts.dashboardapp')

@section('content')
    <style>
        .table-responsive {
            overflow-x: auto;
            width: 100%;
            margin-bottom: 1rem;
        }

        .defaulter {
            background-color: #f8d7da !important;
            /* Light red background for defaulter */
            color: #721c24 !important;
            /* Dark red text */
        }

        .details-control {
            cursor: pointer;
        }

        .shown .details-control::before {
            content: "-";
            /* Collapse icon */
        }

        .details-control::before {
            content: "+";
            /* Expand icon */
            margin-right: 10px;
        }
    </style>


    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Fees Report</h4>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-3 mb-30">
                    <div class="card-box height-100-p widget-style1">
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="progress-data">
                                <div id="totalChart" style="width: 100px; height: 100px;"></div> <!-- Paid Chart -->
                            </div>
                            <div class="widget-data">
                                <div class="h4 ml-50 pl-5" id="totalPayment" style="color:#5a058a">₹0</div>
                                <div class="weight-600 font-14 pl-5" style="color:#5a058a">Total accepted fees</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 mb-30">
                    <div class="card-box height-100-p widget-style1">
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="progress-data">
                                <div id="paidChart" style="width: 100px; height: 100px;"></div> <!-- Due Chart -->
                            </div>
                            <div class="widget-data">
                                <div class="h4 mb-0 pl-5" id="totalPaid" style="color:#126a1f;">₹0</div>
                                <div class="weight-600 font-14 pl-5" style="color:#126a1f;">Total Paid Fees</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 mb-30" id="expStatus">
                    <div class="card-box height-100-p widget-style1">
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="progress-data">
                                <div id="dueChart" style="width: 100px; height: 100px;"></div> <!-- Paid Chart -->
                            </div>
                            <div class="widget-data">
                                <div class="h4 ml-50 pl-5" id="due_amount" style="color:#FF0000;">₹0</div>
                                <div class="weight-600 font-14 pl-5" style="color:#FF0000;">Total Due Fees To Pay</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Class</label>
                        <select name="class" id="class" class="form-control">
                            <option value="ALL">All</option>
                            @foreach ($schoolclasses as $class)
                                <option value="{{ $class->class_slug }}">{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Section</label>
                        <select name="section" id="section" class="form-control">
                            <option value="ALL">All</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                    </div>
                </div>

                <!-- From Date Input -->
                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>From Date</label>
                        <input type="date" name="fromDate" id="fromDate" class="form-control">
                    </div>
                </div>

                <!-- To Date Input -->
                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>To Date</label>
                        <input type="date" name="toDate" id="toDate" class="form-control">
                    </div>
                </div>

                <!-- Fees Type -->
                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Fees Type</label>
                        <select name="feesType" id="feesType" class="form-control">
                            <option value="ALL">All</option>
                            @foreach ($feesTypes as $feesType)
                                <option value="{{ $feesType->fees_slug }}">{{ $feesType->fees_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Search Button -->
                <div class="col-md-2">
                    <div class="form-group" style="margin-top: 30px;">
                        <button type="button" id="searchButton" class="btn btn-primary">
                            <i class="icon-copy fa fa-search" aria-hidden="true"></i> Search
                        </button>
                        <button id="exportCSVButton" type="button" class="btn btn-primary"><i
                                class="icon-copy fi-page-export-csv"></i>Export</button>

                    </div>
                </div>
            </div>

            <!-- DataTable for displaying results -->
            <div class="table-responsive">
                <table id="inventoryTable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th></th> <!-- For the expand/collapse button -->
                            <th>Roll No</th>
                            <th>Name</th>
                            <th>Total Paid</th>
                            <th>Due Fees</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            var client = "{{ $client }}"; // Client from Blade template

            // Initialize DataTable with expandable rows
            var dataTable = $('#inventoryTable').DataTable({
                searching: true,
                paging: true,
                info: false,
                pageLength: 10,
                order: [
                    [1, 'asc']
                ], // Order by Roll No by default
                columns: [{
                        className: 'details-control',
                        orderable: false,
                        data: null,
                        defaultContent: '',
                    },
                    {
                        data: 'roll_no'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'total_paid'
                    },
                    {
                        data: 'due_fees'
                    },
                    {
                        data: 'status'
                    }
                ],
            });

            // Function to format monthly data for the expanded view
            function formatMonthlyData(fee) {

                return `
            <table class="table table-bordered">
                <tr>
                    <th>Apr</th>
                    <th>May</th>
                    <th>Jun</th>
                    <th>Jul</th>
                    <th>Aug</th>
                    <th>Sep</th>
                    <th>Oct</th>
                    <th>Nov</th>
                    <th>Dec</th>
                    <th>Jan</th>
                    <th>Feb</th>
                    <th>Mar</th>
                </tr>
                <tr>
                <td>${formatMonthData(fee.fee.apr)}</td>
                <td>${formatMonthData(fee.fee.may)}</td>
                <td>${formatMonthData(fee.fee.jun)}</td>
                <td>${formatMonthData(fee.fee.jul)}</td>
                <td>${formatMonthData(fee.fee.aug)}</td>
                <td>${formatMonthData(fee.fee.sep)}</td>
                <td>${formatMonthData(fee.fee.oct)}</td>
                <td>${formatMonthData(fee.fee.nov)}</td>
                <td>${formatMonthData(fee.fee.dec)}</td>
                <td>${formatMonthData(fee.fee.jan)}</td>
                <td>${formatMonthData(fee.fee.feb)}</td>
                <td>${formatMonthData(fee.fee.mar)}</td>
                </tr>
            </table>`;
            }

            // Function to format each month's data
            function formatMonthData(monthData) {
                if (!monthData || monthData.length === 0) {
                    return '-'; // No payments for this month
                }

                var formattedData = '';
                $.each(monthData, function(index, payment) {
                    formattedData +=
                        `<div>₹${payment.paid_amount} (${payment.fees_category})<br><small>${payment.date_of_submit}</small></div>`;
                });

                return formattedData;
            }

            // Add event listener for opening and closing details
            $('#inventoryTable tbody').on('click', 'td.details-control', function() {
                var tr = $(this).closest('tr');
                var row = dataTable.row(tr);

                if (row.child.isShown()) {
                    // This row is already open - close it
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    // Open this row
                    var fee = row.data();

                    row.child(formatMonthlyData(fee)).show();
                    tr.addClass('shown');
                }
            });

            // Function to fetch fee data and populate the table
            function fetchFeesData() {
                var classSlug = $('#class').val();
                var section = $('#section').val();
                var fromDate = $('#fromDate').val();
                var toDate = $('#toDate').val();
                var feesType = $('#feesType').val();


                // AJAX request to fetch data
                $.ajax({
                    url: "/" + client + "/searchFeesReport",
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}", // CSRF token for security
                        classSlug: classSlug,
                        section: section,
                        fromDate: fromDate,
                        toDate: toDate,
                        feesType: feesType,
                        forPage: 'Defaulter'
                    },
                    success: function(response) {
                        dataTable.clear(); // Clear existing data

                        if (response.data.length > 0) {
                            // Loop through the response data and add each row to the DataTable
                            $.each(response.data, function(index, fee) {

                                var newRowData = {
                                    roll_no: fee.roll_no,
                                    name: fee.name + '<br>Father: ' + fee.father_name +
                                        '<br>(' + fee.class + ')',
                                    total_paid: '₹' + fee.total_paid,
                                    due_fees: '₹' + fee.due_fees,
                                    status: fee.status,
                                    fee: fee
                                };

                                var newRow = dataTable.row.add(newRowData).node();

                                // Check if the status is 'Defaulter' and add the 'defaulter' class
                                if (fee.status === 'Defaulter') {
                                    $(newRow).addClass('defaulter');
                                }
                            });

                            // Draw the DataTable after all rows have been added
                            dataTable.draw(false);

                            // Update total paid and balance in the footer or wherever needed
                            $('#totalPayment').text('₹' + response?.totalFees);
                            $('#due_amount').text('₹' + response?.totalDueFees);
                            $('#totalPaid').text('₹' + response?.totalPaid);
                        } else {
                            dataTable.draw(); // Just redraw if no data is returned
                        }

                        $("#loader").hide();
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseText, 'Error');
                        $("#loader").hide();
                    }
                });
            }

            // Fetch data when the page loads and when the search button is clicked
            $('#searchButton').on('click', fetchFeesData);
            fetchFeesData(); // Initial load
        });
    </script>
@endsection
