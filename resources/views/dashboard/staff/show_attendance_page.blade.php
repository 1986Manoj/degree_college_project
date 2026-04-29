@extends('layouts.dashboardapp')


@section('content')

    @php
        $selectedEmpid = session('staff_id') ?? null;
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
                    <h4 class="text-blue h4">Staff Attendance</h4>
                </div>
            </div>

            <!---------------------------------------->
            <form method="POST" action="{{ url("{$client}/showAttendanceByDate") }}">
                @csrf

                <!----------------------School Info ------------------------------->

                <div class="row">
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group">
                            <label>Employee ID*</label>
                            <select name="empid" class="form-control">
                                <option value='ALL' {{ $selectedEmpid == 'ALL' ? 'selected' : '' }}> ALL</option>
                                @foreach ($staffs as $staff)
                                    <option value='{{ $staff->staff_id }}'
                                        {{ $selectedEmpid == $staff->staff_id ? 'selected' : '' }}>{{ $staff->staff_id }}
                                        {{ getFullName($staff->first_name ?? '', $staff->middle_name ?? '', $staff->last_name ?? '') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-12">
                        <div class="form-group">
                            <label>From Date*</label>
                            <input type="date" name="fromDate" value="{{ $fromDate ?? '' }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="form-group">
                            <label>To Date*</label>
                            <input type="date" name="toDate" value="{{ $toDate ?? '' }}" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-12">
                        <div class="form-group">
                            <br>
                            <button type="submit" class="btn btn-primary">Show Attendance</button>
                        </div>
                    </div>
                </div>

            </form>

            <!---------------------------------------->


            @if (session()->has('attendance'))
            <table class="table hover data-table-export nowrap" data-order='[[2, "desc"]]' data-page-length="100">
                <thead>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Date</th>
                            <th>In Time</th>
                            <th>Out Time</th>
                            <th>Duration</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (session('attendance') as $record)
                            <tr>

                                <td>{{ $record['empid'] }}</td>
                                <td>{{ $record['name'] }}</td>
                                <td>{{ $record['date'] }}</td>
                                <td>{{ $record['intime'] }}</td>
                                <td>{{ $record['outtime'] }}</td>
                                <td>{{ $record['duration'] }}</td>
                                <td class="{{ $record['day_status'] === 'Half' ? 'red-bold' : 'green-bold' }}"><b>{{ $record['day_status'] }}</b></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{ session()->forget('attendance') }}
            @else
                <div class="alert alert-info">
                    No attendance records found for the selected criteria.
                </div>
            @endif
        </div>
    </div>


@endsection
