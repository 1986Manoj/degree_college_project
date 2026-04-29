@extends('layouts.dashboardapp')

@section('content')
    <style>

    </style>


    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Inventory Transaction</h4>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">
                <!-- Form Section on the left (4 columns) -->
                <div class="col-md-4 col-sm-12">
                    <form id="inventoryForm" method="POST"
                        action="{{ route('inventory.addOrUpdate', ['client' => $client]) }}">
                        @csrf

                        <!-- Category Name Row -->
                        <div class="form-group row align-items-center">
                            <label for="category_slug" class="col-sm-3 col-form-label">Category Name</label>
                            <div class="col-sm-9">
                                <select id="category_slug" name="category_slug" class="form-control"
                                    onchange="fetchItems(this.value, '{{ $client }}')">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->slug }}">{{ $category->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Item Name Row -->
                        <div class="form-group row align-items-center">
                            <label for="item_id" class="col-sm-3 col-form-label">Item Name</label>
                            <div class="col-sm-9">
                                <select id="item_id" name="item_id" class="form-control">
                                    <option value="">Select Item</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->slug }}">
                                            {{ $item->item_name }}{{ $item->unit ? '(' . $item->unit . ')' : '' }}</option>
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
                            <label for="cost" class="col-sm-3 col-form-label">Quantity</label>
                            <div class="col-sm-9">
                                <input id="quantity" type="number" name="quantity" required class="form-control">
                            </div>
                        </div>

                        <!-- Fuel In Tank -->
                        <div class="form-group row align-items-center" id="fuel_in_tank_row" style="display: none;">
                            <label for="cost" class="col-sm-3 col-form-label">Fuel In Tank</label>
                            <div class="col-sm-9">
                                <input id="current_quantity" type="number" name="current_quantity" class="form-control">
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
                            <label for="cost" class="col-sm-3 col-form-label">Bill No</label>
                            <div class="col-sm-9">
                                <input id="bill_no" type="number" name="bill_no" required class="form-control">
                            </div>
                        </div>
                        <!-- Bill Row with Rupee Sign inside input -->
                        <div class="form-group row align-items-center">
                            <label for="cost" class="col-sm-3 col-form-label">Bill</label>
                            <div class="col-sm-9 rupee-input">
                                <input id="bill" type="number" name="bill" required class="form-control"
                                    placeholder="Enter cost">
                            </div>
                        </div>
                        <!-- Bill Paid Status -->
                        <div class="form-group row align-items-center">
                            <label for="cost" class="col-sm-3 col-form-label">Bill Paid Status</label>
                            <div class="col-sm-9">
                                <select id="bill_paid_status" name="bill_paid_status" class="form-control">
                                    <option value="PAID">Paid</option>
                                    <option value="UNPAID">Unpaid</option>
                                    <option value="PARTIALY">Partialy</option>
                                </select>
                            </div>
                        </div>
                        <!-- Bill Row with Rupee Sign inside input -->
                        <div class="form-group row align-items-center" id="paid_amount_div">
                            <label for="cost" class="col-sm-3 col-form-label">Paid Amount</label>
                            <div class="col-sm-9 rupee-input">
                                <input id="paid_amount" type="number" name="paid_amount" required class="form-control"
                                    placeholder="Enter cost">
                            </div>
                        </div>
                        <!-- Payment Mode with Rupee Sign inside input -->
                        <div class="form-group row align-items-center">
                            <label for="cost" class="col-sm-3 col-form-label">Payment Mode</label>
                            <div class="col-sm-9">
                                <select id="payment_mode" name="payment_mode" class="form-control">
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
                                <input id="payment_mode_id" type="text" name="payment_mode_id" required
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
                            <label for="cost" class="col-sm-3 col-form-label">Billing Date</label>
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
                            <div class="col-sm-9 offset-sm-3">
                                <button type="button" id="saveButton" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </form>


                </div>

                <!-- Table Section on the right (8 columns) -->
                <!-- Table Section on the right (8 columns) -->
                <div class="col-md-8 col-sm-12">


                    <!-- Table wrapper to be dynamically replaced -->
                    <div id="inventoryTableWrapper">
                        <table class="table hover data-table-export nowrap" data-order='[[4, "desc"]]'
                            data-page-length="10" data-info="true" data-paging="true">
                            <thead>
                                <tr>

                                    <th>Item Name</th>
                                    <th>Quantity</th>
                                    <th>Paid Amount(₹)/Amount(₹)</th>
                                    <th>Paid Status</th>
                                    <th>Upload Date</th>
                                    <th><i class="icon-copy fa fa-eye" aria-hidden="true"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inventoryTransactions as $transaction)
                                    <tr>
                                        @php
                                            $item = $transaction->itemBySlug();
                                        @endphp

                                        <td>{{ $item ? $item->item_name : '' }}<br>({{ $transaction->category->category_name }})
                                        </td>
                                        <td>{{ $item ? $transaction->quantity . $item->unit : '' }}</td>
                                        <td>₹ {{ $transaction->paid_amount }} / ₹ {{ $transaction->bill }} </td>
                                        <td>{{ $transaction->bill_paid_status }}</td>
                                        <td>{{ $transaction->created_at->setTimezone('Asia/Kolkata')->format('d-m-Y h:i A') }}
                                        </td>
                                        <td>
                                            <button class="btn btn-info btn-sm view-transaction-details"
                                                data-transaction-id="{{ $transaction->id }}" data-toggle="modal"
                                                data-target="#transactionDetailsModal"><i class="icon-copy fa fa-eye"
                                                    aria-hidden="true"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-------------------------Detial Modal----------------------------->

    <!-- Modal to show transaction details -->
    <div class="modal fade" id="transactionDetailsModal" tabindex="-1" role="dialog"
        aria-labelledby="transactionDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="transactionDetailsModalLabel">Transaction Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Transaction details will be loaded here -->
                    <div id="transaction-details-content">
                        Loading...
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!------------------------------------------------------------------>


    <!-- AJAX Script to Fetch Items Based on Category -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function fetchItems(categoryId, client) {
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
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching items:', error);
                    }
                });
            } else {
                // If no category is selected, reset the item dropdown
                $('#item_id').empty();
                $('#item_id').append('<option value="">Select Item</option>');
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
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching vehicles:', error);
                        }
                    });
                } else {
                    // If not VEHICLE_DIESEL_FILLING, revert to a text input
                    $('#issue_to_container').html(
                        '<input id="vehicle_number" type="text" name="vehicle_number" readonly class="form-control">'
                        );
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

            $('#bill_paid_status').change(function() {
                var selectedItemSlug = $(this).val(); // Get the selected item slug
                if (selectedItemSlug === 'UNPAID') {
                    $('#paid_amount_div').hide();
                } else {
                    $('#paid_amount_div').show();
                }

            });



        });
    </script>

    <!-- jQuery AJAX Script -->
    <script>
        $(document).ready(function() {
            // Save button click handler
            $('#saveButton').on('click', function(e) {
                e.preventDefault();

                // Serialize form data
                var formData = $('#inventoryForm').serialize();

                // Submit form via AJAX
                $.ajax({
                    url: $('#inventoryForm').attr('action'),
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        // Show success message using Toastr
                        toastr.success('Form saved successfully!', 'Success');

                        // Optionally, reset the form
                        $('#inventoryForm')[0].reset();
                        $('#issue_to_container').html(
                            '<input id="vehicle_number" type="text" name="vehicle_number" readonly class="form-control">'
                            );
                        reloadDataTable();
                    },
                    error: function(xhr, status, error) {
                        // Show error message using Toastr
                        toastr.error('An error occurred while saving the form.', 'Error');
                    }
                });
            });
        });

        function reloadDataTable() {
            $.ajax({
                url: '/{{ $client }}/inventory/transactions', // Your route to fetch the updated inventory transactions
                type: 'GET',
                success: function(data) {
                    // Replace the table content with the new data
                    $('#inventoryTableWrapper').html(data);
                },
                error: function(xhr, status, error) {
                    console.error('Error reloading table data:', error);
                }
            });
        }
    </script>

    <script>
        $(document).ready(function() {
            // Event listener for the view details button
            $('.view-transaction-details').on('click', function() {
                var transactionId = $(this).data('transaction-id'); // Get the transaction ID

                // AJAX request to fetch transaction details
                $.ajax({
                    url: '/{{ $client }}/inventory/transaction/' +
                    transactionId, // Your route to fetch transaction details
                    method: 'GET',
                    success: function(response) {
                        // Populate the modal with the transaction details
                        $('#transaction-details-content').html(
                        response); // Assuming response contains HTML
                    },
                    error: function(xhr) {
                        $('#transaction-details-content').html(
                            'Error fetching transaction details.');
                    }
                });
            });
        });
    </script>
@endsection
