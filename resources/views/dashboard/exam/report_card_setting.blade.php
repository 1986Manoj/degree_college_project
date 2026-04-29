@extends('layouts.dashboardapp')

@section('content')
    <div class="row">
        <!-- Form Section -->
        <div class="col-xl-7 col-lg-4 col-md-4 col-sm-12 mb-30">
            <div class="pd-20 card-box height-100-p">
                <div class="row">
                    <div class="col-md-12">
                        <div class="clearfix">
                            <div class="pull-left">
                                <h4 class="text-blue h4">Class Wise Subject Allotment</h4>
                            </div>
                        </div>

                        <form method="POST" action="{{ url("{$client}/submitReportCardSetting") }}">
                            @csrf

                            <!-- Form Fields -->
                            <div class="row">
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label>Setting Name</label>
                                        <input type="text" name="name" required class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Classes</label>
                                        <select name="classes[]" class="selectpicker form-control" data-size="5"
                                            data-style="btn-outline-secondary" multiple data-actions-box="true"
                                            data-max-options="12">
                                            @foreach ($schoolclasses as $class)
                                                <option value='{{ $class->class_slug }}'>
                                                    {{ $class->class_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-12">
                                    <div class="form-group">
                                        <label>Section</label>
                                        <select id="section" name="section" class="form-control">
                                            <option value="ALL">All</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label>Stream</label>
                                        <select name="stream" class="form-control">
                                            @foreach (config('constants.SIDE') as $side)
                                                <option value='{{ $side['value'] }}'>
                                                    {{ $side['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Other Fields -->
                            <div class="row">
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label>Max Subject For A Student</label>
                                        <input type="number" name="no_of_subjects" required class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-9 col-sm-12">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <input type="text" name="description" required class="form-control">
                                    </div>
                                </div>
                            </div>

                            <!-- Dynamic fields for subjects -->
                            <div id="dynamic-fields">
                                <div class="row mb-3 subject-row">
                                    <div class="col-md-6 col-sm-12">
                                        <select name="subjects[]" class="subject-select form-control">
                                            <option value="" disabled selected>Select a subject</option>
                                            @foreach ($subjects as $subject)
                                                <option value="{{ $subject->slug }}">{{ $subject->subject_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <button type="button" class="move-up btn btn-secondary">Up</button>
                                        <button type="button" class="move-down btn btn-secondary">Down</button>
                                        <button type="button" class="remove-row btn btn-danger">Remove</button>
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <button type="button" id="add-row" class="btn btn-success">Add Subject</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Subject Button -->
                            <div class="row">
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <button type="button" id="cancel-btn" class="btn btn-secondary">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="col-xl-5 col-lg-5 col-md-4 col-sm-12 mb-30">
            <table class="table" id="subjectTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>For Classes</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- JavaScript for dynamic form handling -->
    <script>
        $(document).ready(function() {
            var client = "{{ $client }}"; // Client from Blade template
            var classSubjects = null; // To store class subjects
            var subjectList = null; // To store the subject list
            var subjectTable = $('#subjectTable').DataTable();
            var selectedSubject = null;

            $('form').on('submit', function(event) {
               // console.log("Subject:", selectedSubject.slug);
                $('#loader').show();
                event.preventDefault(); // Prevent the form from submitting normally

                let formData = {
                    name: $('input[name="name"]').val(),
                    description: $('input[name="description"]').val(),
                    classes: $('select[name="classes[]"]').val(),
                    section: $('select[name="section"]').val(),
                    stream: $('select[name="stream"]').val(),
                    no_of_subjects: $('input[name="no_of_subjects"]').val(),
                    subjects: $('select[name="subjects[]"]').map(function() {
                        return $(this).val();
                    }).get(),
                    _token: '{{ csrf_token() }}'
                };

                if (selectedSubject) {
                    // Perform the AJAX PUT request
                    $.ajax({
                        url: "/" + client + "/updateAllotSubjectsToClassBySlug/" +selectedSubject?.slug, // URL with client and slug
                        method: "POST", // Use POST method for update
                        data: formData,
                        success: function(response) {
                            if (response.status === 'success') {
                                toastr.success(response?.message, 'Success');
                                resetForm();
                                fetchData();
                                $('#loader').hide();
                                // Optional: refresh the data or clear the form fields
                            }
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                // Validation error handling
                                let errors = xhr.responseJSON.errors;
                                $.each(errors, function(key, value) {
                                    toastr.error(value[0], 'Validation Error');
                                });
                            } else if (xhr.status === 400) {
                                // General error for logical issues
                                toastr.error(xhr.responseJSON.message, 'Error');
                            } else {
                                // Handle other server errors
                                toastr.error(
                                    'An unexpected error occurred. Please try again later.',
                                    'Server Error');
                            }
                            $('#loader').hide();
                        }
                    });
                } else {
                    $.ajax({
                        url: "/" + client + "/storeAllotSubjectsToClass",
                        method: "POST",
                        data: formData,
                        success: function(response) {
                            if (response.status === 'success') {
                                toastr.success(response?.message, 'Success');
                                $('#loader').hide();
                                // Optionally: reset the form, redirect, etc.
                                $('form')[0].reset();
                                fetchData();
                            }
                        },
                        error: function(xhr) {
                            $('#loader').hide();
                            if (xhr.status === 422) {
                                // Validation error handling
                                let errors = xhr.responseJSON.errors;
                                $.each(errors, function(key, value) {
                                    toastr.error(value[0], 'Validation Error');
                                });
                            } else if (xhr.status === 400) {
                                // General error for slug duplication or other logical issues
                                toastr.error(xhr.responseJSON.message, 'Error');
                            } else {
                                // Handle other server errors
                                toastr.error(
                                    'An unexpected error occurred. Please try again later.',
                                    'Server Error');
                            }
                        }
                    });
                }

            });

            // Initial data fetch
            fetchData();

            // Function to fetch subjects data and populate table
            function fetchData() {
                $.ajax({
                    url: "/" + client + "/getClassWiseSubjects",
                    type: "GET",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        classSubjects = response.subjects; // Store subjects data
                        populateTable(classSubjects);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            }

            // Function to populate the subject table
            function populateTable(subjects) {
                subjectTable.clear();

                if (subjects && subjects.length > 0) {
                    subjects.forEach(function(subject) {
                        const classNames = JSON.parse(subject.classes);
                        const classList = classNames.join(', ');
                        subjectTable.row.add([
                            `<span class="subject-name" style="color:blue; font-weight:bold; text-decoration:underline;" data-id="${subject.id}">${subject.name}</span>`,
                            classList,
                            subject.description
                        ]).draw(false);
                    });
                }
            }

            // Add new subject row
            $('#add-row').click(function() {
                addSubjectRow();
            });

            // Function to add a new subject row
            function addSubjectRow() {
                $('#dynamic-fields').append(`
                    <div class="row mb-3 subject-row">
                        <div class="col-md-6 col-sm-12">
                            <select name="subjects[]" class="subject-select form-control">
                                   ${generateSubjectOptions()}  <!-- Generates options for new row -->
                            </select>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <button type="button" class="move-up btn btn-secondary">Up</button>
                            <button type="button" class="move-down btn btn-secondary">Down</button>
                            <button type="button" class="remove-row btn btn-danger">Remove</button>
                        </div>
                    </div>
                `);
                updateSubjectDropdowns(); // Update dropdowns after adding a new row
            }

            // Update subject dropdowns to disable selected options
            function updateSubjectDropdowns() {
                var selectedSubjects = [];

                // Gather selected subject values
                $('select[name="subjects[]"]').each(function() {
                    var selectedValue = $(this).val();
                    if (selectedValue) {
                        selectedSubjects.push(selectedValue);
                    }
                });

                // Disable selected subjects in all dropdowns
                $('select[name="subjects[]"]').each(function() {
                    $(this).find('option').each(function() {
                        // Disable options that are already selected
                        if (selectedSubjects.includes($(this).val()) && $(this).val() !== $(this)
                            .parent().val()) {
                            $(this).prop('disabled', true);
                        } else {
                            $(this).prop('disabled', false);
                        }
                    });
                });
            }

            // Remove a subject row
            $(document).on('click', '.remove-row', function() {
                $(this).closest('.subject-row').remove();
                updateSubjectDropdowns(); // Update dropdowns after removing a row
            });

            // Event delegation for moving rows up and down
            $(document).on('click', '.move-up', function() {
                var row = $(this).closest('.subject-row');
                row.insertBefore(row.prev());
            });

            $(document).on('click', '.move-down', function() {
                var row = $(this).closest('.subject-row');
                row.insertAfter(row.next());
            });

            // Load selected subject details into the form when clicked
            $(document).on('click', '.subject-name', function() {
                var subjectId = $(this).data('id');
                selectedSubject = classSubjects.find(s => s.id == subjectId);


                loadSubjectDetails(selectedSubject);
            });

            // Function to load selected subject details into the form
            function loadSubjectDetails(subject) {
                $('input[name="name"]').val(subject.name);
                $('input[name="description"]').val(subject.description);
                $('input[name="no_of_subjects"]').val(subject.no_of_subjects);

                const classNames = JSON.parse(subject.classes);
                const subjectNames = JSON.parse(subject.subjects);

                $('select[name="classes[]"]').val(classNames).trigger('change');

                $('#dynamic-fields').html(''); // Clear existing dynamic fields
                subjectNames.forEach(function(subj) {
                    $('#dynamic-fields').append(`
                        <div class="row mb-3 subject-row">
                            <div class="col-md-6 col-sm-12">
                                <select name="subjects[]" class="subject-select form-control">
                                  ${generateSubjectOptions(subj)}  <!-- Pass pre-selected subject -->
                                </select>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <button type="button" class="move-up btn btn-secondary">Up</button>
                                <button type="button" class="move-down btn btn-secondary">Down</button>
                                <button type="button" class="remove-row btn btn-danger">Remove</button>
                            </div>
                        </div>
                    `);
                });

                $('select[name="section"]').val(subject.section);
                $('select[name="stream"]').val(subject.stream);

                // Update the subject dropdowns to disable already selected subjects
                updateSubjectDropdowns();
            }

            // Function to generate options for the subjects select dropdown
            function generateSubjectOptions(selectedSubject) {
                let options = '<option value="">Select Subject</option>';
                subjectList.forEach(function(subject) {
                    options +=
                        `<option value="${subject.slug}" ${subject.slug === selectedSubject ? 'selected' : ''}>${subject.subject_name}</option>`;
                });
                return options;
            }

            fetchClassList();
            // Fetch class list from the API
            function fetchClassList() {
                $('#loader').show();
                $.ajax({
                    url: "/" + client + "/class_subject_staff_list",
                    type: 'GET',
                    success: function(response) {
                        classList = response?.classes; // Store the class list
                        subjectList = response?.subjects; // Store the subject list
                        staffList = response?.staffs; // Store the staff list
                        $('#loader').hide();
                    },
                    error: function(xhr) {
                        console.error('Error fetching class list', xhr);
                        $('#loader').hide();
                    }
                });
            }

            // Highlight row on click
            $('#subjectTable tbody').on('click', 'tr', function() {
                // Remove highlight from all rows
                $('#subjectTable tbody tr').removeClass('highlighted');

                // Add highlight to the clicked row
                $(this).addClass('highlighted');
            });

            // CSS class for highlighting
            $('<style>')
                .prop('type', 'text/css')
                .html(`
            .highlighted {
                background-color: #d1ecf1 !important;
            }
        `)
                .appendTo('head');



            // Cancel button logic to reset the form without reloading the page
            $('#cancel-btn').on('click', function() {
                resetForm(); // Call the resetForm function to reset everything
            });

            // Function to reset the form to its initial state without touching DataTable
            function resetForm() {
                // Reset standard form fields (input, select, textarea)
                $('form input, form select, form textarea').not('[type="hidden"]').val('');
                // Reset form fields but leave hidden fields like CSRF tokens intact
                selectedSubject = null;

                // Reset select2 dropdowns or any special dropdowns
                // $('select').val('').trigger('change'); // Reset all select elements and trigger change event
                $('select[name="classes[]"]').val([]).trigger('change'); // Clear and refresh multi-select
                $('select[name="section"]').val('ALL').trigger('change'); // Clear and refresh section select
                $('select[name="stream"]').val('ALL').trigger('change'); // Clear and refresh stream select
                // Clear dynamically generated fields (e.g., subject rows)
                $('#dynamic-fields').html(''); // Clear the dynamically generated subject fields
                $('#subjectTable tbody tr').removeClass('highlighted');
                // Optionally re-populate or reset dropdowns (e.g., subject dropdowns)
                updateSubjectDropdowns(); // Update the dropdowns to their initial state (if needed)
                // Ensure that the DataTable remains unaffected!
            }
        });
    </script>
@endsection
