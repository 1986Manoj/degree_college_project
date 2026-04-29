@extends('layouts.dashboardapp')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Send Staff Notification</h4>
            </div>
        </div>

        <div class="row">

            <div class="col-md-4 col-sm-12">
                <form id="inventoryForm" method="POST" enctype="multipart/form-data" action="{{ route('storeAndSendNotificationForStaff', ['client' => $client]) }}">
                    @csrf

                    <div class="form-group">
                        <label>Staff Name</label>
                        <select id="staff_id" name="staff_id" class="form-control">
                            <option value="ALL">All </option>
                            @foreach($staffs as $staff)
                            <option value="{{ $staff->id }}"> {{ getFullName($staff->first_name,$staff->middle_name,$staff->last_name) }} </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Title</label>
                        <input id="title" type="text" name="title" required class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Message</label>
                        <input id="message" type="text" name="message" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Image</label>
                        <input id="image" type="file" name="image" class="form-control">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary mt-2" id="submitButton">Send</button>
                    </div>
                </form>
            </div>
            <!-- Table Section on the right (8 columns) -->
            <div class="col-md-8 col-sm-12">
                <!-- Table wrapper to be dynamically replaced -->
                <div id="inventoryTableWrapper">

                </div>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function () {
        // Attach the submit event to the form
        $('#inventoryForm').on('submit', function (e) {
            e.preventDefault(); // Prevent the default form submission

            // Create a FormData object to include file uploads
            let formData = new FormData(this);

            // Disable the submit button to prevent duplicate submissions
            $('#submitButton').attr('disabled', true).text('Sending...');

            // AJAX request
            $.ajax({
                url: $(this).attr('action'), // URL defined in the action attribute
                type: $(this).attr('method'), // POST
                data: formData,
                contentType: false, // Prevent jQuery from automatically processing the data
                processData: false, // Prevent jQuery from automatically transforming the data
                success: function (response) {
                    // Handle success
                    alert('Notification sent successfully!');
                    console.log(response);

                    // Optionally update the inventory table dynamically
                    $('#inventoryTableWrapper').html(response.tableHtml);

                    // Reset the form
                    $('#inventoryForm')[0].reset();
                },
                error: function (xhr, status, error) {
                    // Handle error
                    console.error(xhr.responseText);
                    alert('An error occurred: ' + xhr.responseText);
                },
                complete: function () {
                    // Re-enable the submit button
                    $('#submitButton').attr('disabled', false).text('Send');
                }
            });
        });
    });
</script>

@endsection
