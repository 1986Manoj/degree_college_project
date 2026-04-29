@extends('layouts.dashboardapp')

@section('content')
    @php
        $fromDate = session('fromDate') ?? null;
        $toDate = session('toDate') ?? null;
    @endphp

    <style>
        .red-bold {
            color: red;
            font-weight: bold;
            font-size: 15px;
        }

        .green-bold {
            color: green;
            font-weight: bold;
            font-size: 15px;
        }
    </style>

    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Fees Reports</h4>
                </div>
            </div>

            <div id="alert-container"></div> <!-- Alerts will appear here -->

            <form id="feesForm">
                @csrf
                <div class="row">
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group">
                            <label>From Date*</label>
                            <input type="date" id="fromDate" name="fromDate" value="{{ $fromDate ?? '' }}"
                                class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group">
                            <label>To Date*</label>
                            <input type="date" id="toDate" name="toDate" value="{{ $toDate ?? '' }}"
                                class="form-control">
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group">
                            <br>
                            <button type="button" id="fetchReport" class="btn btn-primary">Show Fees Report</button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Table for Fees Records -->
            <table id="feesTable" class="table table-striped table-bordered" style="display:none;">
                <thead>
                    <tr>
                        <th>Recp. No</th>
                        <th>Submit Date</th>
                        <th>Roll No</th>
                        <th>For Month</th>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Tuition Fees(₹)</th>
                        <th>Other Fees(₹)</th>
                        <th>Due Fees(₹)</th>
                        <th>Discount(₹)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="feesTableBody">
                    <!-- Data will be inserted here by jQuery -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Custom Confirmation Modal -->
    <div class="modal fade" id="confirmation-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body text-center font-18">
                    <h4 class="padding-top-30 mb-30 weight-500">Are you sure you want to continue?</h4>
                    <div class="padding-bottom-30 row" style="max-width: 170px; margin: 0 auto;">
                        <div class="col-6">
                            <button type="button" class="btn btn-secondary border-radius-100 btn-block confirmation-btn"
                                id="closeModalButton" data-bs-dismiss="modal"><i class="fa fa-times"></i></button>
                            NO
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-primary border-radius-100 btn-block confirmation-btn"
                                id="confirmReverse"><i class="fa fa-check"></i></button>
                            YES
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Edit Submit Date Modal -->
    <div class="modal fade" id="editSubmitDateModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Submit Date</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editSubmitDateForm">
                        @csrf
                        <div class="form-group">
                            <label for="newSubmitDate">New Submit Date</label>
                            <input type="date" id="newSubmitDate" name="newSubmitDate" class="form-control" required>
                        </div>
                        <button type="button" id="saveSubmitDate" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function() {
            // Set default values for the date inputs
            let today = new Date();
            let firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            $('#fromDate').val($('#fromDate').val() || firstDayOfMonth.toISOString().split('T')[0]);
            $('#toDate').val($('#toDate').val() || today.toISOString().split('T')[0]);

            let client = "{{ $client }}"; // Access the client variable from PHP
            let reverseUrl = ""; // To store the URL for reversal action
            let editUrl = ""; // Store the URL for editing submit date
            // Initialize DataTable
            var dataTable = $('#feesTable').DataTable({
                searching: false,
                paging: true,
                info: false,
                pageLength: 100,
                order: [
                    [1, 'desc']
                ], // Order by Recp. No by default
            });

            fetchData();

            function fetchData() {
                $("#loader").show();
                let fromDate = $('#fromDate').val();
                let toDate = $('#toDate').val();

                $.ajax({
                    url: `/${client}/submittedFeesRecp`, // Dynamic URL for client
                    method: 'GET',
                    data: {
                        fromDate: fromDate,
                        toDate: toDate
                    },
                    success: function(response) {
                        $('#feesTableBody').empty();

                        if (response.fees && response.fees.length > 0) {
                            $('#feesTable').show();
                            response.fees.forEach(record => {
                                $('#feesTableBody').append(`
                                <tr>
                                    <td><a href="/${client}/printReceipt/${record.receipt_no}/${record.student.roll_no}" style="color:blue;"><i class="icon-copy fa fa-print" aria-hidden="true"></i></a> ${record.receipt_no}</td>
                                    <td>${formatDateToDDMMYYYY(record.SubmitDate)}</td>
                                    <td>${record.student.roll_no}</td>
                                    <td>${record.forMonth}</td>
                                    <td>${record.student.first_name} ${record.student.middle_name || ''} ${record.student.last_name}<br>(${record.student.father_name})</td>
                                    <td>${record.class}</td>
                                    <td>${record.tutionFees}</td>
                                    <td>${record.otherFees}</td>
                                    <td>${record.dueAmount}</td>
                                    <td>${record.discount}</td>
                                    
                                    <td>
                                        ${client != 'cambridge_international_english_school' ? `
                                            <a href="javascript:void(0);" 
                                               data-url="/${client}/reverseFees/${record.receipt_no}" 
                                               title="Delete Recp." 
                                               class="btn btn-danger btn-sm reverse-btn">
                                               <i class="icon-copy fa fa-remove" aria-hidden="true"></i>
                                            </a>
                                    
                                            <a href="javascript:void(0);" 
                                               data-editurl="/${client}/editRecp/${record.receipt_no}" 
                                               data-submitdate="${record.SubmitDate}" 
                                               title="Change Submit Date" 
                                               class="btn btn-primary btn-sm edit-btn">
                                               <i class="icon-copy fa fa-edit"></i>
                                            </a>
                                        ` : ''}
                                    </td>
                                    
                                </tr>
                            `);
                            });

                            // Attach click event to the "Reverse Fees" buttons
                            $('.reverse-btn').on('click', function(e) {
                                e.preventDefault();
                                reverseUrl = $(this).data('url'); // Store URL for reversal
                                $('#confirmation-modal').modal(
                                    'show'); // Show confirmation modal
                            });
                        } else {
                            $('#feesTable').hide();
                            $('#alert-container').html(
                                '<div class="alert alert-info">No Fees records found for the selected criteria.</div>'
                            );
                        }
                        $("#loader").hide();
                    },
                    error: function(xhr) {
                        $('#alert-container').html(
                            `<div class="alert alert-danger">Error fetching data: ${xhr.responseText}</div>`
                        );
                        $("#loader").hide();
                    }
                });
            }

            // Fetch report when button is clicked
            $('#fetchReport').on('click', function() {
                fetchData();
            });

            // Attach click event to close the modal when "NO" is clicked
            $('#closeModalButton').on('click', function() {
                $('#confirmation-modal').modal('hide'); // Hide the modal
            });

            // Handle confirmation on modal
            $('#confirmReverse').on('click', function() {
                $("#loader").show();
                $.ajax({
                    url: reverseUrl,
                    method: 'GET', // Using POST for reversal
                    data: {
                        _token: '{{ csrf_token() }}' // CSRF token for security
                    },
                    success: function(response) {
                        $('#confirmation-modal').modal('hide'); // Hide the modal
                        fetchData(); // Refresh the data after reversal
                        // $('#alert-container').html('<div class="alert alert-success">Fees reversed successfully.</div>');
                        toastr.success(response?.message, 'Success');
                        $("#loader").hide();
                    },
                    error: function(xhr) {
                        $('#alert-container').html(
                            `<div class="alert alert-danger">Error reversing fees: ${xhr.responseText}</div>`
                        );
                        toastr.error(response?.message, 'Error');
                        $("#loader").hide();
                    }
                });
            });

            function formatDateToDDMMYYYY(dateString) {
                if (!dateString) return '';
                var parts = dateString.split('-');
                if (parts.length !== 3) return dateString;
                return parts[2] + '/' + parts[1] + '/' + parts[0]; // Format to DD/MM/YYYY
            }

            // Attach click event to the "Edit" buttons
            $(document).on('click', '.edit-btn', function(e) {
                e.preventDefault();
                editUrl = $(this).data('editurl'); // Get the edit URL from the data attribute
                const currentDate = $(this).data('submitdate'); // Current submit date of the record
                $('#newSubmitDate').val(currentDate); // Set the current date in the modal date input
                $('#editSubmitDateModal').modal('show'); // Show the modal
            });


            // Handle "Save" button click in the Edit Submit Date modal
            $('#saveSubmitDate').on('click', function() {
                $("#loader").show();
                let newSubmitDate = $('#newSubmitDate').val();

                $.ajax({
                    url: editUrl,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}', // CSRF token for security
                        submit_date: newSubmitDate
                    },
                    success: function(response) {
                        $('#editSubmitDateModal').modal('hide'); // Hide the modal
                        fetchData(); // Refresh data after successful update
                        toastr.success(response.message, 'Success'); // Show success message
                        $("#loader").hide();
                    },
                    error: function(xhr) {
                        toastr.error('Error updating submit date.',
                        'Error'); // Show error message
                        $("#loader").hide();
                    }
                });
            });


        });
    </script>
@endsection
