@extends('layouts.dashboardapp')
@php
    $schoolId = request()->segment(3);
    $school   = request('school', null);
@endphp

@section('content')
<div class="row">
    <div class="col-md-2 border-right">

        @if($schools->isEmpty())
        <p>No schools found.</p>
    @else
        <div class="row">
            @foreach($schools as $schoolObj)
                <div class="col-md-12 mb-3">

                    <a href="{{ route('schools.show', ['client' => $client,'school' => $schoolObj->id]) }}" class="card-link">
                        <div class="card d-flex flex-row" style="{{ $schoolId == $schoolObj->id ? 'background-color:#F4F6E7;' : 'background-color:white;' }}">
                        <div class="card-img" style="width: 80px;">
                            <!-- Display Logo here -->
                            <img src="{{ asset($schoolObj->logo) }}" alt="{{ $schoolObj->school_name }}" class="img-fluid" style="margin-top: 25px;">
                            <p class="card-text {{ $schoolObj->school_status == 'ACTIVE' ? 'active-status' : 'inactive-status' }}" style="margin-left:5px;">
                                {{ $schoolObj->school_status }}
                            </p>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $schoolObj->school_name }}</h5>
                            <p class="card-text">{{ $schoolObj->city }}, {{ $schoolObj->state }}</p>
                            <!-- Add more information as needed -->
                        </div>
                    </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif

     </div>


     <div class="col-md-10">

        @yield('content_right')



<div class="clearfix">
    <div class="pull-left">
        <h4 class="text-blue h4">Add School</h4>
    </div>
</div>
<form method="POST" action="{{ url("{$client}/schools") }}" enctype="multipart/form-data">
    @csrf
    <!----------------------School Info ------------------------------->
    <div class="clearfix">
        <div class="pull-left">
            <h6 class="text-blue h6">School Info</h6>
        </div>
    </div>
    <div class="row">
		<div class="col-md-8 col-sm-10">
			<div class="form-group">
				<label>School Name</label>
				<input type="text" name="school_name" value="{{$school->school_name ?? '' }}" class="form-control">
                @error('school_name')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
        <div class="col-md-2 col-sm-12">
			<div class="form-group">
				<label>Short Name</label>
				<input type="text" name="short_name" value="{{$school->short_name ?? '' }}" class="form-control">
                @error('short_name')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
        <div class="col-md-2 col-sm-12">
			<div class="form-group">
				<label>School Have Two Names ?</label>
                <select name="is_school_have_primary_senior_names" class="form-control">
                    <option value="NO" {{ $school && $school->is_school_have_primary_senior_names == 'NO'  ? 'selected' : '' }}>No</option>
                    <option value="YES" {{ $school && $school->is_school_have_primary_senior_names == 'YES' ? 'selected' : '' }}>Yes</option>
                </select>
			</div>
		</div>
	</div>

    <div class="row">
		<div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>Address</label>
				<input type="text" name="address"  value="{{$school->address ?? '' }}" class="form-control">
                @error('address')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
        <div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>Registration No</label>
				<input type="text" name="registration_no" value="{{$school->registration_no ?? '' }}" class="form-control">
                @error('registration_no')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
        <div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>District/City</label>
				<input type="text" name="city" value="{{$school->city ?? '' }}" class="form-control">
                @error('city')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
	</div>

    <div class="row">
		<div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>State</label>
				<select name="state" class="form-control">
                    <option value="Andaman and Nicobar Islands"  {{ isset($school) &&  $school->state == 'Andaman and Nicobar Islands' ? 'selected' : '' }}>Andaman and Nicobar Islands</option>
                    <option value="Andhra Pradesh"  {{ isset($school) &&  $school->state == 'Andhra Pradesh' ? 'selected' : '' }}>Andhra Pradesh</option>
                    <option value="Arunachal Pradesh"  {{ isset($school) &&  $school->state == 'Arunachal Pradesh' ? 'selected' : '' }}>Arunachal Pradesh</option>
                    <option value="Assam"  {{ isset($school) &&  $school->state == 'Assam' ? 'selected' : '' }}>Assam</option>
                    <option value="Bihar"  {{ isset($school) &&  $school->state == 'Bihar' ? 'selected' : '' }}>Bihar</option>
                    <option value="Chandigarh"  {{ isset($school) &&  $school->state == 'Chandigarh' ? 'selected' : '' }}>Chandigarh</option>
                    <option value="Chhattisgarh"  {{ isset($school) &&  $school->state == 'Chhattisgarh' ? 'selected' : '' }}>Chhattisgarh</option>
                    <option value="Dadra and Nagar Haveli"  {{ isset($school) &&  $school->state == 'Dadra and Nagar Haveli' ? 'selected' : '' }}>Dadra and Nagar Haveli</option>
                    <option value="Daman and Diu"  {{ isset($school) &&  $school->state == 'Daman and Diu' ? 'selected' : '' }}>Daman and Diu</option>
                    <option value="Delhi"  {{ isset($school) &&  $school->state == 'Delhi' ? 'selected' : '' }}>Delhi</option>
                    <option value="Goa"  {{ isset($school) &&  $school->state == 'Goa' ? 'selected' : '' }}>Goa</option>
                    <option value="Gujarat"  {{ isset($school) &&  $school->state == 'Gujarat' ? 'selected' : '' }}>Gujarat</option>
                    <option value="Haryana"  {{ isset($school) &&  $school->state == 'Haryana' ? 'selected' : '' }}>Haryana</option>
                    <option value="Himachal Pradesh"  {{ isset($school) &&  $school->state == 'Himachal Pradesh' ? 'selected' : '' }}>Himachal Pradesh</option>
                    <option value="Jharkhand"  {{ isset($school) &&  $school->state == 'Jharkhand' ? 'selected' : '' }}>Jharkhand</option>
                    <option value="Karnataka"  {{ isset($school) &&  $school->state == 'Karnataka' ? 'selected' : '' }}>Karnataka</option>
                    <option value="Kerala"  {{ isset($school) &&  $school->state == 'Kerala' ? 'selected' : '' }}>Kerala</option>
                    <option value="Lakshadweep"  {{ isset($school) &&  $school->state == 'Lakshadweep' ? 'selected' : '' }}>Lakshadweep</option>
                    <option value="Madhya Pradesh"  {{ isset($school) &&  $school->state == 'Madhya Pradesh' ? 'selected' : '' }}>Madhya Pradesh</option>
                    <option value="Maharashtra"  {{ isset($school) &&  $school->state == 'Maharashtra' ? 'selected' : '' }}>Maharashtra</option>
                    <option value="Manipur"  {{ isset($school) &&  $school->state == 'Manipur' ? 'selected' : '' }}>Manipur</option>
                    <option value="Meghalaya"  {{ isset($school) &&  $school->state == 'Meghalaya' ? 'selected' : '' }}>Meghalaya</option>
                    <option value="Mizoram"  {{ isset($school) &&  $school->state == 'Mizoram' ? 'selected' : '' }}>Mizoram</option>
                    <option value="Nagaland"  {{ isset($school) &&  $school->state == 'Nagaland' ? 'selected' : '' }}>Nagaland</option>
                    <option value="Odisha"  {{ isset($school) &&  $school->state == 'Odisha' ? 'selected' : '' }}>Odisha</option>
                    <option value="Puducherry"  {{ isset($school) &&  $school->state == 'Puducherry' ? 'selected' : '' }}>Puducherry</option>
                    <option value="Punjab"  {{ isset($school) &&  $school->state == 'Punjab' ? 'selected' : '' }}>Punjab</option>
                    <option value="Rajasthan"  {{ isset($school) &&  $school->state == 'Rajasthan' ? 'selected' : '' }}>Rajasthan</option>
                    <option value="Sikkim"  {{ isset($school) &&  $school->state == 'Sikkim' ? 'selected' : '' }}>Sikkim</option>
                    <option value="Tamil Nadu"  {{ isset($school) &&  $school->state == 'Tamil Nadu' ? 'selected' : '' }}>Tamil Nadu</option>
                    <option value="Telangana"  {{ isset($school) &&  $school->state == 'Telangana' ? 'selected' : '' }}>Telangana</option>
                    <option value="Tripura"  {{ isset($school) &&  $school->state == 'Tripura' ? 'selected' : '' }}>Tripura</option>
                    <option value="Uttar Pradesh"  {{ isset($school) &&  $school->state == 'Uttar Pradesh' ? 'selected' : '' }}>Uttar Pradesh</option>
                    <option value="Uttarakhand"  {{ isset($school) &&  $school->state == 'Uttarakhand' ? 'selected' : '' }}>Uttarakhand</option>
                    <option value="West Bengal"  {{ isset($school) &&  $school->state == 'West Bengal' ? 'selected' : '' }}>West Bengal</option>
                </select>

                @error('state')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
        <div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>Zip</label>
				<input type="text" name='zip' value="{{$school->zip ?? '' }}" class="form-control">
			</div>
		</div>
        <div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>Email Address</label>
				<input type="text" name="email" value="{{$school->email ?? '' }}" class="form-control">
                @error('email')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
	</div>

    <div class="row">
		<div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>Mobile No</label>
				<input type="text" name="mobile_no" value="{{$school->mobile_no ?? '' }}" class="form-control">
                @error('mobile_no')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
        <div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>Fax</label>
				<input type="text" name="fax_no" value="{{$school->fax_no ?? '' }}" class="form-control">
                @error('fax_no')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
        <div class="col-md-4 col-sm-12">
			<div class="form-group">
				<label>School Limit</label>
				<input type="text" name="school_class_limit" value="{{$school->school_class_limit ?? '' }}"  class="form-control">
                @error('school_class_limit')
                <span class="text-danger">{{ $message }}</span>
                @enderror
			</div>
		</div>
	</div>
<!----------------------Contact 1 ------------------------------->
<div class="clearfix">
    <div class="pull-left">
        <h6 class="text-blue h6">Contact 1</h6>
    </div>
</div>
<div class="row">
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="contact1_name" value="{{$school->school_class_limit ?? '' }}" class="form-control">
        </div>
    </div>
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Job Title</label>
            <select name="contact1_job_title" class="form-control">
                <option value='ADMIN' {{ isset($school) &&  $school->contact1_job_title == 'ADMIN' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
    </div>
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Mobile</label>
            <input type="text" name="contact1_phone"  value="{{$school->contact1_phone ?? '' }}"  class="form-control">
            @error('contact1_phone')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Email</label>
            <input type="text" name="contact1_email" value="{{$school->contact1_email ?? '' }}" class="form-control">
        </div>
    </div>
</div>

<!----------------------Contact 2 ------------------------------->
<div class="clearfix">
    <div class="pull-left">
        <h6 class="text-blue h6">Contact 2</h6>
    </div>
</div>
<div class="row">
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="contact2_name" value="{{$school->contact2_name ?? '' }}" class="form-control">
        </div>
    </div>
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Job Title</label>
            <select name="contact2_job_title" class="form-control">
                <option value='ADMIN' {{ isset($school) &&  $school->contact2_job_title == 'ADMIN' ? 'selected' : '' }}>Admin</option>
                <option value='MANAGER' {{ isset($school) &&  $school->contact2_job_title == 'MANAGER' ? 'selected' : '' }}>Manager</option>
                <option value='PRINCIPAL' {{ isset($school) &&  $school->contact2_job_title == 'PRINCIPAL' ? 'selected' : '' }}>Principal</option>
                <option value='CLERK' {{ isset($school) &&  $school->contact2_job_title == 'CLERK' ? 'selected' : '' }}>Clerck</option>
            </select>
        </div>
    </div>
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Mobile</label>
            <input type="text" name="contact2_phone" value="{{$school->contact2_phone ?? '' }}" class="form-control">
        </div>
    </div>
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Email</label>
            <input type="text" name="contact2_email"  value="{{$school->contact2_email ?? '' }}"class="form-control">
        </div>
    </div>
</div>

<!----------------------Module Activation ------------------------------->
<div class="clearfix">
    <div class="pull-left">
        <h6 class="text-blue h6">Module Activation</h6>
    </div>
</div>
<div class="row">
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Student Management</label>
            <select name="student_module" class="form-control">
                <option value='YES' {{ isset($school) &&  $school->student_module == 'YES' ? 'selected' : '' }}>Yes</option>
                <option value='NO'  {{ isset($school) &&  $school->student_module == 'NO' ? 'selected' : '' }}>No</option>
            </select>
            @error('student_module')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Staff Management</label>
            <select name="staff_module" class="form-control">
                <option value='YES' {{ isset($school) &&  $school->staff_module == 'YES' ? 'selected' : '' }}>Yes</option>
                <option value='NO'  {{ isset($school) &&  $school->staff_module == 'NO' ? 'selected' : '' }}>No</option>
            </select>
            @error('staff_module')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Fees Management</label>
            <select name="fees_module"  class="form-control">
                <option value='YES' {{ isset($school) &&  $school->fees_module == 'YES' ? 'selected' : '' }}>Yes</option>
                <option value='NO'  {{ isset($school) &&  $school->fees_module == 'NO' ? 'selected' : '' }}>No</option>
            </select>
            @error('fees_module')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
    <div class="col-md-3 col-sm-12">
        <div class="form-group">
            <label>Inventory Management</label>
            <select name="inventory_module"  class="form-control">
                <option value='YES' {{ isset($school) &&  $school->inventory_module == 'YES' ? 'selected' : '' }}>Yes</option>
                <option value='NO'  {{ isset($school) &&  $school->inventory_module == 'NO' ? 'selected' : '' }}>No</option>
            </select>
            @error('inventory_module')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    </div>

    <div class="row">
        <div class="col-md-3 col-sm-12">
            <div class="form-group">
                <label>Transport Management</label>
                <select name="transport_module"  class="form-control">
                    <option value='YES' {{ isset($school) &&  $school->transport_module == 'YES' ? 'selected' : '' }}>Yes</option>
                    <option value='NO'  {{ isset($school) &&  $school->transport_module == 'NO' ? 'selected' : '' }}>No</option>
                </select>
                @error('transport_module')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-3 col-sm-12">
            <div class="form-group">
                <label>Attandance Management</label>
                <select name="attendance_module" class="form-control">
                    <option value='YES' {{ isset($school) &&  $school->attendance_module == 'YES' ? 'selected' : '' }}>Yes</option>
                    <option value='NO'  {{ isset($school) &&  $school->attendance_module == 'NO' ? 'selected' : '' }}>No</option>
                </select>
                @error('attendance_module')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-3 col-sm-12">
            <div class="form-group">
                <label>Exam And Result Management</label>
                <select  name="exam_module" class="form-control">
                    <option value='YES' {{ isset($school) &&  $school->exam_module == 'YES' ? 'selected' : '' }}>Yes</option>
                    <option value='NO'  {{ isset($school) &&  $school->exam_module == 'NO' ? 'selected' : '' }}>No</option>
                </select>
                @error('exam_module')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-3 col-sm-12">
            <div class="form-group">
                <label>Hostel Management</label>
                <select name="hostel_module" class="form-control">
                    <option value='YES' {{ isset($school) &&  $school->hostel_module == 'YES' ? 'selected' : '' }}>Yes</option>
                    <option value='NO'  {{ isset($school) &&  $school->hostel_module == 'NO' ? 'selected' : '' }}>No</option>
                </select>
                @error('hostel_module')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        </div>

        <div class="row">
            <div class="col-md-3 col-sm-12">
                <div class="form-group">
                    <label>Library Management</label>
                    <select name="library_module" class="form-control">
                        <option value='YES' {{ isset($school) &&  $school->library_module == 'YES' ? 'selected' : '' }}>Yes</option>
                    <option value='NO'  {{ isset($school) &&  $school->library_module == 'NO' ? 'selected' : '' }}>No</option>
                    </select>
                    @error('library_module')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 col-sm-12">
                <div class="form-group">
        <button type="submit" class="btn btn-primary">Create School</button>
                </div>
            </div>
        </div>


</form>
</div>
</div>

@endsection

