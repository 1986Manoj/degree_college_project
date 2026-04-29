<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>School Mantra</title>

	<!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('vendors/images/apple-touch-icon.png')}}">
	<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('vendors/images/favicon-32x32.png') }}">
	<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('vendors/images/favicon-16x16.png') }}">

	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/core.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/icon-font.min.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/style.css') }}">

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'UA-119386393-1');
	</script>
</head>
<body>
	<div class="login-header box-shadow">
		<div class="container-fluid d-flex justify-content-between align-items-center">
			<div class="brand-logo">
				<a href="{{ route('login', ['client' => $client]) }}">
					{{-- <img src="{{ asset('vendors/images/deskapp-logo.svg') }}" alt=""> --}}<h3>School Mantra</h3>
				</a>
			</div>
			<div class="login-menu">

    <ul>
					<li><a href="register.html"> {{ titleCase($client) }}</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		<div class="container">
			<div class="row align-items-center">
				{{-- <div class="col-md-6 col-lg-7">
					<img src="{{ asset('vendors/images/login-page-img.png') }}" alt="">
				</div> --}}
				<div class="col-md-12 col-lg-12">
					<div class="bg-white box-shadow border-radius-10 p-3">
						<div class="login-title">
							<h2 class="text-center text-primary">Staff Registration</h2>
						</div>
                        <br><br>
						<form method="POST" action="{{ url("{$client}/upload_staff_info") }}" enctype="multipart/form-data">
                            @csrf
                            <div class="clearfix">
                                <div class="pull-left">
                                    <h6 class="text-blue h6">Personal Info</h6>
                                </div>
                            </div>
                            <div class="row" style="height:50px;">
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Staff Pic *</label>
                                        <input type="file" name="pic" class="form-control" id="logoInput" onchange="previewLogo()">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <h5>Pic Preview</h5>

                                        <img src="{{ asset(isset($school) && $school->logo ? 'storage/logo/' . $school->logo : 'old_logo.png') }}" alt="Pic Preview" id="logoPreview" style="max-width: 100%; max-height: 50px;">
                                        {{-- @else
                                        <img src="{{ asset( $school->logo ? 'storage/logo/' . $school->logo : 'old_logo.png' ) }}" alt="Logo Preview" id="logoPreview" style="max-width: 100%; max-height: 150px;">
                                        @endif --}}

                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Adhar No *</label>
                                        <input type="number" name="adhar_no" value="{{ old('adhar_no') }}" class="form-control">
                                        @error('adhar_no')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>


                            </div>
                            <br><br>
                            <!----------------------School Info ------------------------------->
                            <div class="row">

                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>First Name *</label>
                                        <input type="text" name="first_name"  class="form-control" value="{{ old('first_name') }}">
                                        @error('first_name')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Middle Name</label>
                                        <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name') }}">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Last Name *</label>
                                        <input type="text" name="last_name"  class="form-control" value="{{ old('last_name') }}">
                                        @error('last_name')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Gender *</label>
                                        <select name="gender" class="form-control">
                                            @foreach($genders as $gender)
                                            <option value='{{$gender['value']}}' @if(old('gender') == $gender['value']) selected @endif>{{$gender['label']}}</option>
                                            @endforeach
                                        </select>
                                        @error('gender')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Category *</label>
                                        <select name="category" class="form-control">
                                            @foreach($categories as $cat)
                                            <option value='{{$cat['value']}}' @if(old('category') == $cat['value']) selected @endif>{{$cat['label']}}</option>
                                            @endforeach
                                        </select>
                                        @error('category')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>DOB *</label>
                                        <input type="date" name="dob" value="{{ old('dob') }}" class="form-control">
                                        @error('dob')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label>Religion *</label>
                                        <select name="religion" class="form-control">
                                            @foreach($religions as $religion)
                                            <option value='{{$religion['value']}}' @if(old('religion') == $religion['value']) selected @endif>{{$religion['label']}}</option>
                                            @endforeach
                                        </select>
                                        @error('religion')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label>Nationality *</label>
                                        <input type="text" name="nationality" value="{{ old('nationality') }}" class="form-control" value='INDIAN'>
                                        @error('nationality')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label>Blood Group</label>
                                        <select name="blood_group" class="form-control">
                                            @foreach($bloodgroups as $bloodgroup)
                                            <option value='{{$bloodgroup['value']}}'  @if(old('blood_group') == $bloodgroup['value']) selected @endif>{{$bloodgroup['label']}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group">
                                        <label>Father Name</label>
                                        <input type="text" name="father_name" value="{{ old('father_name') }}"  class="form-control">
                                    </div>
                                </div>


                            </div>




                                <!----------------------Address Info ------------------------------->
                                <div class="clearfix">
                                    <div class="pull-left">
                                        <h6 class="text-blue h6">Contact Info</h6>
                                    </div>
                                </div>

                            <div class="row">

                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Address *</label>
                                        <input type="text" name='address' value="{{ old('address') }}"  class="form-control">
                                        @error('address')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>District *</label>
                                        <input type="text" name="district"  value="{{ old('district') }}"  class="form-control">
                                        @error('district')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>State *</label>
                                        <select name="state" class="form-control">
                                            @foreach($states as $state)
                                            <option value='{{$state['value']}}'  @if(old('state') == $state['value']) selected @endif>{{$state['label']}}</option>
                                            @endforeach
                                          </select>
                                          @error('state')
                                          <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                    </div>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label> Contact No *</label>
                                        <input type="text" name="contact_no" value="{{ old('father_contact') }}"  class="form-control">
                                        @error('contact_no')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Email *</label>
                                        <input type="email" name="email" value="{{ old('father_email') }}"    class="form-control">
                                        @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!----------------------Address Info ------------------------------->
                                    <div class="clearfix">
                                        <div class="pull-left">
                                            <h6 class="text-blue h6">Acadmic Info</h6>
                                        </div>
                                    </div>

                            <div class="row">

                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>High School Passing Year *</label>
                                        <select name="high_school_year" class="form-control">
                                            @for ($year = date('Y'); $year >= 1900; $year--)
                                                <option value="{{ $year }}"  value="{{ old('high_school_year') }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                        @error('high_school_year')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Board Name *</label>
                                        <input type="text" name="high_school_board"  value="{{ old('high_school_board') }}"  class="form-control">
                                        @error('high_school_board')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>(%) *</label>
                                        <input type="text" name="high_school_per"  value="{{ old('high_school_per') }}"  class="form-control">
                                        @error('high_school_per')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Inter Passing Year *</label>
                                        <select name="inter_year" class="form-control">
                                            @for ($year = date('Y'); $year >= 1900; $year--)
                                                <option value="{{ $year }}"  value="{{ old('inter_year') }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                        @error('inter_year')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Board Name *</label>
                                        <input type="text" name="inter_board"  value="{{ old('inter_board') }}"  class="form-control">
                                        @error('inter_board')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>(%) *</label>
                                        <input type="text" name="inter_per"  value="{{ old('inter_per') }}"  class="form-control">
                                        @error('inter_per')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>


                            <div class="row">

                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Graduation Passing Year *</label>
                                        <select name="ug_year" class="form-control">
                                            @for ($year = date('Y'); $year >= 1900; $year--)
                                                <option value="{{ $year }}"  value="{{ old('ug_year') }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                        @error('ug_year')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label> University *</label>
                                        <input type="text" name="ug_university"  value="{{ old('ug_university') }}"  class="form-control">
                                        @error('ug_university')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>(%) *</label>
                                        <input type="text" name="ug_per"  value="{{ old('ug_per') }}"  class="form-control">
                                        @error('ug_per')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>


                            <div class="row">

                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label>Post Graduation Year</label>
                                        <select name="pg_year" class="form-control">
                                            @for ($year = date('Y'); $year >= 1900; $year--)
                                                <option value="{{ $year }}"  value="{{ old('pg_year') }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label> University </label>
                                        <input type="text" name="pg_university"  value="{{ old('pg_university') }}"  class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <div class="form-group">
                                        <label> (%)</label>
                                        <input type="text" name="pg_per"  value="{{ old('pg_per') }}"  class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                <div class="col-md-10 col-sm-12">
                                    <div class="form-group">
                                        <label>Other Qualification</label>
                                        <input type="text" name="extra_qualification"  value="{{ old('extra_qualification') }}"  class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-12">
                                    <div class="form-group">
                                        <label>Experience ( Year ) </label>
                                        <input type="number" name="experience"  value="{{ old('experience') }}"  class="form-control">
                                    </div>
                                </div>
                            </div>

                        <!----------------------Contact 1 ------------------------------->
                        <!----------------------Contact 2 ------------------------------->
                        <div class="clearfix">
                            <div class="pull-left">
                                <h6 class="text-blue h6">Bank Info</h6>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label>Bank Name *</label>
                                    <input type="text" name="bank_name"  value="{{ old('bank_name') }}" class="form-control">
                                    @error('bank_name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label>Branch Name *</label>
                                    <input type="text" name="bank_branch_name" value="{{ old('bank_branch_name') }}" class="form-control">
                                    @error('bank_branch_name')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label>Account No *</label>
                                    <input type="number" name="bank_account_no"  value="{{ old('bank_account_no') }}"  class="form-control">
                                    @error('bank_account_no')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3 col-sm-12">
                                <div class="form-group">
                                    <label>IFSC Code *</label>
                                    <input type="text" name="bank_branch_ifsc_code"  value="{{ old('bank_branch_ifsc_code') }}"  class="form-control">
                                    @error('bank_branch_ifsc_code')
                                    <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!----------------------Module Activation ------------------------------->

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
			</div>
		</div>
	</div>
	<!-- js -->
	<script src="{{ asset('vendors/scripts/core.js') }}"></script>
	<script src="{{ asset('vendors/scripts/script.min.js') }}"></script>
	<script src="{{ asset('vendors/scripts/process.js') }}"></script>
	<script src="{{ asset('vendors/scripts/layout-settings.js') }}"></script>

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
      </script>
</body>
</html>

