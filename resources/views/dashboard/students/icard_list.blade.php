<div class="container">
    <div class="row">
        @if(count($students) > 0)
            @foreach($students as $student)
            <div class="col-md-4 d-flex justify-content-center mb-4">
                <div class="id-card">
                    <!-- School Header -->
                    <table width="100%">
                        <tr>
                            <td width="60">
                                <img src="{{ asset(getSchoolLogo($client)) }}" style="height:50px;width:50px;border-radius:10px;">
                            </td>
                            <td>
                                <div class="schoolname">
                                    <h4>{{ getSchoolName($client) }}</h4>
                                </div>
                            </td>
                        </tr>
                    </table>

                    <!-- Photo -->
                    <div class="photo">
                        <img src="{{ $student->pic ? asset($student->pic) : asset('pics/profile.jpg') }}">
                    </div>

                    <!-- Student Details -->
                    <table width="100%" style="font-size:15px;">
                        <tr><td>Sr.No.</td><td>:</td><td>{{ $student->roll_no }}</td></tr>
                        <tr><td>Name</td><td>:</td><td><b>{{ toTitleCase(getFullName($student->first_name,$student->middle_name,$student->last_name)) }}</b></td></tr>
                        <tr><td>Class</td><td>:</td><td>{{ $student->schoolClass->class_name ?? '' }} {{ $student->section }}</td></tr>
                        <tr><td>Father</td><td>:</td><td>{{ toTitleCase($student->father_name) }}</td></tr>
                        <tr><td>Mother</td><td>:</td><td>{{ toTitleCase($student->mother_name) }}</td></tr>
                        <tr><td>Mobile</td><td>:</td><td>{{ $student->father_contact }}</td></tr>
                        <tr><td>Address</td><td>:</td><td>{{ implode(' ', array_slice(explode(' ', $student->address), 0, 2)) }}</td></tr>
                    </table>

                    <!-- Signature -->
                    <div style="text-align:center;">
                        <img src="{{ asset(getSchoolPrincipalSignature($client)) }}" width="100" height="40">
                        <div><b>Principal</b></div>
                    </div>
                    <hr>
                    <div class="schooladdress">
                        <h5>{{ getSchoolAddress($client) }}<br>{{ getSchoolContact($client) }}</h5>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12 text-center mt-5">
                <h5 class="text-danger">No Students Found for this Course/Class.</h5>
            </div>
        @endif
    </div>
</div>