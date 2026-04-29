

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
        <h4 class="text-blue h4">Fees Settingg</h4>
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

    		<div class="col-md-3 col-sm-12">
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

       	<div class="col-md-3 col-sm-12">
			<div class="form-group">
				<label>class</label>
                <select name="classes" class="selectpicker form-control" data-size="5" data-style="btn-outline-secondary" multiple data-actions-box="true" data-max-options="18">
                @foreach($schoolclasses as $class)
                <option value='{{$class->id}}'>{{$class->class_name}}</option>
                @endforeach
                </select>

                @error('class')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>

        <div class="col-md-3 col-sm-12">
			<div class="form-group">
				<label>Medium</label>
			    <select name="medium" class="form-control">
                    @foreach($mediums as $medium)
                    <option value='{{$medium['value']}}' {{ $selectedMedium == $medium['value'] ? 'selected' : '' }}>{{$medium['label']}}</option>
                    @endforeach
                </select>
			</div>
		</div>
        <div class="col-md-3 col-sm-12">
			<div class="form-group">
				<label>Side</label>
			    <select name="side" class="form-control">
                    @foreach($sides as $side)
                    <option value='{{$side['value']}}' {{ $selectedSide == $medium['value'] ? 'selected' : '' }}>{{$side['label']}}</option>
                    @endforeach

                </select>
			</div>
		</div>
	</div>
    <div class="clearfix">
        <div class="pull-left">
            <h6 class="text-blue h6">Fees</h6>
        </div>
    </div>
     <div class="row">
             <div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>Fees Types</label>
			    <select name="fees_name" class="form-control">
                    @foreach($feestypes as $fees)
                    <option value='{{$fees->fees_slug}}'>{{$fees->fees_name}}</option>
                    @endforeach
                </select>
			</div>
		</div>
     <div class="col-md-2 col-sm-12">
			<div class="form-group">
				<label>General</label>

            <div class="input-group"> <!-- Use input-group for proper styling with Bootstrap -->
                <div class="input-group-prepend">
                    <span class="input-group-text">₹</span>
                </div>
                <input type="number" name="general_fees" required class="form-control">
            </div>

         @error('general_fees')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>

        <div class="col-md-2 col-sm-12">
			<div class="form-group">
				<label>Staff</label>
              <div class="input-group"> <!-- Use input-group for proper styling with Bootstrap -->
                <div class="input-group-prepend">
                    <span class="input-group-text">₹</span>
                </div>
                <input type="number" name="staff_fees" required class="form-control">
              </div>
                @error('staff_fees')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
        <div class="col-md-2 col-sm-12">
			<div class="form-group">
				<label>Phy Handi</label>
               <div class="input-group"> <!-- Use input-group for proper styling with Bootstrap -->
                <div class="input-group-prepend">
                    <span class="input-group-text">₹</span>
                </div>
                <input type="number" name="phy_hand_fees" required  class="form-control">
                </div>
                @error('phy_hand_fees')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
        <div class="col-md-2 col-sm-12">
			<div class="form-group">
				<label>Sibling</label>
            <div class="input-group"> <!-- Use input-group for proper styling with Bootstrap -->
                <div class="input-group-prepend">
                    <span class="input-group-text">₹</span>
                </div>
                <input type="number" name="sibling_fees"  required class="form-control">
            </div>
                @error('sibling_fees')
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


