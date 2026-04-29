@extends('layouts.dashboardapp')

@section('content')
<style>
    /* Card Styling */
    .card {
        border: 1px solid #ddd;
        margin-bottom: 1rem;
        padding: 1rem;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        background-color: #f8f9fa;
        padding: 0.5rem 1rem;
        border-bottom: 1px solid #ddd;
        font-weight: bold;
    }

    .card-body {
        padding: 1rem;
    }

    .student-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem;
        border-bottom: 1px solid #f1f1f1;
    }

    .student-info:last-child {
        border-bottom: none;
    }

    .defaulter {
        background-color: #f8d7da !important;
        color: #721c24 !important;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Sibling Report</h4>
            </div>
        </div>

        <div id="siblingCardsContainer"></div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var client = "{{ $client }}";

        // Function to fetch sibling groups and display them in card format
        function fetchSiblingGroups() {
            $.ajax({
                url: "/" + client + "/siblingStudents",
                type: "GET",
                data: { _token: "{{ csrf_token() }}", classSlug: 'ALL', section: 'ALL' },
                beforeSend: function() {
                    $("#loader").show(); // Show loader if necessary
                },
                success: function(response) {
                    var container = $('#siblingCardsContainer');
                    container.empty(); // Clear existing cards

                    $.each(response.siblingGroups, function(fatherAadharNo, siblings) {
                        // Create main card for each sibling group
                        var card = $('<div class="card"></div>');
                        var cardHeader = $(`
                            <div class="card-header">
                                <strong>Father's Aadhar No:</strong> ${fatherAadharNo} - ${siblings[0].father_name}
                            </div>
                        `);
                        var cardBody = $('<div class="card-body"></div>');

                        // Add each sibling's info with a dropdown for Sibling/Tuition Fees Free
                        $.each(siblings, function(index, student) {
                            var studentRow = $(`
                                <div class="student-info">
                                    <div><strong>${index + 1}. ${student.name}</strong> (${student.gender === 'M' ? 'Male' : 'Female'})</div>
                                    <div>Roll No: ${student.roll_no}</div>
                                    <div>Class: ${student.schollClass}</div>
                                    <div>Aadhar No: ${student.adhar_no ?? ''}</div>
                                    <div>Mother's Name: ${student.mother_name ?? ''}</div>
                                    <div>Mother's Aadhar No: ${student.mother_aadhar_no ?? ''}</div>
                                    <div>Group: ${student.group}</div>
                                    <select class="form-select sibling-dropdown form-control col-sm-2" data-student-id="${student.roll_no}">
                                        <option value="GENERAL">-Select-</option>
                                        <option value="GENERAL">GENERAL</option>
                                        <option value="SIBLING">Sibling</option>
                                        <option value="TUITION_FEES_FREE">Tuition Fees Free</option>
                                    </select>
                                </div>
                            `);

                            cardBody.append(studentRow); // Append each sibling row
                        });

                        card.append(cardHeader).append(cardBody); // Construct the full card
                        container.append(card); // Append card to the container
                    });

                    $("#loader").hide(); // Hide loader after data loads
                },
                error: function(xhr) {
                    toastr.error(xhr.responseText, 'Error');
                    $("#loader").hide();
                }
            });
        }

        // Function to change sibling group based on dropdown selection
        function changeSiblingGroup(rollNo, group) {
            $.ajax({
                url: "/" + client + "/changeSiblingGroup",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    roll_no: rollNo,
                    group: group
                },
                success: function(response) {
                    toastr.success("Group updated successfully!");
                    fetchSiblingGroups(); // Refresh the sibling groups
                },
                error: function(xhr) {
                    toastr.error("Failed to update group.");
                }
            });
        }

        // Fetch sibling groups on page load
        fetchSiblingGroups();

        // Event delegation to handle dropdown selection change
        $('#siblingCardsContainer').on('change', '.sibling-dropdown', function() {
            var rollNo = $(this).data('student-id');
            var group = $(this).val();
            changeSiblingGroup(rollNo, group);
        });
    });
</script>
@endsection
