@extends('layouts.dashboardapp')

@section('content')
@php
  $selectedItem = session('selectedItem') ?? null;
@endphp

<div class="row">
    <div class="col-md-12">
        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Add Inventory Item</h4>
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
                <form id="inventoryForm" method="POST" action="{{ route('inventory.addOrUpdateInventoryItem', ['client' => $client]) }}">
                    @csrf

                    <div class="form-group">
                        <label>Category Name</label>
                        <select id="category_id" name="category_id" class="form-control">
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="hidden" id="item_id" name="item_id" value="">
                        <input id="item_name" type="text" name="item_name" required class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Min Stock</label>
                        <input id="min_stock" type="number" name="min_stock" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Unit</label>
                        <select id="unit" name="unit" class="form-control">
                            <option value="">N/A</option>
                            @foreach(config('constants.UNITS') as $unit)
                            <option value="{{ $unit['value'] }}">{{ $unit['label'] }} ({{ $unit['value'] }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary mt-2" id="submitButton">Add Item</button>
                        <button type="button" class="btn btn-secondary mt-2" id="cancelButton">Cancel</button>
                    </div>
                </form>
            </div>

            <!-- Table Section on the right (8 columns) -->
            <div class="col-md-8 col-sm-12">


                <!-- Table wrapper to be dynamically replaced -->
                <div id="inventoryTableWrapper">
                    <table class="table hover data-table-export nowrap"
                        data-order='[[0, "desc"]]'
                        data-page-length="10"
                        data-info="true"
                        data-paging="true">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Item Name</th>
                                <th>Category Name</th>
                                <th>Min Stock</th>
                                <th>Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>{{ $item->id}}</td>
                                <td>{{ $item->item_name }}</td>
                                <td>{{ $item->category->category_name }}</td>
                                <td>{{ $item->min_stock }} {{ $item->unit }}</td>
                                <td>
                                    <a href="javascript:void(0);" onclick="editItem({{ $item->id }})">
                                        <i class="icon-copy fa fa-edit" aria-hidden="true"></i> Edit
                                    </a>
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


<script>
    $(document).ready(function() {

        // Initialize the DataTable only if it hasn't been initialized already
        function initializeDataTable() {
            var tableElement = $('.data-table-export');

            // Check if DataTable is already initialized
            if ($.fn.DataTable.isDataTable(tableElement)) {
                // Destroy the existing instance
                tableElement.DataTable().destroy();
            }

            // Reinitialize DataTable with desired options
            tableElement.DataTable({
                paging: true,
                searching: true,
                ordering: true,
                order: [[0, 'desc']],
                pageLength: 10,
                lengthChange: false,
                info: true,
                language: {
                    searchPlaceholder: "Search items",
                    paginate: {
                        next: 'Next',
                        previous: 'Previous'
                    },
                    emptyTable: "No items available",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                },
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            });
        }

        // Call this function after loading or replacing table content
        function reloadTable() {
            $.ajax({
                url: '{{ route('inventory.list', ['client' => $client]) }}',
                method: 'GET',
                success: function(response) {
                    // Replace the table content
                    $('#inventoryTableWrapper').html(response);

                    // Initialize DataTable
                    initializeDataTable();
                },
                error: function(xhr) {
                    toastr.error('Error reloading table.');
                    console.log(xhr.responseText);  // Log error details
                }
            });
        }

        // Call this function on page load or any action where you need to reload the table
        reloadTable();

        // Handle form submission
        $('#inventoryForm').submit(function(e) {
            e.preventDefault();  // Prevent the form from submitting normally

            var formData = $(this).serialize();  // Serialize form data
            var url = $(this).attr('action');  // Get the form action URL

            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                success: function(response) {
                if (response.success) {
                    toastr.success(response.message);  // Display success message
                } else {
                    toastr.error(response.message);  // Display error message
                }
                    reloadTable();  // Reload the table
                    resetForm();    // Reset the form for new entries
                },
                error: function(xhr) {
                    toastr.error('Error saving item.');
                    console.log(xhr.responseText);  // Log error details
                }
            });
        });

        // Function to reset the form
        function resetForm() {
            $('#inventoryForm')[0].reset();  // Reset the form fields
            $('#submitButton').text('Add Item');  // Reset button text
            $('#item_id').val('');
        }

        // Populate the form when editing an item
        window.editItem = function(itemId) {
            var client = '{{ $client }}';  // Ensure $client is available
            var url = '{{ route('inventory.item', ['client' => ':client', 'item' => ':item']) }}'
                        .replace(':client', client)
                        .replace(':item', itemId);

            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    $('#item_id').val(response.id);  // Set the item_id for editing
                    $('#category_id').val(response.category_id);
                    $('#item_name').val(response.item_name);
                    $('#min_stock').val(response.min_stock);
                    $('#unit').val(response.unit);
                    $('#submitButton').text('Update Item');  // Change button text to "Update Item"
                },
                error: function(xhr) {
                    toastr.error('Error loading item details.');
                    console.log(xhr.responseText);  // Log error details
                }
            });
        }


    // Handle cancel button click
    $('#cancelButton').click(function() {
        resetForm();  // Reset the form when Cancel is clicked
    });


    });
    </script>

@endsection
