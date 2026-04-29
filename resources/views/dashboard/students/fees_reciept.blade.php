<style>
    .table-container {
        border: 1px solid black; /* Border for the container */
        border-radius: 10px; /* Rounded corners for the container */
        overflow: hidden; /* Hide overflow to prevent inner table from protruding */
    }
    .bordered-table {
        width: 100%;
        border-collapse: collapse;
    }
    .bordered-table th, .bordered-table td {
        border: none; /* Removing borders from table cells */
        padding: 8px; /* Adding padding to cells */
        text-align: center; /* Center aligning cell content */
    }
</style>

<table style="width: 100%; border-collapse: collapse;">
    <tr>
        <td style="width:10%; vertical-align: middle; text-align: center;">
            <img src="{{ asset(getSchoolLogo($client)) }}" alt="Pic Preview" id="logoPreview" style="max-width: 100px; max-height: 100px;">
        </td>
        <td style="vertical-align: top; text-align: center;">
            <span style="margin: 5px 0; font-family: Arial, sans-serif; font-weight: 700; font-size: 17px; width: 100%;">
                {{$school ? $school->school_name : ''}}
            </span><br>
            <span style="margin: 3px 0;">{{$school ? $school->address : ''}}, {{$school ? $school->zip : ''}}</span><br>
            <span style="margin: 3px 0;">{{$school ? $school->mobile_no : ''}}, {{$school ? $school->email : ''}}</span>
        </td>
    </tr>
    <tr style="background-color: rgb(17, 17, 53); color:white;">
        <th colspan="2" class="text-center">School Invoice {{ getCurrentSession() }}</th>
    </tr>
</table>

<table style="width: 100%; border-collapse: collapse;">
<tr><th>Invoice No.</th><th>Collection Date</th><th>Depositor Name</th></tr>
<tr><td align="center">{{ $receipt_no}}</td><td align="center">{{$date_of_submit}}</td><td align="center">{{$paymentHistory ? $paymentHistory->submitted_by : ''}}</td></tr>
</table>
<br>


<div class="table-container">
    <table class="bordered-table">
        <tr><th>Name</th><th>Roll No</th><th>Father Name</th></tr>
        <tr><td>{{$student ? getFullName($student->first_name, $student->middle_name, $student->last_name ) : ''}}</td><td>{{$student ? $student->roll_no : ''}}</td><td>{{$student ? $student->father_name : ''}}</td></tr>

        <tr><th>Class-Section</th><th>Mobile No</th><th></th></tr>
        <tr><td>{{$student ? $student->schoolClass->class_name : ''}} {{$student ? $student->section : ''}}</td><td>{{$student ? $student->father_contact : ''}}</td><td></td></tr>
    </table>
</div>

<br>
<table style="width: 100%; border-collapse: collapse;">
<tr style="background-color: #ffae00">
    <th align="left">Fees Type</th> <th align="center">Paying</th></tr>
</tr>

@if ($submitFeesDetail)
@foreach ($submitFeesDetail as $fees)
<tr>
    <td>{{$fees ? ($fees->fees_type !='TRANSPORT' ? getFeesSetupName($fees->fees_type) : 'Transport' ) .'('. getMonthName($fees->for_month).')' : '' }}</td>
    <td align="center">{{$fees? '₹'.$fees->paid_amount : '' }}</td>
</tr>
@endforeach
@endif
</table>
<br>
<hr>
<table  style="width: 100%; border-collapse: collapse;">
   <tr> <th align="left">Total Discount</th> <th align="center">Total Paid</th></tr>
   <tr> <td>{{$totalDiscount ? '₹' .$totalDiscount : ''}}</td>
    <td align="center">{{$totalPaidAmount ? '₹' .$totalPaidAmount : ''}}</td></tr>
</table>
<hr>
<table  style="width: 100%; border-collapse: collapse;">
    <tr> <th align="left">Payment Mode</th> <th align="center">Payment</th></tr>
    <tr> <td>{{$paymentHistory ? $paymentHistory->payment_mode : ''}}</td>
     <td align="center">{{$totalPaidAmount ? '₹' .$totalPaidAmount : ''}}</td></tr>
 </table>
 <hr>
 <br>
 <table  style="width: 100%; border-collapse: collapse;">
    <tr> <th align="left">Created By</th> <th align="center">Authorised Sign:</th></tr>
    <tr> <td>{{$paymentHistory ? $paymentHistory->addedBy->name : ''}}</td>
     <td align="center"></td></tr>
 </table>
 <hr>
