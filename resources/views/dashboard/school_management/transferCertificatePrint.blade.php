@extends('layouts.dashboardapp')

@section('content')
<style>
    /* 1. Screen Preview Styling */
    .tc-page-wrapper {
        background: #e0e0e0;
        padding: 10px 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        font-family: 'Segoe UI', Arial, sans-serif;
    }

    #tc-section {
        background-color: white;
        width: 210mm; 
        height: 297mm; 
        padding: 5mm 12mm; 
        border: 10px double #333;
        position: relative;
        box-sizing: border-box;
        box-shadow: 0 0 20px rgba(0,0,0,0.3);
        overflow: hidden; 
    }

    /* 2. Watermark */
    #watermark {
        background: url('{{ asset(getSchoolLogo($client)) }}') no-repeat center;
        background-size: 35%;
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        opacity: 0.05;
        pointer-events: none;
        z-index: 0;
    }

    .tc-content {
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    /* 3. MAINTAINED HEADER FONT & SIZE */
    .school-header {
        width: 100%;
        border-collapse: collapse;
        border-bottom: 3px solid #000;
        margin-bottom: 5px;
    }

    .school-name-text {
        font-family: Algerian, sans-serif !important; /* Fixed Font Name */
        font-size: 52px !important; /* Fixed Large Font Size */
        margin: 0;
        line-height: 0.9;
        color: #000;
        text-transform: uppercase;
    }

    .school-detail-text {
        font-size: 22px; /* Increased Header Details */
        margin: 2px 0;
        font-weight: bold;
    }

    /* 4. Title Box */
    .tc-title-box {
        text-align: center;
        margin: 8px 0;
    }

    .tc-title-box h2 {
        display: inline-block;
        border: 2px solid #000;
        padding: 4px 60px;
        background: #f4f4f4;
        text-transform: uppercase;
        font-size: 24px;
        margin: 0;
    }

    /* 5. CONTENT FONT (Maintained for Fit) */
    .info-table {
        width: 100%;
        border-collapse: collapse;
    }

    .info-table td {
        padding: 3.2px 0; 
        border-bottom: 1px dotted #888;
        font-size: 18px; 
        vertical-align: bottom;
        line-height: 1.1; 
    }

    .label {
        font-weight: bold;
        width: 46%;
    }

    .value {
        width: 54%;
        text-transform: uppercase;
        font-weight: 600;
    }

    /* 6. Signature Section */
    .footer-sig {
        margin-top: auto; 
        width: 100%;
        margin-bottom: 10px;
    }

    .footer-sig td {
        text-align: center;
        font-weight: bold;
        padding-top: 35px; 
        border: none;
        font-size: 18px;
    }

    /* 7. PRINT FIX (Forcing White and High Quality) */
    @media print {
        @page {
            size: A4;
            margin: 0;
        }

        .tc-page-wrapper {
            background: none !important;
            padding: 0 !important;
        }

        body {
            background-color: white !important;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important; 
        }

        body * {
            visibility: hidden;
        }
        
        #tc-section, #tc-section * {
            visibility: visible;
        }

        #tc-section {
            position: absolute;
            left: 0; top: 0;
            width: 210mm;
            height: 297mm;
            border: 8px double #000;
            padding: 6mm 12mm;
            box-shadow: none !important;
            background-color: white !important;
            overflow: hidden;
        }

        .no-print {
            display: none !important;
        }
    }
</style>

<div class="tc-page-wrapper">
    <div id="tc-section">
        <div id="watermark"></div>
        
        <div class="tc-content">
            <table class="school-header">
                <tr>
                    <td style="width:15%; text-align:center; vertical-align:middle;">
                        <img src="{{ asset(getSchoolLogo($client)) }}" alt="Logo" style="max-width:120px; max-height:120px;">
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                        <h1 class="school-name-text">{{ getSchoolName($client) }}</h1>
                        <p class="school-detail-text">{{ getSchoolAddress($client) }}</p>
                        <p class="school-detail-text">Contact: {{ getSchoolContact($client) }}</p>
                    </td>
                </tr>
            </table>

            <div class="tc-title-box">
                <h2>Transfer Certificate</h2>
            </div>

            <table class="info-table">
                <tr><td class="label">Full Name of the Pupil</td><td class="value">: <strong>{{$transferCertificate->pupil_name}}</strong></td></tr>
                <tr><td class="label">Mother's Full Name</td><td class="value">: {{$transferCertificate->mother_name}}</td></tr>
                <tr><td class="label">Father's Full Name</td><td class="value">: {{$transferCertificate->father_name}}</td></tr>
                <tr><td class="label">Permanent Education No (PEN)</td><td class="value">: {{$transferCertificate->pen_no}}</td></tr>
                <tr><td class="label">Admission No.</td><td class="value">: {{$transferCertificate->roll_no}}</td></tr>
                <tr><td class="label">Sr. No.</td><td class="value">: {{$transferCertificate->sr_no}}</td></tr>
                <tr><td class="label">Apaar Id.</td><td class="value">: {{$transferCertificate->apaar_id}}</td></tr>
                <tr><td class="label">UDISE NO.</td><td class="value">: {{$transferCertificate->udies_no}}</td></tr>
                <tr><td class="label">Aadhar No.</td><td class="value">: {{$transferCertificate->aadhar_no}}</td></tr>
                <tr><td class="label">Nationality</td><td class="value">: {{$transferCertificate->nationality}}</td></tr>
                <tr><td class="label">Category (SC/ST/OBC)</td><td class="value">: {{$transferCertificate->category}}</td></tr>
                <tr><td class="label">Date of Birth (Figure)</td><td class="value">: {{ \Carbon\Carbon::parse($transferCertificate->dob)->format('d/m/Y') }}</td></tr>
                <tr><td class="label">Date of Birth (Words)</td><td class="value">: {{$transferCertificate->dob_in_words}}</td></tr>
                <tr><td class="label">Student Status (Failed/Passed)</td><td class="value">: {{$transferCertificate->last_class_result}}</td></tr>
                <tr><td class="label">Class Last Studied</td><td class="value">: {{$transferCertificate->last_class}}</td></tr>
                <tr><td class="label">Promotion to Next Class</td><td class="value">: {{$transferCertificate->is_promoted_to_next_class}}</td></tr>
                <tr><td class="label">Date of Leaving School</td><td class="value">: {{ \Carbon\Carbon::parse($transferCertificate->last_date)->format('d/m/Y') }}</td></tr>
                <tr><td class="label">Reason for leaving</td><td class="value">: {{$transferCertificate->reason_leaving}}</td></tr>
                <tr><td class="label">Total School Days</td><td class="value">: {{$transferCertificate->total_working_days}}</td></tr>
                <tr><td class="label">Days Attended</td><td class="value">: {{$transferCertificate->present_days}}</td></tr>
                <tr><td class="label">General Conduct</td><td class="value">: {{$transferCertificate->general_conduct}}</td></tr>
                <tr><td class="label">Date Of Issue</td><td class="value">: {{ \Carbon\Carbon::parse($transferCertificate->issue_date)->format('d/m/Y') }}</td></tr>
            </table>

            <table class="footer-sig">
                <tr>
                    <td>_________________<br>Prepared By</td>
                    <td>_________________<br>Checked By</td>
                    <td>_________________<br>Principal Signature</td>
                </tr>
            </table>

            <p style="text-align: center; font-size: 11px; font-style: italic; margin: 0;">
                Note: This certificate is issued without any alteration or erasure.
            </p>
        </div>
    </div>

    <div class="no-print" style="margin-top: 15px;">
        <button id="print-btn" class="btn btn-success btn-lg" style="padding: 10px 70px; font-weight: bold; font-size: 20px; cursor: pointer;">
            PRINT TC
        </button>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#print-btn').click(function () {
        $.ajax({
            url: "{{ route('transferCertificatePrintUpdate', ['client' => $client]) }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                transfer_certificate_id: {{ $transferCertificate->id }}
            },
            success: function (response) {
                if (response.status === 'success') {
                    window.print();
                } else {
                    alert('Error: ' + response.message);
                }
            }
        });
    });
</script>
@endsection