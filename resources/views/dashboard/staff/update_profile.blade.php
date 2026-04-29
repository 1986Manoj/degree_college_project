@php
    $subjectExpertise = $staff ? explode(',', $staff->expertInSubjects) : [];
    $classTeacherOfArray = json_decode($staff->class_teacher_of, true);
@endphp


<form method="POST" id="updateStaffRegistrationForm" enctype="multipart/form-data" style="padding: 10px;">
    @csrf

    <div class="row">
        <!-- Staff ID -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="staff_id" class="col-sm-4 col-form-label">Staff ID *</label>
                <div class="col-sm-8">
                    <input type="text" name="staff_id" readonly value="{{ $staff->staff_id }}" class="form-control">
                    @error('staff_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Adhar No -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="adhar_no" class="col-sm-4 col-form-label">Adhar No *</label>
                <div class="col-sm-8">
                    <input type="hidden" name="staff_id" value="{{ $staff->staff_id }}" class="form-control">
                    <input type="number" name="adhar_no" value="{{ $staff->adhar_no }}" class="form-control">
                    @error('adhar_no')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Biometric ID -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="biomatric_id" class="col-sm-4 col-form-label">Biometric ID</label>
                <div class="col-sm-8">
                    <input type="text" name="biomatric_id" value="{{ $staff->biomatric_id }}" class="form-control">
                    @error('biomatric_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>


    <!----------------------School Info ------------------------------->
    <div class="row">
        <!-- First Name -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="first_name" class="col-sm-4 col-form-label">First Name *</label>
                <div class="col-sm-8">
                    <input type="text" name="first_name" class="form-control" value="{{ $staff->first_name }}">
                    @error('first_name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Middle Name -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="middle_name" class="col-sm-4 col-form-label">Middle Name</label>
                <div class="col-sm-8">
                    <input type="text" name="middle_name" class="form-control" value="{{ $staff->middle_name }}">
                </div>
            </div>
        </div>

        <!-- Last Name -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="last_name" class="col-sm-4 col-form-label">Last Name *</label>
                <div class="col-sm-8">
                    <input type="text" name="last_name" class="form-control" value="{{ $staff->last_name }}">
                    @error('last_name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Gender -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="gender" class="col-sm-4 col-form-label">Gender *</label>
                <div class="col-sm-8">
                    <select name="gender" class="form-control">
                        @foreach ($genders as $gender)
                            <option value="{{ $gender['value'] }}" @if ($staff->gender == $gender['value']) selected @endif>
                                {{ $gender['label'] }}</option>
                        @endforeach
                    </select>
                    @error('gender')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Category -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="category" class="col-sm-4 col-form-label">Category *</label>
                <div class="col-sm-8">
                    <select name="category" class="form-control">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat['value'] }}" @if ($staff->category == $cat['value']) selected @endif>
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
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="dob" class="col-sm-4 col-form-label">DOB *</label>
                <div class="col-sm-8">
                    <input type="date" name="dob" value="{{ $staff->dob }}" class="form-control">
                    @error('dob')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <!-- Religion -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="religion" class="col-sm-4 col-form-label">Religion *</label>
                <div class="col-sm-8">
                    <select name="religion" class="form-control">
                        @foreach ($religions as $religion)
                            <option value="{{ $religion['value'] }}"
                                @if ($staff->religion == $religion['value']) selected @endif>{{ $religion['label'] }}</option>
                        @endforeach
                    </select>
                    @error('religion')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Nationality -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="nationality" class="col-sm-4 col-form-label">Nationality *</label>
                <div class="col-sm-8">
                    <input type="text" name="nationality" value="{{ $staff->nationality }}"
                        class="form-control">
                    @error('nationality')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Father Name -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="father_name" class="col-sm-4 col-form-label">Father Name</label>
                <div class="col-sm-8">
                    <input type="text" name="father_name" value="{{ $staff->father_name }}"
                        class="form-control">
                    @error('father_name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <!---------------------- Address Info ------------------------------->

    <div class="row">
        <!-- Mother Name -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="mother_name" class="col-sm-4 col-form-label">Mother Name</label>
                <div class="col-sm-8">
                    <input type="text" name="mother_name" value="{{ $staff->mother_name }}"
                        class="form-control">
                    @error('mother_name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Address -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="address" class="col-sm-4 col-form-label">Address *</label>
                <div class="col-sm-8">
                    <input type="text" name="address" value="{{ $staff->address }}" class="form-control">
                    @error('address')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- District -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="district" class="col-sm-4 col-form-label">District *</label>
                <div class="col-sm-8">
                    <input type="text" name="district" value="{{ $staff->district }}" class="form-control">
                    @error('district')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- State -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="state" class="col-sm-4 col-form-label">State *</label>
                <div class="col-sm-8">
                    <select name="state" class="form-control">
                        @foreach ($states as $state)
                            <option value="{{ $state['value'] }}" @if ($staff->state == $state['value']) selected @endif>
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
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="contact_no" class="col-sm-4 col-form-label">Contact No *</label>
                <div class="col-sm-8">
                    <input type="text" name="contact_no" value="{{ $staff->contact_no }}" class="form-control">
                    @error('contact_no')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Email -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="email" class="col-sm-4 col-form-label">Email *</label>
                <div class="col-sm-8">
                    <input type="email" name="email" value="{{ $staff->email }}" class="form-control">
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>



    <!----------------------Address Info ------------------------------->
    <div class="row">
        <!-- Last Qualification -->
        <div class="col-md-4 col-sm-12">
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
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="extra_qualification" class="col-sm-4 col-form-label">Other Qualification</label>
                <div class="col-sm-8">
                    <input type="text" name="extra_qualification" value="{{ $staff->extra_qualification }}"
                        class="form-control">
                </div>
            </div>
        </div>

        <!-- Subject Expertise -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="subject_expertise" class="col-sm-4 col-form-label">Subject Expertiseee *</label>
                <div class="col-sm-8">
                    <select name="subject_expertise[]" class="selectpicker form-control" data-size="5"
                        data-style="btn-outline-secondary" multiple data-actions-box="true" data-max-options="12">
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject['value'] }}"
                                {{ $subjectExpertise && in_array($subject['value'], $subjectExpertise) ? 'selected' : '' }}>
                                {{ $subject['label'] }}</option>
                        @endforeach
                    </select>
                    @error('subject_expertise')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Experience -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="experience" class="col-sm-4 col-form-label">Experience (Year)</label>
                <div class="col-sm-8">
                    <input type="number" name="experience" value="{{ $staff->experience }}" class="form-control">
                </div>
            </div>
        </div>

        <!-- Salary -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="salary" class="col-sm-4 col-form-label">Salary (₹)</label>
                <div class="col-sm-8">
                    <input type="text" name="salary" value="{{ $staff->salary }}" class="form-control">
                    @error('salary')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Post -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="post" class="col-sm-4 col-form-label">Post</label>
                <div class="col-sm-8">
                    <select name="post" class="form-control">
                        @foreach ($posts as $post)
                            <option value='{{ $post->slug }}' @if ($staff->post == $post->slug) selected @endif>
                                {{ $post->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Payroll -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="staff_pay_roll_type" class="col-sm-4 col-form-label">Payroll *</label>
                <div class="col-sm-8">
                    <select name="staff_pay_roll_type" class="form-control">
                        @foreach ($payrolls as $payroll)
                            <option value="{{ $payroll['value'] }}" @if ($staff->staff_pay_roll_type == $payroll['value']) selected @endif>
                                {{ $payroll['label'] }}</option>
                        @endforeach
                    </select>
                    @error('staff_pay_roll_type')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Joining Date -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="joining_date" class="col-sm-4 col-form-label">Joining Date *</label>
                <div class="col-sm-8">
                    <input type="date" name="joining_date" value="{{ $staff->joining_date }}"
                        class="form-control">
                    @error('joining_date')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Bank Name -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="bank_name" class="col-sm-4 col-form-label">Bank Name *</label>
                <div class="col-sm-8">
                    <input type="text" name="bank_name" value="{{ $staff->bank_name }}" class="form-control">
                    @error('bank_name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Branch Name -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="bank_branch_name" class="col-sm-4 col-form-label">Branch Name *</label>
                <div class="col-sm-8">
                    <input type="text" name="bank_branch_name" value="{{ $staff->bank_branch_name }}"
                        class="form-control">
                    @error('bank_branch_name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Account No -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="bank_account_no" class="col-sm-4 col-form-label">Account No *</label>
                <div class="col-sm-8">
                    <input type="number" name="bank_account_no" value="{{ $staff->bank_account_no }}"
                        class="form-control">
                    @error('bank_account_no')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- IFSC Code -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="bank_branch_ifsc_code" class="col-sm-4 col-form-label">IFSC Code *</label>
                <div class="col-sm-8">
                    <input type="text" name="bank_branch_ifsc_code" value="{{ $staff->bank_branch_ifsc_code }}"
                        class="form-control">
                    @error('bank_branch_ifsc_code')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- PAN No -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="pan_no" class="col-sm-4 col-form-label">PAN No *</label>
                <div class="col-sm-8">
                    <input type="text" name="pan_no" value="{{ $staff->pan_no }}" class="form-control">
                    @error('pan_no')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
       <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="pan_no" class="col-sm-4 col-form-label">Class Teacher Of </label>
                <div class="col-sm-8">
                <select name="class_teacher_of[]" class="selectpicker form-control" data-size="5"
                    data-style="btn-outline-secondary" multiple data-actions-box="true"
                    data-max-options="12">
                    @foreach ($schoolclasses as $class)
                        <option value='{{ $class->class_slug }}'  {{ $classTeacherOfArray && in_array($class->class_slug, $classTeacherOfArray) ? 'selected' : '' }}>
                            {{ $class->class_name }}
                        </option>
                    @endforeach
                </select>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="pan_no" class="col-sm-4 col-form-label">Section </label>
                <div class="col-sm-8">
                <select id="section" name="section" class="form-control">
                    <option value="ALL" {{ $staff->section === 'ALL' ? 'selected' : ''}}>All</option>
                    <option value="A"  {{ $staff->section === 'A' ? 'selected' : ''}}>A</option>
                    <option value="B" {{ $staff->section === 'B' ? 'selected' : ''}}>B</option>
                    <option value="C" {{ $staff->section === 'C' ? 'selected' : ''}}>C</option>
                    <option value="D" {{ $staff->section === 'D' ? 'selected' : ''}}>D</option>
                    <option value="E" {{ $staff->section === 'E' ? 'selected' : ''}}>E</option>
                </select>
                </div>
            </div>
        </div>
    </div>



    <div class="row">
        <!-- Staff Can Access App -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="pan_no" class="col-sm-4 col-form-label">Can Access Mobile App</label>
                <div class="col-sm-8">
                    <select id="can_access_app" name="can_access_app" class="form-control">
                        <option value="YES" {{ $staff->can_access_app === 'YES' ? 'selected' : ''}}>YES</option>
                        <option value="NO"  {{ $staff->can_access_app === 'NO' ? 'selected' : ''}}>NO</option>
                    </select>
                </div>
            </div>
        </div>
        
                <!-- Staff Can Edit App -->
        <div class="col-md-4 col-sm-12">
            <div class="form-group row">
                <label for="pan_no" class="col-sm-4 col-form-label">Can Edit Student</label>
                <div class="col-sm-8">
                    <select id="can_edit_student" name="can_edit_student" class="form-control">
                        <option value="YES" {{ $staff->can_edit_student === 'YES' ? 'selected' : ''}}>YES</option>
                        <option value="NO"  {{ $staff->can_edit_student === 'NO' ? 'selected' : ''}}>NO</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <!------------------------Salary And Post--------------------------->

    <!----------------------Module Activation ------------------------------->

    <div class="row">
        <div class="col-md-3 col-sm-12">
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update</button>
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

        $('#updateStaffRegistrationForm').on('submit', function(e) {
            e.preventDefault(); // Prevent the form from submitting in the traditional way

            // Create a FormData object
            var formData = new FormData(this);

            // Send an AJAX POST request
            $.ajax({
                url: "{{ route('update_staff_profile', ['client' => $client]) }}", // Laravel route for the form submission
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
