
	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/core.css')}}">
	<link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/icon-font.min.css')}}">
	<link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/style.css')}}">

@php
    // Use Carbon to get the month name from the month number
    $monthName = \Carbon\Carbon::create()->month($selectedMonth)->format('F');
@endphp
<div class="invoice-wrap">
    <div class="invoice-box">
        <div class="invoice-header">
            <div class="logo text-center">
                <img src="vendors/images/deskapp-logo.png" alt="">
            </div>
        </div>


            <div class='row' style="margin-left:100px;">
                <div class="col-sm-1">
                    <img src="{{ asset(isset($school) && $school->logo ? 'logo/' . $school->logo : 'old_logo.png') }}" alt="Pic Preview" id="logoPreview" style="max-width: 100%; max-height: 100px;">
                </div>
                <div class="col-sm-11">
                    <h4 class="mb-30 weight-600">
                        {{$school ? $school->school_name : ''}}
                    </h4>
                </div>
            </div>
            <h5 class="text-center mb-30 weight-600">Salary Slip</h4>



        <div class="row pb-30">
            <div class="col-md-6">
                <h5 class="mb-15">{{$staff ? getFullName($staff->first_name, $staff->middle_name, $staff->last_name ) : ''}}</h5>
                <p class="font-14 mb-5">Staff ID: <strong class="weight-600">{{$staff ? $staff->staff_id : ''}}</strong></p>
                <p class="font-14 mb-5">Date Issued: <strong class="weight-600">{{ now()->format('d M Y') }}</strong></p>
                <p class="font-14 mb-5">For Month: <strong class="weight-600">{{ $monthName }}</strong></p>
            </div>
            {{-- <div class="col-md-6">
                <div class="text-right">
                    <p class="font-14 mb-5">Your Name </strong></p>
                    <p class="font-14 mb-5">Your Address</p>
                    <p class="font-14 mb-5">City</p>
                    <p class="font-14 mb-5">Postcode</p>
                </div>
            </div> --}}
        </div>
        <div class="invoice-desc pb-30">
            <div class="invoice-desc-head clearfix">
                <div class="invoice-sub">Description</div>
                <div class="invoice-rate">Days</div>
                <div class="invoice-hours">(₹)</div>
                <div class="invoice-subtotal">Subtotal(₹)</div>
            </div>
            <div class="invoice-desc-body">
                <ul>
                    <li class="clearfix">
                        <div class="invoice-sub">Total Full Day's Salary </div>
                        <div class="invoice-rate">{{$salSlip ? ($totalFullDayWithSunCount) : '' }}</div>
                        <div class="invoice-hours">{{$salSlip ? number_format($salSlip['perDaySalary'],2) : '' }}</div>
                        <div class="invoice-subtotal"><span class="weight-600">{{$salSlip ? number_format($salSlip['fullDaySalary'], 2) : '' }}</span></div>
                    </li>
                    <li class="clearfix">
                        <div class="invoice-sub">Considerable Full Day's Salary</div>
                        <div class="invoice-rate">{{$salSlip ? $selectedConsdFullLeave : '' }}</div>
                        <div class="invoice-hours">{{$salSlip ? number_format($salSlip['perDaySalary'],2) : '' }}</div>
                        <div class="invoice-subtotal"><span class="weight-600">{{$salSlip ?  number_format($salSlip['totalConsiderableFullDaySal'], 2)  : '' }}</span></div>
                    </li>
                    <li class="clearfix">
                        <div class="invoice-sub">Considerable Half Day's Salary</div>
                        <div class="invoice-rate">{{$salSlip ? $selectedConsdHalfLeave : '' }}</div>
                        <div class="invoice-hours">{{$salSlip ? number_format($salSlip['perDaySalary'],2) : '' }}</div>
                        <div class="invoice-subtotal"><span class="weight-600">{{$salSlip ? number_format($salSlip['totalConsiderableHalfDaySal'], 2)  : '' }}</span></div>
                    </li>
                    <li class="clearfix">
                        <div class="invoice-sub">Cut Salary For Full Day's</div>
                        <div class="invoice-rate">{{$salSlip ? $salSlip['cutableFullLeaves'] : '' }}</div>
                        <div class="invoice-hours">{{$salSlip ? number_format($salSlip['cutSalaryForPerFullDay'],2) : '' }}</div>
                        <div class="invoice-subtotal"><span class="weight-600">{{$salSlip ? number_format($salSlip['totalCutSalaryForFullLeave'], 2)  : '' }}</span></div>
                    </li>
                    <li class="clearfix">
                        <div class="invoice-sub">Cut Salary For Half Day's</div>
                        <div class="invoice-rate">{{$salSlip ? $salSlip['cutableHalfLeaves'] : '' }}</div>
                        <div class="invoice-hours">{{$salSlip ? $salSlip['cutableHalfLeaves'] : '' }}</div>
                        <div class="invoice-subtotal"><span class="weight-600">{{$salSlip ? number_format($salSlip['totalCutSalaryForHalfLeave'] , 2) : '' }}</span></div>
                    </li>
                </ul>
            </div>
            <div class="invoice-desc-footer">
                <div class="invoice-desc-head clearfix">
                    <div class="invoice-sub">Bank Info</div>
                    {{-- <div class="invoice-rate">Due By</div> --}}
                    <div class="invoice-subtotal">Total Due</div>
                </div>
                <div class="invoice-desc-body">
                    <ul>
                        <li class="clearfix">
                            <div class="invoice-sub">
                                <p class="font-14 mb-5">Bank Name: <strong class="weight-600">{{$staff ? $staff->bank_name : ''}}</strong></p>
                                <p class="font-14 mb-5">Account No: <strong class="weight-600">{{$staff ? $staff->bank_account_no : ''}}</strong></p>
                                <p class="font-14 mb-5">IFSC CODE: <strong class="weight-600">{{$staff ? $staff->bank_branch_ifsc_code :'' }}</strong></p>
                                <p class="font-14 mb-5">PAN NO: <strong class="weight-600">{{$staff ? $staff->pan_no :'' }}</strong></p>
                            </div>
                            {{-- <div class="invoice-rate font-20 weight-600">10 Jan 2018</div> --}}
                            <div class="invoice-subtotal"><span class="weight-600 font-20 text-success">{{$salSlip ? '₹' .number_format($salSlip['totalSalary'], 2) : ''}}</span></div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <h4 class="text-center pb-20">Thank You!!</h4>
    </div>
</div>


<style>
.custom-margin-left {
    margin-right: 200px; /* Adjust the value according to your needs */
}
</style>
