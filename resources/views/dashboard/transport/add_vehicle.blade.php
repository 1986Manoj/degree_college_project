<div class="row" style="padding: 10px;">

    <div class="col-md-12">


        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Add Vehicle</h4>
            </div>
        </div>
        <form method="POST" id="addVehicleForm" action="{{ url("{$client}/addVehicle") }}">
            @csrf

            <!----------------------School Info ------------------------------->
            <div class="clearfix">
                <div class="pull-left">
                    @if (request('msg') && $msg === 'ADD')
                        <h6 class="text-green h6">
                            {{ 'New Fees Setting saved successfully.' }}
                        </h6>
                    @endif
                    @if (request('msg') && $msg === 'FAIL')
                        <h6 class="h6" style="color: red;">
                            {{ 'Fees Setting for the specified session already exists. No new Fees Setting was saved.' }}
                        </h6>
                    @endif
                    @if (request('msg') && $msg === 'DELETE')
                        <h6 class="h6" style="color: red;">
                            {{ 'Fees Setting delete successfully.' }}
                        </h6>
                    @endif
                </div>
            </div>
            <div class="row">

                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Vehicle No</label>
                        <input type="text" name="vehicle_no" class="form-control">
                        @error('vehicle_no')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Vehicle Type</label>
                        <select name="vehicle_type" class="form-control">
                            @foreach (config('constants.VEHICLE_TYPE', []) as $item)
                                {{-- <option value='{{$item['value']}}' {{  $selectedvehicle  && $selectedvehicle->allow_discount == $item['value'] ? 'selected' : '' }}>{{$item['label']}}</option> --}}
                                <option value='{{ $item['value'] }}'>{{ $item['label'] }}</option>
                            @endforeach
                        </select>
                        @error('vehicle_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Seat Capacity</label>
                        <input type="number" name="seat_capacity" class="form-control">
                        @error('seat_capacity')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Driver</label>
                        <select name="driver" class="form-control">
                            @foreach ($drivers as $driver)
                                {{-- <option value='{{$item['value']}}' {{  $selectedvehicle  && $selectedvehicle->allow_discount == $item['value'] ? 'selected' : '' }}>{{$item['label']}}</option> --}}
                                <option value='{{ $driver->staff_id }}'>
                                    {{ getFullName($driver->first_name, $driver->middle_name, $driver->last_name) }}
                                </option>
                            @endforeach
                        </select>
                        @error('driver')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Route</label>
                        <select name="route[]" class="selectpicker form-control" data-size="5"
                            data-style="btn-outline-secondary" multiple data-actions-box="true" data-max-options="12">
                            @foreach ($routes as $route)
                                {{-- <option value='{{$item['value']}}' {{  $selectedvehicle  && $selectedvehicle->allow_discount == $item['value'] ? 'selected' : '' }}>{{$item['label']}}</option> --}}
                                <option value="{{ $route['route'] }}">{{ $route['route'] }}</option>
                            @endforeach
                        </select>
                        @error('route')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Vehicle Ownership Type</label>
                        <select name="vehicle_owner" class="form-control">
                            <option value="SELF">Self</option>
                            <option value="Rental">Rental</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group">
                        <label>Remark</label>
                        <input type="text" name="remark" class="form-control">
                        @error('remark')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>



            <div class="row">
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <button type="button" id="addVehicleButton" class="btn btn-primary">Add Vehicle</button>

                    </div>
                </div>
            </div>


        </form>
    </div>
</div>

<table id="vehiclesTable" class="table table-striped table-bordered" data-order='[[0, "desc"]]' data-page-length="10"
    data-info="true" data-paging="true">

    <thead>
        <tr>
            <th>Vehicle No</th>
            <th>Vehicle Type</th>
            <th>Ownership</th>
            <th>Seat Capacity</th>
            <th>Driver</th>
            <th>Route</th>
            <th>Remark</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>



<!-- Edit Vehicle Modal -->
<div class="modal fade" id="editVehicleModal" tabindex="-1" role="dialog" aria-labelledby="editVehicleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editVehicleModalLabel">Edit Vehicle</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Edit Vehicle Form -->
                <form id="editVehicleForm" action="{{ url("{$client}/updateVehicle") }}" method="POST">
                    @csrf
                    <!-- Vehicle ID Hidden Field -->
                    <input type="hidden" name="vehicle_id" id="editVehicleId">
                    <!-- Vehicle Details Fields -->
                    <div class="form-group">
                        <label for="editVehicleNo">Vehicle No</label>
                        <input type="text" class="form-control" id="editVehicleNo" name="vehicle_no" required>
                    </div>
                    <div class="form-group">
                        <label for="editVehicleType">Vehicle Type</label>
                        <select class="form-control" id="editVehicleType" name="vehicle_type" required>
                            @foreach (config('constants.VEHICLE_TYPE', []) as $item)
                                {{-- <option value='{{$item['value']}}' {{  $selectedvehicle  && $selectedvehicle->allow_discount == $item['value'] ? 'selected' : '' }}>{{$item['label']}}</option> --}}
                                <option value='{{ $item['value'] }}'>{{ $item['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Vehicle Ownership Type</label>
                        <select name="vehicle_owner" id="editVehicleOwner" class="form-control">
                            <option value="SELF">Self</option>
                            <option value="RENTAL">Rental</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editVehicleType">Seat Capacity</label>
                        <input type="text" class="form-control" id="editSeatCapacity" name="seat_capacity">
                    </div>
                    <div class="form-group">
                        <label for="editRoute">Route</label>
                        <select id="editRoute" name="route[]" class="selectpicker form-control" data-size="5"
                            data-style="btn-outline-secondary" multiple data-actions-box="true"
                            data-max-options="12">
                            @foreach ($routes as $route)
                                <option value="{{ $route['route'] }}" selected>{{ $route['route'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editVehicleType">Driver</label>
                        <select class="form-control" id="editDriver" name="driver">
                            @foreach ($drivers as $driver)
                                {{-- <option value='{{$item['value']}}' {{  $selectedvehicle  && $selectedvehicle->allow_discount == $item['value'] ? 'selected' : '' }}>{{$item['label']}}</option> --}}
                                <option value='{{ $driver->staff_id }}'>
                                    {{ getFullName($driver->first_name, $driver->middle_name, $driver->last_name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editVehicleType">Remark</label>
                        <input type="text" class="form-control" id="editRemark" name="remark">
                    </div>
                    <!-- Add other fields as needed -->
                    <!-- Submit Button -->
                    <button type="button" class="btn btn-primary" id="updateVehicleButton">Update Vehicle</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        var client = "{{ $client }}"; // Client from Blade template
        console.log("Client :", client);
        // Initialize DataTable
        var dataTable = $('#vehiclesTable').DataTable({
    searching: true, // Enable the search box
    paging: true, // Enable pagination
    info: false, // Hide the "Showing X to Y of Z entries"
    pageLength: 10, // Set the default number of rows
    order: [
        [0, 'desc']
    ], // Set default order on the "upload Date" column

    // Add export buttons
    dom: 'Bfrtip', // Add the buttons to the DataTable
    buttons: [
        {
            extend: 'csvHtml5',
            text: 'Export CSV',
            title: 'Vehicles Data', // You can customize the file name
            exportOptions: {
                columns: ':visible' // Export only visible columns
            }
        },
        {
            extend: 'excelHtml5',
            text: 'Export Excel',
            title: 'Vehicles Data'
        },
        {
            extend: 'pdfHtml5',
            text: 'Export PDF',
            title: 'Vehicles Data',
            orientation: 'landscape', // PDF layout orientation
            pageSize: 'A4', // PDF page size
        },
        {
            extend: 'print',
            text: 'Print',
            title: 'Vehicles Data'
        }
    ]
});


        let vehicleList = null;

        $('#addVehicleButton').on('click', function(e) {
            e.preventDefault();

            // Serialize form data
            var formData = $('#addVehicleForm').serialize();

            // Submit form via AJAX
            $.ajax({
                url: $('#addVehicleForm').attr('action'),
                type: 'POST',
                data: formData,
                success: function(response) {
                    fetchData();
                    // Show success message using Toastr
                    toastr.success(response?.message, 'Success');
                    $('#addVehicleForm')[0].reset();
                },
                error: function(xhr, status, error) {
                    // Show error message using Toastr
                    toastr.error(response?.errors, 'Error');
                }
            });
        });

        $('#updateVehicleButton').on('click', function(e) {
            e.preventDefault();

            // Serialize form data
            var formData = $('#editVehicleForm').serialize();

            // Submit form via AJAX
            $.ajax({
                url: $('#editVehicleForm').attr('action'),
                type: 'POST',
                data: formData,
                success: function(response) {
                    fetchData();
                    // Show success message using Toastr
                    response?.success ? toastr.success(response?.message, 'Success') :  toastr.error(response?.errors, 'Error');
                   // $('#editVehicleForm')[0].reset();
                },
                error: function(xhr, status, error) {
                    // Show error message using Toastr
                    console.log("HElllloooo",response);
                    toastr.error(response?.errors, 'Error');
                }
            });
        });

        fetchData();
        /*************************fetch vehicles*********************************/
        function fetchData() {
            $.ajax({
                url: "/" + client + "/showVehicles",
                type: "GET",
                data: {},
                success: function(response) {
                    // Clear existing data in DataTable
                    dataTable.clear();

                    // Check if response data is not empty
                    if (response.data.length > 0) {
                        // Populate DataTable with new data
                        vehicleList = response?.data;
                        $.each(response.data, function(index, vehicle) {
                            // Add each row to the DataTable
                            dataTable.row.add([
                                vehicle.vehicle_no,
                                vehicle.vehicle_type,
                                vehicle.vehicle_owner,
                                vehicle.seat_capacity,
                                vehicle.driver,
                                vehicle.route,
                                vehicle.remark,
                                '<div class="action-buttons">'+
                                '<button type="button" data-toggle="modal" data-target="#editVehicleModal" class="btn btn-primary editVehicle" data-id="' +
                                vehicle.id +
                                '" data-toggle="tooltip" title="Edit Vehicle">' +
                                '<i class="icon-copy fi-page-edit"></i>' +
                                '</button>'+
                                '</div>'
                            ]).draw(false); // Prevent full redraw
                        });



                    } else {
                        vehicleList = [];
                        dataTable.draw();
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText); // Log any errors
                }
            });
        }
        /************************************************************************/

            // Add click event listener for Edit icon
            $(document).on('click', '.editVehicle', function() {
                // Get the row ID from the clicked Edit icon
                var rowId = $(this).data('id');

                // Show the row ID in the console or use it for further actions
               // console.log('Row ID:', rowId);
                // Find the object with id 56
                var vehicle = vehicleList?.find(function(item) {
                    return item.id === rowId;
                });

                $('#editVehicleId').val(vehicle.id);
                $('#editVehicleNo').val(vehicle.vehicle_no);
                $('#editVehicleType').val(vehicle.vehicle_type);
                $('#editSeatCapacity').val(vehicle.seat_capacity);
                $('#editDriver').val(vehicle.driver);
                $('#editRemark').val(vehicle.remark);
                $('#editVehicleOwner').val(vehicle.vehicle_owner);
            });
    });
</script>
