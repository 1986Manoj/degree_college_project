@extends('layouts.dashboardapp')

@section('content')
    <style>
        .period-row {
            display: flex;
            align-items: center;
        }

        /* Make font size smaller for the entire table */
        #dynamic-form {
            font-size: 12px;
            /* Adjust this value as needed */
        }

        /* Make input text smaller */
        .form-control {
            font-size: 12px;
            /* Adjust this value as needed */
            height: calc(1.5em + .75rem + 2px);
            /* Adjust the height if necessary */
        }

        /* Make buttons smaller */
        .btn {
            font-size: 12px;
            /* Adjust this value as needed */
            padding: 5px 10px;
            /* Adjust padding for smaller buttons */
        }

        .class-section {
            margin-bottom: 20px;
            /* Space between class sections */
            border: 1px solid #ddd;
            /* Optional: add a border around each class section */
            padding: 10px;
            /* Optional: padding within the class section */
        }

        .class-title {
            font-weight: bold;
            /* Make the class title bold */
            font-size: 14px;
            /* Increase font size for the class title */
            margin-bottom: 10px;
            /* Space below class title */
        }

        .period-header {
            font-weight: bold;
        }

        .table-bordered {
            border: 2px solid #007bff;
            /* Custom border color */
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #007bff;
            /* Custom border color for cells */
        }
    </style>
    <form action="#" id="time_table_form" method="POST">
        <div class="row">
            <div class="col-md-12">
                <div class="clearfix">
                    <div class="pull-left">
                        <h4 class="text-blue h4">Time Table Setting</h4>
                    </div>
                </div>

                <!-- Flex container for dropdown and button -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <!-- Dropdown for 'Allow Combined Class' -->
                    <div class="form-group mb-0">
                        <label for="allow_combined_class" class="font-weight-bold mr-2">Allow Combined Class:</label>
                        <select id="allow_combined_class" name="allow_combined_class" class="form-control" style="width: 200px; display: inline-block;">
                            <option value="No" selected>No</option>
                            <option value="Yes">Yes</option>
                        </select>
                    </div>

                    <!-- Button aligned to the right -->
                    <button id="add-period" class="btn btn-primary" style="width: 200px; height: 50px;">
                        <h6 style="color: white;">Add Period</h6>
                    </button>
                    
                       <!-- Button aligned to the right -->
                    <button id="copyAsMonday" type="button" class="btn btn-primary" style="width: 200px; height: 50px;">
                        <h6 style="color: white;">Copy Monday To Other Weekdays</h6>
                    </button>
                </div>

                <!-- Wrapping div for scrolling -->
                <div style="overflow-x: auto; max-width: 100%;">
                    <table class="table table-bordered" style="width: 5200px;">
                        <thead>
                            <tr bgcolor="#0a1f89" style="color: white;">
                                <th>Prd #</th>
                                <th>Time</th>
                                <th>Monday</th>
                                <th>Tuesday</th>
                                <th>Wednesday</th>
                                <th>Thursday</th>
                                <th>Friday</th>
                                <th>Saturday</th>
                            </tr>
                        </thead>
                        <tbody id="periods-body">
                            <!-- Dynamic Period Rows will be appended here -->
                        </tbody>
                    </table>
                </div>
            </div>
            <button id="submit-timetable" class="btn btn-success mt-3 ml-3" style="width: 200px; height: 50px;">
                <h6 style="color: white;">Save Timetable</h6>
            </button>
        </div>
    </fosrm>
    <script>
        $(document).ready(function() {
            let periodCount = 0; // Keep track of the number of periods
            let client = "{{ $client }}"; // Client from Blade template
            let selectedTeachers = {}; // Store selected teachers per day and period

            /************************Save Recrds***********************/
            // Handle form submission
            $('#submit-timetable').click(function(e) {
                $("#loader").show();
                e.preventDefault(); // Prevent default form submission
                var formData = $('#time_table_form').serializeArray();

                // Collect data from the form
                let periods = [];
                var classList = [];
                let periodsIndex = 1;
                $('#periods-body tr').each(function() {
                    let period = {
                        start_time: $(this).find('input[name="start_time[]"]').val(),
                        end_time: $(this).find('input[name="end_time[]"]').val(),
                        is_break: $(this).find('.break-checkbox').is(':checked'),
                        classes: {} // Will hold classes for each day
                    };

                    // Collect classes for each day
                    let days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
                    days.forEach(day => {
                        let dayClasses = [];


                        // Loop through each set of class-related dropdowns for this day
                        $(this).find(`#${day}-${periodsIndex} .class-row`).each(function(
                            index, element) {
                            // console.log("Row index:", index);
                            // console.log("Row HTML:", $(element).html());

                            // Fetch data as in the previous example
                            let classData = {
                                class: $(this).find(
                                    `select[name="${day}_classes[${periodsIndex}][]"]`
                                ).val(),
                                section: $(this).find(
                                    `select[name="${day}_section[${periodsIndex}][]"]`
                                ).val(),
                                subject: $(this).find(
                                    `select[name="${day}_subjects[${periodsIndex}][]"]`
                                ).val(),
                                teacher: $(this).find(
                                    `select[name="${day}_teachers[${periodsIndex}][]"]`
                                ).val()
                            };

                            // Add to array if valid
                            if (classData.class || classData.section || classData
                                .subject || classData.teacher) {
                                dayClasses.push(classData);
                            }
                        });

                        // Only add the day's classes to the period if there is any class data
                        if (dayClasses.length > 0) {
                            period.classes[day] = dayClasses;
                        }
                    });

                    periods.push(period);
                    periodsIndex++;
                });

                $.ajax({
                    url: "/" + client + "/storeTimeTable",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}', // CSRF token for Laravel
                        periods: periods
                    },
                    success: function(response) {
                        // alert('Timetable saved successfully!');
                        toastr.success('Timetable saved successfully!', 'Success');
                        $("#loader").hide();
                    },
                    error: function(xhr) {
                        // alert('Error saving timetable: ' + xhr.responseText);
                        toastr.error('Error saving timetable: ' + xhr.responseText, 'Error');
                        $("#loader").hide();
                    }
                });
            });


            // Function to generate day and period copy options
            function generateDayOptions(selectedDay = '') {
                const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
                let options = `<option value="">Select Day</option>`;
                days.forEach(day => {
                    options +=
                        `<option value="${day}" ${day === selectedDay ? 'selected' : ''}>${day.charAt(0).toUpperCase() + day.slice(1)}</option>`;
                });
                return options;
            }

            function generatePeriodOptions(selectedPeriod = '') {
                let options = `<option value="">Select Period</option>`;
                for (let i = 1; i <= periodCount; i++) {
                    options += `<option value="${i}" ${i == selectedPeriod ? 'selected' : ''}>Period ${i}</option>`;
                }
                return options;
            }
            /*********************************************************/

            function generateDayColumn(periodCount, day, isBreak = false) {
                if (isBreak) {
                    return `<td><h6>Break</h6></td>`;
                } else {
                    return `<td>
                        <div class="class-container" id="${day}-${periodCount}">
                            <div class="row mb-2">
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-success add-class mb-2" data-day="${day}" data-period="${periodCount}">Add Class</button>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <select class="form-control copy-day-select" data-target-day="${day}" data-target-period="${periodCount}">
                                                ${generateDayOptions()}
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <select class="form-control copy-period-select" data-target-day="${day}" data-target-period="${periodCount}">
                                                ${generatePeriodOptions()}
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-primary copy-class mb-2" data-target-day="${day}" data-target-period="${periodCount}">Copy As</button>
                                </div>
                            </div>
                            <div class="row class-selection-row">
                                <div class="col-md-2">Class</div>
                                <div class="col-md-2">Section</div>
                                <div class="col-md-3">Subject</div>
                                <div class="col-md-3">Teacher</div>
                                <div class="col-md-2"></div>
                            </div>
                        </div>
                    </td>`;
                }
            }


            // Handle the copy functionality
            $(document).on('click', '.copy-class', function() {
                $('#loader').show();
                const targetDay = $(this).data('target-day');
                const targetPeriod = $(this).data('target-period');
                const sourceDay = $(
                    `.copy-day-select[data-target-day="${targetDay}"][data-target-period="${targetPeriod}"]`
                ).val();
                const sourcePeriod = $(
                    `.copy-period-select[data-target-day="${targetDay}"][data-target-period="${targetPeriod}"]`
                ).val();

                // Use a selector to find the relevant row for the target period
                const row = $('#periods-body tr').filter(function() {
                    return $(this).find('td:first').text().trim() == targetPeriod; // Check if the first cell matches the target period
                });

                // Get start time and end time directly from the found row
                const startTime = row.find('input[name="start_time[]"]').val();
                const endTime = row.find('input[name="end_time[]"]').val();



                if (sourceDay && sourcePeriod ) {


                    $.ajax({
                        url: "/" + client + "/copyTimetableRecords",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            targetDay: targetDay,
                            targetPeriod: targetPeriod,
                            sourceDay: sourceDay,
                            sourcePeriod: sourcePeriod,
                            startTime: startTime,
                            endTime: endTime
                        },
                        success: function(response) {
                          $('#loader').hide();
                          location.reload();
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText); // Log any errors
                            $('#loader').hide();
                        }
                    });

                } else {
                    alert('Please select both a source day and period.');
                }
            });


            // Function to add a new period row
            $("#add-period").click(function() {
                addPeriod();
            });

            /******************************************************************/


            // Function to handle adding a new period
            function addPeriod(startTime = '', endTime = '', isBreak = false) {
                periodCount++; // Increment the period count for each new period

                var newRow = `
                    <tr style="background-color:${isBreak ? '#f2bf11' : 'white'}">
                            <td bgcolor="#0a1f89" style="color: white;">${periodCount}</td>
                            <td>
                                <div class="row">
                                    <div class="col-md-4">
                                        From <input type="time" class="form-control" name="start_time[]" data-target-start-time="${periodCount}"  required>
                                    </div>
                                    <div class="col-md-4">
                                        To <input type="time" class="form-control" name="end_time[]" data-target-end-time="${periodCount}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-check-label">  Break</label>
                                            <input type="checkbox" class="form-check-input break-checkbox form-control" data-period="${periodCount}" >


                                    </div>
                                </div>
                            </td>
                            ${generateDayColumn(periodCount, 'monday' , isBreak)}
                            ${generateDayColumn(periodCount, 'tuesday' , isBreak)}
                            ${generateDayColumn(periodCount, 'wednesday' , isBreak)}
                            ${generateDayColumn(periodCount, 'thursday', isBreak)}
                            ${generateDayColumn(periodCount, 'friday', isBreak)}
                            ${generateDayColumn(periodCount, 'saturday', isBreak)}
                        </tr>
                        `;

                // Append the new period row
                $("#periods-body").append(newRow);
            }


            /*******************************************************************/
            // Handle the Break checkbox functionality
            $(document).on("change", ".break-checkbox", function() {
                var period = $(this).data("period");
                var isChecked = $(this).is(":checked");

                // Toggle the class-container for each day (monday, tuesday, etc.) for the current period
                var days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
                days.forEach(function(day) {
                    var classContainer = $("#" + day + "-" + period);

                    if (isChecked) {
                        // If the checkbox is checked, remove inputs and selects, and append "Break" text
                        classContainer.empty().append(
                            `<h6>Break</h6>`);
                    } else {
                        // If unchecked, restore the original class selection inputs
                        classContainer.empty().append(`
                           <div class="row mb-2">
                                        <div class="col-md-6">
                                            <button type="button" class="btn btn-success add-class mb-2" data-day="${day}" data-period="${period}">Add Class</button>
                                        </div>
                                        <div class="col-md-6">

                                        </div>
                                    </div>
                        <div class="row class-selection-row">
                            <div class="col-md-2">Class</div>
                            <div class="col-md-2">Section</div>
                            <div class="col-md-3">Subject</div>
                            <div class="col-md-3">Teacher</div>
                            <div class="col-md-2"></div>
                        </div>
                    `);
                    }
                });
            });




            // Function to add a class row with a delete button
            $(document).on("click", ".add-class", function() {
                var day = $(this).data("day");
                var period = $(this).data("period");
                var classContainer = $("#" + day + "-" + period);

                var newClassRow = `
        <div class="class-row mt-2">
            <div class="row">
                <div class="col-md-2">
                    <select class="form-control" name="${day}_classes[${period}][]">
                        ${generateClassOptions()} <!-- Dynamically generate class options -->
                    </select>
                </div>
                <div class="col-md-2">
                        <select class="form-control" name="${day}_section[${periodCount}][]">
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                            <option value="D">D</option>
                            <option value="E">E</option>
                            <option value="F">F</option>
                        </select>
                    </div>
                <div class="col-md-3">
                    <select class="form-control" name="${day}_subjects[${period}][]">
                        ${generateSubjectOptions()} <!-- Dynamically generate subject options -->
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-control teacher-select" name="${day}_teachers[${period}][]">
                        ${generateTeacherOptions()} <!-- Dynamically generate teacher options -->
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-class">Delete</button>
                </div>
            </div>
        </div>
    `;

                // Append the new class row to the correct class container
                classContainer.append(newClassRow);

                // Call updateTeacherDropdowns for the current day and period after adding a class row
                setTimeout(() => {
                    updateTeacherDropdowns(day, period);
                }, 100); // Small timeout to ensure DOM is updated before dropdowns are refreshed
            });



            //   // Function to handle teacher selection
            function handleTeacherSelection(selectElement) {
                var day = $(selectElement).closest("div.class-container").attr("id").split("-")[0];
                var period = $(selectElement).closest("div.class-container").attr("id").split("-")[1];
                var selectedTeacher = $(selectElement).val();
                var prevSelectedTeacher = $(selectElement).data(
                    'prevTeacher'); // Get the previously selected teacher

                // Initialize the selectedTeachers object for the day if it doesn't exist
                if (!selectedTeachers[day]) {
                    selectedTeachers[day] = {};
                }

                // Initialize the period array if it doesn't exist
                if (!selectedTeachers[day][period]) {
                    selectedTeachers[day][period] = [];
                }

                // If a teacher was previously selected, remove them from the array
                if (prevSelectedTeacher) {
                    var prevIndex = selectedTeachers[day][period].indexOf(prevSelectedTeacher);
                    if (prevIndex > -1) {
                        selectedTeachers[day][period].splice(prevIndex, 1);
                    }
                }

                // If the new teacher is selected, add them to the array
                if (selectedTeacher) {
                    if (!selectedTeachers[day][period].includes(selectedTeacher)) {
                        selectedTeachers[day][period].push(selectedTeacher);
                    }
                }

                // Store the newly selected teacher as the previous value for future reference
                $(selectElement).data('prevTeacher', selectedTeacher);

                // Update the teacher dropdowns for the current day and period
                updateTeacherDropdowns(day, period);
            }


            // Handle teacher selection
            $(document).on("change", ".teacher-select", function() {
                handleTeacherSelection(this); // Call the refactored function
            });

            // Update teacher dropdowns for the current day and period
            function updateTeacherDropdowns(day, period) {
                var selectedTeachersForPeriod = (selectedTeachers[day] && selectedTeachers[day][period]) ?
                    selectedTeachers[day][period] : [];


                // Select only the dropdowns within the current day and period
                $(`#${day}-${period} .teacher-select`).each(function() {
                    var $dropdown = $(this);
                    var currentTeacher = $dropdown.val();

                    // Disable all teachers that have been selected for the same day and period
                    $dropdown.find('option').each(function() {
                        var $option = $(this);
                        var allowCombinedClass =$("#allow_combined_class").val();
                        if (selectedTeachersForPeriod.includes($option.val()) && $option.val() !==
                            currentTeacher && allowCombinedClass=='No') {
                            $option.prop('disabled', true);
                        } else {
                            $option.prop('disabled', false);
                        }
                    });
                });
            }

            // Event listener to remove a class row when the "Delete" button is clicked
            $(document).on("click", ".remove-class", function() {
                var day = $(this).closest("div.class-container").attr("id").split("-")[0];
                var period = $(this).closest("div.class-container").attr("id").split("-")[1];
                var teacherToRemove = $(this).closest(".class-row").find(".teacher-select").val();

                // Remove the teacher from the selectedTeachers object if it exists
                if (teacherToRemove) {
                    var index = selectedTeachers[day][period].indexOf(teacherToRemove);
                    if (index > -1) {
                        selectedTeachers[day][period].splice(index, 1); // Remove the teacher from the array
                    }
                }

                // Update only the teacher dropdowns for the current day and period
                updateTeacherDropdowns(day, period);

                $(this).closest(".class-row").remove(); // Remove the specific class row
            });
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

            function fetchTimeTable() {
                $('#loader').show();
                $.ajax({
                    url: "/" + client + "/getTimetableJson",
                    type: 'GET',
                    success: function(response) {
                        prefillData = response;
                        $('#loader').hide();
                    },
                    error: function(xhr) {
                        console.error('Error fetching class list', xhr);
                        $('#loader').hide();
                    }
                });
            }

            // Call the function to fetch the class list
            fetchClassList();
            fetchTimeTable();

            /*************************Pre Fill*******************************/


            var prefillData = {};

            // Function to pre-fill the form with data
            function prefillForm(data) {
                data?.periods?.forEach((period, index) => {
                    // Add a new period
                    addPeriod(period.start_time, period.end_time, period.is_break);

                    // After the period is added, set the values
                    const periodRow = $('#periods-body tr').last(); // Get the last added period row

                    // Set start and end time
                    periodRow.find('input[name="start_time[]"]').val(period.start_time);
                    periodRow.find('input[name="end_time[]"]').val(period.end_time);
                    periodRow.find(`.break-checkbox[data-period="${index + 1}"]`).prop('checked', period
                        .is_break);

                    // Pre-fill class information for each day
                    const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
                    days?.forEach(day => {
                        const classContainer = $(`#${day}-${index + 1}`);

                        if (period.is_break === true) {
                            // If it's a break period, display "Break" for all days
                            classContainer.append(`
                    <div class="class-row mt-2">
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <span class="badge badge-warning">Break</span>
                            </div>
                        </div>
                    </div>
                `);

                            // Hide the "Add Class" button and the header (if they exist)
                            $(`#${day}-add-class-button-${index + 1}`)
                                .hide(); // Assuming you have a button with this ID format
                            $(`#${day}-header-${index + 1}`)
                                .hide(); // Assuming headers have a similar ID format

                        } else {
                            // Show the "Add Class" button and header since it's not a break
                            $(`#${day}-add-class-button-${index + 1}`)
                                .show(); // Show the Add Class button if it was hidden
                            $(`#${day}-header-${index + 1}`)
                                .show(); // Show the header if it was hidden

                            // Pre-fill the class data for each day
                            const classes = period.classes[day] || [];
                            classes.forEach(cls => {
                                classContainer.append(`
                        <div class="class-row mt-2">
                            <div class="row">
                                <div class="col-md-2">
                                    <select class="form-control" name="${day}_classes[${index + 1}][]">
                                        ${generateClassOptions(cls.class)} <!-- Dynamically generate class options -->
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <select class="form-control" name="${day}_section[${index + 1}][]">
                                        ${generateSectionOptions(cls.section)} <!-- Dynamically generate section options -->
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" name="${day}_subjects[${index + 1}][]">
                                        ${generateSubjectOptions(cls.subject)} <!-- Dynamically generate subject options -->
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control teacher-select" name="${day}_teachers[${index + 1}][]">
                                        ${generateTeacherOptions(cls.teacher)} <!-- Dynamically generate teacher options -->
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger remove-class">Delete</button>
                                </div>
                            </div>
                        </div>
                    `);
                                // Call the handleTeacherSelection function to ensure dropdowns are updated correctly
                                handleTeacherSelection(classContainer.find(
                                    ".teacher-select").last());
                            });

                        }

                        updateTeacherDropdowns(day, index + 1);
                    });
                });
            }



            // Function to generate options for the class select dropdown
            function generateClassOptions(selectedClass) {
                let options = '<option value="">Select Class</option>';
                classList?.forEach(function(cls) {
                    options +=
                        `<option value="${cls.class_slug}" ${cls.class_slug === selectedClass ? 'selected' : ''}>${cls.class_name}</option>`;
                });
                return options;
            }

            // Function to generate options for the section select dropdown
            function generateSectionOptions(selectedSection) {
                const sections = ['A', 'B', 'C', 'D', 'E', 'F']; // Example sections
                let options = '';
                sections.forEach(function(section) {
                    options +=
                        `<option value="${section}" ${section === selectedSection ? 'selected' : ''}>${section}</option>`;
                });
                return options;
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

            // Function to generate options for the teacher select dropdown
            function generateTeacherOptions(selectedTeacher) {
                let options = '<option value="">-Select-</option>';
                staffList.forEach(function(teacher) {
                    options +=
                        `<option value="${teacher.staff_id}" ${teacher.staff_id === selectedTeacher ? 'selected' : ''}>${ getFullName(teacher?.first_name, teacher?.middle_name, teacher?.last_name)}</option>`;
                });
                return options;
            }

            setTimeout(() => {
                prefillForm(prefillData);
            }, 2000);
            // Call the pre-fill function

            function getFullName(firstName, middleName, lastName) {
                // Check if middle name exists, and concatenate accordingly
                let fullName = `${firstName} ${middleName ? middleName + ' ' : ''}${lastName}`;
                return fullName.trim(); // Remove any leading/trailing spaces
            }
            /************************************************************/
           
            $('#copyAsMonday').click(function(e) {
                if (!confirm(
                        "Are you sure you want to overwrite Tuesday to Saturday with Monday's timetable?"
                        )) {
                    return; // Exit if user cancels
                }

                $('#loader').show();

                $.ajax({
                    url: "/" + client + "/copyMondayToOtherWeekdays",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    success: function(response) {
                        toastr.success(response.message || 'Timetable copied successfully!',
                            'Success');
                        $("#loader").hide();

                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    },
                    error: function(xhr) {
                        const errorMsg = xhr.responseJSON?.message ||
                            'Unexpected error occurred.';
                        toastr.error('Error saving timetable: ' + errorMsg, 'Error');
                        $("#loader").hide();
                    }
                });
            });


        });
    </script>
@endsection
