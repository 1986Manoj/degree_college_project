@extends('layouts.dashboardapp')

@section('content')

@php
  $selectedSubject = session('selectedSubject') ?? null;
@endphp

<div class="row">
    <div class="col-md-12">
        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Degree College Subject Management</h4>
            </div>
        </div>

        <form method="POST" action="{{ url("{$client}/add_subject") }}" class="card-box padding-20 mb-30">
            @csrf
            <div class="row">
                <div class="col-md-3 col-sm-12">
                    <div class="form-group">
                        <label>Subject Name</label>
                        <input type="text" value="{{ $selectedSubject ? $selectedSubject->subject_name : ''}}" name="subject_name" required class="form-control">
                        <input type="hidden" value="{{ $selectedSubject ? $selectedSubject->id : ''}}" name="id">
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Subject Code</label>
                        <input type="text" value="{{ $selectedSubject ? $selectedSubject->subject_code : ''}}" name="subject_code" placeholder="e.g. PHY101" required class="form-control">
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Stream</label>
                        <select name="stream" class="form-control" required>
                            <option value="ART" {{ $selectedSubject && $selectedSubject->stream == 'ART' ? 'selected' : '' }}>ART</option>
                            <option value="SCIENCE" {{ $selectedSubject && $selectedSubject->stream == 'SCIENCE' ? 'selected' : '' }}>SCIENCE</option>
                            <option value="COMMERCE" {{ $selectedSubject && $selectedSubject->stream == 'COMMERCE' ? 'selected' : '' }}>COMMERCE</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Subject Type</label>
                        <select name="subject_type" class="form-control" required>
                            <option value="Major" {{ $selectedSubject && $selectedSubject->subject_type == 'Major' ? 'selected' : '' }}>Major</option>
                            <option value="Minor" {{ $selectedSubject && $selectedSubject->subject_type == 'Minor' ? 'selected' : '' }}>Minor</option>
                            <option value="Vocational" {{ $selectedSubject && $selectedSubject->subject_type == 'Vocational' ? 'selected' : '' }}>Vocational</option>
                            <option value="Co-Curricular" {{ $selectedSubject && $selectedSubject->subject_type == 'Co-Curricular' ? 'selected' : '' }}>Co-Curricular</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-1 col-sm-12">
                    <div class="form-group">
                        <label>Practical?</label>
                        <select name="has_practical" class="form-control">
                            <option value="0" {{ $selectedSubject && $selectedSubject->has_practical == 0 ? 'selected' : '' }}>No</option>
                            <option value="1" {{ $selectedSubject && $selectedSubject->has_practical == 1 ? 'selected' : '' }}>Yes</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-2 col-sm-12">
                    <div class="form-group">
                        <label>Credit Hours</label>
                        <input type="number" name="credit_hours" value="{{ $selectedSubject ? $selectedSubject->credit_hours : '4'}}" class="form-control" min="1">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">Save Subject Master</button>
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ url($client.'/subject_panel') }}'">Reset</button>
                </div>
            </div>
        </form>

        <div class="card-box padding-20 mb-30" style="background: #f4f4f4;">
            <div class="row">
                <div class="col-md-3">
                    <label><strong>Search Name/Code:</strong></label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Type to search...">
                </div>
                <div class="col-md-3">
                    <label><strong>Filter by Stream:</strong></label>
                    <select id="streamFilter" class="form-control">
                        <option value="">All Streams</option>
                        <option value="ART">ART</option>
                        <option value="SCIENCE">SCIENCE</option>
                        <option value="COMMERCE">COMMERCE</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label><strong>Filter by Type:</strong></label>
                    <select id="typeFilter" class="form-control">
                        <option value="">All Types</option>
                        <option value="Major">Major</option>
                        <option value="Minor">Minor</option>
                        <option value="Vocational">Vocational</option>
                        <option value="Co-Curricular">Co-Curricular</option>
                    </select>
                </div>
                <div class="col-md-3">
                     <label><strong>Filter by Practical:</strong></label>
                     <select id="practicalFilter" class="form-control">
                        <option value="">All</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="pb-20">
            <table class="table table-striped table-bordered" id="subjectTable">
                <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Stream</th>
                        <th>Type</th>
                        <th>Practical</th>
                        <th>Credits</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @foreach($subjects as $index => $subject)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="s-code">{{ $subject->subject_code }}</td>
                            <td class="s-name">{{ $subject->subject_name }}</td>
                            <td class="s-stream"><span class="badge badge-outline-dark">{{ $subject->stream }}</span></td>
                            <td class="s-type">{{ $subject->subject_type }}</td>
                            <td class="s-prac">{{ $subject->has_practical ? 'Yes' : 'No' }}</td>
                            <td>{{ $subject->credit_hours }}</td>
                            <td>
                                <a href="{{ route('search_subject', ['id' => $subject->id, 'client' => $client]) }}" class="btn btn-sm btn-info">Edit</a>
                                <a href="{{ route('delete_subject', ['id' => $subject->id, 'client' => $client]) }}" onclick="return confirm('Delete this subject?')" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const streamFilter = document.getElementById('streamFilter');
    const typeFilter = document.getElementById('typeFilter');
    const practicalFilter = document.getElementById('practicalFilter');
    const tableRows = document.querySelectorAll('#tableBody tr');

    function filterTable() {
        const searchText = searchInput.value.toLowerCase();
        const selectedStream = streamFilter.value.toLowerCase();
        const selectedType = typeFilter.value.toLowerCase();
        const selectedPrac = practicalFilter.value.toLowerCase();

        tableRows.forEach(row => {
            const name = row.querySelector('.s-name').textContent.toLowerCase();
            const code = row.querySelector('.s-code').textContent.toLowerCase();
            const stream = row.querySelector('.s-stream').textContent.toLowerCase();
            const type = row.querySelector('.s-type').textContent.toLowerCase();
            const prac = row.querySelector('.s-prac').textContent.toLowerCase();

            const matchesSearch = name.includes(searchText) || code.includes(searchText);
            const matchesStream = selectedStream === "" || stream.includes(selectedStream);
            const matchesType = selectedType === "" || type === selectedType;
            const matchesPrac = selectedPrac === "" || prac === selectedPrac;

            if (matchesSearch && matchesStream && matchesType && matchesPrac) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }

    searchInput.addEventListener('keyup', filterTable);
    streamFilter.addEventListener('change', filterTable);
    typeFilter.addEventListener('change', filterTable);
    practicalFilter.addEventListener('change', filterTable);
});
</script>
@endsection
