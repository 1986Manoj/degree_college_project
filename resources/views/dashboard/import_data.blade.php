@extends('layouts.dashboardapp')


@section('content')
<div class="row">

     <div class="col-md-12">


<div class="clearfix">
    <div class="pull-left">
        <h4 class="text-blue h4">Import Data</h4>
    </div>
</div>
<form method="POST" action="{{ url("{$client}/upload_import_data") }}" enctype="multipart/form-data">
    @csrf
	<div class="row">
		<div class="col-md-12 col-sm-12">
			<div class="form-group">
				<label>Import File</label>
				<input type="file" name="csv_file" class="form-control" id="csv_file">
			</div>
		</div>
    </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <label>Import Type</label>
                    <select name="import_type" class="form-control">
                        <option value='null'>Select Import Type</option>
                        <option value='student'>Import Student</option>
                        <option value='staff'>Import Staff</option>
                        <option value='fees'>Import Fees</option>
                        <option value='transport'>Import Transport</option>
                        <option value='invenory'>Import Inventory</option>
                        <option value='staff_leave'>Import Staff Leave</option>
                        <option value='student_attandance'>Import Student Attandance</option>
                        <option value='staff_attandance'>Import Staff Attandance</option>
                        <option value='subject'>Import Subjects</option>
                        <option value='result'>Import Result</option>
                    </select>
                    @error('import_type')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

<!----------------------Module Activation ------------------------------->

        <div class="row">
            <div class="col-md-3 col-sm-12">
                <div class="form-group">
        <button type="submit" class="btn btn-primary">Import Data</button>
                </div>
            </div>
        </div>


</form>



</div>
</div>

@if(request('isFileUploaded') === 'YES')
@php
    $data = request('records');
    $commaSeparated = explode(',', $data);
@endphp

<!-- Export Datatable start -->

<div class="card-box mb-30">
    <div class="pd-20">
        <h4 class="text-blue h4">Data Import Result</h4>
    </div>
    <div class="pb-20">
        <table class="table">
            <thead>
                <tr>
                    <th>Row No</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @for($index = 0; $index < count($commaSeparated)-1; $index++)
                @php
                $hashSeparated = explode('#', $commaSeparated[$index]);
                @endphp
                <tr>
                    <td> {{ $hashSeparated[0] }}</td>
                    <td> {{ $hashSeparated[1] === 'D' ? 'Record is allready available.' : $hashSeparated[1] }}</td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>
<!-- Export Datatable End -->
@endif
@endsection

