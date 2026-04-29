@extends('layouts.dashboardapp')


@section('content')


<div class="row">

     <div class="col-md-12">


<div class="clearfix">
    <div class="pull-left">
        <h4 class="text-blue h4">Change Password</h4>
    </div>
</div>

<!-- Include this in your Blade file where you want to display messages -->
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
<form method="POST" action="{{ url("{$client}/updatePassword") }}" onsubmit="return validateForm()">
    @csrf

    <!----------------------School Info ------------------------------->
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" required class="form-control">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" id="new_password" required class="form-control">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" id="confirm_password" required class="form-control">
                <span id="confirm_password_error" style="color: red;"></span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 col-sm-12">
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update Password</button>
            </div>
        </div>
    </div>
</form>

<script>
    function validateForm() {
        var newPassword = document.getElementById('new_password').value;
        var confirmPassword = document.getElementById('confirm_password').value;
        var confirmPasswordError = document.getElementById('confirm_password_error');

        if (newPassword !== confirmPassword) {
            confirmPasswordError.textContent = "New password and confirm password do not match.";
            return false;
        } else {
            confirmPasswordError.textContent = ""; // Clear the error message if passwords match
        }
        return true;
    }
</script>


 <!-- Display existing records in a table -->
</div>
</div>

@endsection

