@extends('layouts.dashboardapp')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Inventory Transaction Report</h4>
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
                                    <div class="weight-600 font-14 pl-5" style="color:#5a058a">Total Expence</div>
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
                                    <div class="h4 mb-0 pl-5" id="paid_expences" style="color:#126a1f;">₹0</div>
                                    <div class="weight-600 font-14 pl-5" style="color:#126a1f;">Total Paid Expences</div>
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
                                    <div class="weight-600 font-14 pl-5" style="color:#FF0000;">Total Due Amount To Pay</div>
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

                    <!-- Category Dropdown -->
                    <div class="col-md-2 col-sm-12">
                        <div class="form-group">
                            <label>Category</label>
                            <select id="search_category_slug" name="search_category_slug" class="form-control w-100"
                                onchange="searchFetchItems(this.value, '{{ $client }}')">
                                <option value="ALL">All</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->slug }}">{{ $category->category_name }}</option>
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
                            <div class="col-md-4" style="margin-top: 30px;">
                                <button type="button" id="addInventoryButton" class="btn btn-primary" data-toggle="modal"
                                    data-target="#addinventory"><i class="icon-copy fi-book"></i>Add Inventory</button>
                            </div>
                            <div class="col-md-4" style="margin-top: 30px;">
                                <button id="exportCSVButton" type="button" class="btn btn-primary"><i class="icon-copy fi-page-export-csv"></i>Export</button>
                            </div>
                        </div>

                    </div>
                </div>
                {{-- <div class="row">
                    <div class="col-md-2 col-sm-12">
                        <div class="form-group">
                            <label><h6>Total Expences</h6> </label>
                            <div id="totalExpence" style="font-size:15px;color:red;font-weight: bold;">₹0</div>
                        </div>
                    </div>
                    <!-- Item Dropdown -->
                    <div class="col-md-2 col-sm-12">
                        <div class="form-group">
                            <label><h6>Total Paid Expences</h6> </label>
                            <div id="paid_expences" style="font-size:15px;color:red;font-weight: bold;">₹0</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="form-group">
                            <label><h6>Total Due Amount To Pay</h6> </label>
                            <div id="due_amount" style="font-size:15px;color:red;font-weight: bold;">₹0</div>
                        </div>
                    </div>

                </div> --}}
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
                        <th>Category</th>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Bill No</th>
                        <th>Bill(₹)</th>
                        <th>Paid Amount(₹)</th>
                        <th>Bill Status</th>
                        <th>Remark</th>
                        <th>Add By</th>
                        <th>Bill Date</th>
                        <th>upload Date</th>
                        <th>Delete / Pay</th>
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
                    <h5 class="modal-title" id="addinventoryTitleLabel">Add Inventory</h5>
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
                                <form id="inventoryForm" method="POST"
                                    action="{{ route('inventory.addOrUpdate', ['client' => $client]) }}">
                                    @csrf

                                    <!-- Category Name Row -->
                                    <div class="form-group row align-items-center">
                                        <label for="category_slug" class="col-sm-3 col-form-label">Category Name*</label>
                                        <div class="col-sm-9">
                                            <select id="category_slug" name="category_slug" class="form-control" required
                                                onchange="fetchItems(this.value, '{{ $client }}')">
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->slug }}">{{ $category->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Item Name Row -->
                                    <div class="form-group row align-items-center">
                                        <label for="item_id" class="col-sm-3 col-form-label">Item Name*</label>
                                        <div class="col-sm-9">
                                            <select id="item_id" name="item_id" required class="form-control">
                                                <option value="">Select Item</option>
                                                @foreach ($items as $item)
                                                    <option value="{{ $item->slug }}">
                                                        {{ $item->item_name }}{{ $item->unit ? '(' . $item->unit . ')' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Transaction Type Row -->
                                    {{-- <div class="form-group row align-items-center">
                                    <label for="transaction_type" class="col-sm-3 col-form-label">Trans. Type</label>
                                    <div class="col-sm-9">
                                        <select id="transaction_type" name="transaction_type" class="form-control">
                                            <option value="IN">In</option>
                                            <option value="OUT">Out</option>
                                        </select>
                                    </div>
                                </div> --}}


                                    <!--Refill Quantity -->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Quantity*</label>
                                        <div class="col-sm-9">
                                            <input id="quantity" type="number" name="quantity" required
                                                class="form-control">
                                        </div>
                                    </div>

                                    <!-- Fuel In Tank -->
                                    <div class="form-group row align-items-center" id="fuel_in_tank_row"
                                        style="display: none;">
                                        <label for="cost" class="col-sm-3 col-form-label">Fuel In Tank</label>
                                        <div class="col-sm-9">
                                            <input id="current_quantity" type="number" name="current_quantity"
                                                class="form-control">
                                        </div>
                                    </div>

                                    <!-- Current Meter Reading -->
                                    <div class="form-group row align-items-center" id="current_meter_reading_row"
                                        style="display: none;">
                                        <label for="cost" class="col-sm-3 col-form-label">Curr. Meter Reading</label>
                                        <div class="col-sm-9">
                                            <input id="current_meter_reading" type="number" name="current_meter_reading"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <!-- Bill Row with Rupee Sign inside input -->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Bill No.</label>
                                        <div class="col-sm-9">
                                            <input id="bill_no" type="text" name="bill_no" class="form-control">
                                        </div>
                                    </div>
                                    <!-- Bill Row with Rupee Sign inside input -->

                                    <input id="reference_no" type="hidden" name="reference_no" class="form-control">

                                    <!-- Bill Row with Rupee Sign inside input -->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Actual Bill*</label>
                                        <div class="col-sm-9 rupee-input">
                                            <input id="bill" type="number" name="bill" required
                                                class="form-control" placeholder="Enter cost">
                                        </div>
                                    </div>
                                    <!-- Bill Paid Status -->
                                    {{-- <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Bill Paid Status</label>
                                        <div class="col-sm-9">
                                            <select id="bill_paid_status" name="bill_paid_status" required
                                                class="form-control">
                                                <option value="PAID">Paid</option>
                                                <option value="UNPAID">Unpaid</option>
                                                <option value="PARTIALY">Partialy</option>
                                            </select>
                                        </div>
                                    </div> --}}
                                    <!-- Bill Row with Rupee Sign inside input -->
                                    <div class="form-group row align-items-center" id="paid_amount_div">
                                        <label for="cost" class="col-sm-3 col-form-label">Paid Amount</label>
                                        <div class="col-sm-9 rupee-input">
                                            <input id="paid_amount" type="number" name="paid_amount"
                                                class="form-control" placeholder="Enter cost">
                                        </div>
                                    </div>
                                    <!-- Payment Mode with Rupee Sign inside input -->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Payment Mode</label>
                                        <div class="col-sm-9">
                                            <select id="payment_mode" name="payment_mode" required class="form-control">
                                                <option value="">-Select-</option>
                                                <option value="CASH">Cash</option>
                                                <option value="CHEQUE">Cheque</option>
                                                <option value="UPI">UPI</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Payment Mode with Rupee Sign inside input -->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Payment Mode ID</label>
                                        <div class="col-sm-9">
                                            <input id="payment_mode_id" type="text" name="payment_mode_id"
                                                class="form-control">
                                        </div>
                                    </div>

                                    <!--  issued_to -->

                                    <!-- Issue To (Initially as text input) -->
                                    <div class="form-group row align-items-center">
                                        <label for="issue_to" class="col-sm-3 col-form-label">Vehicle Number</label>
                                        <div class="col-sm-9" id="issue_to_container">
                                            <input id="vehicle_number" type="text" name="vehicle_number" readonly
                                                class="form-control">
                                        </div>
                                    </div>

                                    <!--Billing Date-->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Billing Date*</label>
                                        <div class="col-sm-9">
                                            <input id="billing_date" type="date" name="billing_date" required
                                                class="form-control">
                                        </div>
                                    </div>
                                    <!---Remark---->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Remark</label>
                                        <div class="col-sm-9">
                                            <input id="remarks" type="text" name="remarks" class="form-control">
                                        </div>
                                    </div>

                                    <!-- Save Button -->
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <button type="submit" id="saveButton" class="btn btn-primary">Save</button>
                                        </div>
                                        <div class="col-sm-6">
                                            <button type="button" id="clearButton"
                                                class="btn btn-secondary">Clear</button>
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

    <!-------------------------Modal For Update New Inventory--------------------------------------------------->

    <!-- Modal to show transaction details -->
    <div class="modal fade" id="updateinventory" tabindex="-1" role="dialog" aria-labelledby="updateinventoryLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateinventoryTitleLabel">Update Inventory</h5>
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
                                <form id="updateInventoryForm" method="POST"
                                    action="{{ route('inventory.addInventoryForReference', ['client' => $client]) }}">
                                    @csrf


                                    <!-- Bill Row with Rupee Sign inside input -->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Ref #</label>
                                        <div class="col-sm-9">
                                            <input id="update_reference_no" type="number" readonly
                                                name="update_reference_no" required class="form-control">
                                        </div>
                                    </div>
                                    <!-- Bill Row with Rupee Sign inside input -->
                                    <div class="form-group row align-items-center" id="paid_amount_div">
                                        <label for="cost" class="col-sm-3 col-form-label">Paid Amount</label>
                                        <div class="col-sm-9 rupee-input">
                                            <input id="update_paid_amount" type="number" name="update_paid_amount"
                                                required class="form-control" placeholder="Enter cost">
                                        </div>
                                    </div>
                                    <!-- Payment Mode with Rupee Sign inside input -->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Payment Mode</label>
                                        <div class="col-sm-9">
                                            <select id="update_payment_mode" name="update_payment_mode" required
                                                class="form-control">
                                                <option value="">-Select-</option>
                                                <option value="CASH">Cash</option>
                                                <option value="CHEQUE">Cheque</option>
                                                <option value="UPI">UPI</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Payment Mode with Rupee Sign inside input -->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Payment Mode ID</label>
                                        <div class="col-sm-9">
                                            <input id="update_payment_mode_id" type="text"
                                                name="update_payment_mode_id" class="form-control">
                                        </div>
                                    </div>

                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Payment Date*</label>
                                        <div class="col-sm-9">
                                            <input id="update_paid_date" type="date" name="update_paid_date" required
                                                class="form-control">
                                        </div>
                                    </div>
                                    <!---Remark---->
                                    <div class="form-group row align-items-center">
                                        <label for="cost" class="col-sm-3 col-form-label">Remark</label>
                                        <div class="col-sm-9">
                                            <input id="update_remarks" type="text" name="update_remarks"
                                                class="form-control">
                                        </div>
                                    </div>

                                    <!-- Save Button -->
                                    <div class="form-group row">
                                        <div class="col-sm-6">
                                            <button type="submit" id="updateButton"
                                                class="btn btn-primary">Save</button>
                                        </div>
                                        {{-- <div class="col-sm-6">
                                            <button type="button" id="clearButton"
                                                class="btn btn-secondary">Clear</button>
                                        </div> --}}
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
    <!---------------------------------------------------------------------------------->



    <!-- AJAX Script to Fetch Items Based on Category -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function searchFetchItems(categoryId, client) {
                $('#loader').show();
            if (categoryId) {
                $.ajax({
                    url: '/' + client + '/get-items/' + categoryId,
                    type: 'GET',
                    success: function(data) {
                        // Clear the current items in the item select dropdown
                        $('#search_item_id').empty();

                        // Add a default option
                        $('#search_item_id').append('<option value="ALL">All</option>');

                        // Loop through the fetched items and add them to the dropdown
                        $.each(data, function(key, value) {
                            $('#search_item_id').append('<option value="' + value.slug + '">' + value
                                .item_name + (value.unit ? '(' + value.unit + ')' : '') +
                                '</option>');
                        });
                            $('#loader').hide();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching items:', error);
                           $('#loader').hide();
                    }
                });
            } else {
                // If no category is selected, reset the item dropdown
                $('#search_item_id').empty();
                $('#search_item_id').append('<option value="ALL">All</option>');
                   $('#loader').hide();
            }
        }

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
                var category_slug = $('#search_category_slug').val();
                var item_id = $('#search_item_id').val();

                // AJAX Request to Fetch Data
                $.ajax({
                    url: "/" + client + "/inventory/search",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        fromDate: fromDate,
                        toDate: toDate,
                        category_slug: category_slug,
                        item_id: item_id
                    },
                    success: function(response) {
                        // Clear existing data in DataTable
                        dataTable.clear();

                        // Check if response data is not empty
                        if (response.data.length > 0) {
                            searchData = response?.data;
                            inventorySummary = response?.inventorySummary;
                            // Populate DataTable with new data
                            $.each(response.data, function(index, transaction) {
                                // Add each row to the DataTable
                                dataTable.row.add([
                                    transaction.id,
                                    transaction.item_name,
                                    transaction.category_name,
                                    transaction.quantity,
                                    transaction.bill_no + (transaction.reference_no ?
                                        '<br>(Ref #: ' + transaction.reference_no +
                                        ')' : ''),
                                    '₹' + transaction.bill,
                                    '₹' + transaction.paid_amount,
                                    transaction.bill_paid_status,
                                    transaction.remarks,
                                    transaction.created_by,
                                    transaction.billing_date,
                                    transaction.created_at,
                                    '<div class="action-buttons">' +
                                    (transaction.is_deletable ? (
                                        '<button type="button" class="btn btn-danger deleteInventoryButton" data-id="' +
                                        transaction.id +
                                        '" data-toggle="tooltip" title="Delete Inventory">' +
                                        '<i class="icon-copy fi-trash"></i>' +
                                        '</button>' +
                                        '&nbsp;&nbsp;') : '') +
                                    (transaction.is_paidable == "TRUE" ?
                                        '<button type="button" class="btn btn-primary updateInventoryButton" data-id="' +
                                        transaction.id +
                                        '" data-toggle="modal" data-target="#updateinventory" data-toggle="tooltip" title="Update Inventory">' +
                                        '<i class="icon-copy fa fa-edit" aria-hidden="true"></i>' +
                                        '</button>' : '') +
                                    '</div>'
                                ]).draw(false); // Prevent full redraw
                            });
                            // Update total paid expenses
                            $('#paid_expences').text('₹' + response?.totalPaidAmount);
                            $('#due_amount').text('₹' + response?.totalDueAmount);
                            $('#totalExpence').text('₹' + response?.totalExpence);
                            // Example: Dynamically set the chart value and label for paid and due
                            renderChart('paidChart', response.totalPaidPer, response.totalPaidPer + '%',
                                '#00FF00'); // Call the function for the paid chart
                            renderChart('dueChart', response.totalDuePer, response.totalDuePer + '%',
                            '#FF0000'); // Call the function for the due chart


                        } else {
                            // Redraw the empty table if no data is returned
                            $('#paid_expences').text('₹' + response?.totalPaidAmount);
                            $('#due_amount').text('₹' + response?.totalDueAmount);
                            $('#totalExpence').text('₹' + response?.totalExpence);
                            dataTable.draw();
                        }
                            $('#loader').hide();
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText); // Log any errors
                         $('#loader').hide();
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
                            // Show success message using Toastr
                            toastr.success(response?.message, 'Success');

                            // Optionally, reset the form
                            $('#inventoryForm')[0].reset();
                            fetchData();
                            $('#issue_to_container').html(
                                '<input id="vehicle_number" type="text" name="vehicle_number" readonly class="form-control">'
                            );
                               $('#loader').hide();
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

            /**********************Update Inventory*****************************/
            // Save button click handler
            $('#updateButton').on('click', function(e) {
                e.preventDefault();
                   $('#loader').show();
                var isValid = true;
                // If the form is valid, proceed with AJAX submission

                // Check if all required fields are filled
                $('#updateInventoryForm').find('input[required], select[required]').each(function() {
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

                if (isValid) {
                    // Serialize form data
                    var formData = $('#updateInventoryForm').serialize();
                    // Add more fields to formData
                    // Append additional fields to the serialized string
                    formData += '&extra_field_1=value1';
                    formData += '&extra_field_2=value2';

                    // console.log("Form :", formData);
                    // Submit form via AJAX
                    $.ajax({
                        url: $('#updateInventoryForm').attr('action'),
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            // Show success message using Toastr
                            toastr.success(response?.message, 'Success');

                            // Optionally, reset the form
                            $('#updateInventoryForm')[0].reset();
                            fetchData();
                            $('#loader').hide();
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
            /*************************End Update Inventory*******************************/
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
                            // Show success message using Toastr
                            toastr.success(response?.message, 'Success');
                            fetchData();
                            $('#loader').hide();
                        },
                        error: function(xhr, status, error) {
                            // Show error message using Toastr
                            toastr.error(response?.errors, 'Error');
                            $('#loader').hide();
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
            $(document).on('click', '.updateInventoryButton', function() {
                // Get the row ID from the clicked Edit icon
                var rowId = $(this).data('id');

                // Show the row ID in the console or use it for further actions
               // console.log('Row ID:', rowId);
                // Find the object with id 56
                var result = searchData?.find(function(item) {
                    return item.id === rowId;
                });

                var inventorySummaryRecord = inventorySummary?.find(function(item) {
                    return item.reference == rowId;
                });

                //console.log("Hello :", inventorySummaryRecord?.remaining_amount);
                $('#update_reference_no').val(rowId);
                $('#update_paid_amount').val(parseInt(inventorySummaryRecord?.remaining_amount));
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

    <!--------------------Script For Add  Inventory------------------------------------->

    <!-- AJAX Script to Fetch Items Based on Category -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function fetchItems(categoryId, client) {
                  $('#loader').show();
            if (categoryId) {
                $.ajax({
                    url: '/' + client + '/get-items/' + categoryId,
                    type: 'GET',
                    success: function(data) {
                        // Clear the current items in the item select dropdown
                        $('#item_id').empty();

                        // Add a default option
                        $('#item_id').append('<option value="">Select Item</option>');

                        // Loop through the fetched items and add them to the dropdown
                        $.each(data, function(key, value) {
                            $('#item_id').append('<option value="' + value.slug + '">' + value
                                .item_name + (value.unit ? '(' + value.unit + ')' : '') +
                                '</option>');
                        });
                              $('#loader').hide();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching items:', error);
                              $('#loader').hide();
                    }
                });
            } else {
                // If no category is selected, reset the item dropdown
                $('#item_id').empty();
                $('#item_id').append('<option value="">Select Item</option>');
                      $('#loader').hide();
            }
        }
    </script>

    <script>
        $(document).ready(function() {

            // Function to toggle visibility based on item slug
            function toggleFields(itemSlug) {
                if (itemSlug === 'FUEL_SUPPLIES') {
                    $('#fuel_in_tank_row').show();
                    $('#current_meter_reading_row').show();
                } else {
                    $('#fuel_in_tank_row').hide();
                    $('#current_meter_reading_row').hide();

                }
            }

            // Function to toggle issue_to between text input and dropdown
            function toggleIssueToField(itemSlug) {
                if (itemSlug === 'TRANSPORTATION_AND_VEHICLES') {
                          $('#loader').show();
                    // Fetch vehicle options via AJAX (assuming you have an API route for this)
                    $.ajax({
                        url: '/{{ $client }}/get-vehicles', // Replace with your actual route to get vehicles
                        type: 'GET',
                        success: function(data) {
                            // Replace the text input with a dropdown for vehicles
                            var vehicleOptions =
                                '<select id="vehicle_number" name="vehicle_number" class="form-control">';
                            vehicleOptions += '<option value="">Select Vehicle</option>';
                            $.each(data, function(key, vehicle) {
                                vehicleOptions += '<option value="' + vehicle.vehicle_no +
                                    '">' +
                                    vehicle.vehicle_no + '</option>';
                            });
                            vehicleOptions += '</select>';

                            $('#issue_to_container').html(vehicleOptions);
                                  $('#loader').hide();
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching vehicles:', error);
                                  $('#loader').hide();
                        }
                    });
                } else {
                    // If not VEHICLE_DIESEL_FILLING, revert to a text input
                    $('#issue_to_container').html(
                        '<input id="vehicle_number" type="text" name="vehicle_number" readonly class="form-control">'
                    );
                          $('#loader').hide();
                }
            }

            // Trigger toggle on item change
            $('#item_id').change(function() {
                var selectedItemSlug = $(this).val(); // Get the selected item slug
                toggleFields(selectedItemSlug); // Call the function to toggle visibility
            });

            $('#category_slug').change(function() {
                var selectedItemSlug = $(this).val(); // Get the selected item slug
                toggleIssueToField(selectedItemSlug); // Call the function to toggle issue_to field
            });

            // $('#bill_paid_status').change(function() {
            //     var selectedItemSlug = $(this).val(); // Get the selected item slug
            //     if (selectedItemSlug === 'UNPAID') {
            //         $('#paid_amount_div').hide();
            //     } else {
            //         $('#paid_amount_div').show();
            //     }

            // });

        });
    </script>

    <!--------------------------------Export Inventory--------------------------------------------->
    <script>
        // On button click, trigger the CSV download
        document.getElementById('exportCSVButton').addEventListener('click', function() {

            var fromDate     = document.getElementById('fromDate').value;
            var toDate       = document.getElementById('toDate').value;
            var categorySlug = document.getElementById('search_category_slug').value;
            var itemId       = document.getElementById('search_item_id').value;
          //  alert(document.getElementById('search_category_slug').value);
            // Construct the URL with query parameters for filtering
            var exportUrl = '{{ route('inventory.export', $client) }}' +
                            '?fromDate=' + fromDate +
                            '&toDate=' + toDate +
                            '&category_slug=' + categorySlug +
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
