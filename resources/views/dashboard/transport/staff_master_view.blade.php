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
        <h4 class="text-blue h4">Driver Master View</h4>
    </div>
</div>
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table hover data-table-export nowrap" data-order='[[1, "asc"]]' data-page-length="100">
    <thead>
        <tr>
            {{-- <th class="table-plus datatable-nosort">Sr. No.</th> --}}
            <th>Staff Id</th>
            <th>Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @php $counter = 1 @endphp
        @foreach($staffs as $staff)
        <tr>
            {{-- <td class="table-plus">{{ $counter++ }}</td> --}}
            <td>{{ $staff->staff_id }}</td>
           
           
              <td>
                 <!--<a href="{{ url($client . '/staff') }}/{{ $staff->pic }}">-->
                    <table style="border-collapse: collapse; border: none; width: 100%;">
                        <tr>
                            <td style="border: none;">
                                <img src="{{ $staff->pic ? asset($staff->pic) : asset('pics/profile.jpg') }}" alt="" style="border-radius: 50%;" height="50" width="30">
                            </td>
                            <td style="border: none;">
                                {{ getFullName($staff->first_name, $staff->middle_name, $staff->last_name) }}
                            </td>
                        </tr>
                    </table>
                <!--</a>-->
            </td>
            
            <td>{{$staff->contact_no }}</td>
            <td>{{ $staff->email }}</td>
            <td>{{ $staff->gender === 'M' ? 'Male' : 'Female' }}</td>
             <td class="wrap-text">{{ $staff->address }}</td>
            <td>
                <div class="dropdown">
                    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <i class="dw dw-more"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                        <a class="dropdown-item" href="{{ url($client . '/staff') }}/{{ $staff->staff_id }}"><i class="dw dw-eye"></i> View</a>
                        <form action="{{ route('staff.destroy', ['client' => $client, 'id' => $staff->id]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this staff member?');" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item"><i class="icon-copy dw dw-delete-3"></i> Delete</button>
                        </form>
                        <a class="dropdown-item" href="{{ route('generateStaffICard', ['client' => $client, 'staff' => $staff->id]) }}">
                            <i class="icon-copy dw dw-id-card2"></i> I Card
                        </a>
                    </div>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>
</div>


@endsection

