

@php
    $selectedSession = request('selected_session', null);
    $selectedMedium  = request('selected_medium', null);
    $selectedSide    = request('selected_side', null);
    $selectedClass   = request('selected_class', null);
    $msg             = request('msg', null);
@endphp

<div class="row">

     <div class="col-md-12">


<div class="clearfix">
    <div class="pull-left">
        <h4 class="text-blue h4">Add New Fees</h4>
    </div>
</div>
<form method="POST" action="{{ url("{$client}/feessetup") }}">
    @csrf

    <!----------------------School Info ------------------------------->
    <div class="clearfix">
        <div class="pull-left">
            @if( request('msg') && $msg === 'ADD')
                <h6 class="text-green h6">
                    {{'New Fees Setting saved successfully.'}}
                </h6>
            @endif
            @if(request('msg') &&  $msg === 'FAIL')
                <h6 class="h6" style="color: red;">
                    {{'Fees Setting for the specified session already exists. No new Fees Setting was saved.'}}
                </h6>
            @endif
             @if(request('msg') &&  $msg === 'DELETE')
                <h6 class="h6" style="color: red;">
                    {{'Fees Setting delete successfully.'}}
                </h6>
            @endif
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 col-sm-3">
			<div class="form-group">
				<label>Fees Name *</label>
                <input type="text" name="fees_name"  required class="form-control">
            </div>
		</div>
    		<div class="col-md-4 col-sm-12">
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

        <div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>For Students</label>
                <select name="for_student" class="form-control" >
                @foreach(config('constants.FOR_STUDENTS', []) as $student)
                <option value='{{$student['value']}}' >{{$student['label']}}</option>
                @endforeach
                </select>

                @error('for_student')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
    </div>
<div class="row">
       	<div class="col-md-6 col-sm-6">
			<div class="form-group">
				<label>class</label>
                <select name="calsses" class="selectpicker form-control" data-size="5" data-style="btn-outline-secondary" multiple data-actions-box="true" data-max-options="12">
                @foreach($schoolclasses as $class)
                <option value='{{$class->id}}' {{ $selectedClass == $class->id ? 'selected' : '' }}>{{$class->class_name}}</option>
                @endforeach
                </select>

                @error('class')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>

        <div class="col-md-6 col-sm-6">
			<div class="form-group">
				<label>Form Months</label>
                <select name="for_months" class="selectpicker form-control" data-size="5" data-style="btn-outline-secondary" multiple data-actions-box="true" data-max-options="12">
                @foreach(config('constants.MONTHS', []) as $month)
                <option value='{{$month['value']}}' >{{$month['label']}}</option>
                @endforeach
                </select>

                @error('for_months')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>

        

	</div>




        <div class="row">
            <div class="col-md-3 col-sm-12">
                <div class="form-group">
        <button type="submit" class="btn btn-primary">Add Fees Setting</button>

                </div>
            </div>
        </div>


</form>
</div>
</div>

        @if($feesSetups->isEmpty())
            <p>No Fees Setups found.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>School Class ID</th>
                        <th>Medium</th>
                        <th>Side</th>
                        <th>Fees Name</th>
                        <th>General Fees</th>
                        <th>Staff Fees</th>
                        <th>Phys Hand Fees</th>
                        <th>Sibling Fees</th>
                        <th>Session</th>
                        <th>Actions</th> <!-- Add a column for actions -->
                    </tr>
                </thead>
                <tbody>
                    @foreach($feesSetups as $feesSetup)
                        <tr>
                            <td>{{ $feesSetup->schoolClass->class_name }}</td>
                            <td>{{ $feesSetup->medium }}</td>
                            <td>{{ $feesSetup->side }}</td>
                            <td>{{ $feesSetup->fees_name }}</td>
                            <td>{{ $feesSetup->general_fees }}</td>
                            <td>{{ $feesSetup->staff_fees }}</td>
                            <td>{{ $feesSetup->phy_hand_fees }}</td>
                            <td>{{ $feesSetup->sibling_fees }}</td>
                            <td>{{ $feesSetup->session }}</td>
                            <td>
                                <form action="{{ route('feessetup.destroy', ['client' => $client, 'feessetup' => $feesSetup->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#confirmationModal{{ $feesSetup->id }}">
                                        Delete
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="confirmationModal{{ $feesSetup->id }}" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel{{ $feesSetup->id }}" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="confirmationModalLabel{{ $feesSetup->id }}">Confirmation</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to delete this record?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif


