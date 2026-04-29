@extends('layouts.dashboardapp')
@section('content')


<!-- Print Button -->
<button class="btn btn-primary mb-3" id="printBtn">Print Joining Letter</button>

<!-- Letter Content -->
<div id="joiningLetter" class="border p-4">
    @include('layouts.school_header')
     <div id="watermark" style="background: url('{{ asset(getSchoolLogo($client)) }}') no-repeat center;
    background-size: 40%;
    position: absolute;
    top: -20%;
    left: 50%;
    transform: translateX(-50%);
    width: 100%;
    height: 100%;
    opacity: 0.2;
    pointer-events: none;
    z-index: -1;">
</div>
    <p class="text-start">To</p>
    <p>{{ $data['employee_name'] }}</p>
    <p>{{ $data['address'] }}</p>

    <h5>Subject: Appointment and Joining as {{ $data['designation'] }}</h5>

    <p>Dear {{ $data['employee_name'] }},</p>
    <p>We are pleased to confirm your appointment as <strong>{{ $data['designation'] }}</strong> at <strong>{{ $data['company_name'] }}</strong>,<br> effective from <strong>{{ $data['effective_date'] }}</strong>.</p>

    <p>You have been selected based on your qualifications, experience, and interview performance. We believe <br>your involvement will strengthen our administration and contribute to the development and success of our institution.</p>

    <h5>Terms of Appointment</h5>
    <p><strong>Designation:</strong> {{ $data['designation'] }}</p>
    <p><strong>Reporting To:</strong> {{ $data['reporting_to'] }}</p>
    <p><strong>Joining Date:</strong> {{ $data['joining_date'] }}</p>
    <p><strong>Type of Employment:</strong> {{ $data['employment_type'] }} (Probation Period: {{ $data['probation_period'] }} Months)</p>

    <h5>Salary Structure (Per Month)</h5>
    <table class="table table-bordered">
        <tr><th>Component</th><th>Amount (INR)</th></tr>
        <tr><td>Basic Salary</td><td>₹ {{ $data['basic_salary'] }}</td></tr>
        <tr><td>House Rent Allowance (HRA)</td><td>₹ {{ $data['hra'] }}</td></tr>
        <tr><td>Conveyance Allowance</td><td>₹ {{ $data['ca'] }}</td></tr>
        <tr><td>Medical Allowance</td><td>₹ {{ $data['medical_allowance'] }}</td></tr>
        <tr><td>Special Allowance</td><td>₹ {{ $data['special_allowance'] }}</td></tr>
        <tr><td><strong>Gross Monthly Salary</strong></td><td><strong>₹ {{ $data['gross_salary'] }}</strong></td></tr>
        <tr><td><strong>Annual CTC</strong></td><td><strong>₹ {{ $data['annual_ctc'] }}</strong></td></tr>
    </table>

    <p><strong>Note:</strong> Applicable statutory deductions like PF, ESI, and TDS will be made as per government norms.</p>

    <h5>Other Terms & Conditions</h5>
    <ol>
        <li>You will undergo a one year probation period which may be extended based on performance.</li>
        <li>Either party may terminate this employment with one month’s notice or salary in lieu thereof during probation.</li>
        <li>You are expected to maintain a high standard of discipline, integrity, and confidentiality.</li>
        <li>Leave and other benefits will be in accordance with the school's HR policies.</li>
    </ol>

    <p>Please sign and return a copy of this letter as a token of your acceptance.</p>

    <p>We welcome you to <strong>{{ $data['company_name'] }}</strong> and look forward to a successful association.</p>

    <p><strong>For {{ $data['company_name'] }}</strong></p>
    <p>{{ $data['chairperson_name'] }}</p>
    <p><strong>Chairperson</strong></p>

    <hr>

    <h5>Acknowledgement by Employee</h5>
    <p>I, <strong>{{ $data['employee_name'] }}</strong>, accept the terms and conditions stated above and agree to join on <strong>{{ $data['joining_date'] }}</strong>.</p>

    <p>Signature: _______________________</p>
    <p>Date: _______________________</p>
</div>

<!-- JavaScript for Printing -->
<script>
    $(document).ready(function () {
        $("#printBtn").on("click", function () {
            let letterContent = document.getElementById('joiningLetter').innerHTML;

            // Create a new print window
            let printWindow = window.open('', '_blank', 'width=800,height=600');

            if (!printWindow) {
                alert('Please allow pop-ups for this website.');
                return;
            }

            // Add Bootstrap CSS and content
            printWindow.document.write(`
                <html>
                <head>
                    <title>Print Joining Letter</title>
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
                    <style>
                        body { font-family: Arial, sans-serif; margin: 40px; }
                        .border { border: 1px solid black; padding: 20px; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid black; padding: 8px; text-align: left; }
                    </style>
                </head>
                <body>
                    ${letterContent}
                    <script>
                        window.onload = function() {
                            window.print();
                            setTimeout(() => window.close(), 500);
                        };
                    <\/script>
                </body>
                </html>
            `);

            printWindow.document.close();
        });
    });
</script>

@endsection
