@extends('layouts.dashboardapp')


@section('content')
    <!-- Select2 CSS for modern multiple select -->
    <link rel="stylesheet" href="{{ asset('src/plugins/select2/dist/css/select2.min.css') }}">

    <style>
        /* Custom Dark Blue Style for Select2 Selected Cards/Tags */
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #0b3b60 !important; /* Dark Blue */
            border: 1px solid #082a45 !important;
            color: #ffffff !important;
            padding: 2px 8px !important;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #ffffff !important;
            margin-right: 5px;
        }
    </style>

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

    {{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
    <div class="row">

        <div class="col-md-12">


            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Add Student</h4>
                </div>
            </div>
            <form id="studentRegistrationForm" enctype="multipart/form-data">
                @csrf

                <!-- Student Photo -->
                <h5 class="text-blue mt-4 mb-3">Student Photo</h5>
                <hr>
                <div class="row">
                    <!-- Student Pic Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Student Pic (छात्र की फोटो)</label>
                            <div class="col-sm-8">
                                <input type="file" name="pic" class="form-control" id="logoInput"
                                    onchange="previewLogo()">
                            </div>
                        </div>
                    </div>

                    <!-- Pic Preview Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Pic Preview (फोटो पूर्वावलोकन)</label>
                            <div class="col-sm-8">
                                <img src="{{ asset(isset($school) && $school->logo ? 'storage/logo/' . $school->logo : 'old_logo.png') }}"
                                    alt="Pic Preview" id="logoPreview" style="max-width: 100%; max-height: 50px;">
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Admission Information -->
                <h5 class="text-blue mt-4 mb-3">Admission Information</h5>
                <hr>
                <div class="row">
                    <!-- Session Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Session (सत्र)</label>
                            <div class="col-sm-8">
                         <select name="session" class="form-control">
                            @foreach($sessions as $session)
                            <option value="{{$session['value']}}" {{ getCurrentSession() == $session['value'] ? 'selected' : '' }}>{{$session['label']}}</option>
                            @endforeach
                        </select>
                            </div>
                        </div>
                    </div>

                    <!-- Admission Date Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Admission Date (प्रवेश तिथि)</label>
                            <div class="col-sm-8">
                                <input type="hidden" name="roll_no" id="roll_no" class="form-control"
                                    value="{{ generateUniqueID('student', $client) }}">
                                <input type="date" name="admission_date" required class="form-control"
                                    value="{{ old('admission_date') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Course Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Course (कोर्स)</label>
                            <div class="col-sm-8">
                                <select name="course" id="course_id" required class="form-control">
                                    <option value="">Select (चुनें)</option>
                                    @foreach ($courses as $course)
                                        <option value='{{ $course->id }}'>{{ $course->course_name }}({{ $course->course_short }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('course')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Class Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Class (कक्षा)</label>
                            <div class="col-sm-8">
                                <select name="class" id="class_id" required class="form-control">
                                    <option value="">Select Class (कक्षा चुनें)</option>
                                </select>
                                @error('class')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Subjects Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Major Subjects</label>
                            <div class="col-sm-8">
                                <select name="subjects_group[]" id="subject_id" multiple class="form-control custom-select2" style="width: 100%;">
                                </select>
                                @error('subjects_group')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Other Subjects Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Other Subjects</label>
                            <div class="col-sm-8">
                                <select name="other_subjects_group[]" id="other_subject_id" multiple class="form-control custom-select2" style="width: 100%;">
                                </select>
                                @error('other_subjects_group')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal Information -->
                <h5 class="text-blue mt-4 mb-3">Personal Information</h5>
                <hr>
                <div class="row">
                    <!-- Student Full Name Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Full Name (पूरा नाम)</label>
                            <div class="col-sm-8">
                                <input type="text" name="student_full_name" required class="form-control"
                                    value="{{ old('student_full_name') }}">
                                @error('student_full_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Gender Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Gender (लिंग)</label>
                            <div class="col-sm-8">
                                <select name="gender" class="form-control" required>
                                    @foreach ($genders as $gender)
                                        <option value='{{ $gender['value'] }}'
                                            @if (old('gender') == $gender['value']) selected @endif>
                                            {{ $gender['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('gender')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- DOB Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">DOB (जन्म तिथि)</label>
                            <div class="col-sm-8">
                                <input type="date" name="dob" required value="{{ old('dob') }}"
                                    class="form-control">
                                @error('dob')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Category Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Category (श्रेणी)</label>
                            <div class="col-sm-8">
                                <select name="category" class="form-control" required>
                                    @foreach ($categories as $cat)
                                        <option value='{{ $cat['value'] }}'
                                            @if (old('category') == $cat['value']) selected @endif>
                                            {{ $cat['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Religion Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Religion (धर्म)</label>
                            <div class="col-sm-8">
                                <select name="religion" required class="form-control">
                                    @foreach ($religions as $religion)
                                        <option value='{{ $religion['value'] }}'
                                            @if (old('religion') == $religion['value']) selected @endif>
                                            {{ $religion['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('religion')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Caste Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Caste (जाति)</label>
                            <div class="col-sm-8">
                                <input type="text" name="caste" value="{{ old('caste') }}" class="form-control">
                                @error('caste')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Nationality Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Nationality (राष्ट्रीयता)</label>
                            <div class="col-sm-8">
                                <input type="text" required name="nationality" value="{{ old('nationality') }}"
                                    class="form-control">
                                @error('nationality')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Blood Group Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Blood Group (रक्त समूह)</label>
                            <div class="col-sm-8">
                                <select name="blood_group" class="form-control">
                                    @foreach ($bloodgroups as $bloodgroup)
                                        <option value='{{ $bloodgroup['value'] }}'
                                            @if (old('blood_group') == $bloodgroup['value']) selected @endif>{{ $bloodgroup['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Marital Status Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Marital Status (वैवाहिक स्थिति)</label>
                            <div class="col-sm-8">
                                <select name="marital_status" class="form-control">
                                    <option value="">Select (चुनें)</option>
                                    <option value="Unmarried" @if (old('marital_status') == 'Unmarried') selected @endif>Unmarried (अविवाहित)</option>
                                    <option value="Married" @if (old('marital_status') == 'Married') selected @endif>Married (विवाहित)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Aadhar No Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Aadhar No (आधार नंबर)</label>
                            <div class="col-sm-8">
                                <input type="text" name="adhar_no" value="{{ old('adhar_no') }}"
                                    class="form-control">
                                @error('adhar_no')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- U-Dise No Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">U-Dise No. (यू-डाइस नंबर)</label>
                            <div class="col-sm-8">
                                <input type="text" name="u_dise_no" value="{{ old('u_dise_no') }}"
                                    class="form-control">
                                @error('u_dise_no')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- PEN No. Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">PEN No. (पेन नंबर)</label>
                            <div class="col-sm-8">
                                <input type="text" name="pen_no" value="{{ old('pen_no') }}" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Sr No Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">SR. No. (एसआर नंबर)</label>
                            <div class="col-sm-8">
                                <input type="text" name="sr_no"  class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Apaar Id Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Apaar Id (अपार आईडी)</label>
                            <div class="col-sm-8">
                                <input type="text" name="apaar_id"  class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Family Information -->
                <h5 class="text-blue mt-4 mb-3">Family Information</h5>
                <hr>
                <div class="row">
                    <!-- Father Name Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Father Name (पिता का नाम)</label>
                            <div class="col-sm-8">
                                <input type="text" name="father_name" value="{{ old('father_name') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Mother Name Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Mother Name (माता का नाम)</label>
                            <div class="col-sm-8">
                                <input type="text" name="mother_name" value="{{ old('mother_name') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Parents' Income Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Income (आय)</label>
                            <div class="col-sm-8">
                                <input type="text" name="parents_income" value="{{ old('parents_income') }}" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Address & Contact Information -->
                <h5 class="text-blue mt-4 mb-3">Address & Contact Information</h5>
                <hr>
                <div class="row">
                    <!-- Address Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Perm. Address (स्थायी पता)</label>
                            <div class="col-sm-8">
                                <input type="text" name="address" required value="{{ old('address') }}"
                                    class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- District Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">District (जिला)</label>
                            <div class="col-sm-8">
                                <input type="text" name="district" required value="{{ old('district') }}"
                                    class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- State Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">State (राज्य)</label>
                            <div class="col-sm-8">
                                <select name="state" required class="form-control">
                                    @foreach ($states as $state)
                                        <option value='{{ $state['value'] }}'
                                            @if (old('state') == $state['value']) selected @endif>{{ $state['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Pin Code Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Pin Code (पिन कोड)</label>
                            <div class="col-sm-8">
                                <input type="number" name="pin_code" value="{{ old('pin_code') }}"
                                    class="form-control">
                                @error('pin_code')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Contact No Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Perm. Contact (स्थायी संपर्क)</label>
                            <div class="col-sm-8">
                                <input type="text" name="contact_no" value="{{ old('contact_no') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Whatsapp No Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Whatsapp No. (व्हाट्सएप नंबर)</label>
                            <div class="col-sm-8">
                                <input type="text" name="whatsapp_no" value="{{ old('whatsapp_no') }}" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Local Guardian Information -->
                <h5 class="text-blue mt-4 mb-3">Local Guardian Information</h5>
                <hr>
                <div class="row">
                    <!-- Local Guardian Name Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Local Guardian (स्थानीय अभिभावक)</label>
                            <div class="col-sm-8">
                                <input type="text" name="local_guardian_name" value="{{ old('local_guardian_name') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Relation Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Relation (संबंध)</label>
                            <div class="col-sm-8">
                                <input type="text" name="relation" value="{{ old('relation') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Local Address Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Local Address (स्थानीय पता)</label>
                            <div class="col-sm-8">
                                <input type="text" name="local_address" value="{{ old('local_address') }}" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Local Guardian Contact No Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Local Contact No. (स्थानीय संपर्क)</label>
                            <div class="col-sm-8">
                                <input type="text" name="local_guardian_contact" value="{{ old('local_guardian_contact') }}" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Other Information -->
                <h5 class="text-blue mt-4 mb-3">Other Information</h5>
                <hr>
                <div class="row">
                    <!-- Last School/College Name Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Last School/College (पिछला स्कूल/कॉलेज)</label>
                            <div class="col-sm-8">
                                <input type="text" name="last_school_name" value="{{ old('last_school_name') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Current State Leaved Time Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Leaved Time (छोड़ने का समय)</label>
                            <div class="col-sm-8">
                                <input type="date" name="leaved_time" value="{{ old('leaved_time') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Group Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Group (समूह)</label>
                            <div class="col-sm-8">
                                <select name="group" class="form-control">
                                    <option value="">Select (चुनें)</option>
                                    @foreach ($groups as $group)
                                        <option value='{{ $group['value'] }}'
                                            @if (old('group') == $group['value']) selected @endif>{{ $group['label'] }}
                                        </option>
                                    @endforeach
                                    <option value="Freedom Fighter">Freedom Fighter (स्वतंत्रता सेनानी)</option>
                                    <option value="Sainik Ashrit">Sainik Ashrit (सैनिक आश्रित)</option>
                                    <option value="Handicap">Handicap (विकलांग)</option>
                                </select>
                                @error('group')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <small class="text-muted d-block mt-1">Please attach certificate (कृपया प्रमाण पत्र संलग्न करें)</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Group Certificate Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Certificate (प्रमाण पत्र)</label>
                            <div class="col-sm-8">
                                <input type="file" name="group_certificate" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>




                <!-- Educational Qualifications -->
                <h5 class="text-blue mt-4 mb-3">Educational Qualifications (शैक्षिक योग्यता)</h5>
                <hr>
                <div class="table-responsive">
                    <table class="table table-bordered" id="educationTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Exam / School Name</th>
                                <th>Board/University</th>
                                <th>Roll No.</th>
                                <th>Passing Year</th>
                                <th>Subjects</th>
                                <th>Percentage (%)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $currentYear = date('Y');
                            @endphp
                            <!-- High School Row -->
                            <tr>
                                <td>
                                    <small class="text-muted d-block font-weight-bold">High School (10th)</small>
                                    <input type="text" name="edu_school[]" class="form-control" placeholder="School Name">
                                </td>
                                <td><input type="text" name="edu_board[]" class="form-control"></td>
                                <td><input type="text" name="edu_roll[]" class="form-control"></td>
                                <td>
                                    <select name="edu_year[]" class="form-control">
                                        @for ($year = $currentYear; $year >= $currentYear - 50; $year--)
                                            <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                                        @endfor
                                    </select>
                                </td>
                                <td><input type="text" name="edu_subjects[]" class="form-control"></td>
                                <td><input type="text" name="edu_percentage[]" class="form-control"></td>
                                <td></td>
                            </tr>
                            <!-- Intermediate Row -->
                            <tr>
                                <td>
                                    <small class="text-muted d-block font-weight-bold">Intermediate (12th)</small>
                                    <input type="text" name="edu_school[]" class="form-control" placeholder="School/College Name">
                                </td>
                                <td><input type="text" name="edu_board[]" class="form-control"></td>
                                <td><input type="text" name="edu_roll[]" class="form-control"></td>
                                <td>
                                    <select name="edu_year[]" class="form-control">
                                        @for ($year = $currentYear; $year >= $currentYear - 50; $year--)
                                            <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                                        @endfor
                                    </select>
                                </td>
                                <td><input type="text" name="edu_subjects[]" class="form-control"></td>
                                <td><input type="text" name="edu_percentage[]" class="form-control"></td>
                                <td><button type="button" class="btn btn-success btn-sm addEduRow"><i class="fa fa-plus"></i> Add</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <hr class="mt-4 mb-4">

                <div class="row">
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group">
                            <button type="submit" id="registerStudent" class="btn btn-primary w-100">Save</button>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group">
                            <button type="button" class="btn btn-primary w-100" onclick="printInfo()">Print</button>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group">
                            <button type="button" class="btn btn-secondary clearRegistrationForm w-100">Clear</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>




 <script>
    /**
     * Handles the image preview and stores the Base64 data
     * so it can be accessed by the print window.
     */
    function previewLogo() {
        const fileInput = document.getElementById('logoInput');
        const previewImage = document.getElementById('logoPreview');
        const file = fileInput.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                // Update the preview on the main page
                previewImage.src = e.target.result;
                // Store the Base64 string in a custom attribute for the printer
                previewImage.setAttribute('data-image-url', e.target.result);
            }

            reader.readAsDataURL(file);
        }
    }

    /**
     * Generates a new window with form data and the preview image.
     */
   function printInfo() {
    var form = document.getElementById("studentRegistrationForm");
    var formData = new FormData(form);
    var printWindow = window.open('', '_blank');

    // Helper function to force "null" or placeholders to be truly empty
    function cleanValue(val) {
        if (!val) return '';
        var s = String(val).trim().toLowerCase();
        // List of placeholders to hide
        if (s === 'null' || s === 'undefined' || s === 'select' || s === '---' || s === 'none') {
            return '';
        }
        return val;
    }

    var formDataObject = {};
    formData.forEach(function(value, key) {
        if (key !== 'pic' && key !== '_token') {
            var cleaned = cleanValue(value);
            if (!formDataObject[key]) {
                formDataObject[key] = [];
            }
            formDataObject[key].push(cleaned);
        }
    });

    printWindow.document.write('<html><head><title>Student Admission Form</title>');
    printWindow.document.write('<style>');
    printWindow.document.write(`
        body { font-family: 'Helvetica', 'Arial', sans-serif; margin: 0; padding: 30px; color: #000; }
        .full-header { width: 100%; border-bottom: 3px double #000; padding-bottom: 15px; margin-bottom: 20px; display: flex; align-items: center; }
        .school-logo { width: 80px; height: 80px; margin-right: 20px; }
        .school-info { flex-grow: 1; text-align: center; }
        .school-name { font-size: 28px; font-weight: bold; margin: 0; text-transform: uppercase; }
        .school-details { font-size: 14px; margin-top: 5px; }

        .main-title { text-align: center; background: #333; color: #fff; padding: 8px; font-weight: bold; border: 1px solid #000; margin-bottom: 20px; text-transform: uppercase; }

        .info-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .info-table th, .info-table td { border: 1px solid #000; padding: 10px; font-size: 13px; min-height: 20px; }
        .info-table th { background-color: #f2f2f2; text-align: left; width: 20%; font-weight: bold; }

        .photo-cell { text-align: center; vertical-align: middle; width: 130px; }
        .student-photo { width: 110px; height: 130px; border: 1px solid #000; object-fit: cover; background: #eee; }

        .footer { margin-top: 60px; display: flex; justify-content: space-between; font-weight: bold; }
        .sig-box { border-top: 1px solid #000; width: 200px; text-align: center; margin-top: 40px; padding-top: 5px; }

        @media print {
            .main-title { background: #333 !important; color: #fff !important; -webkit-print-color-adjust: exact; }
            body { padding: 0; }
        }
    `);
    printWindow.document.write('</style></head><body>');

    // School Header
    printWindow.document.write(`
        <div class="full-header">
            <img src="{{ asset(getSchoolLogo($client)) }}" class="school-logo">
            <div class="school-info">
                <div class="school-name">{{ getSchoolName($client) }}</div>
                <div class="school-details">{{ getSchoolAddress($client) }} | Contact: {{ getSchoolContact($client) }}</div>
            </div>
            <div style="width: 80px;"></div>
        </div>
    `);

    printWindow.document.write('<div class="main-title">Student Admission Form - ' + (formDataObject['session'] ? formDataObject['session'].join(', ') : '') + '</div>');

    // Prepare Photo and Names
    var previewImageElement = document.getElementById('logoPreview');
    var imageDataURL = previewImageElement.getAttribute('data-image-url') || previewImageElement.src;

    // Check if names are valid before joining
    var fullName = cleanValue(formDataObject['student_full_name'] ? formDataObject['student_full_name'][0] : '');

    // Top Section Table with Photo
    printWindow.document.write('<table class="info-table">');
    printWindow.document.write(`
        <tr>
            <th>Full Name</th>
            <td colspan="2" style="font-size: 15px; font-weight: bold;">${fullName.toUpperCase() || '&nbsp;'}</td>
            <td rowspan="3" class="photo-cell">
                <img src="${imageDataURL}" class="student-photo">
            </td>
        </tr>
        <tr>
            <th>Roll Number</th>
            <td colspan="2">${cleanValue(formDataObject['roll_no'] ? formDataObject['roll_no'].join(', ') : '') || '&nbsp;'}</td>
        </tr>
        <tr>
            <th>Applied Class</th>
            <td colspan="2">${cleanValue(formDataObject['class'] ? formDataObject['class'].join(', ') : '') || '&nbsp;'}</td>
        </tr>
    `);

    // Remove specific keys so they don't repeat in the loop
    ['student_full_name', 'session', 'roll_no', 'class'].forEach(k => delete formDataObject[k]);

    // Format remaining keys
    function toTitleCase(str) {
        return str.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
    }

    var keys = Object.keys(formDataObject);
    for (var i = 0; i < keys.length; i += 2) {
        var key1 = keys[i];
        var key2 = keys[i + 1];

        // Filter out empty strings from array and join
        var val1 = formDataObject[key1] ? formDataObject[key1].filter(v => v !== '').join(', ') : '';
        var val2 = key2 && formDataObject[key2] ? formDataObject[key2].filter(v => v !== '').join(', ') : '';

        printWindow.document.write('<tr>');
        printWindow.document.write('<th>' + toTitleCase(key1.replace('[]', '')) + '</th><td>' + (val1 || '&nbsp;') + '</td>');
        if (key2) {
            printWindow.document.write('<th>' + toTitleCase(key2.replace('[]', '')) + '</th><td>' + (val2 || '&nbsp;') + '</td>');
        } else {
            printWindow.document.write('<th>&nbsp;</th><td>&nbsp;</td>');
        }
        printWindow.document.write('</tr>');
    }
    printWindow.document.write('</table>');

    // Footer
    var currentDate = new Date().toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' });
    printWindow.document.write(`
        <div class="footer">
            <p>Printed on: ${currentDate}</p>
            <div class="sig-box">Parent's Signature</div>
            <div class="sig-box">Principal's Signature</div>
        </div>
    `);

    printWindow.document.write('</body></html>');
    printWindow.document.close();

    setTimeout(function() {
        printWindow.print();
    }, 600);
}
</script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('src/plugins/select2/dist/js/select2.min.js') }}"></script>
    <script>
        // When the course select dropdown changes
        $('#course_id').change(function() {
            var courseId = $(this).val();

            if (courseId) {
                $('#class_id').html('<option value="">Loading...</option>');
                $.ajax({
                    url: '/api/getClassesByCourse/{{ $client }}',
                    data: { course_id: courseId },
                    method: 'GET',
                    success: function(response) {
                        $('#class_id').empty();
                        $('#class_id').append('<option value="">Select Class (कक्षा चुनें)</option>');
                        $('#subject_id').empty();

                        var data = response.data || response;
                        if (data && data.length > 0) {
                            $.each(data, function(index, schoolClass) {
                                var classValue = schoolClass.id;
                                $('#class_id').append('<option value="' + classValue + '" data-id="' + schoolClass.id + '">' + schoolClass.class_name + '</option>');
                            });
                        } else {
                            $('#class_id').append('<option value="">No classes available</option>');
                        }
                    },
                    error: function() {
                        $('#class_id').empty();
                        $('#class_id').append('<option value="">Select Class (कक्षा चुनें)</option>');
                        toastr.error('Failed to fetch classes. Please try again.', 'Error');
                    }
                });
            } else {
                $('#class_id').empty();
                $('#class_id').append('<option value="">Select Class (कक्षा चुनें)</option>');
                $('#subject_id').empty();
            }
        });

        // When the class select dropdown changes
        $('#class_id').change(function() {
            var classId = $(this).find(':selected').data('id');

            if (classId) {
                $('#subject_id').html('<option value="">Loading...</option>');
                $('#subject_id').trigger('change');
                $.ajax({
                    url: '/api/getSubjectsByClass/{{ $client }}',
                    data: { class_id: classId },
                    method: 'GET',
                    success: function(response) {
                        $('#subject_id').empty();

                        var data = response.data || [];
                        if (data.length > 0) {
                            $.each(data, function(index, item) {
                                if (item.subject) {
                                    $('#subject_id').append('<option value="' + item.subject.id + '">' + item.subject.subject_name + '</option>');
                                }
                            });
                        } else {
                            $('#subject_id').append('<option disabled>No subjects available</option>');
                        }

                        // Refresh Select2 UI after adding options
                        $('#subject_id').trigger('change');
                    },
                    error: function() {
                        $('#subject_id').empty();
                        $('#subject_id').trigger('change');
                        toastr.error('Failed to fetch subjects. Please try again.', 'Error');
                    }
                });
            } else {
                $('#subject_id').empty();
                // Refresh Select2 UI
                $('#subject_id').trigger('change');
            }
        });



    </script>

    <script>
        $(document).ready(function() {
            // Initialize Select2 for multiple subject selection
            $('#subject_id').select2({
                placeholder: "Select Major Subjects",
                allowClear: true,
                width: '100%',
                maximumSelectionLength: 3
            });

            $('#other_subject_id').select2({
                placeholder: "Select Other Subjects",
                allowClear: true,
                width: '100%'
            });

            // Fetch minor subjects on page load
            $('#other_subject_id').html('<option value="">Loading...</option>');
            $.ajax({
                url: '/api/getMinorSubjects/{{ $client }}',
                method: 'GET',
                success: function(response) {
                    $('#other_subject_id').empty();
                    var data = response.data || [];
                    if (data.length > 0) {
                        $.each(data, function(index, subject) {
                            $('#other_subject_id').append('<option value="' + subject.id + '">' + subject.subject_name + '</option>');
                        });
                    } else {
                        $('#other_subject_id').append('<option disabled>No other subjects available</option>');
                    }
                    $('#other_subject_id').trigger('change');
                },
                error: function() {
                    $('#other_subject_id').empty();
                    $('#other_subject_id').trigger('change');
                    console.error('Failed to fetch other subjects.');
                }
            });

            // Dynamic Education Rows
            $(document).on('click', '.addEduRow', function() {
                var currentYear = new Date().getFullYear();
                var yearOptions = '';
                for (var i = currentYear; i >= currentYear - 50; i--) {
                    yearOptions += '<option value="' + i + '"' + (i === currentYear ? ' selected' : '') + '>' + i + '</option>';
                }

                var html = '<tr>' +
                    '<td><small class="text-muted d-block font-weight-bold">Other</small><input type="text" name="edu_school[]" class="form-control" placeholder="Institution Name"></td>' +
                    '<td><input type="text" name="edu_board[]" class="form-control"></td>' +
                    '<td><input type="text" name="edu_roll[]" class="form-control"></td>' +
                    '<td><select name="edu_year[]" class="form-control">' + yearOptions + '</select></td>' +
                    '<td><input type="text" name="edu_subjects[]" class="form-control"></td>' +
                    '<td><input type="text" name="edu_percentage[]" class="form-control"></td>' +
                    '<td><button type="button" class="btn btn-danger btn-sm removeEduRow"><i class="fa fa-trash"></i> Remove</button></td>' +
                '</tr>';
                $('#educationTable tbody').append(html);
            });

            $(document).on('click', '.removeEduRow', function() {
                $(this).closest('tr').remove();
            });

            $('#studentRegistrationForm').on('submit', function(e) {
                e.preventDefault(); // Prevent the form from submitting in the traditional way

                // Create a FormData object
                var formData = new FormData(this);

                // Extract education table data and append as JSON
                var educationData = [];
                $('#educationTable tbody tr').each(function() {
                    var school = $(this).find('input[name="edu_school[]"]').val();
                    var board = $(this).find('input[name="edu_board[]"]').val();
                    var roll = $(this).find('input[name="edu_roll[]"]').val();
                    var year = $(this).find('select[name="edu_year[]"]').val();
                    var subjects = $(this).find('input[name="edu_subjects[]"]').val();
                    var percentage = $(this).find('input[name="edu_percentage[]"]').val();

                    if (school || board || roll || subjects || percentage) {
                        educationData.push({
                            exam_school_name: school,
                            board_university: board,
                            roll_no: roll,
                            passing_year: year,
                            subjects: subjects,
                            percentage: percentage
                        });
                    }
                });
                formData.append('student_education', JSON.stringify(educationData));

                // Remove the array fields from FormData to avoid sending redundant data
                formData.delete('edu_school[]');
                formData.delete('edu_board[]');
                formData.delete('edu_roll[]');
                formData.delete('edu_year[]');
                formData.delete('edu_subjects[]');
                formData.delete('edu_percentage[]');

                // Send an AJAX POST request
                $.ajax({
                    url: "{{ route('registerStudentRecord', ['client' => $client]) }}", // Laravel route for the form submission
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
                        $('#studentRegistrationForm')[0].reset();
                        // console.log('Form submitted successfully');
                        // alert(response.message); // Or display a success message to the user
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
                            //alert('Something went wrong, please try again.');
                        }
                    }
                });

            });

            $('.clearRegistrationForm').on('click', function(e) {
                $('#studentRegistrationForm')[0].reset();
                $('#subject_id').val(null).trigger('change'); // Clear Select2 Visual state
            });
        });
    </script>
@endsection
