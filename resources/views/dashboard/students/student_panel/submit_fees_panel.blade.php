<style>
    .highlighted-bold { background-color: rgb(35, 14, 75); color: white; font-weight: bold; font-size: 18px; padding: 10px 0; }
    .fee-scroll-container { height: 400px; overflow-y: auto; border: 2px solid #333; border-radius: 5px; }
    .month-header { background-color: #d1f4e3 !important; }
    .fee-row { border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 10px; }
    .bg-readonly { background-color: #e9ecef !important; cursor: not-allowed; }
    @media print { .no-print { display: none !important; } }
</style>

<div class="row clearfix progress-box pd-20 no-print">
    <div class="col-lg-2 col-md-6 col-sm-12 mb-20">
        <div class="card-box pd-20 height-100-p text-center">
            <h5 class="text-light-orange h6">Previous Arrear</h5>
            <span class="d-block font-16 font-weight-bold">₹{{$student->previous_session_fees_balance}}</span>
        </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-12 mb-20">
        <div class="card-box pd-20 height-100-p text-center">
            <h5 class="text-blue h6">Total Fee {{ $selectedSession }}</h5>
            <span class="d-block font-16 font-weight-bold">{{$submitFeesHeader['totalFees']}}</span>
        </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-12 mb-20">
        <div class="card-box pd-20 height-100-p text-center">
            <h5 class="text-light-purple h6">Total Discount</h5>
            <span class="d-block font-16 font-weight-bold">₹{{ intval($submitFeesHeader['totalDiscount']) }}</span>
        </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-12 mb-20">
        <div class="card-box pd-20 height-100-p text-center">
            <h5 class="text-light-green h6">Total Paid</h5>
            <span class="d-block font-16 font-weight-bold">{{$submitFeesHeader['totalPaid']}}</span>
        </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-12 mb-20">
        <div class="card-box pd-20 height-100-p text-center">
            <h5 class="text-light-orange h6">Total Balance</h5>
            <span class="d-block font-16 font-weight-bold">₹{{$submitFeesHeader['totalBalance']}}</span>
        </div>
    </div>
    <div class="col-lg-2 col-md-6 col-sm-12 mb-20">
        <div class="card-box pd-20 height-100-p text-center bg-light text-danger">
            <h5 class="text-danger h6">Dues Till Date</h5>
            <span class="d-block font-16 font-weight-bold">₹{{ $submitFeesHeader['totalDuesTillDate'] ?? 0 }}</span>
        </div>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger mx-2 no-print">{{ session('error') }}</div>
@endif
@if(session('success'))
    <div class="alert alert-success mx-2 d-flex justify-content-between align-items-center no-print">
        <span>{{ session('success') }}</span>
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#myModal">Print Receipt</button>
    </div>
@endif

<form action="{{ url("{$client}/submitFeesForNewStudent") }}" method="POST" id="feesForm">
    @csrf
    <input type="hidden" name="roll_no" value="{{ $student->roll_no }}">

    <div class="faq-wrap no-print">
        <div class="row no-gutters">
            @foreach(['Month','Total Fees','Discount','Paying Now','Due Amount','Status'] as $h)
                <div class="col-md-2 text-center highlighted-bold">{{ $h }}</div>
            @endforeach
        </div>

        <div id="accordion" class="fee-scroll-container">
            @foreach(config('constants.ACADEMIC_MONTHS') as $month)
                @php
                    $label = $month['label'];
                    $mSum = $monthlyFeesSummary[$label] ?? ['totalFees'=>0, 'totalDiscountFees'=>0, 'totalPaidFees'=>0, 'totalDueFees'=>0, 'feesSubmitStatus'=>'N/A'];
                @endphp
                <div class="card border-0 mb-1">
                    <div class="card-header month-header pd-5">
                        <button type="button" class="btn btn-block collapsed" data-toggle="collapse" data-target="#m{{$month['value']}}">
                            <div class="row text-dark font-weight-bold">
                                <div class="col-md-2">{{$label}}</div>
                                <div class="col-md-2">₹{{$mSum['totalFees']}}</div>
                                <div class="col-md-2">₹{{$mSum['totalDiscountFees']}}</div>
                                <div class="col-md-2">₹{{$mSum['totalPaidFees']}}</div>
                                <div class="col-md-2">₹{{$mSum['totalDueFees']}}</div>
                                <div class="col-md-2">{{$mSum['feesSubmitStatus']}}</div>
                            </div>
                        </button>
                    </div>

                    <div id="m{{$month['value']}}" class="collapse" data-parent="#accordion">
                        <div class="card-body bg-white">
                            @foreach ($feesDetail[$month['value']]['fees_setup'] as $fees)
                                @php 
                                    $sFees = $fees['pending_fees'];
                                    $currentStatus = $fees['fees_submit_status'] ?? 'PENDING';
                                    $adminDisc = $fees['discount'] ?? 0;
                                    $pendingAmt = $fees['pending_fees'] ?? 0;
                                @endphp
                                <div class="row fee-row align-items-end">
                                    <div class="col-md-2">
                                        <label class="small text-muted font-weight-bold">Fee Type</label><br>
                                        <strong>{{ $fees['fees_name'] }}</strong>
                                        <input type="hidden" name="fees_type[]" value="{{ $fees['slug'] }}">
                                        <input type="hidden" name="for_month[]" value="{{ $month['value'] }}">
                                        <input type="hidden" name="fees_submit_status[]" value="{{ $currentStatus }}">
                                        <input type="hidden" class="base_amt" name="fees_amount[]" value="{{ $sFees }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small text-muted font-weight-bold">Discount</label>
                                        <input type="number" name="discount[]" value="{{ $adminDisc }}" class="form-control disc_field bg-readonly" readonly>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small text-muted font-weight-bold">Paying Now</label>
                                        <input type="number" name="paying_now[]" class="form-control pay_field" 
                                            value="{{ $currentStatus == 'PAID' ? 0 : $pendingAmt }}" 
                                            {{ $currentStatus == 'PAID' ? 'readonly' : '' }}>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small text-muted font-weight-bold">Due</label>
                                        <input type="text" name="due_amount[]" readonly class="form-control due_field bg-light">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="small text-muted font-weight-bold">Remark</label>
                                        <input type="text" name="remark[]" value="{{$fees['remark'] ?? ''}}" class="form-control" {{ $currentStatus == 'PAID' ? 'readonly' : '' }}>
                                    </div>
                                </div>
                            @endforeach
                            
                            @if ($mSum['feesSubmitStatus'] != 'PAID')
                                <div class="mt-2 pl-2 bg-light p-2 border-radius-5">
                                    <input type="checkbox" name="selectedMonths[]" class="month-check" value="{{ $month['value'] }}" id="c{{$month['value']}}">
                                    <label for="c{{$month['value']}}" class="ml-2 font-weight-bold"> Pay for {{ $label }}</label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="pd-20 card-box mt-4 no-print">
        <div class="row">
            <div class="col-md-3">
                <label class="font-weight-bold">Total Payable(₹)</label>
                <input type="text" name="total" id="finalTotal" class="form-control font-weight-bold border-primary" readonly>
            </div>
            <div class="col-md-2">
                <label class="font-weight-bold">Mode</label>
                <select name="payment_mode" id="payMode" class="form-control">
                    <option value="cash">Cash</option>
                    <option value="cheque">Cheque</option>
                    <option value="upi">UPI</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="font-weight-bold">Date</label>
                <input type="date" name="date_of_submit" value="{{ date('Y-m-d') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="font-weight-bold">Submitted By</label>
                <input type="text" name="submitted_by" value="{{ Auth::user()->name ?? '' }}" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label>&nbsp;</label>
                <button type="submit" id="btnPay" class="btn btn-success btn-block" disabled>Submit Payment</button>
            </div>
        </div>
        
        <div class="row mt-3">
            <div id="chequeFields" style="display: none;" class="col-md-12 row mx-0">
                <div class="col-md-4"><label>Cheque No.</label><input type="text" name="cheque_number" class="form-control"></div>
                <div class="col-md-4"><label>Date</label><input type="date" name="cheque_issue_date" class="form-control"></div>
                <div class="col-md-4"><label>Bank</label><input type="text" name="bank_name" class="form-control"></div>
            </div>
            <div id="upiFields" style="display: none;" class="col-md-12 row mx-0">
                <div class="col-md-6"><label>Transaction ID</label><input type="text" name="upi_transaction_number" class="form-control"></div>
                <div class="col-md-6"><label>Date & Time</label><input type="datetime-local" name="upi_transaction_datetime" value="{{ date('Y-m-d\TH:i') }}" class="form-control"></div>
            </div>
        </div>
    </div>
</form>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="max-width: 95%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Fee Receipt</h5>
                <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="printableContent">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td width="50%" style="vertical-align: top; padding-right: 10px; border-right: 1px dashed #333;">
                            @include('dashboard.students.student_reciept', [
                                'school' => $school ?? null,
                                'student' => $student ?? null,
                                'submitFeesDetail' => session('submitFeesDetail') ?? null,
                                'totalPaidAmount' => session('totalPaidAmount') ?? null,
                                'totalDueAmount' => $submitFeesHeader['totalDuesTillDate'],
                                'totalDiscount' => session('totalDiscount') ?? null,
                                'receipt_no' => session('receipt_no') ?? null,
                                'paymentHistory' => session('paymentHistory') ?? null,
                                'date_of_submit' => session('date_of_submit') ?? null,
                                'recp_for' => 'School'
                            ])
                        </td>
                        <td width="50%" style="vertical-align: top; padding-left: 10px;">
                            @include('dashboard.students.student_reciept', [
                                'school' => $school ?? null,
                                'student' => $student ?? null,
                                'submitFeesDetail' => session('submitFeesDetail') ?? null,
                                'totalPaidAmount' => session('totalPaidAmount') ?? null,
                                'totalDueAmount' => $submitFeesHeader['totalDuesTillDate'],
                                'totalDiscount' => session('totalDiscount') ?? null,
                                'receipt_no' => session('receipt_no') ?? null,
                                'paymentHistory' => session('paymentHistory') ?? null,
                                'date_of_submit' => session('date_of_submit') ?? null,
                                'recp_for' => 'Student'
                            ])
                        </td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer no-print">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printReceipt()">Print Receipt</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // 1. Payment Mode Toggle
    $('#payMode').on('change', function() {
        $('#chequeFields, #upiFields').hide();
        var val = $(this).val();
        if(val === 'cheque') $('#chequeFields').show();
        if(val === 'upi') $('#upiFields').show();
    });

    // 2. Row Calculation Logic
    function calculateRow(row) {
        // Base amount here represents the total pending for this specific fee
        var base = parseFloat(row.find('.base_amt').val()) || 0;
        var payField = row.find('.pay_field');
        var pay = parseFloat(payField.val()) || 0;

        // 1. Prevent Negative Values: If user types -5, it becomes 0
        if (pay < 0) {
            pay = 0;
            payField.val(0);
        }

        // 2. Prevent Overpayment: Cannot pay more than what is actually due
        if (pay > base) {
            pay = base;
            payField.val(pay.toFixed(2));
        }

        // 3. Calculate Due: Base (Pending) - Paying Now
        // This will now show the remaining balance correctly even if pay is 0
        var due = base - pay;
        
        row.find('.due_field').val(due.toFixed(2));
        updateGrandTotal();
    }

    // Initialize all rows on page load so "Due" fields aren't empty
    $('.fee-row').each(function() {
        calculateRow($(this));
    });

    // 3. Event Listeners
    $(document).on('input', '.pay_field', function() { 
        calculateRow($(this).closest('.fee-row')); 
    });

    $(document).on('change', '.month-check', function() {
        updateGrandTotal();
    });

    // 4. Grand Total Accumulator
    function updateGrandTotal() {
        var total = 0;
        var anyChecked = $('.month-check:checked').length > 0;

        // Only sum rows where the parent month is checked
        $('.month-check:checked').each(function() {
            var monthId = $(this).val();
            $('#m' + monthId).find('.pay_field').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
        });

        $('#finalTotal').val(total.toFixed(2));
        
        // Button enabled if a month is selected (even if total is 0)
        $('#btnPay').prop('disabled', !anyChecked);
    }

    @if(session('success'))
        $('#myModal').modal('show');
    @endif
});

function printReceipt() {
    var printContents = document.getElementById('printableContent').innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    window.location.reload(); 
}
</script>