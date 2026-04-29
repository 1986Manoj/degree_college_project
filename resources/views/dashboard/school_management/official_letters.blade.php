@extends('layouts.dashboardapp')

@section('content')


<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Joining Letter</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('letter.loajoingLetterFormatdLetter', ['client' => $client]) }}"  method="POST">
    @csrf
    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control form-control-sm" placeholder="Enter Name">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" class="form-control form-control-sm" placeholder="Enter Address">
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="effective_date">Effective Date</label>
                <input type="date" id="effective_date" name="effective_date" class="form-control form-control-sm">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="designation">Designation</label>
                <input type="text" id="designation" name="designation" class="form-control form-control-sm" placeholder="Enter Designation">
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="department">Department</label>
                <input type="text" id="department" name="department" class="form-control form-control-sm" placeholder="Enter Department">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="reporting_to">Reporting To</label>
                <input type="text" id="reporting_to" name="reporting_to" class="form-control form-control-sm" placeholder="Enter Reporting To">
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="joining_date">Joining Date</label>
                <input type="date" id="joining_date" name="joining_date" class="form-control form-control-sm">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="employment_type">Type of Employment</label>
                <input type="text" id="employment_type" name="employment_type" class="form-control form-control-sm" placeholder="Enter Type of Employment">
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="probation_period">Probation Period</label>
                <input type="text" id="probation_period" name="probation_period" class="form-control form-control-sm" placeholder="Enter Probation Period">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="basic_salary">Basic Salary</label>
                <input type="text" id="basic_salary" name="basic_salary" class="form-control form-control-sm" placeholder="Enter Basic Salary">
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="hra">HRA</label>
                <input type="text" id="hra" name="hra" class="form-control form-control-sm" placeholder="Enter HRA">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="ca">CA</label>
                <input type="text" id="ca" name="ca" class="form-control form-control-sm" placeholder="Enter CA">
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="medical_allowance">Medical Allowance</label>
                <input type="text" id="medical_allowance" name="medical_allowance" class="form-control form-control-sm" placeholder="Enter Medical Allowance">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="special_allowance">Special Allowance</label>
                <input type="text" id="special_allowance" name="special_allowance" class="form-control form-control-sm" placeholder="Enter Special Allowance">
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="gross_salary">Gross Monthly Salary</label>
                <input type="text" id="gross_salary" name="gross_salary" class="form-control form-control-sm" placeholder="Enter Gross Monthly Salary">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="annual_ctc">Annual CTC</label>
                <input type="text" id="annual_ctc" name="annual_ctc" class="form-control form-control-sm" placeholder="Enter Annual CTC">
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-6">
            <div class="form-group">
                <label for="chairperson_name">Chairperson Name</label>
                <input type="text" id="chairperson_name" name="chairperson_name" class="form-control form-control-sm" placeholder="Enter Chairperson Name">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="form-group">
                <label for="manager_name">Manager Full Name</label>
                <input type="text" id="manager_name" name="manager_name" class="form-control form-control-sm" placeholder="Enter Manager Full Name">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
</form>

        </div>
    </div>
</div>

@endsection
