@extends('layouts.dashboardapp')

@section('content')
    <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 mb-30" id="printableSection">
            <div class="pd-20 card-box height-100-p">
                <div class="profile-photo">
                    <a href="modal" data-toggle="modal" data-target="#modal" class="edit-avatar"><i class="fa fa-pencil"></i></a>
                    <img id="api_pic" src="{{ $student->pic ? asset($student->pic) : asset('pics/profile.jpg') }}" alt="" class="avatar-photo" height="100" width="100">
                    
                    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <form method="POST" action="{{ url("{$client}/updateStudentPic") }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-body pd-5">
                                        <div class="img-container">
                                            <img id="image" src="{{ $student->pic ? asset($student->pic) : asset('pics/profile.jpg') }}" alt="Picture">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="roll_no" value="{{$student->roll_no}}" class="form-control">
                                        <input type="file" name="pic" class="form-control" id="logoInput" onchange="previewLogo()">
                                        <input type="submit" value="Update" class="btn btn-primary">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <h5 class="text-center h5 mb-0" id="api_full_name">{{ $student->first_name }} {{ $student->last_name }}</h5>
                <p class="text-center text-muted font-14" id="api_roll_no">{{ $student->roll_no }}</p>

                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Acadmic Information</h5>
                    <table class='table'>
                        <tr><td><strong>Active Status:</strong></td><td id="api_active_status">Loading...</td></tr>
                        <tr><td><strong>Admission Date:</strong></td><td id="api_admission_date">Loading...</td></tr>
                        <tr><td><strong>class:</strong></td><td id="api_class_name">Loading...</td></tr>
                        <tr><td><strong>Section:</strong></td><td id="api_section">Loading...</td></tr>
                        <tr><td><strong>Medium:</strong></td><td id="api_medium">Loading...</td></tr>
                        <tr><td><strong>Side:</strong></td><td id="api_side">Loading...</td></tr>
                        <tr><td><strong>Current Session:</strong></td><td id="api_session">Loading...</td></tr>
                        <tr><td><strong>Board:</strong></td><td id="api_board">Loading...</td></tr>
                        <tr><td><strong>Pen No.:</strong></td><td id="api_pen_no">Loading...</td></tr>
                        <tr><td><strong>U-Dise No.:</strong></td><td id="api_u_dise_no">Loading...</td></tr>
                        <tr><td><strong>SR. No.:</strong></td><td id="api_sr_no">Loading...</td></tr>
                        <tr><td><strong>APAAR ID.:</strong></td><td id="api_apaar_id">Loading...</td></tr>
                        <tr><td><strong>APAAR STATUS:</strong></td><td id="api_apar_status">Loading...</td></tr>
                    </table>
                </div>

                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Personal Information</h5>
                    <table class='table'>
                        <tr><td><strong>Gender:</strong></td><td id="api_gender">Loading...</td></tr>
                        <tr><td><strong>Category:</strong></td><td id="api_category">Loading...</td></tr>
                        <tr><td><strong>DOB:</strong></td><td id="api_dob">Loading...</td></tr>
                        <tr><td><strong>Religion:</strong></td><td id="api_religion">Loading...</td></tr>
                        <tr><td><strong>Nationality:</strong></td><td id="api_nationality">Loading...</td></tr>
                        <tr><td><strong>Adhar No:</strong></td><td id="api_adhar_no">Loading...</td></tr>
                        <tr><td><strong>House Group:</strong></td><td id="api_house_group">Loading...</td></tr>
                    </table>
                </div>

                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Contact Information</h5>
                    <table class='table'>
                        <tr><td><strong>Address:</strong></td><td id="api_address">Loading...</td></tr>
                        <tr><td><strong>District:</strong></td><td id="api_district">Loading...</td></tr>
                        <tr><td><strong>State:</strong></td><td id="api_state">Loading...</td></tr>
                    </table>
                </div>

                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Parent's Information</h5>
                    <table class='table'>
                        <tr><td><strong>Father Name:</strong></td><td id="api_father_name">Loading...</td></tr>
                        <tr><td><strong>Father Contact:</strong></td><td id="api_father_contact">Loading...</td></tr>
                        <tr><td><strong>Mother Name:</strong></td><td id="api_mother_name">Loading...</td></tr>
                    </table>
                </div>

                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Transport Information</h5>
                    <table class='table'>
                        <tr><td><strong>Transport:</strong></td><td id="api_transport">Loading...</td></tr>
                        <tr><td><strong>Pick Location:</strong></td><td id="api_transport_location">Loading...</td></tr>
                        <tr><td><strong>Vehicle No:</strong></td><td id="api_vehicle_no">Loading...</td></tr>
                    </table>
                </div>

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
                            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#fees_submit" role="tab">Submit Fees</a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#submit_prev_fees" role="tab">Submit Previous Fees</a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#attendance" role="tab">Attandance Information</a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#result" role="tab">Result</a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#update_info" role="tab">Update Student Information</a> </li>
                        </ul>
                        
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="fees_submit" role="tabpanel">
                                @include('dashboard.students.student_panel.submit_fees_panel', ['feesDetail' => $feesDetail, 'student' => $student, 'submitFeesHeader'=>$submitFeesHeader, 'selectedSession' => $selectedSession, 'monthlyFeesSummary' => $monthlyFeesSummary])
                            </div>
                            <div class="tab-pane fade" id="submit_prev_fees" role="tabpanel">
                                @include('dashboard.students.submit_prev_fees', ['student' => $student])
                            </div>
                            <div class="tab-pane fade" id="attendance" role="tabpanel"><h6>Attandance Information...........</h6></div>
                            <div class="tab-pane fade" id="result" role="tabpanel"><h6>Result Information...........</h6></div>
                            <div class="tab-pane fade" id="update_info" role="tabpanel">
                                @include('dashboard.students.update_student', ['student' => $student, 'schoolclasses' => $schoolclasses, 'sessions' => $sessions, 'mediums' => $mediums, 'sides' => $sides, 'groups' => $groups, 'states' => $states, 'yesnooptions' => $yesnooptions, 'genders' => $genders, 'religions' => $religions, 'bloodgroups' => $bloodgroups, 'categories' => $categories, 'sections' => $sections])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            const client = "{{ $client }}";
            const rollNo = "{{ $student->roll_no }}";

            // Call SNIIC API
            $.ajax({
                url: `https://sniic.in/api/getStudentFullInfo/${client}?roll_no=${rollNo}`,
                type: 'GET',
                success: function(response) {
                    if (response.status === 'success') {
                        const s = response.student_info.student;

                        // Header & Photo
                        $('#api_full_name').text(s.student_full_name);
                        $('#api_roll_no').text(s.roll_no);
                        if(s.pic) $('#api_pic').attr('src', 'https://sniic.in/' + s.pic);

                        // Academic Information
                        $('#api_active_status').text(s.active_status);
                        $('#api_admission_date').text(s.admission_date);
                        $('#api_class_name').text(s.school_class ? s.school_class.class_name : 'N/A');
                        $('#api_section').text(s.section);
                        $('#api_medium').text(s.medium);
                        $('#api_side').text(s.side);
                        $('#api_session').text(s.session);
                        $('#api_board').text(s.board);
                        $('#api_pen_no').text(s.pen_no);
                        $('#api_u_dise_no').text(s.u_dise_no);
                        $('#api_sr_no').text(s.sr_no);
                        $('#api_apaar_id').text(s.apaar_id);
                        $('#api_apar_status').text(s.apar_status);

                        // Personal Information
                        $('#api_gender').text(s.gender);
                        $('#api_category').text(s.category);
                        $('#api_dob').text(s.dob);
                        $('#api_religion').text(s.religion);
                        $('#api_nationality').text(s.nationality);
                        $('#api_adhar_no').text(s.adhar_no);
                        $('#api_house_group').text(s.house_group);

                        // Contact
                        $('#api_address').text(s.address);
                        $('#api_district').text(s.district);
                        $('#api_state').text(s.state);

                        // Parent
                        $('#api_father_name').text(s.father_name);
                        $('#api_father_contact').text(s.father_contact);
                        $('#api_mother_name').text(s.mother_name);

                        // Transport
                        $('#api_transport').text(s.transport);
                        $('#api_transport_location').text(s.transport_pick_location);
                        $('#api_vehicle_no').text(s.alloted_vehicle);
                    }
                }
            });
        });

        // Your Original Scripts
        function previewLogo() {
            var logoInput = document.getElementById('logoInput');
            var logoPreview = document.getElementById('image');
            if (logoInput.files && logoInput.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) { logoPreview.src = e.target.result; }
                reader.readAsDataURL(logoInput.files[0]);
            }
        }
        function printSection() { window.print(); }
    </script>

    <style>
        .highlight-title { font-weight: bold; color: #ff0000; }
        @media print {
            body * { visibility: hidden; }
            #printableSection, #printableSection * { visibility: visible; }
            #printableSection { position: absolute; top: 0; left: 0; }
        }
    </style>
@endsection