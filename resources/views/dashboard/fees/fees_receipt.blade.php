@extends('layouts.dashboardapp')

@section('content')
    <style>
        .receipt {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            width: 100%;
            background-color: #fff;
        }

        .receipt-header img {
            max-width: 80px;
            max-height: 80px;
            width: auto;
            height: auto;
        }

        .receipt-header h1 {
            font-size: 1.25rem;
            margin: 0;
        }

        .receipt-details {
            margin-bottom: 10px;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 15px;
        }

        .bordered-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .bordered-table th,
        .bordered-table td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: center;
        }

        .custom-header {
            background-color: #002d72;
            color: white;
        }

        .highlight {
            background-color: #ffae00 !important;
            color: #000 !important;
        }

        .text-center {
            text-align: center;
        }

        hr {
            margin: 5px 0;
        }

        .no-border-table td {
            border: none;
            padding: 0;
        }

        .no-border-table th {
            border: none;
            padding: 0;
        }

        /* Print Styles */
        @media print {
            .receipt {
                page-break-inside: avoid;
            }

            .receipt-header img {
                max-width: 80px;
                height: auto;
            }

            .bordered-table th,
            .bordered-table td {
                font-size: 0.9rem;
                padding: 2px;
            }
        }
    </style>

    <style>
        .table-container {
            border: 1px solid black;
            border-radius: 10px;
            overflow: hidden;
        }

        .bordered-table {
            width: 100%;
            border-collapse: collapse;
        }

        .bordered-table th,
        .bordered-table td {
            border: none;
            padding: 8px;
            text-align: center;
        }
    </style>
        <center>
       <button onclick="printModalBody()" class="btn btn-primary">Print Invoice</button>
       <br><br>

        <div id="printableContent">
            <table cellspacing="20" cellpadding="5">
                <tr>
                    <td>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width:10%; vertical-align: middle; text-align: center;">
                                    <img src="{{ asset(getSchoolLogo($client))}}"
                                        alt="Pic Preview" id="logoPreview" style="max-width: 100px; max-height: 100px;">
                                </td>
                                <td style="vertical-align: top; text-align: center;">
                                    <span style="margin: 5px 0; font-family: Arial, sans-serif; font-weight: 700; font-size: 17px; width: 100%;">
                                        {{ $school ? $school->school_name : '' }}
                                    </span><br>
                                    <span style="margin: 3px 0;">{{ $school ? $school->address : '' }}, {{ $school ? $school->zip : '' }}</span><br>
                                    <span style="margin: 3px 0;">{{ $school ? $school->mobile_no : '' }}, {{ $school ? $school->email : '' }}</span>
                                </td>
                            </tr>
                            <tr style="background-color: rgb(17, 17, 53); color:white;">
                                <th colspan="2" class="text-center">Student Invoice {{ getCurrentSession() }}</th>
                            </tr>
                        </table>

                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <th>Invoice No.</th>
                                <th>Collection Date</th>
                                <th>Depositor Name</th>
                            </tr>
                            <tr>
                                <td align="center">{{ substr($receipt_no,-5) }}</td>
                             <td align="center">{{ $date_of_submit }}</td>
                                <td align="center">{{ $paymentHistory ? $paymentHistory->submitted_by : '' }}</td>
                            </tr>
                        </table>
                        <br>

                        <div class="table-container">
                            <table class="bordered-table">
                                <tr>
                                    <th>Name</th>
                                    <th>Roll No</th>
                                    <th>Father Name</th>
                                </tr>
                                <tr>
                                    <td>{{ $student ? getFullName($student->first_name, $student->middle_name, $student->last_name) : '' }}</td>
                                    <td>{{ $student ? $student->roll_no : '' }}</td>
                                    <td>{{ $student ? $student->father_name : '' }}</td>
                                </tr>
                                <tr>
                                    <th>Class-Section</th>
                                    <th>Mobile No</th>
                                    <th></th>
                                </tr>
                                <tr>
                                    <td align="center">{{ $student ? $student->schoolClass->class_name : '' }} {{ $student ? $student->section : '' }}</td>
                                    <td align="center">{{ $student ? $student->father_contact : '' }}</td>
                                    <td></td>
                                </tr>
                            </table>
                        </div>

                        <br>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr style="background-color: #ffae00">
                                <th align="left">Fees Type</th>
                                <th align="right">Paying</th>
                            </tr>
                            @if ($submitFeesDetail)
                                @foreach ($submitFeesDetail as $fees)
                                    <tr>
                                        <td>{{ $fees ? ($fees->fees_type != 'TRANSPORT' ? getFeesSetupName($fees->fees_type) : 'Transport') . '(' . getMonthName($fees->for_month) . ')' : '' }}</td>
                                        <td align="right">{{ $fees ? '₹' . $fees->paid_amount : '' }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </table>
                        <br>
                        <hr>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <th align="left">Total Discount</th>
                                <th align="right">Total Paid</th>
                            </tr>
                            <tr>
                                <td>{{ $totalDiscount ? '₹' . $totalDiscount : '' }}</td>
                                <td align="right">{{ $totalPaidAmount ? '₹' . $totalPaidAmount : '' }}</td>
                            </tr>
                        </table>
                        <hr>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <th align="left">Payment Mode</th>
                                <th align="right">Payment</th>
                            </tr>
                            <tr>
                                <td>{{ $paymentHistory ? $paymentHistory->payment_mode : '' }}</td>
                                <td align="right">{{ $totalPaidAmount ? '₹' . $totalPaidAmount : '' }}</td>
                            </tr>
                        </table>
                        <hr>
                        <br>
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <th align="left">Created By</th>
                                <th align="center">Authorised Sign:</th>
                            </tr>
                            <tr>
                                <td>{{ $paymentHistory ? $paymentHistory->addedBy->name : '' }}</td>
                                <td align="center"></td>
                            </tr>
                        </table>
                    </td>

                    <td>
                        <td>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="width:10%; vertical-align: middle; text-align: center;">
                                        <img src="{{ asset(getSchoolLogo($client))}}"
                                            alt="Pic Preview" id="logoPreview" style="max-width: 100px; max-height: 100px;">
                                    </td>
                                    <td style="vertical-align: top; text-align: center;">
                                        <span style="margin: 5px 0; font-family: Arial, sans-serif; font-weight: 700; font-size: 17px; width: 100%;">
                                            {{ $school ? $school->school_name : '' }}
                                        </span><br>
                                        <span style="margin: 3px 0;">{{ $school ? $school->address : '' }}, {{ $school ? $school->zip : '' }}</span><br>
                                        <span style="margin: 3px 0;">{{ $school ? $school->mobile_no : '' }}, {{ $school ? $school->email : '' }}</span>
                                    </td>
                                </tr>
                                <tr style="background-color: rgb(17, 17, 53); color:white;">
                                    <th colspan="2" class="text-center">School Invoice {{ getCurrentSession() }}</th>
                                </tr>
                            </table>

                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <th>Invoice No.</th>
                                    <th>Collection Date</th>
                                    <th>Depositor Name</th>
                                </tr>
                                <tr>
                                    <td align="center">{{ substr($receipt_no,-5) }}</td>
                                    <td align="center">{{ $date_of_submit }}</td>
                                    <td align="center">{{ $paymentHistory ? $paymentHistory->submitted_by : '' }}</td>
                                </tr>
                            </table>
                            <br>

                            <div class="table-container">
                                <table class="bordered-table">
                                    <tr>
                                        <th>Name</th>
                                        <th>Roll No</th>
                                        <th>Father Name</th>
                                    </tr>
                                    <tr>
                                        <td>{{ $student ? getFullName($student->first_name, $student->middle_name, $student->last_name) : '' }}</td>
                                        <td>{{ $student ? $student->roll_no : '' }}</td>
                                        <td>{{ $student ? $student->father_name : '' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Class-Section</th>
                                        <th>Mobile No</th>
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <td align="center">{{ $student ? $student->schoolClass->class_name : '' }} {{ $student ? $student->section : '' }}</td>
                                        <td align="center">{{ $student ? $student->father_contact : '' }}</td>
                                        <td></td>
                                    </tr>
                                </table>
                            </div>

                            <br>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr style="background-color: #ffae00">
                                    <th align="left">Fees Type</th>
                                    <th align="right">Paying</th>
                                </tr>
                                @if ($submitFeesDetail)
                                    @foreach ($submitFeesDetail as $fees)
                                        <tr>
                                            <td>{{ $fees ? ($fees->fees_type != 'TRANSPORT' ? getFeesSetupName($fees->fees_type) : 'Transport') . '(' . getMonthName($fees->for_month) . ')' : '' }}</td>
                                            <td align="right">{{ $fees ? '₹' . $fees->paid_amount : '' }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </table>
                            <br>
                            <hr>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <th align="left">Total Discount</th>
                                    <th align="right">Total Paid</th>
                                </tr>
                                <tr>
                                    <td>{{ $totalDiscount ? '₹' . $totalDiscount : '' }}</td>
                                    <td align="right">{{ $totalPaidAmount ? '₹' . $totalPaidAmount : '' }}</td>
                                </tr>
                            </table>
                            <hr>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <th align="left">Payment Mode</th>
                                    <th align="right">Payment</th>
                                </tr>
                                <tr>
                                    <td>{{ $paymentHistory ? $paymentHistory->payment_mode : '' }}</td>
                                    <td align="right">{{ $totalPaidAmount ? '₹' . $totalPaidAmount : '' }}</td>
                                </tr>
                            </table>
                            <hr>
                            <br>
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <th align="left">Created By</th>
                                    <th align="center">Authorised Sign:</th>
                                </tr>
                                <tr>
                                    <td>{{ $paymentHistory ? $paymentHistory->addedBy->name : '' }}</td>
                                    <td align="center"></td>
                                </tr>
                            </table>
                        </td>
                    </td>
                </tr>
            </table>
        </div>
    </center>

    <script>
        function printModalBody() {
            // Clone the modal body content
            var printableContent = document.getElementById('printableContent').cloneNode(true);

            // Create a new window and append the cloned content
            var printWindow = window.open('', '_blank');
            printWindow.document.body.appendChild(printableContent);

            // Trigger the print functionality
            printWindow.print();
        }
    </script>
@endsection
