@extends('layouts.dashboardapp')

@section('content')
    <div class="container">

        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Assign Class Teacher</h4>
            </div>
        </div>

        <form id="assignClassForm" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row" style="height:50px;">
                <!-- Teacher -->
                <div class="col-md-3 col-sm-12">
                    <div class="form-group row">
                        <label for="teacher_id" class="col-sm-4 col-form-label">Teacher</label>
                        <div class="col-sm-8">
                            <select name="staff_id" id="staff_id" class="form-control">
                                <option value="">-- Select --</option>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->staff_id }}">{{ $teacher->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Class -->
                <div class="col-md-3 col-sm-12">
                    <div class="form-group row">
                        <label for="class_name" class="col-sm-4 col-form-label">Class</label>
                        <div class="col-sm-8">
                            <select name="class_name" id="class_name" class="form-control">
                                @foreach ($classes as $class)
                                    <option value="{{ $class->class_slug }}">{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section -->
                <div class="col-md-2 col-sm-12">
                    <div class="form-group row">
                        <label for="section" class="col-sm-4 col-form-label">Section</label>
                        <div class="col-sm-8">
                            <select name="section" id="section" class="form-control">
                                @foreach ($sections as $section)
                                    <option value="{{ $section }}">{{ $section }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                  <!-- Medium -->
                <div class="col-md-2 col-sm-12">
                    <div class="form-group row">
                        <label for="medium" class="col-sm-4 col-form-label">Stream</label>
                        <div class="col-sm-8">
                            <select name="stream" id="stream" class="form-control">
                                @foreach ($streams as $stream)
                                    <option value="{{ $stream['value'] }}">{{ $stream['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Medium -->
                <div class="col-md-2 col-sm-12">
                    <div class="form-group row">
                        <label for="medium" class="col-sm-4 col-form-label">Medium</label>
                        <div class="col-sm-8">
                            <select name="medium" id="medium" class="form-control">
                                @foreach ($mediums as $medium)
                                    <option value="{{ $medium['value'] }}">{{ $medium['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>


            <div class="clearfix mt-3">
                <div class="pull-left">
                    <button type="submit" class="btn btn-primary">Assign</button>
                </div>
            </div>

        </form>

        <hr>
        <h5 class="mt-4">Assigned Class Teachers</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>Teacher Name</th>
                        <th>Class</th>
                        <th>Section</th>
                        <th>Stream</th>
                        <th>Medium</th>
                        <th>Delete</th>
                    </tr>
                </thead>


                <tbody id="classTeachersTableBody">
                    @forelse ($classTeachers as $assignment)
                        <tr id="assignmentRow{{ $assignment->id }}">
                            <td>{{ $assignment->teacher->full_name ?? 'N/A' }}</td>
                            <td>{{ $assignment->schoolClass->class_name }}</td>
                            <td>{{ $assignment->section }}</td>
                            <td>{{ $assignment->stream }}</td>
                            <td>{{ $assignment->medium }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger delete-assignment"
                                    data-id="{{ $assignment->id }}">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr id="noDataRow">
                            <td colspan="5" class="text-center">No class teacher assigned yet.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>



    <script>
        $(document).ready(function() {

            var client = "{{ $client }}";
            $('#assignClassForm').on('submit', function(e) {
                e.preventDefault();

                var formData = new FormData(this);

                $.ajax({
                    url: "{{ route('assignments.storeAssignClassTeacher', ['client' => $client]) }}", // Laravel route for storing
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        toastr.success(response?.message || 'Assigned successfully!',
                            'Success');
                        $('#assignClassForm')[0].reset();

                        // Remove "No data" row if present
                        $('#noDataRow').remove();

                        // Append new row to table
                        $('#classTeachersTableBody').append(`
                        <tr>
                            <td>${response.data.teacher_name}</td>
                            <td>${response.data.class_name}</td>
                            <td>${response.data.section}</td>
                            <td>${response.data.stream}</td>
                            <td>${response.data.medium}</td>
                        </tr>
                    `);
                    },
                    error: function(xhr) {
                        // If Laravel validation or duplicate check fails
                        if (xhr.status === 422) {
                            if (xhr.responseJSON?.message) {
                                // Duplicate message
                                toastr.error(xhr.responseJSON.message, 'Error');
                            } else if (xhr.responseJSON?.errors) {
                                // Laravel validation errors
                                $.each(xhr.responseJSON.errors, function(key, value) {
                                    toastr.error(value[0], 'Error');
                                });
                            }
                        } else {
                            toastr.error('Something went wrong, please try again.', 'Error');
                        }
                    }
                });
            });



            $(document).on('click', '.delete-assignment', function() {
                var assignmentId = $(this).data('id');
                var url = `/${client}/class-assignments/delete?id=${assignmentId}`;

                if (confirm('Are you sure you want to delete this assignment?')) {
                    $.get(url, function(response) {
                        if (response.status) {
                            toastr.success(response.message, 'Deleted');
                            $('#assignmentRow' + assignmentId).remove();

                            if ($('#classTeachersTableBody tr').length === 0) {
                                $('#classTeachersTableBody').append(`
                        <tr id="noDataRow">
                            <td colspan="5" class="text-center">No class teacher assigned yet.</td>
                        </tr>
                    `);
                            }
                        } else {
                            toastr.error('Failed to delete assignment.', 'Error');
                        }
                    }).fail(function() {
                        toastr.error('Error processing request.', 'Error');
                    });
                }
            });


        });
    </script>
@endsection
