import sys

file_path = r'c:\Satish\laravel_projects\Degree_College_Project\resources\views\dashboard\add_new_student.blade.php'

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Extract the Student Photo section and remove it from the end
photo_section_marker = """                <!-- Student Photo -->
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
                </div>"""

content = content.replace(photo_section_marker, '')

# 2. Insert the Student Photo section at the top, just below @csrf
insert_photo_marker = "                @csrf"
photo_section_insert = """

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
"""

content = content.replace(insert_photo_marker, insert_photo_marker + photo_section_insert)

# 3. Create the Educational Qualifications Dynamic Section
edu_section = """
                <!-- Educational Qualifications -->
                <h5 class="text-blue mt-4 mb-3">Educational Qualifications (शैक्षिक योग्यता)</h5>
                <hr>
                <div class="table-responsive">
                    <table class="table table-bordered" id="educationTable">
                        <thead class="thead-light">
                            <tr>
                                <th>School/Mahavidhyalay Name</th>
                                <th>Board/University</th>
                                <th>Roll No.</th>
                                <th>Passing Year</th>
                                <th>Subjects</th>
                                <th>Percentage (%)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="edu_school[]" class="form-control" placeholder="High School..."></td>
                                <td><input type="text" name="edu_board[]" class="form-control"></td>
                                <td><input type="text" name="edu_roll[]" class="form-control"></td>
                                <td><input type="text" name="edu_year[]" class="form-control"></td>
                                <td><input type="text" name="edu_subjects[]" class="form-control"></td>
                                <td><input type="text" name="edu_percentage[]" class="form-control"></td>
                                <td><button type="button" class="btn btn-success btn-sm addEduRow"><i class="fa fa-plus"></i> Add</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
"""

# 4. Insert before the submit buttons
submit_buttons_marker = """                <hr class="mt-4 mb-4">

                <div class="row">
                    <div class="col-md-4 col-sm-12">
                        <div class="form-group">
                            <button type="submit" id="registerStudent" class="btn btn-primary w-100">Save</button>
                        </div>"""

content = content.replace(submit_buttons_marker, edu_section + '\n' + submit_buttons_marker)

# 5. Add JavaScript for dynamic row adding
js_marker = """    <script>
        $(document).ready(function() {"""
        
dynamic_js = """
            // Dynamic Education Rows
            $(document).on('click', '.addEduRow', function() {
                var html = '<tr>' +
                    '<td><input type="text" name="edu_school[]" class="form-control"></td>' +
                    '<td><input type="text" name="edu_board[]" class="form-control"></td>' +
                    '<td><input type="text" name="edu_roll[]" class="form-control"></td>' +
                    '<td><input type="text" name="edu_year[]" class="form-control"></td>' +
                    '<td><input type="text" name="edu_subjects[]" class="form-control"></td>' +
                    '<td><input type="text" name="edu_percentage[]" class="form-control"></td>' +
                    '<td><button type="button" class="btn btn-danger btn-sm removeEduRow"><i class="fa fa-trash"></i> Remove</button></td>' +
                '</tr>';
                $('#educationTable tbody').append(html);
            });

            $(document).on('click', '.removeEduRow', function() {
                $(this).closest('tr').remove();
            });
"""

content = content.replace(js_marker, js_marker + dynamic_js)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print('Successfully applied changes.')
