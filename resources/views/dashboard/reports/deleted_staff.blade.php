@extends('layouts.dashboardapp')


@section('content')

<style>
    /* Ensure text wrapping and handle overflow */
    .wrap-text {
        word-wrap: break-word; /* For older browsers */
        overflow-wrap: break-word; /* For newer browsers */
        max-width: 200px; /* Adjust as needed */
        /* Optional: Add text overflow handling if needed */
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Optional: Adjust the width of the address column */
    .address-column {
        max-width: 200px; /* Adjust to fit your layout */
    }
</style>

<div class="row">

     <div class="col-md-12">


<div class="clearfix">
    <div class="pull-left">
        <h4 class="text-blue h4">Deleted Staff List</h4>
    </div>
</div>


<table id="staffTable" class="table table-striped table-bordered">
    <thead>
        <tr>
            {{-- <th class="table-plus datatable-nosort">Sr. No.</th> --}}
            <th>Staff Id</th>
            <th>Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Deleted At</th>
        </tr>
    </thead>
    <tbody>
        @php $counter = 1 @endphp
        @foreach($staffs as $staff)
        <tr>
            {{-- <td class="table-plus">{{ $counter++ }}</td> --}}
            <td>{{ $staff->staff_id }}</td>
            <td>
                {{ getFullName($staff->first_name, $staff->middle_name, $staff->last_name) }}
            </td>
            <td>{{ $staff->contact_no }}</td>
            <td>{{ $staff->email }}</td>
            <td>{{ $staff->gender === 'M' ? 'Male' : 'Female' }}</td>
            <td>{{ $staff->deleted_at_formatted }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>
</div>


<script>
    $(document).ready(function() {
        var client = "{{ $client }}"; // Client from Blade template

        // Initialize DataTable with "destroy" option
        var dataTable = $('#staffTable').DataTable({
            destroy: true,
            searching: true,
            paging: true,
            info: true,
            pageLength: 100,
            ordering: false
        });
    });

</script>


@endsection

