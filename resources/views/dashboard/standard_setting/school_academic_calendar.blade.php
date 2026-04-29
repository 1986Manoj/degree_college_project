@extends('layouts.dashboardapp')


@section('content')

@php
    $selectedSession = request('selected_session', null);
    $selectedseason  = request('selected_season', null);
    $selectedClasses = [];
    $msg             = request('msg', null);
@endphp

<div class="row">
    <div class="col-md-4 border-right">


<div class="clearfix">
    <div class="pull-left">
        <h4 class="text-blue h4">School Academic Calender Setting</h4>
    </div>
</div>
<form method="POST" action="{{ url("{$client}/add_event_in_academic_calendar") }}">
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

        <div class="col-md-12 col-sm-12">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control">
                @error('title')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8 col-sm-12">
            <div class="form-group">
                <label>Related Pic *</label>
                <input type="file" name="pic" class="form-control" id="logoInput" onchange="previewLogo()">
            </div>
        </div>
        <div class="col-md-2 col-sm-12">
            <div class="form-group">
                <h5>Pic Preview</h5>

                <img src="{{ asset(isset($staff) && $staff->pic ? 'staff/' . $staff->pic : 'old_logo.png') }}" alt="Pic Preview" id="logoPreview" style="max-width: 100%; max-height: 50px;">
                {{-- @else
                <img src="{{ asset( $school->logo ? 'storage/logo/' . $school->logo : 'old_logo.png' ) }}" alt="Logo Preview" id="logoPreview" style="max-width: 100%; max-height: 150px;">
                @endif --}}

            </div>
        </div>


    </div>

    <div class="row">
        <div class="col-md-12 col-sm-12">
               <div class="form-group">
                   <label>Description </label>
                   <input type="text" name="description" required class="form-control">
               </div>
           </div>
       </div>

       <div class="row">
        <div class="col-md-4 col-sm-12">
            <div class="form-group">
                <label>Start Date</label>
                <input type="date" name="start_date" id="start_date" required class="form-control">
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="form-group">
                <label>End Date</label>
                <input type="date" name="end_date" id="end_date" required class="form-control">
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="form-group">
                <label>Total Days</label>
                <input type="number" readonly name="total_days" id="total_days" required class="form-control">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-sm-12">
			<div class="form-group">
				<label>Holiday</label>
                   <select name="holiday" class="form-control">
                    @foreach($yesno as $option)
                    <option value='{{$option['value']}}'>{{$option['label']}}</option>
                    @endforeach
                </select>
			</div>
		</div>

    		<div class="col-md-6 col-sm-12">
			<div class="form-group">
				<label>Valid For</label>
                   <select name="valid_for" class="form-control">
                    @foreach($validfors as $validfor)
                    <option value='{{$validfor['value']}}'>{{$validfor['label']}}</option>
                    @endforeach
                </select>
			</div>
		</div>
    </div>

    <div class="row">
        <div class="col-md-4 col-sm-12">
            <div class="form-group">
                <label>Classes</label>
                <select name="school_class_ids[]" class="form-control" multiple>
                    @foreach($schoolclasses as $class)
                        <option value='{{$class->id}}' {{ in_array($class->id, $selectedClasses) ? 'selected' : '' }}>{{$class->class_name}}</option>
                    @endforeach
                </select>
                @error('school_class_ids')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="form-group">
                <label>Holiday Type</label>
                <select name="holiday_type" class="form-control">
                    <option value=''>Select</option>
                    @foreach($holidays_types as $holiday_type)
                    <option value='{{$holiday_type['value']}}'>{{$holiday_type['label']}}</option>
                    @endforeach
                </select>
                @error('holiday_type')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <div class="form-group">
                <label>Event Type</label>
                <select name="event_type" class="form-control">
                    <option value=''>Select</option>
                    @foreach($events_types as $event_type)
                    <option value='{{$event_type['value']}}'>{{$event_type['label']}}</option>
                    @endforeach
                </select>
                @error('event_type')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

    </div>

        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
        <button type="submit" class="btn btn-primary">Submit</button>

                </div>
            </div>
        </div>


</form>
</div>
<div class="col-md-8">
    <div class="clearfix">
        <div class="pull-left">
            <h4 class="text-blue h4">Academic Calender {{ getSelectedSession() }}</h4>
        </div>
    </div>
    <div class="row">
        @php
            $events = $allDates;
            $data = getSelectedSession();
            list($startYear, $endYear) = explode('-', $data);
            for ($month = 4; $month <= 15; $month += 2) {
                // Calculate the year and month for the first card
                $year1 = intVal(($month - 1) / 12) + ($startYear);
                $currentMonth1 = ($month - 1) % 12 + 1;
                // Create a DateTime object for the first day of the month
                $firstDayOfMonth1 = new DateTime("$year1-" . sprintf('%02d', $currentMonth1) . "-01");
                // Get the day of the week for the first day of the month
                $firstDayOfWeek1 = $firstDayOfMonth1->format('w')+1; // 0 (Sunday) to 6 (Saturday)
                // Calculate the number of days in the current month
                $daysInMonth1 = cal_days_in_month(CAL_GREGORIAN, $currentMonth1, $year1);
                // Calculate the year and month for the second card
                $year2 = intVal(($month) / 12) + $startYear;
                $currentMonth2 = ($month) % 12 + 1;
                // Create a DateTime object for the first day of the month
                $firstDayOfMonth2 = new DateTime("$year2-" . sprintf('%02d', $currentMonth2) . "-01");

                // Get the day of the week for the first day of the month
                $firstDayOfWeek2 = $firstDayOfMonth2->format('w')+1; // 0 (Sunday) to 6 (Saturday)
                // Calculate the number of days in the current month
                $daysInMonth2 = cal_days_in_month(CAL_GREGORIAN, $currentMonth2, $year2);
            @endphp

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        {{ $firstDayOfMonth1->format('F Y') }}
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">Sun</th>
                                    <th scope="col">Mon</th>
                                    <th scope="col">Tue</th>
                                    <th scope="col">Wed</th>
                                    <th scope="col">Thu</th>
                                    <th scope="col">Fri</th>
                                    <th scope="col">Sat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    @for ($i = 1; $i < $firstDayOfWeek1; $i++)
                                        <td></td>
                                    @endfor

                                    @for ($day = 1; $day <= $daysInMonth1; $day++)
                                        @php
                                            $currentDate = "$year1-" . sprintf('%02d', $currentMonth1) . "-" . sprintf('%02d', $day);
                                            $event = $events[$currentDate] ?? null;
                                        @endphp

                                        <td @if($event) style="background-color: red;color:white;" @endif>
                                            <span data-toggle="tooltip" title="{{ $event ?? '' }}">{{ $day }}</span>
                                        </td>

                                        @if (($day + $firstDayOfWeek1 - 1) % 7 == 0)
                                            </tr><tr>
                                        @endif
                                    @endfor

                                    @for ($i = 1; ($daysInMonth1 + $firstDayOfWeek1 - 1 + $i) % 7 != 0; $i++)
                                        <td></td>
                                    @endfor
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        {{ $firstDayOfMonth2->format('F Y') }}
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th scope="col">Sun</th>
                                    <th scope="col">Mon</th>
                                    <th scope="col">Tue</th>
                                    <th scope="col">Wed</th>
                                    <th scope="col">Thu</th>
                                    <th scope="col">Fri</th>
                                    <th scope="col">Sat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    @for ($i = 1; $i < $firstDayOfWeek2; $i++)
                                        <td></td>
                                    @endfor

                                    @for ($day = 1; $day <= $daysInMonth2; $day++)
                                        @php
                                            $currentDate = "$year2-" . sprintf('%02d', $currentMonth2) . "-" . sprintf('%02d', $day);
                                            $event = $events[$currentDate] ?? null;
                                        @endphp

                                        <td @if($event) style="background-color: red;color:white;" @endif>
                                            <span data-toggle="tooltip" title="{{ $event ?? '' }}">{{ $day }}</span>
                                        </td>

                                        @if (($day + $firstDayOfWeek2 - 1) % 7 == 0)
                                            </tr><tr>
                                        @endif
                                    @endfor

                                    @for ($i = 1; ($daysInMonth2 + $firstDayOfWeek2 - 1 + $i) % 7 != 0; $i++)
                                        <td></td>
                                    @endfor
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        @php
            }
        @endphp
    </div>



</div>
</div>





<script>
    function previewLogo() {
          var logoInput = document.getElementById('logoInput');
          var logoPreview = document.getElementById('logoPreview');

          if (logoInput.files && logoInput.files[0]) {
              var reader = new FileReader();

              reader.onload = function (e) {
                  logoPreview.src = e.target.result;
              }

              reader.readAsDataURL(logoInput.files[0]);
          } else {
              // Display the default logo icon when no file is selected
              logoPreview.src = "{{ asset('path-to-default-logo-icon.png') }}";
          }
      }



    // Function to calculate the difference in days
    function calculateDays() {
        var startDate = new Date(document.getElementById("start_date").value);
        var endDate = new Date(document.getElementById("end_date").value);

        // Calculate the difference in milliseconds
        var timeDifference = endDate - startDate;

        // Calculate the number of days
        var daysDifference = Math.floor(timeDifference / (1000 * 60 * 60 * 24));

        // Set total days to 0 if it's negative
        daysDifference = Math.max(0, daysDifference);

        // Update the total days input
        document.getElementById("total_days").value = daysDifference;
    }

    // Attach the calculateDays function to the change event of the date inputs
    document.getElementById("start_date").addEventListener("change", calculateDays);
    document.getElementById("end_date").addEventListener("change", calculateDays);
   </script>
@endsection

