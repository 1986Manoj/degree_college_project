@extends('layouts.dashboardapp')


@section('content')

@php

    $msg                              = request('msg', null);
    $selectedStaffSchoolTimingSetting = session('selectedStaffSchoolTimingSetting') ?? null;
    $selectedSession                  = $selectedStaffSchoolTimingSetting ? $selectedStaffSchoolTimingSetting ->session : '';
    $selectedseason                   =  $selectedStaffSchoolTimingSetting ? $selectedStaffSchoolTimingSetting ->season : '';
@endphp

<div class="row">

     <div class="col-md-12">


<div class="clearfix">
    <div class="pull-left">
        <h4 class="text-blue h4">Staff School Timing Setting</h4>
    </div>
</div>

@if(session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif
<form method="POST" action="{{ url("{$client}/add_staff_school_timing_setting") }}">
    @csrf

    <!----------------------School Info ------------------------------->
    <div class="clearfix">
        <div class="pull-left">
            @if( request('msg'))
                <h6 class="text-green h6">
                    {{'New Fees Setting saved successfully.'}}
                </h6>
            @endif
        </div>
    </div>
    <div class="row">

    		<div class="col-md-6 col-sm-12">
			<div class="form-group">
				<label>Session</label>
                   <select name="session" class="form-control">
                    @foreach($sessions as $session)
                    <option value='{{$session['value']}}' {{ $selectedSession == $session['value'] ? 'selected' : '' }}>{{$session['label']}}</option>
                    @endforeach
                </select>
                @error('session')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>

        <div class="col-md-6 col-sm-12">
			<div class="form-group">
				<label>Season</label>
                   <select name="season" class="form-control">
                    @foreach($seasons as $season)
                    <option value='{{$season['value']}}' {{ $selectedseason == $season['value'] ? 'selected' : '' }}>{{$season['label']}}</option>
                    @endforeach
                </select>
                @error('season')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
	</div>

     <div class="row">
     <div class="col-md-6 col-sm-12">
			<div class="form-group">
				<label>Start Date</label>
                <input type="date" name="start_date" value="{{$selectedStaffSchoolTimingSetting ? $selectedStaffSchoolTimingSetting->start_date : ''}}" required class="form-control">
            </div>
		</div>
        <div class="col-md-6 col-sm-12">
			<div class="form-group">
				<label>Start Date</label>
                <input type="date" name="end_date" value="{{$selectedStaffSchoolTimingSetting ? $selectedStaffSchoolTimingSetting->end_date : ''}}" required class="form-control">
            </div>
		</div>
	</div>

    <div class="row">
        <div class="col-md-4 col-sm-12">
               <div class="form-group">
                   <label>Start Time</label>
                   <input type="time" name="start_time" value="{{$selectedStaffSchoolTimingSetting ? $selectedStaffSchoolTimingSetting->start_time : ''}}" required class="form-control">
               </div>
           </div>
           <div class="col-md-4 col-sm-12">
               <div class="form-group">
                   <label>End Time</label>
                   <input type="time" name="end_time" value="{{$selectedStaffSchoolTimingSetting ? $selectedStaffSchoolTimingSetting->end_time : ''}}" required class="form-control">
               </div>
           </div>
           <div class="col-md-4 col-sm-12">
            <div class="form-group">
                <label>Relief Time (In Minutes)</label>
                <input type="number" name="relief_time" value="{{$selectedStaffSchoolTimingSetting ? $selectedStaffSchoolTimingSetting->relief_time : ''}}" required class="form-control">
            </div>
        </div>
       </div>

        <div class="row">
            <div class="col-md-3 col-sm-12">
                <div class="form-group">
        <button type="submit" class="btn btn-primary">Submit</button>

                </div>
            </div>
        </div>


</form>


 <!-- Display existing records in a table -->
 <table class="table">
    <thead>
        <tr>
            <th>Session</th>
            <th>Season</th>
            <!-- Add other columns as needed -->
            <th>Start Date</th>
            <th>End Date</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Relief Time</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($staffSchoolTimingSettings as $staffSchoolTimingSetting)
            <tr>
                <td>{{ $staffSchoolTimingSetting->session }}</td>
                <td>{{ $staffSchoolTimingSetting->season }}</td>
                <!-- Add other columns as needed -->
                <td>{{ $staffSchoolTimingSetting->start_date }}</td>
                <td>{{ $staffSchoolTimingSetting->end_date }}</td>
                <td>{{ $staffSchoolTimingSetting->start_time }}</td>
                <td>{{ $staffSchoolTimingSetting->end_time }}</td>
                <td>{{ $staffSchoolTimingSetting->relief_time }} Min</td>
                <td> <a href="{{ route('search_staff_school_timing_setting', ['id' => $staffSchoolTimingSetting->id, 'client' => $client]) }}">
                    <i class="icon-copy fa fa-edit" aria-hidden="true"></i> Edit
                </a>
            </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
</div>

@endsection

