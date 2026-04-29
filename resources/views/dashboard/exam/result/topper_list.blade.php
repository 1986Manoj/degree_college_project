@extends('layouts.dashboardapp')

@section('content')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #topperList, #topperList * {
            visibility: visible;
        }
        #topperList {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none;
        }
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-blue h4">Topper List</h4>
            <button onclick="window.print()" class="btn btn-primary no-print">Print List</button>
        </div>

        <div class="card" id="topperList">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th>Rank</th>
                            <th>Roll No</th>
                            <th>Name</th>
                            <th>Father's Name</th>
                            <th>Total Marks (Obt/Max)</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sortedStudents as $student)
                            <tr>
                                <td><strong>{{ $student->rank }}</strong></td>
                                <td>{{ $student->roll_no }}</td>
                                <td>{{ toTitleCase($student->student_full_name) }}</td>
                                <td>Mr. {{ toTitleCase($student->father_name) }}</td>
                                <td>{{ $student->final_total_obt }} / {{ $student->final_total_max }}</td>
                                <td>
                                    @if($student->final_total_max > 0)
                                        {{ number_format(($student->final_total_obt / $student->final_total_max) * 100, 2) }}%
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection