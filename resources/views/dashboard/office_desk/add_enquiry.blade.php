@extends('layouts.dashboardapp')

@section('content')
    @php
        $selectedItem = session('selectedItem') ?? null;
    @endphp

    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Add Enquiry</h4>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <form id="admissionEnquiryForm" method="POST">
                        @csrf

                        <!-- Parent Information -->
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="father_name">Father's Name</label>
                                <input id="father_name" type="text" name="father_name" class="form-control" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="mother_name">Mother's Name</label>
                                <input id="mother_name" type="text" name="mother_name" class="form-control" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="contact_no">Contact Number</label>
                                <input id="contact_no" type="text" name="contact_no" class="form-control" required
                                    pattern="^[789]\d{9}$"
                                    title="Enter a valid Indian mobile number (10 digits, starting with 7, 8, or 9)">
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="email">Email</label>
                                <input id="email" type="email" name="email" class="form-control" required
                                    pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Enter a valid email address">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="relationship_with_student">Relationship with Student</label>
                                <input id="relationship_with_student" type="text" name="relationship_with_student"
                                    class="form-control" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label for="how_to_know_about_us">Where did you hear about us?</label>
                                <select id="how_to_know_about_us" name="how_to_know_about_us" class="form-control">
                                    <option value="">-Select-</option>
                                    <option value="Website">Website</option>
                                    <option value="Internet Search">Internet Search</option>
                                    <option value="Word Of Mouth">Word Of Mouth</option>
                                    <option value="Hording">Hording</option>
                                    <option value="Pamphlet">Pamphlet</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="address">Address</label>
                                <input id="address" type="text" name="address" class="form-control">
                            </div>
                        </div>

                        <h4>Child Information</h4>
                        <div id="children-container">
                            <div class="child-entry row mb-3">
                                <div class="form-group col-md-2">
                                    <label for="student_name[]">Student's Name</label>
                                    <input id="student_name[]" type="text" name="student_name[]" class="form-control"
                                        required>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="current_class[]">Current Class</label>
                                    <select id="current_class[]" name="current_class[]" class="form-control class-dropdown"
                                        required>
                                        <option value="">-Select-</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="enquiry_for_class[]">Enquiry for Class</label>
                                    <select id="enquiry_for_class[]" name="enquiry_for_class[]"
                                        class="form-control class-dropdown">
                                        <option value="">-Select-</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="current_school[]">Current School</label>
                                    <input id="current_school[]" type="text" name="current_school[]" class="form-control"
                                        required>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="enquiry_status[]">Enquiry Status</label>
                                    <select id="enquiry_status[]" name="enquiry_status[]" class="form-control">
                                        <option value="">-Select-</option>
                                        <option value="PENDING">Pending</option>
                                        <option value="TAKE_REG_FORM">Take Registration Form</option>
                                        <option value="COMPLETED">Completed</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-1 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger remove-child-btn">
                                        <i class="icon-copy fa fa-remove" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="button" id="add-child-btn" class="btn btn-success">Add Another Child</button>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary mt-2" id="submitButton">Submit</button>
                            <button type="button" class="btn btn-secondary mt-2" id="cancelButton">Cancel</button>
                        </div>
                    </form>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="table-responsive">
                        <table id="EnquiryTable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student Name</th>
                                    <th>Father Name</th>
                                    <th>Contact</th>
                                    <th>Address</th>
                                    <th>For Class</th>
                                    <th>Status</th>
                                    <th>Staus Calling Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div> <!-- End of scrollable container -->

                </div>
            </div>
        </div>
    </div>


    <!-- Edit Enquiry Modal -->
    <div class="modal fade" id="editEnquiryModal" tabindex="-1" aria-labelledby="editEnquiryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editEnquiryModalLabel">Edit Enquiry</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editEnquiryForm">
                        @csrf
                        <input type="hidden" id="editEnquiryId" name="id">

                        <!-- Enquiry Status -->
                        <div class="mb-3">
                            <label for="enquiry_status" class="form-label">Enquiry Status</label>
                            <select id="editEnquiryStatus" name="enquiry_status" class="form-control" required>
                                <option value="PENDING">Pending</option>
                                <option value="TAKE_REG_FORM">Take Registration Form</option>
                                <option value="COMPLETED">Completed</option>
                            </select>
                        </div>

                        <!-- Status Calling Date -->
                        <div class="mb-3">
                            <label for="status_calling_date" class="form-label">Status Calling Date</label>
                            <input type="date" id="editStatusCallingDate" name="status_calling_date"
                                class="form-control" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="saveEnquiryChanges">Save changes</button>
                </div>
            </div>
        </div>
    </div>



    <script>
        $(document).ready(function() {
            var client = "{{ $client }}"; // Client from Blade template
            var classList = null; // Store class list globally

            // Add child entry
            $('#add-child-btn').on('click', function() {
                let newChildEntry = $('.child-entry:first').clone(); // Clone the first child-entry
                newChildEntry.find('input').val(''); // Clear the inputs
                newChildEntry.find('select').val(''); // Clear select options
                newChildEntry.find('label').hide(); // Hide labels for new entries

                // Dynamically populate class dropdown
                populateClassDropdown(newChildEntry.find('.class-dropdown'));

                // Append the new child entry to the container
                $('#children-container').append(newChildEntry);
            });

            // Remove child entry
            $('#children-container').on('click', '.remove-child-btn', function() {
                if ($('.child-entry').length > 1) {
                    $(this).closest('.child-entry').remove(); // Remove the closest child-entry
                } else {
                    alert('At least one child entry is required.');
                }
            });

            // Load Class List via AJAX
            fetchClassList();

            function fetchClassList() {
                $('#loader').show();
                $.ajax({
                    url: "/" + client + "/class_subject_staff_list",
                    type: 'GET',
                    success: function(response) {
                        classList = response?.classes || []; // Store the class list
                        populateClassDropdown($(
                            '.class-dropdown')); // Populate the class dropdown for the first entry
                        $('#loader').hide();
                    },
                    error: function(xhr) {
                        console.error('Error fetching class list', xhr);
                        $('#loader').hide();
                    }
                });
            }

            // Function to populate the class dropdown
            function populateClassDropdown(dropdown) {
                dropdown.empty(); // Clear existing options
                dropdown.append('<option value="">-Select-</option>'); // Add default option
                if (classList) {
                    $.each(classList, function(index, classItem) {
                        dropdown.append('<option value="' + classItem.class_slug + '">' + classItem
                            .class_name + '</option>');
                    });
                }
            }

            // Form submission handler
            // Form submission handler
            $('#admissionEnquiryForm').on('submit', function(e) {
                $("#loader").show();
                e.preventDefault(); // Prevent the default form submission

                // Serialize form data
                var formData = $(this).serialize();

                // Send AJAX request
                $.ajax({
                    url: "/" + client + '/storeEnquiryForm', // Specify the URL directly here
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        // Reset the parent fields
                        $('#admissionEnquiryForm')[0].reset();

                        // Clear child entry fields while keeping the first entry
                        $('#children-container .child-entry').each(function(index) {
                            if (index !== 0) {
                                $(this)
                                    .remove(); // Remove all but the first child entry
                            } else {
                                // Reset the first child's inputs and selects
                                $(this).find('input, select').val('');
                            }
                        });

                        toastr.success(response?.message, 'Success');
                        $("#loader").hide();
                        fetchEnquiryData();
                    },
                    error: function(xhr) {
                        var errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function(key, value) {
                                alert(value[0]); // Show the first error message
                            });
                        } else {
                            toastr.error(xhr.responseText, 'Error');
                            $("#loader").hide();
                        }
                    }
                });
            });

            // Initialize the DataTable
            var dataTable = $('#EnquiryTable').DataTable({
                searching: true,
                paging: true,
                info: false,
                pageLength: 10,
                order: [
                    [0, 'asc']
                ], // Order by the first column (index 0) by default
            });

            // Fetch enquiry data when the page loads
            fetchEnquiryData();

            function fetchEnquiryData() {
                $("#loader").show(); // Show loader while fetching data

                $.ajax({
                    url: "/" + client + "/showEnquiry", // API endpoint for fetching enquiry data
                    type: 'GET',
                    success: function(response) {
                        // Clear the existing table data
                        dataTable.clear();

                        // Check if there is data in the response
                        if (response && response.enquires.length > 0) {
                            // Loop through each enquiry in the response data
                            $.each(response.enquires, function(index, enquiry) {
                                // Add each enquiry row to the DataTable
                                dataTable.row.add([
                                    index + 1, // Serial number
                                    enquiry.student_name,
                                    enquiry.father_name,
                                    enquiry.contact_no,
                                    enquiry.address,
                                    enquiry.enquiry_for_class,
                                    enquiry.enquiry_status,
                                    enquiry.enquiry_status_date,
                                    '<button class="btn btn-primary btn-sm edit-btn" data-id="' +
                                    enquiry.id +
                                    '"><i class="icon-copy fa fa-edit" aria-hidden="true"></i></button> '
                                ]).draw(false); // Prevent full redraw for better performance
                            });
                        }
                        $("#loader").hide(); // Hide the loader once data is loaded
                    },
                    error: function(xhr) {
                        console.error('Error fetching enquiry data', xhr);
                        $("#loader").hide();
                    }
                });
            }

            // Example of handling an Edit or Delete button click
            $('#EnquiryTable').on('click', '.edit-btn', function() {
                var enquiryId = $(this).data('id');
                // Handle the edit functionality here (e.g., open a modal with the enquiry details)
                console.log('Edit enquiry ID:', enquiryId);
            });

            $('#EnquiryTable').on('click', '.delete-btn', function() {
                var enquiryId = $(this).data('id');
                // Handle the delete functionality here (e.g., confirm and send delete request)
                console.log('Delete enquiry ID:', enquiryId);
            });

            // Trigger when "Edit" button is clicked
            $('#EnquiryTable').on('click', '.edit-btn', function() {
                var enquiryId = $(this).data('id');
                // Show the modal
                $('#editEnquiryModal').modal(
                    'show'); // Open the modal using Bootstrap's modal method
                // Fetch enquiry details using AJAX to populate the modal
                // $.ajax({
                //     url: "/" + client + "/getEnquiry/" +
                //     enquiryId, // API to get specific enquiry details
                //     type: 'GET',
                //     success: function(response) {
                //         // Populate the modal with the current enquiry details
                //         $('#editEnquiryId').val(response.id); // Fill hidden enquiry ID
                //         $('#editEnquiryStatus').val(response.enquiry_status); // Fill status
                //         $('#editStatusCallingDate').val(response
                //         .enquiry_status_date); // Fill status calling date


                //     },
                //     error: function(xhr) {
                //         console.error('Error fetching enquiry details', xhr);
                //     }
                // });
            });

        });
    </script>
@endsection
