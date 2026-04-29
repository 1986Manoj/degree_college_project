@extends('layouts.dashboardapp')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Add Salary Expences</h4>
                </div>
            </div>

            <!-- Form Section on the left (12 columns) -->
            <form id="searchinventoryForm" method="POST" action="{{ route('inventory.addOrUpdate', ['client' => $client]) }}">
                @csrf
           <!---------------------------------Show Summary---------------------------------->
                <div class="row">
                    <div class="col-xl-3 mb-30">
                        <div class="card-box height-100-p widget-style1">
                            <div class="d-flex flex-wrap align-items-center">
                                <div class="progress-data">
                                    <div id="totalChart" style="width: 100px; height: 100px;"></div> <!-- Paid Chart -->
                                </div>
                                <div class="widget-data">
                                    <div class="h4 ml-50 pl-5" id="totalExpence" style="color:#5a058a">₹0</div>
                                    <div class="weight-600 font-14 pl-5" style="color:#5a058a">Total Salary Expence</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--------------------------------End Summary-------------------------------->
                <div class="row">
                    <!-- From Date Input -->
                    <div class="col-md-2 col-sm-12">
                        <div class="form-group">
                            <label>From Date</label>
                            <input type="date" name="fromDate" id="fromDate" value="{{ $fromDate ?? '' }}"
                                class="form-control">
                        </div>
                    </div>

                    <!-- To Date Input -->
                    <div class="col-md-2 col-sm-12">
                        <div class="form-group">
                            <label>To Date</label>
                            <input type="date" name="toDate" id="toDate" value="{{ $toDate ?? '' }}"
                                class="form-control">
                        </div>
                    </div>

                    <div class="col-md-2 col-sm-12">
                        <div class="form-group">
                            <label>Staff</label>
                            <select id="search_staff_id" name="search_staff_id" required class="form-control">
                                <option value="ALL">All</option>
                                @foreach ($staffs as $staff)
                                    <option value="{{ $staff->staff_id }}">
                                        {{ $staff->staff_id }}-{{ getFullName($staff->first_name, $staff->middle_name, $staff->last_name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <!-- Item Dropdown -->
                    <div class="col-md-2 col-sm-12">
                        <div class="form-group">
                            <label>Item</label>
                            <select id="search_item_id" name="search_item_id" class="form-control w-100">
                                <option value="ALL">All</option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->slug }}">
                                        {{ $item->item_name }}{{ $item->unit ? '(' . $item->unit . ')' : '' }}</option>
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
                            <div class="col-md-5" style="margin-top: 30px;">
                                <button type="button" id="addInventoryButton" class="btn btn-primary" data-toggle="modal"
                                    data-target="#addinventory"><i class="icon-copy fi-book"></i>Add Salary Expence</button>
                            </div>
                            <div class="col-md-3" style="margin-top: 30px;">
                                <button id="exportCSVButton" type="button" class="btn btn-primary"><i class="icon-copy fi-page-export-csv"></i>Export</button>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Error Message for Date Validation -->
                <div class="row">
                    <div class="col-md-12">
                        <div id="dateError" class="alert alert-danger" style="display:none;">
                            To Date must be greater than or equal to From Date.
                        </div>
                    </div>
                </div>



            </form>

            <!-- DataTable -->
            <table id="inventoryTable" class="table table-striped table-bordered" data-order='[[0, "desc"]]'
                data-page-length="10" data-info="true" data-paging="true">
                <thead>
                    <tr>
                        <th>Ref. #</th>
                        <th>Staff ID</th>
                        <th>Staff Name</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>For Month</th>
                        <th>Payment Mode</th>
                        <th>Payment Id</th>
                        <th>Date</th>
                        <th>Add By</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>


    <!-------------------------Modal For Add New Inventory----------------------------->
    <div class="modal fade" id="addinventory" tabindex="-1" role="dialog" aria-labelledby="addinventory"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addinventoryTitleLabel">Add Salary Expence</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Transaction details will be loaded here -->
                    <div id="add-inventory">


                        <!-------------------------Inventory Form-------------------------->
                        <div class="row">
                            <!-- Form Section on the left (4 columns) -->
                            <div class="col-md-12 col-sm-12">
                                <form id="inventoryForm" method="POST" action="{{ route('inventory.saveStaffSalaryExpence', ['client' => $client]) }}">
                                    @csrf
                                    <input type="hidden" id="category_slug" name="category_slug"  value="OPERATING_EXPENSES">
                                    <!-- Staff Row -->
                                    <div class="form-group row align-items-center">
                                        <label for="item_id" class="col-sm-3 col-form-label">Staff*</label>
                                        <div class="col-sm-9">
                                            <select id="staff_id" name="staff_id" required class="form-control">
                                                <option value="">Select Staff</option>
                                                @foreach ($staffs as $staff)
                                                    <option value="{{ $staff->staff_id }}">
                                                        {{ $staff->staff_id }}-{{ getFullName($staff->first_name, $staff->middle_name, $staff->last_name) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Salary Type Row -->
                                    <div class="form-group row align-items-center">
                                        <label for="salary_type" class="col-sm-3 col-form-label">Salary Type*</label>
                                        <div class="col-sm-9">
                                            <select id="item_id" name="item_id" required class="form-control">
                                                <option value="">Select Salary Type</option>
                                                @foreach ($items as $item)
                                                    <option value="{{ $item->slug }}">
                                                        {{ $item->item_name }}{{ $item->unit ? '(' . $item->unit . ')' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- For Month Row -->
                                    <div class="form-group row align-items-center">
                                        <label for="for_month" class="col-sm-3 col-form-label">For Month*</label>
                                        <div class="col-sm-9">
                                            <select name="for_month" class="form-control">
                                                @foreach (config('constants.MONTHS', []) as $month)
                                                    <option value="{{ $month['value'] }}">{{ $month['label'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Amount Row -->
                                    <div class="form-group row align-items-center">
                                        <label for="amount" class="col-sm-3 col-form-label">Amount*</label>
                                        <div class="col-sm-9">
                                            <input type="number" id="paid_amount" name="paid_amount" required class="form-control" placeholder="Enter Amount">
                                        </div>
                                    </div>

                                    <!-- Payment Mode Row -->
                                    <div class="form-group row align-items-center">
                                        <label for="payment_mode" class="col-sm-3 col-form-label">Payment Mode*</label>
                                        <div class="col-sm-9">
                                            <select id="payment_mode" name="payment_mode" required class="form-control">
                                                <option value="">Select Payment Mode</option>
                                                <option value="Cash">Cash</option>
                                                <option value="UPI">UPI</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Online_Transfer">Online Transfer</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Hidden input to store payment_mode_id -->
                                    <input type="hidden" name="payment_mode_id" id="payment_mode_id">
                                    <!-- UPI Transaction No Row (Hidden initially) -->
                                    <div class="form-group row align-items-center d-none" id="upi_transaction_row">
                                        <label for="upi_transaction_no" class="col-sm-3 col-form-label">UPI Transaction No*</label>
                                        <div class="col-sm-9">
                                            <input type="text" id="upi_transaction_no" name="upi_transaction_no" class="form-control" placeholder="Enter UPI Transaction No">
                                        </div>
                                    </div>

                                    <!-- Cheque No Row (Hidden initially) -->
                                    <div class="form-group row align-items-center d-none" id="cheque_no_row">
                                        <label for="cheque_no" class="col-sm-3 col-form-label">Cheque No*</label>
                                        <div class="col-sm-9">
                                            <input type="text" id="cheque_no" name="cheque_no" class="form-control" placeholder="Enter Cheque No">
                                        </div>
                                    </div>

                                    <!-- Online Transfer Transaction No Row (Hidden initially) -->
                                    <div class="form-group row align-items-center d-none" id="online_transaction_row">
                                        <label for="online_transaction_no" class="col-sm-3 col-form-label">Transaction No*</label>
                                        <div class="col-sm-9">
                                            <input type="text" id="online_transaction_no" name="online_transaction_no" class="form-control" placeholder="Enter Transaction No">
                                        </div>
                                    </div>

                                    <!-- Remark Row -->
                                    <div class="form-group row align-items-center">
                                        <label for="remark" class="col-sm-3 col-form-label">Remark</label>
                                        <div class="col-sm-9">
                                            <textarea id="remarks" name="remarks" class="form-control" placeholder="Enter any remark"></textarea>
                                        </div>
                                    </div>

                                    <!-- Save Button -->
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <button type="submit" id="saveButton" class="btn btn-primary">Save</button>
                                        </div>
                                        <div class="col-sm-6">
                                            <button type="button" id="clearButton" class="btn btn-secondary">Clear</button>
                                        </div>
                                    </div>
                                </form>


                            </div>

                            <!----------------------------------------------------------------->


                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!------------------------------------End Add New Inventory---------------------------------------------->
<!-- Script to toggle conditional fields based on Payment Mode -->
<script>
    document.getElementById('payment_mode').addEventListener('change', function () {
        const paymentMode = this.value;

        // Hide all conditional fields first
        document.getElementById('upi_transaction_row').classList.add('d-none');
        document.getElementById('cheque_no_row').classList.add('d-none');
        document.getElementById('online_transaction_row').classList.add('d-none');

        // Show the relevant fields based on payment mode
        if (paymentMode === 'UPI') {
            document.getElementById('upi_transaction_row').classList.remove('d-none');
        } else if (paymentMode === 'Cheque') {
            document.getElementById('cheque_no_row').classList.remove('d-none');
        } else if (paymentMode === 'Online_Transfer') {
            document.getElementById('online_transaction_row').classList.remove('d-none');
        }
    });
</script>


    <!-- AJAX Script to Fetch Items Based on Category -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>

        // Date Validation Function
        function validateDates() {
            const fromDate = new Date(document.getElementById('fromDate').value);
            const toDate = new Date(document.getElementById('toDate').value);

            if (toDate < fromDate) {
                document.getElementById('dateError').style.display = 'block';
                document.getElementById('saveButton').disabled = true; // Disable Save button
            } else {
                document.getElementById('dateError').style.display = 'none';
                document.getElementById('saveButton').disabled = false; // Enable Save button
            }
        }

        // Add event listeners for when the user changes the date
        document.getElementById('fromDate').addEventListener('change', validateDates);
        document.getElementById('toDate').addEventListener('change', validateDates);
    </script>
    <!-- Script to load DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            var client = "{{ $client }}"; // Client from Blade template

            // Initialize DataTable
            var dataTable = $('#inventoryTable').DataTable({
                searching: true, // Hide the search box
                paging: true, // Enable pagination
                info: false, // Hide the "Showing X to Y of Z entries"
                pageLength: 10, // Set the default number of rows
                order: [
                    [11, 'desc']
                ], // Set default order on the "upload Date" column
            });

            let searchData = null;
            let inventorySummary = null;
            // Function to load data via AJAX
            function fetchData() {
                $('#loader').show();
                // Collect form data
                var fromDate = $('#fromDate').val();
                var toDate = $('#toDate').val();
                var staff_id = $('#search_staff_id').val();
                var item_id = $('#search_item_id').val();
                // AJAX Request to Fetch Data
                $.ajax({
                    url: "/" + client + "/inventory/fetchSalaryExpences",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        fromDate: fromDate,
                        toDate: toDate,
                        staff_id: staff_id,
                        item_id: item_id
                    },
                    success: function(response) {
                        // Clear existing data in DataTable
                        dataTable.clear();
                        $('#loader').hide();
                        // Check if response data is not empty
                        if (response.data.length > 0) {
                            searchData = response?.data;
                            $.each(response.data, function(index, transaction) {
                                // Add each row to the DataTable
                                dataTable.row.add([
                                    transaction.id,
                                    transaction.staff_id,
                                    transaction.staff_name,
                                    transaction.item_name,
                                    '₹' + transaction.paid_amount,
                                    transaction.for_month,
                                    transaction.paid_mode,
                                    transaction.paid_mode_id,
                                    transaction.created_at,
                                    transaction.created_by,
                                    '<div class="action-buttons">' +
                                        '<button type="button" class="btn btn-danger deleteInventoryButton" data-id="' +
                                        transaction.id +
                                        '" data-toggle="tooltip" title="Delete Inventory">' +
                                        '<i class="icon-copy fi-trash"></i>' +
                                        '</button>'+
                                    '</div>'
                                ]).draw(false); // Prevent full redraw
                            });
                            $('#totalExpence').text('₹' +  response?.totalPaidAmount);

                        } else {
                            $('#loader').hide();
                            dataTable.draw();
                        }
                    },
                    error: function(xhr) {
                        $('#loader').hide();
                        console.error(xhr.responseText); // Log any errors
                    }
                });
            }

            // Automatically fetch data when the page loads
            fetchData();

            /**********************Save New Add Inventory*****************************/
            // Save button click handler
            $('#saveButton').on('click', function(e) {
                e.preventDefault();
                $('#loader').show();
                const paymentMode = document.getElementById('payment_mode').value;
                let paymentModeId = '';
                // Set payment_mode_id based on the selected payment mode
                if (paymentMode == 'UPI') {
                    paymentModeId = document.getElementById('upi_transaction_no').value;
                } else if (paymentMode == 'Cheque') {
                    paymentModeId = document.getElementById('cheque_no').value;
                } else if (paymentMode == 'Online_Transfer') {
                    paymentModeId = document.getElementById('online_transaction_no').value;
                }
               alert(paymentModeId);
                // Set the hidden input value
                document.getElementById('payment_mode_id').value = paymentModeId;


                // Clear previous error messages
                $('.text-danger').remove();

                // Flag to track if the form is valid
                var isValid = true;

                // Check if all required fields are filled
                $('#inventoryForm').find('input[required], select[required]').each(function() {
                    // Remove previous error message for this field
                    $(this).siblings('.text-danger').remove();

                    if ($(this).val() === '') {
                        isValid = false;

                        // Create an error message
                        var errorMessage = 'This field is required.';

                        // Insert the error message directly below the input
                        $(this).after('<small class="text-danger">' + errorMessage + '</small>');
                    }
                });

                // If the form is valid, proceed with AJAX submission
                if (isValid) {
                    // Serialize form data
                    var formData = $('#inventoryForm').serialize();

                    // Submit form via AJAX
                    $.ajax({
                        url: $('#inventoryForm').attr('action'),
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            $('#loader').hide();
                            // Show success message using Toastr
                            toastr.success(response?.message, 'Success');

                            // Optionally, reset the form
                            $('#inventoryForm')[0].reset();
                            fetchData();

                        },
                        error: function(xhr, status, error) {
                            // Show error message using Toastr
                            toastr.error(response?.errors, 'Error');
                            $('#loader').hide();
                        }
                    });
                } else {
                    // Scroll to the first error message
                    $('html, body').animate({
                        scrollTop: $(".text-danger:first").offset().top - 100
                    }, 500);
                    $('#loader').hide();
                }
            });
            /*************************End Add Inventory*******************************/
            /*************************** Delete Inventory ******************************/
            function deleteInventory(inventoryId) {
                //console.log("Deleted Record1 :",inventoryId);
                $('#loader').show();
                    // Submit form via AJAX
                    $.ajax({
                    url: "/" + client + "/inventory/deleteInventory",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        inventory_id: inventoryId
                    },
                        success: function(response) {
                            $('#loader').hide();
                            // Show success message using Toastr
                            toastr.success(response?.message, 'Success');
                            fetchData();

                        },
                        error: function(xhr, status, error) {
                            $('#loader').hide();
                            // Show error message using Toastr
                            toastr.error(response?.errors, 'Error');
                        }
                    });
            }
            /***************************************************************************/

            // Handle Search Button Click
            $('#searchButton').on('click', function(e) {
                e.preventDefault();
                fetchData(); // Fetch data on search button click
            });

            // Handle Search Button Click
            $('#clearButton').on('click', function(e) {
                $('#inventoryForm')[0].reset();
            });



            // Add click event listener for Edit icon
            $(document).on('click', '.deleteInventoryButton', function() {
                // Get the row ID from the clicked Edit icon
                var rowId = $(this).data('id');
                //console.log("Deleted Record :",rowId);
                deleteInventory(rowId);
            });
        });
    </script>

    <!--------------------------------Export Inventory--------------------------------------------->
    <script>
        // On button click, trigger the CSV download
        document.getElementById('exportCSVButton').addEventListener('click', function() {

            var fromDate     = document.getElementById('fromDate').value;
            var toDate       = document.getElementById('toDate').value;
            var staffID      = document.getElementById('search_staff_id').value;
            var itemId       = document.getElementById('search_item_id').value;
            // Construct the URL with query parameters for filtering
            var exportUrl = '{{ route('inventory.salaryExpencesExport', $client) }}' +
                            '?fromDate=' + fromDate +
                            '&toDate=' + toDate +
                            '&staff_id=' + staffID +
                            '&item_id=' + itemId;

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
