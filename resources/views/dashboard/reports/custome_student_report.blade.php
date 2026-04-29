@extends('layouts.dashboardapp')

@section('content')
    <style>
        .table-responsive {
            overflow-x: auto;
            width: 100%;
            margin-bottom: 1rem;
        }

        .defaulter {
            background-color: #f8d7da !important;
            /* Light red background for defaulter */
            color: #721c24 !important;
            /* Dark red text */
        }

        .details-control {
            cursor: pointer;
        }
    </style>
    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Custome Student Report</h4>
                </div>
            </div>

            <div class="row">
                <div class="col-md-1 col-sm-12">
                    <div class="form-group">
                        <label>Class</label>
                        <select name="class" id="class" class="form-control">
                            <option value="ALL">All</option>
                            @foreach ($schoolclasses as $class)
                                <option value="{{ $class->class_slug }}">{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-1 col-sm-12">
                    <div class="form-group">
                        <label>Section</label>
                        <select name="section" id="section" class="form-control">
                            <option value="ALL">All</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                        </select>
                    </div>
                </div>


                <div class="col-md-1 col-sm-12">
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" id="gender" class="form-control">
                            <option value="ALL">All</option>
                            <option value="M">Male</option>
                            <option value="F">Female</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-1 col-sm-12">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" id="category" class="form-control">
                            <option value="ALL">All</option>
                            @foreach ($categories as $Category)
                                <option value="{{ $Category['value'] }}">{{ $Category['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-1 col-sm-12">
                    <div class="form-group">
                        <label>Side</label>
                        <select name="side" id="side" class="form-control">
                            <option value="ALL">All</option>
                            @foreach ($sides as $side)
                                <option value="{{ $side['value'] }}">{{ $side['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-1 col-sm-12">
                    <div class="form-group">
                        <label>Medium</label>
                        <select name="medium" id="medium" class="form-control">
                            <option value="ALL">All</option>
                            @foreach ($mediums as $medium)
                                <option value="{{ $medium['value'] }}">{{ $medium['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Column's In Report</label>
                        <select name="columns[]" class="selectpicker form-control" data-size="5"
                            data-style="btn-outline-secondary" multiple data-actions-box="true" data-max-options="12">
                            @foreach ($studentColumns as $column)
                                <option value="{{ $column['value'] }}" selected>{{ $column['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Search Button -->
                <div class="col-md-2">
                    <div class="form-group" style="margin-top: 30px;">
                        <button type="button" id="searchButton" class="btn btn-primary">
                            <i class="icon-copy fa fa-search" aria-hidden="true"></i> Search
                        </button>
                        <button id="exportCSVButton" type="button" class="btn btn-primary">
                            <i class="icon-copy fi-page-export-csv"></i>Export
                        </button>
                    </div>
                </div>

                <!-- Total Students Message -->
                <div class="col-md-2 text-right">
                    <h5 id="totalStudents" style="margin-top: 30px;"></h5>
                </div>
            </div>

            <div class="table-responsive">
                <div id="recordCount" class="mb-2 font-weight-bold"></div>
                <table id="studentTable" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            @foreach ($studentColumns as $column)
                                <th>{{ $column['label'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <script>
        // On button click, trigger the CSV download
        document.getElementById('exportCSVButton').addEventListener('click', function() {

            var classSlug = document.getElementById('class').value;
            var section = document.getElementById('section').value;
            // var group = document.getElementById('group').value;
            var gender = document.getElementById('gender').value;
            var category = document.getElementById('category').value;
            var side = document.getElementById('side').value;
            var medium = document.getElementById('medium').value;

            // Get selected columns
            var selectedColumns = [];
            document.querySelectorAll("select[name='columns[]'] option:checked").forEach(option => {
                selectedColumns.push(option.value);
            });

            var exportUrl = '{{ route('student.exportCustomeStudents', $client) }}' +
                '?classSlug=' + classSlug +
                '&section=' + section +
                '&gender=' + gender +
                '&category=' + category +
                '&side=' + side +
                '&medium=' + medium +
                '&columns=' + selectedColumns;

            // Redirect to the URL, triggering the CSV download
            window.location.href = exportUrl;
        });
    </script>

    <script>
        $(document).ready(function() {
            var client = "{{ $client }}"; // Client from Blade template

            // Initialize DataTable with "destroy" option
            var dataTable = $('#studentTable').DataTable({
                destroy: true,
                searching: true,
                paging: true,
                info: true,
                pageLength: 100,
                ordering: false
            });

            // Function to fetch and display student data
            function fetchStudentData() {
                var classSlug = $('#class').val();
                var section = $('#section').val();
                var group = $('#group').val();
                var gender = $('#gender').val();
                var category = $('#category').val();
                var side = $('#side').val();
                var medium = $('#medium').val();

                var selectedColumns = [];
                $('select[name="columns[]"] option:selected').each(function() {
                    selectedColumns.push($(this).val());
                });

                $.ajax({
                    url: "/" + client + "/studentCustomeList",
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}",
                        classSlug: classSlug,
                        section: section,
                        group: group,
                        gender: gender,
                        category: category,
                        side: side,
                        medium: medium,
                        columns: selectedColumns
                    },
                    beforeSend: function() {
                        $("#loader").show();
                    },
                    success: function(response) {
                        dataTable.clear();
                        $("#totalStudents").text("Total Students: " + response.length);

                        // Update table headers dynamically
                        var tableHeader = '<tr><th>#</th>';
                        selectedColumns.forEach(function(column) {
                            tableHeader += '<th>' + column.replace('_', ' ').toUpperCase() +
                                '</th>';
                        });
                        tableHeader += '</tr>';
                        $("#studentTable thead").html(tableHeader);

                        // Update table body dynamically
                        var tableBody = "";
                        if (response.length > 0) {
                            $.each(response, function(index, student) {
                                var rowData = "<tr><td>" + (index + 1) + "</td>";
                                selectedColumns.forEach(function(column) {
                                    rowData += "<td>" + (student[column] ?? '-') +
                                        "</td>";
                                });
                                rowData += "</tr>";
                                tableBody += rowData;
                            });

                            $("#studentTable tbody").html(tableBody);
                        } else {
                            $("#studentTable tbody").html(""); // Clear body if no data
                        }

                        $("#loader").hide();
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseText, 'Error');
                        $("#loader").hide();
                    }
                });
            }



            // Fetch all student data on page load
            fetchStudentData();

            // Bind fetchStudentData function to the "Search" button
            $('#searchButton').click(function() {
                fetchStudentData();
            });
        });
    </script>
@endsection
