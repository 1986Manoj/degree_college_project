@extends('layouts.dashboardapp')


@section('content')
    <!------------------------------->
	<div class="row">
        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 mb-30">
            <div class="pd-20 card-box height-100-p">
                <div class="profile-photo">
                    <a href="modal" data-toggle="modal" data-target="#modal" class="edit-avatar"><i class="fa fa-pencil"></i></a>
                    <img src="{{ asset($staff->pic) }}" alt="" class="avatar-photo" style='border:1px solid black;height:200px;width:200px;'>
                    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <form method="POST" action="{{ url("{$client}/updateStaffPic") }}" enctype="multipart/form-data">
                                    @csrf
                                <div class="modal-body pd-5">
                                    <div class="img-container">
                                        <img id="image" src="{{ asset('staff/' . $staff->pic) }}" alt="Picture">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <input type="hidden" name="staff_id" value="{{$staff->staff_id}}" class="form-control">
                                    <input type="file" name="pic" class="form-control" id="logoInput" onchange="previewLogo()">
                                    <input type="submit" value="Update" class="btn btn-primary">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <br><br> <br><br>
                <h5 class="text-center h5 mb-0" style="color: {{ $staff->active_status === 'ACTIVE' ? 'green' : 'red' }};">{{ $staff->first_name }} {{ $staff->middle_name }} {{ $staff->last_name }}</h5>
                <p class="text-center text-muted font-14" style="color: {{ $staff->active_status === 'ACTIVE' ? 'green' : 'red' }};">{{ $staff->staff_id }}</p>

                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Profile Status</h5>
                    <table class='table'>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td style="color: {{ $staff->active_status === 'ACTIVE' ? 'green' : 'red' }};font-weight: bold;">
                                {{ customTitleCase($staff->active_status) }}
                            </td>
                        </tr>
                            <tr>
                            <td><strong>Post:</strong></td>
                            <td style="color: {{ $staff->active_status === 'ACTIVE' ? 'green' : 'red' }};font-weight: bold;">
                                {{ customTitleCase($staff->post) }}
                            </td>
                        </tr>
                        @if (auth()->user()->job_title === 'ADMIN' || auth()->user()->job_title === 'PRINCIPAL')
                        <tr>
                            <td><strong>Salary:</strong></td>
                            <td style="color: {{ $staff->active_status === 'ACTIVE' ? 'green' : 'red' }};font-weight: bold;">
                                {{ '₹' . customTitleCase($staff->salary) }}
                            </td>
                        </tr>
                        @endif

                    </table>
                </div>

                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Personal Information</h5>
                    <table class='table'>
                        <tr>
                            <td><strong>Father Name:</strong></td>
                            <td>{{ $staff->father_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Gender:</strong></td>
                            <td>{{ $staff->gender }}</td>
                        </tr>
                        <tr>
                            <td><strong>Category:</strong></td>
                            <td>{{ $staff->category }}</td>
                        </tr>
                        <tr>
                            <td><strong>DOB:</strong></td>
                            <td>{{ $staff->dob }}</td>
                        </tr>
                        <tr>
                            <td><strong>Religion:</strong></td>
                            <td>{{ $staff->religion }}</td>
                        </tr>
                        <tr>
                            <td><strong>Nationality:</strong></td>
                            <td>{{ $staff->nationality }}</td>
                        </tr>
                        <tr>
                            <td><strong>Adhar No:</strong></td>
                            <td>{{ $staff->adhar_no }}</td>
                        </tr>
                    </table>

                </div>

                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Contact Information</h5>
                    <table class='table'>
                        <tr>
                            <td><strong>Contact No:</strong></td>
                            <td>{{ $staff->contact_no }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td>{{ $staff->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Address:</strong></td>
                            <td>{{ $staff->address }}</td>
                        </tr>
                        <tr>
                            <td><strong>District:</strong></td>
                            <td>{{ $staff->district }}</td>
                        </tr>
                        <tr>
                            <td><strong>State:</strong></td>
                            <td>{{ $staff->state }}</td>
                        </tr>

                    </table>

                </div>

                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Acadmic Information</h5>

                           <table class='table'>
                           <!--<tr><th>Qualification</th><th>Year</th><th>Board/University</th><th>%</th></tr>-->
                           <!--<tr><td>High School  </td><td>{{ $staff->high_school_year }}</td><td>{{ $staff->high_school_board }}</td><td>{{ $staff->high_school_per }}%</td></tr>-->
                           <!--<tr><td>Inter  </td><td>{{ $staff->inter_year }}</td><td>{{ $staff->inter_board }}</td><td>{{ $staff->inter_per }}%</td></tr>-->
                           <!--<tr><td>Graduation  </td><td>{{ $staff->ug_year }}</td><td>{{ $staff->ug_university }}</td><td>{{ $staff->ug_per }}%</td></tr>-->
                           <!--<tr><td>Post Graduation   </td><td>{{ $staff->pg_year }}</td><td>{{ $staff->pg_university}}</td><td>{{ $staff->pg_per }}%</td></tr>-->
                           <!--</table>-->

                           <!--<table class='table'>-->
                           <!-- <tr><th>Extara Qualification</th><td>{{ $staff->extra_qualification }}</td></tr>-->
                               <tr>
                            <td><strong>Higher Qualification:</strong></td>
                            <td>{{ $staff->lastQualification }}</td>
                        </tr>
                            <tr>
                            <td><strong>Extra Qualification:</strong></td>
                            <td>{{ $staff->extra_qualification }}</td>
                        </tr>
                           <tr>
                            <td><strong>Expert In Subjects:</strong></td>
                            <td>{{ $staff->expertInSubjects }}</td>
                        </tr>
                         <tr>
                            <td><strong>Experience:</strong></td>
                            <td>{{ $staff->experience }} Year's</td>
                        </tr>
                           </table>

                </div>


                <div class="profile-info">
                    <h5 class="mb-20 h5 text-blue">Bank Detail</h5>
                    <table class='table'>
                        <tr>
                            <td><strong>Bank Name:</strong></td>
                            <td>{{ $staff->bank_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Branch Name:</strong></td>
                            <td>{{ $staff->bank_branch_name }}</td>
                        </tr>
                        <tr>
                            <td><strong>Account No:</strong></td>
                            <td>{{ $staff->bank_account_no }}</td>
                        </tr>
                        <tr>
                            <td><strong>IFSC Code:</strong></td>
                            <td>{{ $staff->bank_branch_ifsc_code }}</td>
                        </tr>
                    </table>

                </div>



            </div>
        </div>


        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 mb-30">
            <div class="card-box height-100-p overflow-hidden">
                <div class="profile-tab height-100-p">
                    <div class="tab height-100-p">
                        <ul class="nav nav-tabs customtab" role="tablist">
                              <li class="nav-item">
                                <a class="nav-link  active" data-toggle="tab" href="#update_info" role="tab">Update Profile</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#attendance" role="tab">Attendance</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#assigned_classes" role="tab">Assigned Classes</a>
                            </li>
                          
                        </ul>
                        <div class="tab-content">
                            <!-- Timeline Tab start -->
                            <div class="tab-pane fade" id="attendance" role="tabpanel">
                                @include('dashboard.staff.attendance', ['staff' => $staff])
                            </div>
                            <!-- Timeline Tab End -->
                            <!-- Tasks Tab start -->
                            <div class="tab-pane fade height-100-p" id="assigned_classes" role="tabpanel">
                                @include('dashboard.staff.assigned_class', ['staff' => $staff])
                            </div>
                            <!-- Setting Tab End -->
                               <!-- Setting Tab start -->
                               <div class="tab-pane fade height-100-p  show  active" id="update_info" role="tabpanel">
                                @include('dashboard.staff.update_profile', [
                                    'staff'          => $staff,
                                    'states'         => $states,
                                    'yesnooptions'   => $yesnooptions,
                                    'genders'        => $genders,
                                    'religions'      => $religions,
                                    'bloodgroups'    => $bloodgroups,
                                    'categories'     => $categories,
                                    'posts'          => $posts
                                    ])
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

@endsection
