@extends('layouts.dashboardapp')

@section('content')

<div class="container mt-4">
    <h3 class="text-center">Transfer Certificate Form</h3>
    <form id="tcForm" action="{{ route('transferCertificateStore', ['client' => $client]) }}" method="POST" action="">
        @csrf


        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="roll_no">Admission No</label>
                    <input type="text" id="roll_no" name="roll_no" value="{{ $student->roll_no}}" class="form-control form-control-sm" placeholder="Enter Admission No" required>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="roll_no">Aadhar No</label>
                    <input type="text" id="aadhar_no" name="aadhar_no" value="{{ $student->adhar_no}}" class="form-control form-control-sm" placeholder="Enter Aadhar No" required>
                </div>
            </div>
        </div>

        <div class="row mb-3">

            <div class="col-sm-6">
                <div class="form-group">
                    <label for="pen_no">Permanent Education Number(PEN No.)</label>
                    <input type="text" id="pen_no" name="pen_no" value="{{ $student->pen_no}}"  class="form-control form-control-sm" placeholder="Enter PEN No" required>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="apaar_id">APAAR ID</label>
                    <input type="text" id="apaar_id" name="apaar_id" value="{{ $student->apaar_id}}" class="form-control form-control-sm" placeholder="Enter APAAR ID" required>
                </div>
            </div>

        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="pupil_name">Permanent Education Number(PEN No.)</label>
                    <input type="text" id="pen_no" name="pen_no" value="{{ $student->pen_no}}"  class="form-control form-control-sm" placeholder="Enter PEN No" required>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="sr_no">SR No.</label>
                    <input type="text" id="sr_no" name="sr_no" value="{{ $student->sr_no}}" class="form-control form-control-sm" placeholder="Enter SR No" required>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="sr_no">UDISE NO</label>
                    <input type="text" id="udies_no" name="udies_no" value="{{ $student->u_dise_no}}" class="form-control form-control-sm" placeholder="Enter UDIES NO" required>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="pupil_name">Full Name of the Pupil</label>
                    <input type="text" id="pupil_name" name="pupil_name" value="{{ $student->full_name}}"  class="form-control form-control-sm" placeholder="Enter Name" required>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="father_name">Father's / Guardian's Name</label>
                    <input type="text" id="father_name" name="father_name" value="{{ $student->father_name}}" class="form-control form-control-sm" placeholder="Enter Father's Name" required>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="mother_name">Mother's Name</label>
                    <input type="text" id="mother_name" name="mother_name" value="{{ $student->mother_name}}" class="form-control form-control-sm" placeholder="Enter Mother's Name" required>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="nationality">Nationality</label>
                    <input type="text" id="nationality" name="nationality" value="{{ $student->nationality}}" class="form-control form-control-sm" placeholder="Enter Nationality" required>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="caste">Religion</label>
                    <input type="text" id="religion" name="religion" value="{{ $student->religion}}" class="form-control form-control-sm" placeholder="Enter Religion">
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="promotion_class">Category(GEN/OBC/SC/ST)</label>
                    <input type="text" id="category" name="category" class="form-control form-control-sm" placeholder="Enter Category">
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" id="dob" name="dob" value="{{ $student->dob}}"  class="form-control form-control-sm" required>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="caste">Date of Birth in word's</label>
                    <input type="text" id="dob_in_words" name="dob_in_words" value="" class="form-control form-control-sm" placeholder="Enter DOB in words">
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="caste"> Whether the Student is failed ? Yes/No:</label>
                    <select id="last_class_result" name="last_class_result" value="" class="form-control form-control-sm">
                        <option value="Passed">Passed</option>
                        <option value="Failed">Failed</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <!--<div class="col-sm-6">-->
            <!--    <div class="form-group">-->
            <!--        <label for="caste"> Subjects Offered: :</label>-->
            <!--        <input type="text" id="subjects" name="subjects" value="" class="form-control form-control-sm" placeholder="Enter subjects">-->
            <!--    </div>-->
            <!--</div>-->
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="last_class">Last Studied Class( in words)</label>
                    <input type="text" id="last_class" name="last_class" value="{{ $student->schoolClass->class_name}}"  class="form-control form-control-sm" placeholder="V(Fifth)" required>
                </div>
            </div>
                     <div class="col-sm-6">
                <div class="form-group">
                    <label for="is_promoted_to_next_class">Whether Qualified for promotion to next higher class: Yes/No</label>
                    <select id="is_promoted_to_next_class" name="is_promoted_to_next_class" value="" class="form-control form-control-sm">
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                    </select>
                </div>
            </div>
        </div>

        <!--<div class="row mb-3">-->
            <!--<div class="col-sm-6">-->
            <!--    <div class="form-group">-->
            <!--        <label for="last_school_board">Name of last,School/Board, Examination last taken with result : </label>-->
            <!--        <input type="text" id="last_school_board" name="last_school_board" class="form-control form-control-sm" placeholder="Enter Name of last,School/Board, Examination last taken with result">-->
            <!--    </div>-->
            <!--</div>-->
   
        <!--</div>-->

        <!--<div class="row mb-3">-->
            <!--<div class="col-sm-6">-->
            <!--    <div class="form-group">-->
            <!--        <label for="last_class">Whether the pupil was in receipt of any fee concession,if so the nature of such Concession :-->
            <!--            Yes/No :</label>-->
            <!--            <select id="have_concession" name="have_concession" value="" class="form-control form-control-sm">-->
            <!--                <option value="No">No</option>-->
            <!--                <option value="Yes">Yes</option>-->
            <!--            </select>-->
            <!--    </div>-->
            <!--</div>-->
            <!--<div class="col-sm-6">-->
            <!--    <div class="form-group">-->
            <!--        <label for="last_class">Whether the pupil is NCC Cadet/Boy Scout/Girl Guide(give details): Yes/No:  :</label>-->
            <!--            <select id="is_" name="have_concession" value="" class="form-control form-control-sm">-->
            <!--                <option value="No">No</option>-->
            <!--                <option value="Yes">Yes</option>-->
            <!--            </select>-->
            <!--    </div>-->
            <!--</div>-->
        <!--</div>-->

        <div class="row mb-3">

            <div class="col-sm-6">
                <div class="form-group">
                    <label for="last_class">Date On Which Pupil's name was struck off the rolls of the school</label>
                    <input type="date" id="last_date" name="last_date" value=""  class="form-control form-control-sm" placeholder="Date On Which Pupil's name was struck off the rolls of the school" required>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="reason_leaving">Reason for Leaving</label>
                    <textarea id="reason_leaving" name="reason_leaving" class="form-control form-control-sm" placeholder="Enter Reason"></textarea>
                </div>
            </div>
        </div>

        <div class="row mb-3">

            <div class="col-sm-6">
                <div class="form-group">
                    <label for="total_working_days">Total No. of Working Days</label>
                    <input type="number" id="total_working_days" name="total_working_days" class="form-control form-control-sm" required>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="present_days">Total No. of Working Days Present</label>
                    <input type="number" id="present_days" name="present_days" class="form-control form-control-sm" required>
                </div>
            </div>
        </div>

        <div class="row mb-3">

            <div class="col-sm-6">
                <div class="form-group">
                    <label for="application_date">General Conduct:</label>
                    <input type="text" id="general_conduct" name="general_conduct" class="form-control form-control-sm" required>
                </div>
            </div>
            <!--<div class="col-sm-6">-->
            <!--    <div class="form-group">-->
            <!--        <label for="remarks">Any Other remarks</label>-->
            <!--        <input type="text" id="remarks" name="remarks" class="form-control form-control-sm" required>-->
            <!--    </div>-->
            <!--</div>-->
                  <div class="col-sm-6">
                <div class="form-group">
                    <label for="reason_leaving">Date Of Issue of Certificate</label>
                    <input type="date" id="issue_date" name="issue_date" class="form-control form-control-sm" required>
                </div>
            </div>
        </div>

        <!--<div class="row mb-3">-->
      
        <!--</div>-->
        <button type="submit" class="btn btn-success btn-sm">Submit</button>
    </form>
</div>



@endsection