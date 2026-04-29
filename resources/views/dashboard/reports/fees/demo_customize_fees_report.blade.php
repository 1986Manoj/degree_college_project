@extends('layouts.dashboardapp')

@section('content')
<style>
    .table-responsive {
        overflow-x: auto;
        width: 100%;
        margin-bottom: 1rem;
    }

    .defaulter {
        background-color: #f8d7da !important; /* Light red background for defaulter */
        color: #721c24 !important;            /* Dark red text */
    }

    .details-control {
        cursor: pointer;
    }
</style>


    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Customize Fees Report</h4>
                </div>
            </div>
            <div class="row">
                
                <div class="col-xl-3 mb-30" id="expStatus">
                    <div class="card-box height-100-p widget-style1">
                        <div class="d-flex flex-wrap align-items-center">
                            <div class="progress-data">
                                <div id="dueChart" style="width: 100px; height: 100px;"></div> <!-- Paid Chart -->
                            </div>
                            <div class="widget-data">
                                <div class="h4 ml-50 pl-5" id="total_payble_fees" style="color:#126a1f;">₹0</div>
                                <div class="weight-600 font-14 pl-5" style="color:#126a1f;">Total Payble Fees</div>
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
                                <div class="h4 mb-0 pl-5" id="total_paid_fees" style="color:#126a1f;">₹0</div>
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
                                <div class="h4 ml-50 pl-5" id="total_discount_fees" style="color:blue;">₹0</div>
                                <div class="weight-600 font-14 pl-5" style="color:blue;">Total Discount</div>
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
                                <div class="h4 ml-50 pl-5" id="total_due_amount" style="color:#FF0000;">₹0</div>
                                <div class="weight-600 font-14 pl-5" style="color:#FF0000;">Total Due Fees</div>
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
                              @foreach($sections as $section)
                                    <option value='{{$section['value']}}'>{{$section['label']}}</option>
                              @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>From Date</label>
                        <input type="date" name="fromDate" id="fromDate" class="form-control">
                    </div>
                </div>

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
                        <select name="feesType[]" id="feesType" class="selectpicker form-control" data-size="5"
                                        data-style="btn-outline-secondary" multiple data-actions-box="true"
                                        data-max-options="12">
                            <option value="ALL">All</option>
                            @foreach ($feesTypes as $feesType)
                                <option value="{{ $feesType->fees_slug }}">{{ $feesType->fees_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Search Button -->
                <div class="col-md-4">
                    <div class="form-group" style="margin-top: 30px;">
                        <button type="button" id="searchButton" class="btn btn-primary">
                            <i class="icon-copy fa fa-search" aria-hidden="true"></i> Search
                        </button>
                        <button id="exportCSVButton" type="button" class="btn btn-primary"><i
                                class="icon-copy fi-page-export-csv"></i>Export</button>
                                
                        <button id="exportMonthWiseCSVButton" type="button" class="btn btn-primary"><i
                                class="icon-copy fi-page-export-csv"></i>Month Wise Export</button>

                    </div>
                </div>
            </div>

            <!-- DataTable for displaying results -->
            <div class="table-responsive">
                <table id="inventoryTable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Roll No</th>
                            <th>Student</th>
                            <th>Contact</th>
                            <th>Address</th>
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
                            <th>Total Payble</th>
                            <th>Total Paid</th>
                            <th>Total Discount</th>
                            <th>Due Fees</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div> <!-- End of scrollable container -->

        </div>
    </div>

<!-- jQuery and AJAX for dynamic search -->
<script>
    $(document).ready(function() {
        var client = "{{ $client }}"; // Client from Blade template

        // Initialize DataTable
        var dataTable = $('#inventoryTable').DataTable({
            searching: true,
            paging: true,
            info: false,
            pageLength: 100,
            order: [[0, 'asc']], // Order by Sr. No.
        });

        // Helper function to format month data
        function formatMonthData(monthData) {
            if (!monthData || monthData.length === 0) {
                return '-'; // No payments for this month
            }

            var formattedData = '';
            $.each(monthData, function(index, payment) {
                formattedData += '<div>₹' + payment.paid_amount + ' (' + payment.fees_category +
                    ')<br><small>' + payment.date_of_submit + '</small></div>';
            });

            return formattedData;
        }

        // Function to fetch fee data
        function fetchFeesData() {
            $("#loader").show();

            var classSlug = $('#class').val();
            var section   = $('#section').val();
            var fromDate  = $('#fromDate').val();
            var toDate    = $('#toDate').val();
            var feesType  = $('#feesType').val();

            // Ensure feesType is always an array
            if (!feesType || feesType.length === 0) {
                feesType = ['ALL'];
            } else if (!Array.isArray(feesType)) {
                feesType = [feesType];
            }

            $.ajax({
                url: "/" + client + "/searchDemo2FeesReport",
                type: "GET",
                data: {
                    _token: "{{ csrf_token() }}",
                    classSlug: classSlug,
                    section: section,
                    fromDate: fromDate,
                    toDate: toDate,
                    feesType: feesType
                },
                success: function(response) {
                    dataTable.clear();

                    if (response.data.length > 0) {
                        $.each(response.data, function(index, fee) {
                            var jan = formatMonthData(fee.jan);
                            var feb = formatMonthData(fee.feb);
                            var mar = formatMonthData(fee.mar);
                            var apr = formatMonthData(fee.apr);
                            var may = formatMonthData(fee.may);
                            var jun = formatMonthData(fee.jun);
                            var jul = formatMonthData(fee.jul);
                            var aug = formatMonthData(fee.aug);
                            var sep = formatMonthData(fee.sep);
                            var oct = formatMonthData(fee.oct);
                            var nov = formatMonthData(fee.nov);
                            var dec = formatMonthData(fee.dec);

                            var newRow = dataTable.row.add([
                                index + 1,
                                fee.roll_no,
                                '<b>' + fee.name + '</b><br> Father :' + fee.father_name + '<br>(' + fee.class + ')',
                                fee.contact,
                                fee.address,
                                apr, may, jun, jul, aug, sep, oct, nov, dec, jan, feb, mar,
                                 '₹' + fee.payble,
                                '₹' + fee.total_paid,
                                '₹' + fee.total_discount,
                                '₹' + fee.due_fees,
                                fee.status
                            ]).node();

                            // Add defaulter class if applicable
                            if (fee.status === 'Defaulter') {
                                $(newRow).addClass('defaulter');
                            }
                        });

                        dataTable.draw(false);

                        // Update total footer values
                        $('#total_payble_fees').text('₹' + (response?.totalPayble || 0));
                        $('#total_paid_fees').text('₹' + (response?.totalPaid || 0));
                        $('#total_discount_fees').text('₹' + (response?.totalDiscount || 0));
                        $('#total_due_amount').text('₹' + (response?.totalDueFees || 0));
                    } else {
                        dataTable.draw();
                    }

                    $("#loader").hide();
                },
                error: function(xhr) {
                    toastr.error(xhr.responseText, 'Error');
                    $("#loader").hide();
                }
            });
        }

        // Trigger search button click
        $('#searchButton').on('click', function() {
            fetchFeesData();
        });

        // Fetch initial data on page load
       // fetchFeesData();

        // CSV Export
        $('#exportMonthWiseCSVButton').on('click', function() {
            var fromDate = $('#fromDate').val();
            var toDate   = $('#toDate').val();
            var schoolclass = $('#class').val();
            var section     = $('#section').val();
            var feesType    = $('#feesType').val();

            // Ensure feesType is always an array
            if (!feesType || feesType.length === 0) {
                feesType = ['ALL'];
            } else if (!Array.isArray(feesType)) {
                feesType = [feesType];
            }

            // Convert array to comma-separated string for URL
            var feesTypeParam = feesType.join(',');

            var exportUrl = '{{ route('fees.export', $client) }}' +
                '?classSlug=' + schoolclass +
                '&section=' + section +
                '&fromDate=' + fromDate +
                '&toDate=' + toDate +
                '&feesType=' + feesTypeParam;

            toastr.info('Please wait, the report is being generated...', 'Generating Report');

            // Delay to show the notification before download
            setTimeout(function() {
                toastr.success('Your report is ready. Downloading now...', 'Success');
                window.location.href = exportUrl;
            }, 1000);
        });
        
    });
</script>

<script>
$(document).on("click", "#exportCSVButton", function () {

    var clientId        = "{{ $client }}";
    var selectedclass   = $('#class').val();
    var section         = $('#section').val();
    var fromDate        = $('#fromDate').val();
    var toDate          = $('#toDate').val();
    var feesType        = $('#feesType').val();

            // Ensure feesType is always an array
            if (!feesType || feesType.length === 0) {
                feesType = ['ALL'];
            } else if (!Array.isArray(feesType)) {
                feesType = [feesType];
            }
    

    $.ajax({
        url: `/${clientId}/export/exporCustomeFeesReport`,
        type: "GET",
        data: {
            classSlug: selectedclass,
            section: section,
            fromDate: fromDate,
            toDate: toDate,
            feesType: feesType   // ✅ array passed
        },
        xhrFields: {
            responseType: "blob"
        },
        success: function (data, status, xhr) {

            var filename = "custom_fees_collection.xlsx";
            var blob = new Blob([data], {
                type: xhr.getResponseHeader("Content-Type")
            });

            var link = document.createElement("a");
            link.href = window.URL.createObjectURL(blob);
            link.download = filename;
            link.click();
        },
        error: function () {
            alert("Download failed! Please try again.");
        }
    });
});
</script>


@endsection
