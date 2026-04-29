@extends('layouts.dashboardapp')

@section('content')

@php
    // Consolidating session logic (Keep your existing @php block or use this cleaned version)
    $vars = ['attendance', 'totalLeaveCount', 'totalWorkingCount', 'totalHolidayCount', 'totalHalfDayCount', 
             'totalFullDayCount', 'totalFullDayWithSunCount', 'selectedMonth', 'selectedEmpid', 
             'selectedCutFullLeave', 'selectedCutHalfLeave', 'salSlip', 'selectedStaff', 'school', 
             'salarySheets', 'totalPaybleSalaryForMonth', 'totalSalaryOfAllEmployee'];
    
    foreach($vars as $var) {
        $$var = session($var) ?? ($$var ?? null);
    }
    $cutSalaryOptions = config('constants.CUT_SALARY_OPTIONS', []);
@endphp

<style>
    /* Modern Styling Overrides */
    .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); margin-bottom: 1.5rem; border-radius: 10px; }
    .card-header { background-color: #fff; border-bottom: 1px solid #f0f0f0; font-weight: bold; padding: 1rem 1.25rem; }
    .stat-card { text-align: center; padding: 15px; border-radius: 8px; border: 1px solid #eef0f2; }
    .stat-number { display: block; font-size: 1.5rem; font-weight: 700; color: #333; }
    .stat-label { font-size: 0.8rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; }
    
    .table thead th { background-color: #f8f9fa; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; color: #495057; border-top: none; }
    .table-hover tbody tr:hover { background-color: rgba(29, 220, 194, 0.05); }
    
    .bg-green { background-color: #d4edda !important; }
    .bg-red { background-color: #f8d7da !important; }
    .custom-badge-success { background-color: #127429; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
    
    .btn-generate { background-color: #1DDCC2; border-color: #1DDCC2; color: white; font-weight: 600; transition: all 0.3s; }
    .btn-generate:hover { background-color: #16b5a0; color: white; transform: translateY(-1px); }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-blue mb-0">Staff Salary Management</h4>
        @if(isset($salarySheets) && $selectedEmpid === 'ALL')
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="printAll()">
                <i class="fa fa-print"></i> Print Full Sheet
            </button>
        @endif
    </div>

    @if(session('message'))
        <div class="alert alert-success border-0 shadow-sm">
            {{ session('message') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ url("{$client}/getAttendanceByMonth") }}">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="small font-weight-bold">Employee Name/ID</label>
                        <select name="empid" class="form-control select2">
                            <option value='ALL' {{ $selectedEmpid == 'ALL' ? 'selected' : '' }}>All Employees</option>
                            @foreach($staffs as $staff)
                                <option value='{{ $staff->staff_id}}' {{ $selectedEmpid == $staff->staff_id ? 'selected' : '' }}>
                                    {{ $staff->staff_id}} - {{getFullName($staff->first_name ?? '' ,$staff->middle_name ?? '' ,$staff->last_name ?? '')}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="small font-weight-bold">Select Month</label>
                        <select name="month" class="form-control">
                            @foreach($months as $month)
                                <option value='{{$month['value']}}' {{ $selectedMonth == $month['value'] ? 'selected' : '' }}>{{$month['label']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="small font-weight-bold">Cut Salary Full/Half</label>
                        <div class="input-group">
                            <select name="full_day_cut_salary" class="form-control">
                                @foreach($cutSalaryOptions as $option)
                                    <option value='{{$option['value']}}' {{ $selectedCutFullLeave == $option['value'] ? 'selected' : '' }}>{{$option['label']}}</option>
                                @endforeach
                            </select>
                            <select name="half_day_cut_salary" class="form-control">
                                @foreach($cutSalaryOptions as $option)
                                    <option value='{{$option['value']}}' {{ $selectedCutHalfLeave == $option['value'] ? 'selected' : '' }}>{{$option['label']}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="small font-weight-bold">Allowed Leave (F/H)</label>
                        <div class="input-group">
                            <input type='number' value="{{$selectedConsdFullLeave}}" name='ConsdFullLeave' class="form-control" placeholder="Full">
                            <input type='number' name="ConsdHalfLeave" value="{{$selectedConsdHalfLeave}}" class="form-control" placeholder="Half">
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <button type="submit" class="btn btn-generate px-4">Generate Salary Sheet</button>
                    @if(isset($attendance) && $selectedEmpid !== 'ALL')
                        <button type="button" class="btn btn-info ml-2" data-toggle="modal" data-target="#myModal">Preview Slip</button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if(isset($attendance) && $selectedEmpid !== 'ALL')
    <div class="row mb-4">
        @php
            $stats = [
                ['Leaves', $totalLeaveCount, 'bg-light'],
                ['Working Days', $totalWorkingCount, 'bg-light'],
                ['Holidays', $totalHolidayCount, 'bg-light'],
                ['Full Days', $totalFullDayCount, 'bg-light'],
                ['Half Days', $totalHalfDayCount, 'bg-light']
            ];
        @endphp
        @foreach($stats as $stat)
        <div class="col">
            <div class="card stat-card shadow-sm h-100">
                <span class="stat-label">{{ $stat[0] }}</span>
                <span class="stat-number">{{ $stat[1] }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header">Attendance Log</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Sr.</th>
                        <th>Date</th>
                        <th>In/Out Time</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Day Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendance as $obj)
                    <tr class="{{ getStatusBootstrapClass($obj['status']) }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $obj['date'] }}</td>
                        <td><small>{{ $obj['intime'] }} - {{ $obj['outtime'] }}</small></td>
                        <td>{{ $obj['duration'] }}</td>
                        <td><span class="badge badge-pill badge-light border">{{ $obj['status'] }}</span></td>
                        <td>{{ $obj['day_status'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    @if(isset($salarySheets) && $selectedEmpid === 'ALL')
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0 text-success">Employee Payroll Summary</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="prinAlltableContent">
                <thead>
                    <tr>
                        <th>Staff Info</th>
                        <th>Base Salary</th>
                        <th>Daily Rate</th>
                        <th>Allowances (F/H)</th>
                        <th>Deductions (F/H)</th>
                        <th class="text-right">Net Payable</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($salarySheets as $salSheet)
                        @if ($salSheet->staff)
                        <tr>
                            <td>
                                <strong>{{ getFullName($salSheet->staff->first_name, $salSheet->staff->middle_name, $salSheet->staff->last_name ) }}</strong><br>
                                <small class="text-muted">ID: {{ $salSheet->staff->staff_id }}</small>
                            </td>
                            <td>₹{{ number_format($salSheet->staff->salary, 2) }}</td>
                            <td>₹{{ number_format($salSheet->per_day_salary, 2) }}</td>
                            <td>
                                <div class="small">F: ₹{{ number_format($salSheet->considerable_full_days_salary, 2) }}</div>
                                <div class="small">H: ₹{{ number_format($salSheet->considerable_half_days_salary, 2) }}</div>
                            </td>
                            <td>
                                <div class="small text-danger">F: -₹{{ number_format($salSheet->cut_salary_for_full_days, 2) }}</div>
                                <div class="small text-danger">H: -₹{{ number_format($salSheet->cut_salary_for_half_days, 2) }}</div>
                            </td>
                            <td class="text-right">
                                <span class="h6 font-weight-bold text-dark">₹{{ number_format($salSheet->total_pay_salary, 2) }}</span>
                            </td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
                <tfoot class="bg-light font-weight-bold">
                    <tr>
                        <td colspan="2">Payroll Summary:</td>
                        <td colspan="2" class="text-muted small">Total Base: ₹{{ number_format($totalSalaryOfAllEmployee, 2) }}</td>
                        <td class="text-danger small">Total Deducted: ₹{{ number_format($totalSalaryOfAllEmployee - $totalPaybleSalaryForMonth, 2) }}</td>
                        <td class="text-right text-success h5">Total: ₹{{ number_format($totalPaybleSalaryForMonth, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @endif
</div>

@endsection