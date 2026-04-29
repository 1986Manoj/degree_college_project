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
                    <h4 class="text-blue h4">Deleted Student List</h4>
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


            </div>

          <div class="table-responsive">
    <div id="recordCount" class="mb-2 font-weight-bold"></div>

    <table id="studentTable" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Class</th>
                <th>Roll No</th>
                <th>Name</th>
                <th>Restore</th>
            </tr>
        </thead>
<tbody>
    @foreach ($students as $key => $student)
        <tr 
            data-class="{{ $student->class }}" 
            data-section="{{ $student->section }}"
        >
            <td>{{ $key + 1 }}</td>
            <td>{{ $student->class }}</td>
            <td>{{ $student->roll_no }}</td>
            <td>{{ $student->student_full_name }}</td>

            <td>
                <form action="{{ route('student.restore', ['client' => $client, 'id' => $student->id]) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm">
                        Restore
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>



    </table>
</div>

        </div>
    </div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        const classFilter = document.getElementById('class');
        const sectionFilter = document.getElementById('section');
        const tableRows = document.querySelectorAll('#studentTable tbody tr');

        function filterTable() {
            const selectedClass = classFilter.value;
            const selectedSection = sectionFilter.value;

            let count = 0;

            tableRows.forEach(row => {
                const rowClass = row.getAttribute('data-class');
                const rowSection = row.getAttribute('data-section');

                let show = true;

                if (selectedClass !== 'ALL' && selectedClass !== rowClass) {
                    show = false;
                }

                if (selectedSection !== 'ALL' && selectedSection !== rowSection) {
                    show = false;
                }

                if (show) {
                    row.style.display = '';
                    count++;
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('recordCount').textContent = 
                `Total Records: ${count}`;
        }

        // When user changes dropdowns
        classFilter.addEventListener('change', filterTable);
        sectionFilter.addEventListener('change', filterTable);

        // Initial count
        filterTable();
    });
</script>

@endsection
