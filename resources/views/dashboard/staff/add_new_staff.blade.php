@extends('layouts.dashboardapp')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <form method="POST" id="staffRegistrationForm" enctype="multipart/form-data">
        @csrf
        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Add Staff</h4>
            </div>
        </div>
        <div class="row" style="height:50px;">
            <!-- Staff Pic Field -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="logoInput" class="col-sm-4 col-form-label">Staff Pic *</label>
                    <div class="col-sm-8">
                        <input type="file" name="pic" class="form-control" id="logoInput" onchange="previewLogo()">
                    </div>
                </div>
            </div>

            <!-- Pic Preview Field -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Pic Preview</label>
                    <div class="col-sm-8">
                        <img src="{{ asset(isset($school) && $school->logo ? 'storage/logo/' . $school->logo : 'pics/profile.jpg') }}"
                            alt="Pic Preview" id="logoPreview" style="width: 50px; height: 50px;">
                    </div>
                </div>
            </div>

            <!-- Adhar No Field -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="adhar_no" class="col-sm-4 col-form-label">Adhar No *</label>
                    <div class="col-sm-8">
                        <input type="number" name="adhar_no" value="{{ old('adhar_no') }}" class="form-control">
                        @error('adhar_no')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Joining Date Field -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="joining_date" class="col-sm-4 col-form-label">Joining Date *</label>
                    <div class="col-sm-8">
                        <input type="date" name="joining_date" value="{{ old('joining_date') }}" class="form-control">
                        @error('joining_date')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!----------------------School Info ------------------------------->
        <div class="row">
            <!-- First Name -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="first_name" class="col-sm-4 col-form-label">First Name *</label>
                    <div class="col-sm-8">
                        <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}">
                        @error('first_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Middle Name -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="middle_name" class="col-sm-4 col-form-label">Middle Name</label>
                    <div class="col-sm-8">
                        <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name') }}">
                    </div>
                </div>
            </div>

            <!-- Last Name -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="last_name" class="col-sm-4 col-form-label">Last Name *</label>
                    <div class="col-sm-8">
                        <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}">
                        @error('last_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Gender -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="gender" class="col-sm-4 col-form-label">Gender *</label>
                    <div class="col-sm-8">
                        <select name="gender" class="form-control">
                            @foreach ($genders as $gender)
                                <option value="{{ $gender['value'] }}" @if (old('gender') == $gender['value']) selected @endif>
                                    {{ $gender['label'] }}</option>
                            @endforeach
                        </select>
                        @error('gender')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Category -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="category" class="col-sm-4 col-form-label">Category *</label>
                    <div class="col-sm-8">
                        <select name="category" class="form-control">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat['value'] }}" @if (old('category') == $cat['value']) selected @endif>
                                    {{ $cat['label'] }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- DOB -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="dob" class="col-sm-4 col-form-label">DOB *</label>
                    <div class="col-sm-8">
                        <input type="date" name="dob" value="{{ old('dob') }}" class="form-control">
                        @error('dob')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Religion -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="religion" class="col-sm-4 col-form-label">Religion *</label>
                    <div class="col-sm-8">
                        <select name="religion" class="form-control">
                            @foreach ($religions as $religion)
                                <option value="{{ $religion['value'] }}"
                                    @if (old('religion') == $religion['value']) selected @endif>{{ $religion['label'] }}</option>
                            @endforeach
                        </select>
                        @error('religion')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Nationality -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="nationality" class="col-sm-4 col-form-label">Nationality *</label>
                    <div class="col-sm-8">
                        <input type="text" name="nationality" value="{{ old('nationality') }}" class="form-control"
                            value="INDIAN">
                        @error('nationality')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <!-- Blood Group -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="blood_group" class="col-sm-4 col-form-label">Blood Group</label>
                    <div class="col-sm-8">
                        <select name="blood_group" class="form-control">
                            @foreach ($bloodgroups as $bloodgroup)
                                <option value="{{ $bloodgroup['value'] }}"
                                    @if (old('blood_group') == $bloodgroup['value']) selected @endif>{{ $bloodgroup['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Father Name -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="father_name" class="col-sm-4 col-form-label">Father Name</label>
                    <div class="col-sm-8">
                        <input type="text" name="father_name" value="{{ old('father_name') }}" class="form-control">
                        @error('father_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Mother Name -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="mother_name" class="col-sm-4 col-form-label">Mother Name</label>
                    <div class="col-sm-8">
                        <input type="text" name="mother_name" value="{{ old('mother_name') }}" class="form-control">
                        @error('mother_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Address -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="address" class="col-sm-4 col-form-label">Address *</label>
                    <div class="col-sm-8">
                        <input type="text" name="address" value="{{ old('address') }}" class="form-control">
                        @error('address')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- District -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="district" class="col-sm-4 col-form-label">District *</label>
                    <div class="col-sm-8">
                        <input type="text" name="district" value="{{ old('district') }}" class="form-control">
                        @error('district')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- State -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="state" class="col-sm-4 col-form-label">State *</label>
                    <div class="col-sm-8">
                        <select name="state" class="form-control">
                            @foreach ($states as $state)
                                <option value="{{ $state['value'] }}" @if (old('state') == $state['value']) selected @endif>
                                    {{ $state['label'] }}</option>
                            @endforeach
                        </select>
                        @error('state')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Contact No -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="contact_no" class="col-sm-4 col-form-label">Contact No *</label>
                    <div class="col-sm-8">
                        <input type="text" name="contact_no" value="{{ old('contact_no') }}" class="form-control">
                        @error('contact_no')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="email" class="col-sm-4 col-form-label">Email *</label>
                    <div class="col-sm-8">
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <!-- Last Qualification -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="lastQualification" class="col-sm-4 col-form-label">Last Qualification *</label>
                    <div class="col-sm-8">
                        <select name="lastQualification" class="form-control">
                            @foreach ($qalifications as $qalification)
                                <option value="{{ $qalification['value'] }}">{{ $qalification['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Other Qualification -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="extra_qualification" class="col-sm-4 col-form-label">Other Qualification</label>
                    <div class="col-sm-8">
                        <input type="text" name="extra_qualification" value="{{ old('extra_qualification') }}"
                            class="form-control">
                    </div>
                </div>
            </div>

            <!-- Subject Expertise -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="subject_expertise" class="col-sm-4 col-form-label">Subject Expertise *</label>
                    <div class="col-sm-8">
                        <select name="subject_expertise[]" class="selectpicker form-control" data-size="5"
                            data-style="btn-outline-secondary" multiple data-actions-box="true" data-max-options="12">
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject['value'] }}">{{ $subject['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Experience (Year) -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="experience" class="col-sm-4 col-form-label">Experience (Year)</label>
                    <div class="col-sm-8">
                        <input type="number" name="experience" value="{{ old('experience') }}" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Salary (₹) -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="salary" class="col-sm-4 col-form-label">Salary (₹)</label>
                    <div class="col-sm-8">
                        <input type="text" name="salary" value="{{ old('salary') }}" class="form-control">
                        @error('salary')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Post -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="post" class="col-sm-4 col-form-label">Post</label>
                    <div class="col-sm-8">
                        <select name="post" class="form-control">
                            @foreach ($posts as $post)
                                <option value='{{ $post->slug }}' @if (old('salary') == $post->slug) selected @endif>
                                    {{ $post->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Payroll -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="staff_pay_roll_type" class="col-sm-4 col-form-label">Payroll *</label>
                    <div class="col-sm-8">
                        <select name="staff_pay_roll_type" class="form-control">
                            @foreach ($payrolls as $payroll)
                                <option value="{{ $payroll['value'] }}">{{ $payroll['label'] }}</option>
                            @endforeach
                        </select>
                        @error('staff_pay_roll_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Bank Name -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="bank_name" class="col-sm-4 col-form-label">Bank Name *</label>
                    <div class="col-sm-8">
                        <input type="text" name="bank_name" value="{{ old('bank_name') }}" class="form-control">
                        @error('bank_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="row">


            <!-- Branch Name -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="bank_branch_name" class="col-sm-4 col-form-label">Branch Name *</label>
                    <div class="col-sm-8">
                        <input type="text" name="bank_branch_name" value="{{ old('bank_branch_name') }}"
                            class="form-control">
                        @error('bank_branch_name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Account No -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="bank_account_no" class="col-sm-4 col-form-label">Account No *</label>
                    <div class="col-sm-8">
                        <input type="number" name="bank_account_no" value="{{ old('bank_account_no') }}"
                            class="form-control">
                        @error('bank_account_no')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- IFSC Code -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="bank_branch_ifsc_code" class="col-sm-4 col-form-label">IFSC Code *</label>
                    <div class="col-sm-8">
                        <input type="text" name="bank_branch_ifsc_code" value="{{ old('bank_branch_ifsc_code') }}"
                            class="form-control">
                        @error('bank_branch_ifsc_code')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- PAN No -->
            <div class="col-md-3 col-sm-12">
                <div class="form-group row">
                    <label for="pan_no" class="col-sm-4 col-form-label">PAN No *</label>
                    <div class="col-sm-8">
                        <input type="text" name="pan_no" value="{{ old('pan_no') }}" class="form-control">
                        @error('pan_no')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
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

    <script>
        function previewLogo() {
            var logoInput = document.getElementById('logoInput');
            var logoPreview = document.getElementById('logoPreview');

            if (logoInput.files && logoInput.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    logoPreview.src = e.target.result;
                }

                reader.readAsDataURL(logoInput.files[0]);
            } else {
                // Display the default logo icon when no file is selected
                logoPreview.src = "{{ asset('path-to-default-logo-icon.png') }}";
            }
        }

        // Trigger initial AJAX request when the page loads
        $(document).ready(function() {

            $('#staffRegistrationForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the form from submitting in the traditional way

                // Create a FormData object
                var formData = new FormData(this);

                // Send an AJAX POST request
                $.ajax({
                    url: "{{ route('staffRegistrationStore', ['client' => $client]) }}", // Laravel route for the form submission
                    type: 'POST',
                    data: formData,
                    processData: false, // Prevent jQuery from automatically transforming the data into a query string
                    contentType: false, // Required to send FormData with files
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content') // Use CSRF token from meta tag
                    },
                    success: function(response) {
                        // Handle success response
                        toastr.success(response?.message, 'Success');
                        $('#staffRegistrationForm')[0].reset();
                    },
                    error: function(xhr) {
                        // Handle error response
                        console.log('An error occurred');
                        var errors = xhr.responseJSON.errors;
                        if (errors) {
                            // Display validation errors (if any)
                            $.each(errors, function(key, value) {
                                //alert(value[0]);
                                toastr.error(value[0], 'Error');
                            });
                        } else {
                            toastr.error('Something went wrong, please try again.', 'Error');
                        }
                    }
                });

            });
        });
    </script>
@endsection
