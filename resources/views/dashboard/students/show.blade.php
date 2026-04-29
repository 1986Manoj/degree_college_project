@extends('layouts.dashboardapp')


@section('content')
    <!------------------------------->
    <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 mb-30" id="printableSection">
            <div class="pd-20 card-box height-100-p">
                <div class="profile-photo">
                    <a href="modal" data-toggle="modal" data-target="#modal" class="edit-avatar"><i
                            class="fa fa-pencil"></i></a>
                    <img src="{{ $student->pic ? asset($student->pic) : asset('pics/profile.jpg') }}" alt=""
                        class="avatar-photo" height="100" width="100">
                    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <form method="POST" action="{{ url("{$client}/updateStudentPic") }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body pd-5">
                                        <div class="img-container">
                                            <img id="image" src="{{ asset('students/' . $student->pic) }}"
                                                alt="Picture">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="roll_no" value="{{ $student->roll_no }}"
                                            class="form-control">
                                        <input type="file" name="pic" class="form-control" id="logoInput"
                                            onchange="previewLogo()">
                                        <input type="submit" value="Update" class="btn btn-primary">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <h5 class="text-center h5 mb-0">{{ $student->student_full_name }}
                    {{ $student->last_name }}</h5>
                <p class="text-center text-muted font-14">{{ $student->roll_no }}</p>
                @php
                    if (!function_exists('getSubjectNames')) {
                        function getSubjectNames($subjectData) {
                            $raw = is_string($subjectData) ? json_decode($subjectData, true) : $subjectData;
                            $arr = is_array($raw) ? $raw : [];
                            if (empty($arr)) return '';

                            return \App\Models\Subject::where(function($q) use ($arr) {
                                $ids = array_filter($arr, 'is_numeric');
                                $strings = array_filter($arr, function($v) { return !is_numeric($v); });
                                if (!empty($ids)) $q->orWhereIn('id', $ids);
                                if (!empty($strings)) {
                                    $q->orWhereIn('subject_name', $strings)->orWhereIn('slug', $strings);
                                }
                            })->pluck('subject_name')->implode(', ');
                        }
                    }
                    $majorSubjects = getSubjectNames($student->subjects_group);
                    $otherSubjects = getSubjectNames($student->other_subjects_group);
                @endphp
                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Acadmic Information</h5>
                    <table class='table'>

                        <tr>
                            <td><strong>Admission Date:</strong></td>
                            <td>{{ $student->admission_date->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>class:</strong></td>
                            <td>{{ $student->schoolClass->class_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Current Year:</strong></td>
                            <td>{{ getClassYear($student->class) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Major Subjects:</strong></td>
                            <td>{{ $majorSubjects ?: 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Other Subjects:</strong></td>
                            <td>{{ $otherSubjects ?: 'N/A' }}</td>
                        </tr>
                        {{-- <tr>
                            <td><strong>Medium:</strong></td>
                            <td>{{ $student->medium }}</td>
                        </tr>
                        <tr>
                            <td><strong>Side:</strong></td>
                            <td>{{ $student->side }}</td>
                        </tr> --}}
                        <tr>
                            <td><strong>Current Session:</strong></td>
                            <td>{{ $student->session }}</td>
                        </tr>
                        {{-- <tr>
                            <td><strong>Board:</strong></td>
                            <td>{{ $student->board }}</td>
                        </tr> --}}
                        <tr>
                            <td><strong>Pen No.:</strong></td>
                            <td>{{ $student->pen_no }}</td>
                        </tr>
                        <tr>
                            <td><strong>U-Dise No.:</strong></td>
                            <td>{{ $student->u_dise_no }}</td>
                        </tr>
                        <tr>
                            <td><strong>SR. No.:</strong></td>
                            <td>{{ $student->sr_no }}</td>
                        </tr>

                        <tr>
                            <td><strong>APAAR ID.:</strong></td>
                            <td>{{ $student->apaar_id }}</td>
                        </tr>
                        {{-- <tr>
                            <td><strong>APAAR STATUS:</strong></td>
                            <td>{{ $student->apar_status }}</td>
                        </tr> --}}


                    </table>

                </div>
                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Personal Information</h5>
                    <table class='table'>
                        <tr>
                            <td><strong>Gender:</strong></td>
                            <td>{{ $student->gender }}</td>
                        </tr>
                        <tr>
                            <td><strong>Category:</strong></td>
                            <td>{{ $student->category }}</td>
                        </tr>
                        <tr>
                            <td><strong>DOB:</strong></td>
                            <td>{{ $student->dob->format('d-m-Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Religion:</strong></td>
                            <td>{{ $student->religion }}</td>
                        </tr>
                        <tr>
                            <td><strong>Nationality:</strong></td>
                            <td>{{ $student->nationality }}</td>
                        </tr>
                        <tr>
                            <td><strong>Group:</strong></td>
                            <td>{{ $student->group }}</td>
                        </tr>
                        <tr>
                            <td><strong>Blood Group:</strong></td>
                            <td>{{ $student->blood_group }}</td>
                        </tr>
                        <tr>
                            <td><strong>Adhar No:</strong></td>
                            <td>{{ $student->adhar_no }}</td>
                        </tr>

                        {{-- <tr>
                            <td><strong>House Group:</strong></td>
                            <td>{{ $student->house_group }}</td>
                        </tr> --}}
                    </table>

                </div>
                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Contact Information</h5>
                    <table class='table'>
                        <tr>
                            <td><strong>Contact No:</strong></td>
                            <td>{{ $student->contact_no }}</td>
                        </tr>
                        <tr>
                            <td><strong>Address:</strong></td>
                            <td>{{ $student->address }}</td>
                        </tr>
                        <tr>
                            <td><strong>District:</strong></td>
                            <td>{{ $student->district }}</td>
                        </tr>
                        <tr>
                            <td><strong>State:</strong></td>
                            <td>{{ $student->state }}</td>
                        </tr>

                    </table>

                </div>
                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Parent's Information</h5>
                    <table class='table'>

                        <tr>
                            <td><strong>Father Name:</strong></td>
                            <td>{{ $student->father_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Mother Name:</strong></td>
                            <td>{{ $student->mother_name }}</td>
                        </tr>

                        {{-- <tr>
                            <td><strong>Father Email:</strong></td>
                            <td>{{ $student->father_email }}</td>
                        </tr> --}}
                        {{-- <tr>
                            <td><strong>Father Aadhar No.:</strong></td>
                            <td>{{ $student->father_adhar_no }}</td>
                        </tr> --}}
                        {{--
                        <tr>
                            <td><strong>Mother Aadhar No.:</strong></td>
                            <td>{{ $student->mother_aadhar_no }}</td>
                        </tr> --}}

                    </table>

                </div>
                {{-- <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Transport Information</h5>
                    <table class='table'>

                        <tr>
                            <td><strong>Transport:</strong></td>
                            <td>{{ $student->transport }}</td>
                        </tr>
                        <tr>
                            <td><strong>Transport Pick Location:</strong></td>
                            <td>{{ $student->transport_pick_location }}</td>
                        </tr>
                        <tr>
                            <td><strong>Vehicle No:</strong></td>
                            <td>{{ $student->alloted_vehicle }}</td>
                        </tr>
                        <tr>
                            <td><strong>Transport Active Months:</strong></td>
                            <td>{{ $student->transport_active_months }}</td>
                        </tr>
                    </table>

                </div>
                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Previous School</h5>
                    <table class='table'>

                        <tr>
                            <td><strong>Previous School:</strong></td>
                            <td>{{ $student->prev_school }}</td>
                        </tr>
                        <tr>
                            <td><strong>Last Class:</strong></td>
                            <td>{{ $student->prevSchoolClass ? $student->prevSchoolClass->class_name : '' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Marks:</strong></td>
                            <td>{{ $student->previous_class_obtained_number }} /
                                {{ $student->previous_class_maximum_number }}</td>
                        </tr>
                        <tr>
                            <td><strong>Percentage(%):</strong></td>
                            <td>{{ $student->previous_class_percentage }}%</td>
                        </tr>
                    </table>

                </div>
                @php
                    $submitDocumentsArray = $student->submit_documents ? explode(',', $student->submit_documents) : [];
                @endphp
                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Submit Document's</h5>
                    <table class='table'>
                        <tr>
                            <td><strong>TC:</strong></td>
                            <td>{{ in_array('TC', $submitDocumentsArray) ? 'YES' : 'NO' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Previous Class Marksheet:</strong></td>
                            <td>{{ in_array('PREVIOUS_CLASS_MARKSHEET', $submitDocumentsArray) ? 'YES' : 'NO' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Aadhar card:</strong></td>
                            <td>{{ in_array('AADHAR_CARD', $submitDocumentsArray) ? 'YES' : 'NO' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Father's Aadhar card:</strong></td>
                            <td>{{ in_array('FATHERS_AADHAR_CARD', $submitDocumentsArray) ? 'YES' : 'NO' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Mother's Aadhar card:</strong></td>
                            <td>{{ in_array('MOTHERS_AADHAR_CARD', $submitDocumentsArray) ? 'YES' : 'NO' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Birth Certificate:</strong></td>
                            <td>{{ in_array('BIRTH_CERTIFICATE', $submitDocumentsArray) ? 'YES' : 'NO' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Affidavit (if):</strong></td>
                            <td>{{ in_array('AFFIDAVIT_IF', $submitDocumentsArray) ? 'YES' : 'NO' }}</td>
                        </tr>
                    </table>

                </div> --}}
                <div class="text-right">
                    <button id="printBtn" class="btn btn-primary" onclick="printSection()">
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
            </div>
        </div>



        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 mb-30">
            <div class="card-box height-100-p overflow-hidden">
                <div class="profile-tab height-100-p">
                    <div class="tab height-100-p">
                        <ul class="nav nav-tabs customtab" role="tablist">
                            <li class="nav-item active">
                                <a class="nav-link" data-toggle="tab" href="#fees_submit" role="tab">Submit Fees</a>
                            </li>


                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#update_info" role="tab">Update Student
                                    Information</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <!-- Tasks Tab start -->
                            <div class="tab-pane fade  show active" id="fees_submit" role="tabpanel">
                                @include('dashboard.students.submit_fees', ['feesSetup' => $feesSetup ?? []])
                            </div>


                            <!-- Setting Tab End -->
                            <!-- Setting Tab start -->
                            <div class="tab-pane fade height-100-p" id="update_info" role="tabpanel">
                                @include('dashboard.students.update_student')
                            </div>
                            <!-- Setting Tab End -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!------------------------------->

    <style>
        .highlight-title {
            font-weight: bold;
            color: #ff0000;
        }
    </style>

    <script>
        function previewLogo() {
            var logoInput = document.getElementById('logoInput');
            var logoPreview = document.getElementById('image');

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
    </script>
    <script>
        function printSection() {
            var printWindow = window.open('', '_blank');

            // HTML Document & CSS for Form Print
            printWindow.document.write('<html><head><title>Student Profile Form</title>');
            printWindow.document.write('<style>');
            printWindow.document.write(`
                body { font-family: 'Helvetica', 'Arial', sans-serif; margin: 0; padding: 30px; color: #000; }
                .main-title { text-align: center; background: #2a3f54; color: #fff; padding: 10px; font-weight: bold; border: 1px solid #000; margin-bottom: 20px; text-transform: uppercase; font-size: 18px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                .info-table { width: 100%; border-collapse: collapse; table-layout: fixed; margin-bottom: 25px; }
                .info-table th, .info-table td { border: 1px solid #000; padding: 10px 12px; font-size: 14px; }
                .info-table th { background-color: #f2f2f2; text-align: left; width: 25%; font-weight: bold; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                .photo-cell { text-align: center; vertical-align: middle; width: 130px; }
                .student-photo { width: 110px; height: 130px; border: 1px solid #000; object-fit: cover; }
                .section-title { font-size: 16px; font-weight: bold; margin-top: 10px; margin-bottom: 10px; text-decoration: underline; text-transform: uppercase; }
            `);
            printWindow.document.write('</style></head><body>');

            printWindow.document.write('<div class="main-title">Student Profile Form</div>');

            // 1. Basic Info & Photo
            printWindow.document.write('<table class="info-table">');
            printWindow.document.write('<tr><th>Full Name</th><td colspan="2" style="font-size: 16px; font-weight: bold; text-transform: uppercase;">{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</td>');
            printWindow.document.write('<td rowspan="4" class="photo-cell"><img src="{{ $student->pic ? asset($student->pic) : asset("pics/profile.jpg") }}" class="student-photo"></td></tr>');
            printWindow.document.write('<tr><th>Roll Number</th><td colspan="2">{{ $student->roll_no }}</td></tr>');
            printWindow.document.write('<tr><th>Class</th><td colspan="2">{{ $student->schoolClass->class_name ?? "" }}</td></tr>');
            printWindow.document.write('<tr><th>Admission Date</th><td colspan="2">{{ $student->admission_date ? $student->admission_date->format("d-m-Y") : "" }}</td></tr>');
            printWindow.document.write('</table>');

            // 2. Academic Info
            printWindow.document.write('<div class="section-title">Academic Information</div>');
            printWindow.document.write('<table class="info-table">');
            printWindow.document.write('<tr><th>Current Session</th><td>{{ $student->session }}</td><th>Current Year</th><td>{{ getClassYear($student->class) }}</td></tr>');
            printWindow.document.write('<tr><th>Major Subjects</th><td colspan="3">{{ $majorSubjects ?: "N/A" }}</td></tr>');
            printWindow.document.write('<tr><th>Other Subjects</th><td colspan="3">{{ $otherSubjects ?: "N/A" }}</td></tr>');
            printWindow.document.write('<tr><th>Pen No.</th><td>{{ $student->pen_no }}</td><th>U-Dise No.</th><td>{{ $student->u_dise_no }}</td></tr>');
            printWindow.document.write('<tr><th>SR. No.</th><td>{{ $student->sr_no }}</td><th>APAAR ID</th><td>{{ $student->apaar_id }}</td></tr>');
            printWindow.document.write('</table>');

            // 3. Personal Info
            printWindow.document.write('<div class="section-title">Personal Information</div>');
            printWindow.document.write('<table class="info-table">');
            printWindow.document.write('<tr><th>Gender</th><td>{{ $student->gender }}</td><th>Category</th><td>{{ $student->category }}</td></tr>');
            printWindow.document.write('<tr><th>Date of Birth</th><td>{{ $student->dob ? $student->dob->format("d-m-Y") : "" }}</td><th>Religion</th><td>{{ $student->religion }}</td></tr>');
            printWindow.document.write('<tr><th>Nationality</th><td>{{ $student->nationality }}</td><th>Group</th><td>{{ $student->group }}</td></tr>');
            printWindow.document.write('<tr><th>Blood Group</th><td>{{ $student->blood_group }}</td><th>Aadhar No</th><td>{{ $student->adhar_no }}</td></tr>');
            printWindow.document.write('</table>');

            // 4. Contact & Parent Info
            printWindow.document.write('<div class="section-title">Contact & Parent Information</div>');
            printWindow.document.write('<table class="info-table">');
            printWindow.document.write('<tr><th>Father Name</th><td>{{ $student->father_name }}</td><th>Mother Name</th><td>{{ $student->mother_name }}</td></tr>');
            printWindow.document.write('<tr><th>Contact No</th><td>{{ $student->contact_no }}</td><th>Address</th><td>{{ $student->address }}, {{ $student->district }}, {{ $student->state }}</td></tr>');
            printWindow.document.write('</table>');

            // 5. Signatures section
            printWindow.document.write('<div style="margin-top: 60px; display: flex; justify-content: space-between; font-weight: bold; padding: 0 20px;">');
            printWindow.document.write('<div style="border-top: 1px solid #000; width: 200px; text-align: center; padding-top: 5px;">Parent\'s Signature</div>');
            printWindow.document.write('<div style="border-top: 1px solid #000; width: 200px; text-align: center; padding-top: 5px;">Principal\'s Signature</div>');
            printWindow.document.write('</div>');

            printWindow.document.write('</body></html>');
            printWindow.document.close();

            // Wait slightly for the student image to load before triggering the print
            setTimeout(function() {
                printWindow.print();
            }, 500);
        }
    </script>
@endsection
