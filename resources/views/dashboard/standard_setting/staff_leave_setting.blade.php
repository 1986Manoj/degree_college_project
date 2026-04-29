@extends('layouts.dashboardapp')


@section('content')

@php
    $selectedSession = request('selected_session', null);
    $msg             = request('msg', null);
@endphp

<div class="row">

     <div class="col-md-12">


<div class="clearfix">
    <div class="pull-left">
        <h4 class="text-blue h4">Staff Leave Setting</h4>
    </div>
</div>
<form method="POST" action="{{ url("{$client}/add_staff_leave_setting") }}">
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

    		<div class="col-md-12 col-sm-12">
			<div class="form-group">
				<label>Session</label>
                   <select name="session" class="form-control">
                    @foreach($sessions as $session)
                    <option value='{{$session['value']}}' {{ ($staffLeaveSetting && $staffLeaveSetting->session == $session['value']) ? 'selected' : '' }}>{{$session['label']}}</option>
                    @endforeach
                </select>
                @error('session')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
	</div>

     <div class="row">
     <div class="col-md-12 col-sm-12">
			<div class="form-group">
				<label>Allow Full Day's Leave Per Month</label>
                <input type="number" name="allowed_full_day_per_month_leave" value="{{ $staffLeaveSetting ? $staffLeaveSetting->allowed_full_day_per_month_leave : '' }}" required class="form-control">
            </div>
		</div>
	</div>

    <div class="row">
        <div class="col-md-12 col-sm-12">
               <div class="form-group">
                   <label>Allow Half Day's Leave Per Month</label>
                   <input type="number" name="allowed_half_day_per_month_leave" value="{{ $staffLeaveSetting ? $staffLeaveSetting->allowed_half_day_per_month_leave : '' }}" required class="form-control">
               </div>
           </div>
    </div>

    <div class="row">
        <div class="col-md-12 col-sm-12">
               <div class="form-group">
                   <label>Allow Max Considerable Leave's</label>
                   <input type="number" name="allowed_considerable_leave" value="{{ $staffLeaveSetting ? $staffLeaveSetting->allowed_considerable_leave : '' }}" required class="form-control">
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
</div>
</div>

@endsection

