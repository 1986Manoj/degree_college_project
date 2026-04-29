@extends('layouts.dashboardapp')

@section('content')
<style>
    .desk-slip {
        border: 1px solid #e0e0e0;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 15px;
        background-color: #ffffff;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.04);
        box-sizing: border-box;
        border-top: 4px solid #007bff;
    }

    .desk-slip h5 {
        margin: 0;
        font-size: 1.25em;
        color: #333;
        margin-bottom: 8px;
    }

    .desk-slip p {
        margin: 0;
        font-size: 0.9em;
    }

    .filter-card {
        background: #fff;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 25px;
        border: 1px solid #eee;
    }

    /* Modern Pill Checkboxes for Classes */
    .class-pills-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 15px;
    }
    .class-pill input[type="checkbox"] {
        display: none;
    }
    .class-pill label {
        display: inline-block;
        padding: 8px 20px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 50px;
        cursor: pointer;
        font-weight: 500;
        color: #495057;
        transition: all 0.2s ease-in-out;
        margin-bottom: 0;
        user-select: none;
    }
    .class-pill input[type="checkbox"]:checked + label {
        background-color: #007bff;
        border-color: #007bff;
        color: #fff;
        box-shadow: 0 4px 6px rgba(0, 123, 255, 0.2);
        transform: translateY(-1px);
    }
    .class-pill input[type="checkbox"]:hover + label {
        background-color: #e2e6ea;
    }

    /* Print styles */
    @media print {
        body * {
            visibility: hidden;
        }

        #printableArea, #printableArea * {
            visibility: visible;
        }

        #printableArea {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }

        .desk-slip {
            box-shadow: none;
            margin-bottom: 10px;
            break-inside: avoid;
            page-break-inside: avoid;
            border: 1px solid #000;
        }

        .room-container {
            page-break-after: always;
        }
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Student Desk Slip</h4>
            </div>
        </div>

        <div class="filter-card">
            <div class="row">
                <div class="col-md-12 mb-2">
                    <label class="font-weight-bold mb-2">Select Classes <span class="text-danger">*</span></label>
                    <div class="class-pills-container" id="class-pills">
                        @foreach ($schoolclasses as $class)
                            <div class="class-pill">
                                <input type="checkbox" id="class_{{ $class->class_slug }}" value="{{ $class->class_slug }}" class="class-checkbox">
                                <label for="class_{{ $class->class_slug }}">{{ $class->class_name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Dynamic Container for Class Specific Filters -->
            <div id="dynamic-class-filters" class="p-3 mb-3 mt-2" style="display: none; background: #f8f9fa; border-radius: 8px; border: 1px dashed #ced4da;">
                <h6 class="mb-3 text-secondary font-weight-bold border-bottom pb-2"><i class="fa fa-cogs mr-2"></i>Class Specific Settings (Section, Medium, Stream, Side)</h6>
                <!-- Filter Rows will be injected via JS here -->
            </div>

            <hr>
            <div class="row">
                <div class="col-md-2 form-group mb-0">
                    <label>No. of Rooms</label>
                    <input type="number" id="num_rooms" class="form-control" min="1" value="1">
                </div>

                <div class="col-md-2 form-group mb-0">
                    <label>Students / Room</label>
                    <input type="number" id="default_capacity" class="form-control" min="1" value="40">
                </div>

                <div class="col-md-2 form-group mb-0">
                    <label>Cols (Print Grid)</label>
                    <input type="number" id="columns" class="form-control" min="1" value="4">
                </div>

                <div class="col-md-6 form-group mb-0 d-flex justify-content-end align-items-end">
                    <button type="button" id="searchButton" class="btn btn-primary mr-2">
                        <i class="icon-copy fa fa-search" aria-hidden="true"></i> Generate
                    </button>
                    <button type="button" id="printButton" class="btn btn-dark">
                        <i class="icon-copy fa fa-print" aria-hidden="true"></i> Print Slips
                    </button>
                </div>
            </div>
            <div class="row mt-3" id="room_capacities_container">
                <!-- Dynamic Room capacities here -->
            </div>
        </div>

        <div id="totalStudents" class="text-right mb-3"></div>

        <div id="printableArea">
            <div id="deskSlipsContainer"></div>
        </div>

        <!--<div id="loader" class="loader">-->
        <!--    <i class="fa fa-spinner fa-spin"></i> Loading...-->
        <!--</div>-->
    </div>
</div>

<script>
    $(document).ready(function () {
        var client = "{{ $client }}"; // Client from Blade template
        var fetchedStudents = []; // Data globally store karne ke liye taaki real-time re-rendering ho sake

        // Generate dynamic filter rows when a class is selected
        $('.class-checkbox').change(function() {
            var slug = $(this).val();
            var name = $(this).siblings('label').text();
            var safeId = slug.replace(/[^a-zA-Z0-9]/g, '_');

            if ($(this).is(':checked')) {
                var rowHtml = `
                    <div class="row class-filter-row mb-3 align-items-center border-bottom pb-2" data-class-slug="${slug}" id="filter-row-${safeId}">
                        <div class="col-md-2 font-weight-bold text-primary">
                            <i class="fa fa-check-circle mr-1"></i> ${name}
                        </div>
                        <div class="col-md-2">
                            <label class="mb-1 text-muted" style="font-size:12px;">Section</label>
                            <select class="form-control form-control-sm section-select">
                                <option value="ALL">All</option>
                                @foreach (config('constants.SECTIONS', []) as $section)
                                    <option value="{{ is_array($section) ? $section['value'] : $section }}">{{ is_array($section) ? $section['label'] : $section }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="mb-1 text-muted" style="font-size:12px;">Medium</label>
                            <select class="form-control form-control-sm medium-select">
                                <option value="ALL">All</option>
                                @foreach (config('constants.MEDIUM', []) as $med)
                                    <option value="{{ is_array($med) ? $med['value'] : $med }}">{{ is_array($med) ? $med['label'] : $med }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="mb-1 text-muted" style="font-size:12px;">Stream</label>
                            <select class="form-control form-control-sm stream-select">
                                <option value="ALL">All</option>
                                @foreach (config('constants.STREAM', []) as $str)
                                    <option value="{{ is_array($str) ? $str['value'] : $str }}">{{ is_array($str) ? $str['label'] : $str }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="mb-1 text-muted" style="font-size:12px;">Side</label>
                            <select class="form-control form-control-sm side-select">
                                <option value="ALL">All</option>
                                @foreach (config('constants.SIDE', []) as $sd)
                                    <option value="{{ is_array($sd) ? $sd['value'] : $sd }}">{{ is_array($sd) ? $sd['label'] : $sd }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="mb-1 text-muted" style="font-size:12px;">Gender</label>
                            <select class="form-control form-control-sm gender-select">
                                <option value="ALL">Mix (Both)</option>
                                <option value="M">Boys Only</option>
                                <option value="F">Girls Only</option>
                            </select>
                        </div>
                    </div>
                `;
                $('#dynamic-class-filters').append(rowHtml).fadeIn(200);
            } else {
                $('#filter-row-' + safeId).remove();
                if($('.class-filter-row').length === 0) {
                    $('#dynamic-class-filters').fadeOut(200);
                }
            }
        });

        // Generate dynamic room capacity inputs based on number of rooms specified
        function generateRoomInputs() {
            let numRooms = parseInt($('#num_rooms').val()) || 1;
            let defaultCap = parseInt($('#default_capacity').val()) || 40;
            let container = $('#room_capacities_container');
            container.empty();
            for(let i = 1; i <= numRooms; i++) {
                container.append(`
                    <div class="col-md-2 form-group mb-2">
                        <label style="font-size:12px;" class="font-weight-bold">Room ${i} Strength</label>
                        <input type="number" class="form-control form-control-sm room-capacity" data-room="${i}" value="${defaultCap}" min="1">
                    </div>
                `);
            }
            renderSeatingArrangement(); // Render function taaki blank na rahe
        }
        $('#num_rooms, #default_capacity').on('change', generateRoomInputs);
        generateRoomInputs(); // Initial call on load

        // Jab bhi koi room ki capacity manual change karega ya columns, immediately shift kar dega
        $(document).on('input', '.room-capacity', function() {
            renderSeatingArrangement();
        });
        $('#columns').on('input', function() {
            renderSeatingArrangement();
        });

        function renderSeatingArrangement() {
            if (!fetchedStudents || fetchedStudents.length === 0) {
                return;
            }

            var columns = parseInt($('#columns').val()) || 4;
            var roomCapacities = [];
            $('.room-capacity').each(function() {
                roomCapacities.push(parseInt($(this).val()) || 0);
            });

            var defaultCap = parseInt($('#default_capacity').val()) || 40;
            if (defaultCap <= 0) defaultCap = 40;
            var totalCapacity = roomCapacities.reduce((a, b) => a + b, 0);

            // Auto-expand rooms: Agar students zyada hain aur capacity kam hai, naye rooms automatic add karega
            while (totalCapacity < fetchedStudents.length) {
                roomCapacities.push(defaultCap);
                totalCapacity += defaultCap;

                let newRoomNum = roomCapacities.length;
                $('#room_capacities_container').append(`
                    <div class="col-md-2 form-group mb-2">
                        <label style="font-size:12px;" class="font-weight-bold">Room ${newRoomNum} Strength</label>
                        <input type="number" class="form-control form-control-sm room-capacity" data-room="${newRoomNum}" value="${defaultCap}" min="1">
                    </div>
                `);
                $('#num_rooms').val(newRoomNum); // counter update
            }

            $("#deskSlipsContainer").empty();
            var roomHtml = '';
            var currentRoomIndex = 0;
            var studentsInCurrentRoom = 0;

            $.each(fetchedStudents, function (index, student) {
                if (studentsInCurrentRoom === 0) {
                    roomHtml += `<div class="room-container">
                                    <h4 class="text-center mb-3">Room ${currentRoomIndex + 1}</h4>
                                    <div class="seating-grid" style="display: grid; grid-template-columns: repeat(${columns}, 1fr); gap: 15px; margin-bottom: 30px;">`;
                }
                var deskSlip = `
                    <div class="desk-slip" style="width: 100%;">
                        <h5>${ titleCase(student.name || '') }</h5>
                        <p><strong>Class:</strong> ${student.class} ${student.section || ''}</p>
                        <p><strong>C.U.I.D:</strong> ${student.roll_no} &nbsp;&nbsp;&nbsp;&nbsp;<strong>Roll. No.:</strong> ${student.class_roll_no || ''}</p>
                        <p><strong>Gender:</strong> ${ titleCase(student.gender || 'N/A') } &nbsp;&nbsp;&nbsp;&nbsp;<strong>Side.:</strong> ${student.side || 'N/A'}</p>
                        <p><strong>Father's Name:</strong> ${ titleCase(student.father_name || '')}</p>
                    </div>
                `;
                roomHtml += deskSlip;
                studentsInCurrentRoom++;

                if (studentsInCurrentRoom >= roomCapacities[currentRoomIndex]) {
                    roomHtml += `</div></div>`; // Close current room
                    currentRoomIndex++;
                    studentsInCurrentRoom = 0;
                }
            });

            if (studentsInCurrentRoom > 0 && studentsInCurrentRoom < roomCapacities[currentRoomIndex]) {
                roomHtml += `</div></div>`;
            }

            $("#deskSlipsContainer").append(roomHtml);
        }

        // Function to fetch and display student data
        function fetchStudentData() {
            var classFilters = [];
            var classes = [];

            $('.class-filter-row').each(function() {
                var cSlug = $(this).data('class-slug');
                classes.push(cSlug); // Fallback ke liye
                classFilters.push({
                    class_slug: cSlug,
                    section: $(this).find('.section-select').val(),
                    medium: $(this).find('.medium-select').val(),
                    stream: $(this).find('.stream-select').val(),
                    side: $(this).find('.side-select').val(),
                    gender: $(this).find('.gender-select').val()
                });
            });

            if (classFilters.length === 0) {
                toastr.warning("Please select at least one class by clicking on the class badges.");
                return;
            }

            $("#loader").show();

            // AJAX request to fetch student data with filters
            $.ajax({
                url: "/" + client + "/MixSeatingArrangement",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    class_filters: classFilters, // Naya detailed array
                    classes: classes // Backend fallback ke liye purana array
                },
                beforeSend: function () {
                    $("#loader").show(); // Show loader
                    $("#deskSlipsContainer").empty();
                },
                success: function (response) {
                    $("#loader").hide(); // Hide loader
                    $("#totalStudents").text("Total Students Found: " + response.length);

                    if (response.length > 0) {
                        fetchedStudents = response;
                        renderSeatingArrangement(); // Client-side real-time rendering call karega
                    } else {
                        fetchedStudents = [];
                        $("#deskSlipsContainer").empty().append("<p>No students found for the selected criteria.</p>");
                    }
                },
                error: function (xhr) {
                    toastr.error("An error occurred while fetching data.", 'Error');
                    $("#loader").hide(); // Hide loader on error
                }
            });
        }

        // Bind fetchStudentData function to the "Search" button
        $('#searchButton').click(function () {
            fetchStudentData();
        });

        // Print Button functionality
        $('#printButton').click(function () {
            window.print();
        });

        function titleCase(str) {
              if(!str) return '';
              return str.toLowerCase().replace(/\b\w/g, char => char.toUpperCase());
            }
    });
</script>
@endsection
