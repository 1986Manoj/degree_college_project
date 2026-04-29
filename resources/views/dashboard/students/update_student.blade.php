@php
    $activeSubjects = is_string($student->subjects_group) ? json_decode($student->subjects_group, true) : $student->subjects_group;
    $activeOtherSubjects = is_string($student->other_subjects_group) ? json_decode($student->other_subjects_group, true) : $student->other_subjects_group;
    $studentEducation = is_string($student->student_education) ? json_decode($student->student_education, true) : $student->student_education;

    // Ensure they fall back to empty arrays if null or invalid
    $activeSubjects = is_array($activeSubjects) ? $activeSubjects : [];
    $activeOtherSubjects = is_array($activeOtherSubjects) ? $activeOtherSubjects : [];
    $studentEducation = is_array($studentEducation) ? $studentEducation : [];

    $currentYear = date('Y');
@endphp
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

<div class="row pt-4" style="padding:10px;">
    <div class="col-md-12">
        <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">Update Student</h4>
            </div>
        </div>
        <form id="updateStudentRegistrationForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="roll_no" id="roll_no" value="{{ $student->roll_no }}">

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
                                    <option value="{{$session['value']}}" {{ (old('session', $student->session) == $session['value']) ? 'selected' : '' }}>{{$session['label']}}</option>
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
                            <input type="date" name="admission_date" required class="form-control"
                                value="{{ old('admission_date', $student->admission_date ? \Carbon\Carbon::parse($student->admission_date)->format('Y-m-d') : '') }}">
                        </div>
                    </div>
                </div>

                <!-- Course Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Course (कोर्स){{ $student->course }}</label>
                        <div class="col-sm-8">
                            <select name="course" id="update_course_id" required class="form-control">
                                <option value="">Select (चुनें) </option>
                                @isset($courses)
                                    @foreach ($courses as $course)
                                        <option value='{{ $course->id }}' {{   $student->course  == $course->id ? 'selected' : '' }}>{{ $course->course_name }}({{ $course->course_short }})</option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Class Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Class (कक्षा)</label>
                        <div class="col-sm-8">
                            <select name="class" id="update_class_id" required class="form-control">
                                <option value="">Select Class (कक्षा चुनें)</option>
                                @isset($schoolclasses)
                                    @foreach($schoolclasses as $cls)
                                        <option value="{{ $cls->id ?? $cls->class_slug }}" data-id="{{ $cls->id }}" {{ $student->class == ($cls->id ?? $cls->class_slug) ? 'selected' : '' }}>{{ $cls->class_name }}</option>
                                    @endforeach
                                @else
                                    <option value="{{ $student->class }}" data-id="{{ $student->class }}" selected>{{ $student->schoolClass->class_name ?? $student->class }}</option>
                                @endisset
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Subjects Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Major Subjects</label>
                        <div class="col-sm-8">
                            <select name="subjects_group[]" id="update_subject_id" multiple class="form-control custom-select2" style="width: 100%;">
                                @foreach ($activeSubjects as $sub)
                                    <option value="{{ $sub }}" selected>{{ $sub }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Other Subjects Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Other Subjects</label>
                        <div class="col-sm-8">
                            <select name="other_subjects_group[]" id="update_other_subject_id" multiple class="form-control custom-select2" style="width: 100%;">
                                @foreach ($activeOtherSubjects as $sub)
                                    <option value="{{ $sub }}" selected>{{ $sub }}</option>
                                @endforeach
                            </select>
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
                                value="{{ old('student_full_name', $student->student_full_name ?? trim($student->first_name . ' ' . $student->middle_name . ' ' . $student->last_name)) }}">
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
                                    <option value='{{ $gender['value'] }}' @if (old('gender', $student->gender) == $gender['value']) selected @endif>
                                        {{ $gender['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- DOB Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">DOB (जन्म तिथि)</label>
                        <div class="col-sm-8">
                            <input type="date" name="dob" required value="{{ old('dob', $student->dob ? \Carbon\Carbon::parse($student->dob)->format('Y-m-d') : '') }}" class="form-control">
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
                                    <option value='{{ $cat['value'] }}' @if (old('category', $student->category) == $cat['value']) selected @endif>
                                        {{ $cat['label'] }}
                                    </option>
                                @endforeach
                            </select>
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
                                    <option value='{{ $religion['value'] }}' @if (old('religion', $student->religion) == $religion['value']) selected @endif>
                                        {{ $religion['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Caste Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Caste (जाति)</label>
                        <div class="col-sm-8">
                            <input type="text" name="caste" value="{{ old('caste', $student->caste) }}" class="form-control">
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
                            <input type="text" required name="nationality" value="{{ old('nationality', $student->nationality) }}" class="form-control">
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
                                    <option value='{{ $bloodgroup['value'] }}' @if (old('blood_group', $student->blood_group) == $bloodgroup['value']) selected @endif>
                                        {{ $bloodgroup['label'] }}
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
                                <option value="Unmarried" @if (old('marital_status', $student->marital_status) == 'Unmarried') selected @endif>Unmarried (अविवाहित)</option>
                                <option value="Married" @if (old('marital_status', $student->marital_status) == 'Married') selected @endif>Married (विवाहित)</option>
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
                            <input type="text" name="adhar_no" value="{{ old('adhar_no', $student->adhar_no) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- U-Dise No Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">U-Dise No. (यू-डाइस नंबर)</label>
                        <div class="col-sm-8">
                            <input type="text" name="u_dise_no" value="{{ old('u_dise_no', $student->u_dise_no) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- PEN No. Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">PEN No. (पेन नंबर)</label>
                        <div class="col-sm-8">
                            <input type="text" name="pen_no" value="{{ old('pen_no', $student->pen_no) }}" class="form-control">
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
                            <input type="text" name="sr_no" value="{{ old('sr_no', $student->sr_no) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- Apaar Id Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Apaar Id (अपार आईडी)</label>
                        <div class="col-sm-8">
                            <input type="text" name="apaar_id" value="{{ old('apaar_id', $student->apaar_id) }}" class="form-control">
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
                            <input type="text" name="father_name" value="{{ old('father_name', $student->father_name) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- Mother Name Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Mother Name (माता का नाम)</label>
                        <div class="col-sm-8">
                            <input type="text" name="mother_name" value="{{ old('mother_name', $student->mother_name) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- Parents' Income Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Income (आय)</label>
                        <div class="col-sm-8">
                            <input type="text" name="parents_income" value="{{ old('parents_income', $student->parents_income) }}" class="form-control">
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
                            <input type="text" name="address" required value="{{ old('address', $student->address) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- District Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">District (जिला)</label>
                        <div class="col-sm-8">
                            <input type="text" name="district" required value="{{ old('district', $student->district) }}" class="form-control">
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
                                    <option value='{{ $state['value'] }}' @if (old('state', $student->state) == $state['value']) selected @endif>{{ $state['label'] }}</option>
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
                            <input type="number" name="pin_code" value="{{ old('pin_code', $student->pin_code) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- Contact No Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Perm. Contact (स्थायी संपर्क)</label>
                        <div class="col-sm-8">
                            <input type="text" name="contact_no" value="{{ old('contact_no', $student->contact_no) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- Whatsapp No Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Whatsapp No. (व्हाट्सएप नंबर)</label>
                        <div class="col-sm-8">
                            <input type="text" name="whatsapp_no" value="{{ old('whatsapp_no', $student->whatsapp_no) }}" class="form-control">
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
                            <input type="text" name="local_guardian_name" value="{{ old('local_guardian_name', $student->local_guardian_name) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- Relation Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Relation (संबंध)</label>
                        <div class="col-sm-8">
                            <input type="text" name="relation" value="{{ old('relation', $student->relation) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- Local Address Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Local Address (स्थानीय पता)</label>
                        <div class="col-sm-8">
                            <input type="text" name="local_address" value="{{ old('local_address', $student->local_address) }}" class="form-control">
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
                            <input type="text" name="local_guardian_contact" value="{{ old('local_guardian_contact', $student->local_guardian_contact) }}" class="form-control">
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
                            <input type="text" name="last_school_name" value="{{ old('last_school_name', $student->last_school_name ?? $student->prev_school) }}" class="form-control">
                        </div>
                    </div>
                </div>

                <!-- Current State Leaved Time Field -->
                <div class="col-md-4 col-sm-12">
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Leaved Time (छोड़ने का समय)</label>
                        <div class="col-sm-8">
                            <input type="date" name="leaved_time" value="{{ old('leaved_time', $student->leaved_time ? \Carbon\Carbon::parse($student->leaved_time)->format('Y-m-d') : '') }}" class="form-control">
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
                                    <option value='{{ $group['value'] }}' @if (old('group', $student->group) == $group['value']) selected @endif>{{ $group['label'] }}</option>
                                @endforeach
                                <option value="Freedom Fighter" @if (old('group', $student->group) == 'Freedom Fighter') selected @endif>Freedom Fighter (स्वतंत्रता सेनानी)</option>
                                <option value="Sainik Ashrit" @if (old('group', $student->group) == 'Sainik Ashrit') selected @endif>Sainik Ashrit (सैनिक आश्रित)</option>
                                <option value="Handicap" @if (old('group', $student->group) == 'Handicap') selected @endif>Handicap (विकलांग)</option>
                            </select>
                            <small class="text-muted d-block mt-1">Please attach certificate if required (कृपया प्रमाण पत्र संलग्न करें)</small>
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
                <table class="table table-bordered" id="educationTableUpdate">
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
                        @if(!empty($studentEducation) && is_array($studentEducation))
                            @foreach($studentEducation as $edu)
                            <tr>
                                <td>
                                    <input type="text" name="edu_school[]" class="form-control" value="{{ $edu['exam_school_name'] ?? '' }}" placeholder="School Name">
                                </td>
                                <td><input type="text" name="edu_board[]" class="form-control" value="{{ $edu['board_university'] ?? '' }}"></td>
                                <td><input type="text" name="edu_roll[]" class="form-control" value="{{ $edu['roll_no'] ?? '' }}"></td>
                                <td>
                                    <select name="edu_year[]" class="form-control">
                                        @for ($year = $currentYear; $year >= $currentYear - 50; $year--)
                                            <option value="{{ $year }}" {{ ($edu['passing_year'] ?? '') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                        @endfor
                                    </select>
                                </td>
                                <td><input type="text" name="edu_subjects[]" class="form-control" value="{{ $edu['subjects'] ?? '' }}"></td>
                                <td><input type="text" name="edu_percentage[]" class="form-control" value="{{ $edu['percentage'] ?? '' }}"></td>
                                <td><button type="button" class="btn btn-success btn-sm addEduRowUpdate"><i class="fa fa-plus"></i> Add</button> <button type="button" class="btn btn-danger btn-sm removeEduRowUpdate"><i class="fa fa-trash"></i></button></td>
                            </tr>
                            @endforeach
                        @else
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
                                <td><button type="button" class="btn btn-success btn-sm addEduRowUpdate"><i class="fa fa-plus"></i> Add</button></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <hr class="mt-4 mb-4">

            <div class="row">
                <div class="col-md-4 col-sm-12">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary w-100">Update Student Information</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('src/plugins/select2/dist/js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 components
        $('#update_subject_id').select2({ placeholder: "Select Major Subjects", allowClear: true, width: '100%', maximumSelectionLength: 3 });
        $('#update_other_subject_id').select2({ placeholder: "Select Other Subjects", allowClear: true, width: '100%' });

        var activeSubjects = @json($activeSubjects);
        var activeOtherSubjects = @json($activeOtherSubjects);

        // Fetch Minor Subjects
        $.ajax({
            url: '/api/getMinorSubjects/{{ $client }}',
            method: 'GET',
            success: function(response) {
                $('#update_other_subject_id').empty();
                var data = response.data || [];
                if (data.length > 0) {
                    $.each(data, function(index, subject) {
                        var isSelected = activeOtherSubjects.includes(String(subject.id)) || activeOtherSubjects.includes(subject.subject_name) ? 'selected' : '';
                        $('#update_other_subject_id').append('<option value="' + subject.id + '" ' + isSelected + '>' + subject.subject_name + '</option>');
                    });
                } else {
                    $('#update_other_subject_id').append('<option disabled>No other subjects available</option>');
                }
                $('#update_other_subject_id').trigger('change');
            }
        });

        // Course Change -> Get Classes
        $('#update_course_id').change(function() {
            var courseId = $(this).val();
            if (courseId) {
                $('#update_class_id').html('<option value="">Loading...</option>');
                $.ajax({
                    url: '/api/getClassesByCourse/{{ $client }}',
                    data: { course_id: courseId },
                    method: 'GET',
                    success: function(response) {
                        $('#update_class_id').empty().append('<option value="">Select Class (कक्षा चुनें)</option>');
                        var data = response.data || response;
                        if (data && data.length > 0) {
                            $.each(data, function(index, schoolClass) {
                                $('#update_class_id').append('<option value="' + schoolClass.id + '" data-id="' + schoolClass.id + '">' + schoolClass.class_name + '</option>');
                            });
                        }
                    }
                });
            }
        });

        // Class Change -> Get Subjects
        $('#update_class_id').change(function() {
            var classId = $(this).find(':selected').data('id') || $(this).val();
            if (classId) {
                $('#update_subject_id').html('<option value="">Loading...</option>').trigger('change');
                $.ajax({
                    url: '/api/getSubjectsByClass/{{ $client }}',
                    data: { class_id: classId },
                    method: 'GET',
                    success: function(response) {
                        $('#update_subject_id').empty();
                        var data = response.data || [];
                        if (data.length > 0) {
                            $.each(data, function(index, item) {
                                if (item.subject) {
                                    var isSel = activeSubjects.includes(String(item.subject.id)) || activeSubjects.includes(item.subject.subject_name) || activeSubjects.includes(item.subject.slug) ? 'selected' : '';
                                    $('#update_subject_id').append('<option value="' + item.subject.id + '" ' + isSel + '>' + item.subject.subject_name + '</option>');
                                }
                            });
                        }
                        $('#update_subject_id').trigger('change');
                    }
                });
            }
        });

        // Automatically load subjects for initially selected class
        if ($('#update_class_id').val()) {
            $('#update_class_id').trigger('change');
        }

        // Dynamic Education Rows
        $(document).on('click', '.addEduRowUpdate', function() {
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
                '<td><button type="button" class="btn btn-danger btn-sm removeEduRowUpdate"><i class="fa fa-trash"></i> Remove</button></td>' +
            '</tr>';
            $('#educationTableUpdate tbody').append(html);
        });

        $(document).on('click', '.removeEduRowUpdate', function() {
            $(this).closest('tr').remove();
        });

        // Handle Form Submission
        $('#updateStudentRegistrationForm').on('submit', function(e) {
            e.preventDefault();
            $('#loader').show();

            var formData = new FormData(this);
            var educationData = [];

            $('#educationTableUpdate tbody tr').each(function() {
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

            // Delete arrays from raw form serialization to prevent conflicts
            formData.delete('edu_school[]');
            formData.delete('edu_board[]');
            formData.delete('edu_roll[]');
            formData.delete('edu_year[]');
            formData.delete('edu_subjects[]');
            formData.delete('edu_percentage[]');

            $.ajax({
                url: "{{ route('updateStudentRecord', ['client' => $client]) }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    toastr.success(response?.message || 'Student records updated successfully.', 'Success');
                    $('#loader').hide();
                },
                error: function(xhr) {
                    var errors = xhr.responseJSON && xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            toastr.error(value[0], 'Error');
                        });
                    } else {
                        toastr.error('Something went wrong, please try again.', 'Error');
                    }
                    $('#loader').hide();
                }
            });
        });
    });
</script>
