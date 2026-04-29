@extends('layouts.dashboardapp')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-blue h4">Range-wise Attendance Analysis</h4>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card-box p-3 shadow-sm d-flex align-items-center" style="height: 100%;">
                        <div id="chart-radial" style="width: 80px;"></div>
                        <div class="ml-2">
                            <div class="h4 mb-0" id="stat-percentage">0%</div>
                            <small class="text-secondary">Avg. Attendance</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box p-3 shadow-sm text-center">
                        <h4 class="text-info mb-0" id="stat-total-students">0</h4>
                        <small class="text-secondary text-uppercase font-weight-bold">Total Students</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box p-3 shadow-sm text-center">
                        <h4 class="text-success mb-0" id="stat-total-present">0</h4>
                        <small class="text-secondary text-uppercase font-weight-bold" id="present-label">Present</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box p-3 shadow-sm text-center">
                        <h4 class="text-danger mb-0" id="stat-total-absent">0</h4>
                        <small class="text-secondary text-uppercase font-weight-bold" id="absent-label">Absent</small>
                    </div>
                </div>
            </div>

            <div class="card-box mb-30 p-3">
                <form id="attendanceFilterForm">
                    <div class="row">
                        <div class="col-md-3">
                            <label>From Date</label>
                            <input type="date" name="from_date" id="from_date" class="form-control filter-input" value="{{ date('Y-m-01') }}">
                        </div>
                        <div class="col-md-3">
                            <label>To Date</label>
                            <input type="date" name="to_date" id="to_date" class="form-control filter-input" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-2">
                            <label>Class</label>
                            <select name="class" class="form-control filter-input">
                                <option value="ALL">ALL</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->class_slug }}">{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Section</label>
                            <select name="section" class="form-control filter-input">
                                <option value="ALL">ALL</option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section['value'] }}">{{ $section['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <button type="button" id="resetFilters" class="btn btn-secondary btn-block">Reset</button>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-2">
                            <label>Medium</label>
                            <select name="medium" class="form-control filter-input">
                                <option value="ALL">ALL</option>
                                @foreach ($mediums as $medium)
                                    <option value="{{ $medium['value'] }}">{{ $medium['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Stream</label>
                            <select name="stream" class="form-control filter-input">
                                <option value="ALL">ALL</option>
                                @foreach ($streams as $stream)
                                    <option value="{{ $stream['value'] }}">{{ $stream['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Side</label>
                            <select name="side" class="form-control filter-input">
                                <option value="ALL">ALL</option>
                                @foreach ($sides as $side)
                                    <option value="{{ $side['value'] }}">{{ $side['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-box p-3">
                <table class="table table-hover table-bordered" id="attendanceTable">
                    <thead class="bg-light">
                        <tr>
                            <th>Sr. No.</th>
                            <th>Roll No</th>
                            <th>Student Name</th>
                            <th>Class (Sec)</th>
                            <th class="text-center">Working Days</th>
                            <th class="text-center">Present Days</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody id="attendance-data"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize Apex Radial Chart
    var radialOptions = {
        chart: { height: 130, type: 'radialBar' },
        series: [0],
        colors: ['#28a745'],
        plotOptions: { 
            radialBar: { 
                hollow: { size: '50%' },
                dataLabels: { show: false } 
            } 
        }
    };
    var radialChart = new ApexCharts(document.querySelector("#chart-radial"), radialOptions);
    radialChart.render();

    function fetchAttendance() {
        const client = "{{ $client }}";
        const tbody = $('#attendance-data');
        const fromDate = $('#from_date').val();
        const toDate = $('#to_date').val();
        
        let formData = {};
        $('.filter-input').each(function() { 
            formData[$(this).attr('name')] = $(this).val(); 
        });

        $.ajax({
            url: `/${client}/filterStudentAttendance`,
            type: "GET",
            data: formData,
            success: function(response) {
                tbody.empty();
                
                let maxDays = response.max_days;
                let students = response.students;
                
                let totalPresentOverall = 0;
                let presentCountStudents = 0;
                let absentCountStudents = 0;

                // Change labels dynamically if it's a single day or range
                if(fromDate === toDate) {
                    $('#present-label').text('Present Today');
                    $('#absent-label').text('Absent Today');
                } else {
                    $('#present-label').text('Present (At least once)');
                    $('#absent-label').text('Never Present');
                }

                if (students && students.length > 0) {
                    $.each(students, function(i, item) {
                        let presentCount = parseInt(item.present_count);
                        let perc = maxDays > 0 ? ((presentCount / maxDays) * 100).toFixed(1) : 0;
                        
                        totalPresentOverall += presentCount;

                        // Logic for Present/Absent Counters
                        if (presentCount > 0) {
                            presentCountStudents++;
                        } else {
                            absentCountStudents++;
                        }

                        let rowClass = perc < 75 ? 'style="background-color: #fff5f5;"' : '';
                        let statusBadge = perc < 75 ? 'badge-danger' : 'badge-success';

                        tbody.append(`
                            <tr ${rowClass}>
                                <td>${i + 1}</td>
                                <td><strong>${item.roll_no}</strong></td>
                                <td>${item.name}</td>
                                <td>${item.class} (${item.section})</td>
                                <td class="text-center">${maxDays}</td>
                                <td class="text-center text-primary"><strong>${presentCount}</strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="badge ${statusBadge} mr-2">${perc}%</span>
                                        <div class="progress" style="height: 5px; width: 100%;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: ${perc}%"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        `);
                    });

                    // Update Top Stats
                    let totalPossible = students.length * maxDays;
                    let avgPerc = totalPossible > 0 ? ((totalPresentOverall / totalPossible) * 100).toFixed(1) : 0;
                    
                    $('#stat-total-students').text(students.length);
                    $('#stat-total-present').text(presentCountStudents);
                    $('#stat-total-absent').text(absentCountStudents);
                    $('#stat-percentage').text(avgPerc + '%');
                    
                    radialChart.updateSeries([avgPerc]);

                } else {
                    tbody.html('<tr><td colspan="7" class="text-center py-5">No records found for this range.</td></tr>');
                    $('#stat-total-students').text(0);
                    $('#stat-total-present').text(0);
                    $('#stat-total-absent').text(0);
                    $('#stat-percentage').text('0%');
                    radialChart.updateSeries([0]);
                }
            },
            error: function() {
                tbody.html('<tr><td colspan="7" class="text-center text-danger py-5">Error loading data.</td></tr>');
            }
        });
    }

    // Event listeners
    $('.filter-input').on('change', fetchAttendance);
    
    $('#resetFilters').on('click', function() {
        $('#attendanceFilterForm')[0].reset();
        fetchAttendance();
    });

    // Initial load
    fetchAttendance();
});
</script>
@endsection