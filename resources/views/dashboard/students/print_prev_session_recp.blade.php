@extends('layouts.dashboardapp')

@section('content')
<style>
    .center-table {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .center-table table {
        border-collapse: collapse;
    }

    .print-btn-container {
        text-align: center;
        margin-bottom: 10px;
    }

    .print-btn {
        padding: 10px 15px;
        background-color: #28a745;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 16px;
        border-radius: 5px;
    }

    .print-btn:hover {
        background-color: #218838;
    }
</style>



<div class="center-table">
    <table id="printableTable">
        <tr>
            <td>
                @include('dashboard.students.student_prev_session_fees_receipt', [
                    'school' => $school ?? null,
                    'student' => $student ?? null,
                    'totalPaidAmount' => $totalPaidAmount,
                    'totalDueAmount' => $totalDueAmount,
                    'totalDiscount' => $totalDiscount,
                    'receipt_no' => $receipt_no,
                    'paymentHistory' => $paymentHistory,
                    'date_of_submit' => $date_of_submit,
                    'recp_for' => 'School',
                    'remark' => $remark
                ])
            </td>
            <td>
                <div style="margin-left: 5px;">
                    @include('dashboard.students.student_prev_session_fees_receipt', [
                        'school' => $school ?? null,
                        'student' => $student ?? null,
                        'totalPaidAmount' => $totalPaidAmount,
                        'totalDueAmount' => $totalDueAmount,
                        'totalDiscount' => $totalDiscount,
                        'receipt_no' => $receipt_no,
                        'paymentHistory' => $paymentHistory,
                        'date_of_submit' => $date_of_submit,
                        'remark' => $remark,
                        'recp_for' => 'Student'
                    ])
                </div>
            </td>
        </tr>
    </table>
</div>
<div class="print-btn-container">
    <button class="print-btn" onclick="printTable()">Print Invoice</button>
</div>
<!-- Include html2canvas Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
    function printTable() {
        let table = document.getElementById("printableTable");

        html2canvas(table, { scale: 2 }).then(canvas => {
            let printWindow = window.open('', '_blank');  // Open new print window
            printWindow.document.write('<html><head><title>Print Table</title></head><body>');
            printWindow.document.write('<img src="' + canvas.toDataURL() + '" style="width: 100%;">');
            printWindow.document.write('</body></html>');
            printWindow.document.close();

            setTimeout(() => {
                printWindow.focus();  // Bring focus to the new window
                printWindow.print();  // Trigger the print dialog
                printWindow.close();  // Close the print window after printing
            }, 500);
        }).catch(err => {
            console.error("Printing error:", err);
        });
    }
</script>

@endsection
