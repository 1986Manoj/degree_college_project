import sys

file_path = r'c:\Satish\laravel_projects\Degree_College_Project\resources\views\dashboard\add_new_student.blade.php'

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

start_marker = '            <form id="studentRegistrationForm" enctype="multipart/form-data">'
end_marker = '            </form>'

start_idx = content.find(start_marker)
end_idx = content.find(end_marker, start_idx) + len(end_marker)

new_form = '''            <form id="studentRegistrationForm" enctype="multipart/form-data">
                @csrf
                
                <!-- Admission Information -->
                <h5 class="text-blue mt-4 mb-3">Admission Information</h5>
                <hr>
                <div class="row">
                    <!-- Session Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Session (सत्र)</label>
                            <div class="col-sm-8">
                                 <input type="text" name="session" required class="form-control"
                                    value="{{ $client == 'svj_international_academy' ? '2025-2026' : '2026-2027' }}" readonly>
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

                    <!-- Class Field -->
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Class (कक्षा)</label>
                            <div class="col-sm-8">
                                <select name="class" required class="form-control">
                                    @foreach ($schoolclasses as $class)
                                        <option value='{{ $class->class_slug }}'
                                            @if (old('class') == $class->class_slug) selected @endif>{{ $class->class_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('class')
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
            </form>'''

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content[:start_idx] + new_form + content[end_idx:])

print('Replacements done successfully.')
