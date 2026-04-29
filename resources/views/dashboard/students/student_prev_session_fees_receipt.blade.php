<style>
    .table-container {
        border: 1px solid black;
        border-radius: 10px;
        overflow: hidden;
        font-size: 12px;
        margin-bottom: 5px; /* Reduce space between tables */
    }

    .bordered-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        margin-bottom: 5px; /* Reduce space between tables */
    }

    .bordered-table th, .bordered-table td {
        padding: 4px; /* Reduce padding */
        line-height: 1.2; /* Reduce line spacing */
        text-align: left;
    }

    .header-table, .summary-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        margin-bottom: 5px; /* Reduce space between tables */
    }

    .header-table th, .summary-table th {
        background-color: rgb(17, 17, 53);
        color: white;
        padding: 6px; /* Reduce padding */
        text-align: left;
    }

    .highlight-row {
        background-color: #ffae00;
        font-weight: bold;
    }

    .divider {
        border-top: 1px solid black;
        margin: 3px 0; /* Reduce space between sections */
    }

    br {
        display: none; /* Remove extra space caused by <br> */
    }
</style>



<table class="header-table">
    <tr>
        <td style="width:10%; text-align: center; font-size: 12px;">
            <img src="{{ asset(getSchoolLogo($client)) }}" alt="School Logo" style="max-width: 100px; max-height: 100px;">
        </td>
        <td style="text-align: center; font-size: 12px;">
          <div>  <strong style="font-size: 14px;">{{ $school ? $school->school_name : '' }}</strong></div>
            <span><b>Mobile:</b> {{ $school ? $school->mobile_no : '' }}, <b>Email:</b> {{ $school ? $school->email : '' }}</span>
        </td>
    </tr>
    <tr>
        <th colspan="2" style="text-align: center;">{{$recp_for}} Invoice {{ getCurrentSession() }}</th>
    </tr>
</table>

<table class="summary-table">
    <tr>
        <td><strong>Invoice No.:</strong> {{ substr($receipt_no, -4) }}</td>
        <td><strong>Collection Date:</strong> {{$date_of_submit}}</td></tr>
        <tr>
        <td><strong>Depositor Name:</strong> {{ $paymentHistory ? $paymentHistory->submitted_by : '' }}</td>
    </tr>
</table>
<br>

<div class="table-container">
    <table class="bordered-table">
        <tr>
            <td><strong>Roll No:</strong> {{ $student ? $student->roll_no : '' }}</td>
            <td><strong>Name:</strong> {{ $student ? getFullName($student->first_name, $student->middle_name, $student->last_name) : '' }}</td>
        </tr>
        <tr>
            <td><strong>Father Name:</strong> {{ $student ? $student->father_name : '' }}</td>
            <td><strong>Class-Section:</strong> {{ $student ? $student->schoolClass->class_name : '' }} {{ $student ? $student->section : '' }}</td>
        </tr>
        <tr>
            <td><strong>Mobile No:</strong> {{ $student ? $student->father_contact : '' }}</td>
        </tr>
    </table>
</div>
<br>
<table class="bordered-table">
    <tr class="highlight-row">
        <td><strong>Fees Type</strong></td>
        <td><strong>Paying</strong></td>
    </tr>

            <tr>
                <td>Previous Session Fees</td>
                <td>{{ $totalPaidAmount ? '₹' . $totalPaidAmount: '' }}</td>
            </tr>
</table>

<div class="divider"></div>

<table class="bordered-table">
    <tr>
        <td><strong>Total Discount:</strong> {{ $totalDiscount ? '₹' . $totalDiscount : '' }}</td>
        <td><strong>Prev Session Due Fees:</strong> {{ $totalDueAmount ? '₹' . $totalDueAmount : '' }}</td>
    </tr>
</table>

<div class="divider"></div>

<table class="bordered-table">
    <tr>
        <td><strong>Payment Mode:</strong> {{ $paymentHistory ? strtoupper($paymentHistory->payment_mode) : '' }}</td>
        <td><strong>Paid Fees:</strong> {{ $totalPaidAmount ? '₹' . $totalPaidAmount : '' }}</td>
    </tr>
</table>

<div class="divider"></div>

<table class="bordered-table">
    <tr>
        <td><strong>Created By:</strong> {{ $paymentHistory ? $paymentHistory->addedBy->name : '' }}</td>
        <td><strong>Authorized Sign:</strong></td>
    </tr>
</table>

<div class="divider"></div>
