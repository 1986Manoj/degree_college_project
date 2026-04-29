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
                    <h4 class="text-blue h4">Fees Report</h4>
                </div>
            </div>
            <div class="row">
               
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
                                <div class="h4 ml-50 pl-5" id="discount" style="color:#FF0000;">₹0</div>
                                <div class="weight-600 font-14 pl-5" style="color:#FF0000;">Total Discount</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-1 col-sm-12">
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

                <div class="col-md-1 col-sm-12">
                    <div class="form-group">
                        <label>Section</label>
                        <select name="section" id="section" class="form-control">
                            <option value="ALL">All</option>
                           @foreach ($sections as $section)
                                <option value="{{ $section['value'] }}">{{ $section['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- From Date Input -->
                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Roll No</label>
                        <input type="text" name="roll_no" id="roll_no" class="form-control">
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
                        <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Payment Mode</label>
                        <select name="paymentMode[]" id="paymentMode" class="selectpicker form-control" data-size="5"
                                        data-style="btn-outline-secondary" multiple data-actions-box="true"
                                        data-max-options="12">
                            <option value="ALL">All</option>
                            <option value="cash">Cash</option>
                            <option value="upi">UPI</option>
                            <option value="cheque">Cheque</option>
                            
                          
                        </select>
                    </div>
                </div>
                </div>

          <div class="row">
                <div class="col-12 d-flex justify-content-end align-items-center" style="margin-top: 30px;">
                    <button type="button" id="searchButton" class="btn btn-primary mr-2">
                        <i class="icon-copy fa fa-search" aria-hidden="true"></i> Search
                    </button>
            
                    <button id="exportCSVButton" type="button" class="btn btn-primary">
                        <i class="icon-copy fi-page-export-csv"></i> Export
                    </button>
                </div>
            </div>
            <br>


            <!-- DataTable for displaying results -->
            <div class="table-responsive">
             <table id="inventoryTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Rec.No</th>
                        <th>Roll.No.</th>
                        <th>Name</th>
                        <th>Father Name</th>
                        <th>Contact No</th>
                        <th>Date Of Submit</th>
                        <th>Fees Details</th> <!-- Changed from Mode to Fees Details -->
                        <th>Discount</th>
                        <th>Paid Amount</th>
                        <th>Mode</th>
                        <th>Recv. By</th>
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
                order: [
                    [0, 'asc']
                ], // Order by Roll No by default
            });

            // Function to fetch fee data
            function fetchFeesData() {
                $("#loader").show();
                var classSlug = $('#class').val();
                var section = $('#section').val();
                var fromDate = $('#fromDate').val();
                var toDate = $('#toDate').val();
                var feesType  = $('#feesType').val();
                var paymentMode  = $('#paymentMode').val();
                

            // Ensure feesType is always an array
            if (!feesType || feesType.length === 0) {
                feesType = ['ALL'];
            } else if (!Array.isArray(feesType)) {
                feesType = [feesType];
            }

            // Ensure paymentMode is always an array
            if (!paymentMode || paymentMode.length === 0) {
                paymentMode = ['ALL'];
            } else if (!Array.isArray(paymentMode)) {
                paymentMode = [paymentMode];
            }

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
                        paymentMode: paymentMode
                        
                    },
                    success: function(response) {
                        
                        dataTable.clear(); // Clear existing data
                        
                        if (response.data.length > 0) {
                            
                            $.each(response.data, function(index, fee) {
                                        var newRow = dataTable.row.add([
                                            index + 1,                     // Sr. No
                                            fee.receipt_no,                 // Receipt No
                                            fee.roll_no,                    // Roll No
                                            '<b>' + fee.name + '</b>',      // Student Name
                                            fee.father_name,                // Father Name
                                            fee.contact,                    // Contact No
                                            fee.date_of_submit,                    // Contact No
                                            fee.fees_details,               // All Fees Types HTML
                                            '₹' + fee.total_discount,       // Total Discount
                                            '₹' + fee.total_paid,  
                                            fee.payment_mode,
                                            // Paid Amount
                                            fee.submitted_by                // Submitted By
                                        ]).draw(false).node();
                                    
                                        // Add 'defaulter' class if status is Defaulter
                                        // if (fee.status === 'Defaulter') {
                                        //     $(newRow).addClass('defaulter');
                                        // }
                                    });
                        
                                dataTable.draw(false);

                            // Update total paid and balance in the footer or wherever needed
                            // $('#totalPayment').text('₹' + response?.totalFees);
                            $('#discount').text('₹' + response?.totalDiscount);
                            $('#totalPaid').text('₹' + response?.totalPaid);
                        } else {
                            dataTable.draw(); // Just redraw if no data is returned
                        }

                        $("#loader").hide();
                    },
                    error: function(xhr) {
                        // Handle error
                        toastr.error(xhr.responseText, 'Error');
                        $("#loader").hide();
                    }
                });

            }

            // Helper function to format month data
            function formatMonthData(monthData) {
                if (monthData.length === 0) {
                    return '-'; // No payments for this month
                }

                var formattedData = '';

                // Loop through each payment in the month
                $.each(monthData, function(index, payment) {
                    formattedData += '<div>₹' + payment.paid_amount + ' (' + payment.fees_category +
                        ')<br><small>' + payment.date_of_submit + '</small></div>';
                });

                return formattedData; // Return formatted HTML for the month
            }

            // Trigger the search when the "Search" button is clicked
            $('#searchButton').on('click', function() {

                fetchFeesData(); // Fetch and load the fee data
            });

            //fetchFeesData();

            // // On button click, trigger the CSV download
            // $('#exportCSVButton').on('click', function() {

            //     var fromDate = $('#fromDate').val();
            //     var toDate = $('#toDate').val();
            //     var schoolclass = $('#class').val();
            //     var section = $('#section').val();
            //     var feesType = $('#feesType').val();

            //     // Construct the URL with query parameters for filtering
            //     var exportUrl = '{{ route('fees.export', $client) }}' +
            //         '?fromDate=' + fromDate +
            //         '&toDate=' + toDate +
            //         '&classSlug=' + schoolclass +
            //         '&section=' + section +
            //         '&feesType=' + feesType;

            //     // Show a toaster message indicating that the report is being generated
            //     toastr.info('Please wait, the report is being generated...', 'Generating Report');

            //     // Wait for a few seconds before triggering the CSV download
            //     setTimeout(function() {
            //         toastr.success('Your report is ready. Downloading now...', 'Success');

            //         // Trigger the CSV download
            //         window.location.href = exportUrl;
            //     }, 10000); // 3000 milliseconds = 3 seconds
            // });

        });
    </script>
    
    
    <script>
$(document).on("click", "#exportCSVButton", function () {
 var clientId = "{{ $client }}"; // Client from Blade template
      var classSlug = $('#class').val();
                var section = $('#section').val();
                var fromDate = $('#fromDate').val();
                var toDate = $('#toDate').val();
                var feesType  = $('#feesType').val();
                var paymentMode  = $('#paymentMode').val();
                

            // Ensure feesType is always an array
            if (!feesType || feesType.length === 0) {
                feesType = ['ALL'];
            } else if (!Array.isArray(feesType)) {
                feesType = [feesType];
            }

            // Ensure paymentMode is always an array
            if (!paymentMode || paymentMode.length === 0) {
                paymentMode = ['ALL'];
            } else if (!Array.isArray(paymentMode)) {
                paymentMode = [paymentMode];
            }

    $.ajax({
        url: `/${clientId}/export/exporSubmitFeesReport`,
        type: "GET",
        data: {
                classSlug: classSlug,
                section: section,
                fromDate: fromDate,
                toDate: toDate,
                feesType: feesType,
                paymentMode: paymentMode
        },
        xhrFields: {
            responseType: "blob"
        },
        success: function (data, status, xhr) {

            var filename = "submit_fees_collection.xlsx";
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
