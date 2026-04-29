<style>
    .fee-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .fee-card-header {
        padding: 15px 20px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.3s ease;
    }
    .fee-card-header.current-year {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: white;
    }
    .fee-card-header.other-year {
        background: #f8f9fa;
        border-top: 3px solid #ccc;
        color: #333;
    }
    .fee-year-badge {
        font-size: 1.2rem;
        font-weight: bold;
    }
    .fee-table th {
        background-color: #f4f6f9;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
        color: #555;
    }
    .fee-total-row {
        background-color: #eef2f5;
        font-weight: bold;
        font-size: 1.1rem;
    }
    .pay-btn {
        border-radius: 20px;
        padding: 6px 20px;
        font-weight: bold;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
    }
    .pay-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    /* Receipt Modal Styles */
    .receipt-container {
        display: flex;
        flex-direction: row;
        width: 100%;
        gap: 20px;
        padding: 20px;
        background: #f8f9fa;
    }
    .receipt-copy {
        flex: 1;
        background: #fff;
        border: 1px dashed #ccc;
        padding: 15px;
        border-radius: 5px;
    }
    .receipt-header {
        text-align: center;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }
    .receipt-title {
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 5px;
    }
    .receipt-details table {
        width: 100%;
        font-size: 13px;
        margin-bottom: 15px;
    }
    .receipt-details table th, .receipt-details table td {
        padding: 4px;
        border: 1px solid #ddd;
    }
    .receipt-info {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        margin-bottom: 10px;
    }

    /* Print CSS taaki PDF form mein clean print ho */
    @media print {
        body:not(.printing-receipt) * {
            visibility: hidden;
        }
        body:not(.printing-receipt) .container-fluid, body:not(.printing-receipt) .container-fluid * {
            visibility: visible;
        }
        body:not(.printing-receipt) .container-fluid {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        body:not(.printing-receipt) .btn, body:not(.printing-receipt) .pay-btn {
            display: none !important;
        }
        body:not(.printing-receipt) .collapse {
            display: block !important;
        }

        /* Receipt Print Styles */
        body.printing-receipt * {
            visibility: hidden;
        }
        body.printing-receipt #receiptContent, body.printing-receipt #receiptContent * {
            visibility: visible !important;
            color: #000 !important;
        }
        body.printing-receipt #receiptContent {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            background: #fff;
            padding: 0;
            margin: 0;
        }
        body.printing-receipt .receipt-container {
            background: #fff !important;
            padding: 0 !important;
            display: flex !important;
            flex-direction: row !important;
            gap: 20px !important;
        }
        body.printing-receipt .receipt-copy {
            flex: 1 !important;
            border: 1px dashed #000 !important;
            box-shadow: none !important;
        }
        body.printing-receipt .modal-header, 
        body.printing-receipt .modal-footer {
            display: none !important;
        }
        @page {
            margin: 10mm;
        }
    }
</style>

<div class="container-fluid pd-0 pt-3">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="text-blue h4 mb-1"><i class="fa fa-money"></i> Student Fee Structure</h4>
                    <p class="text-muted mb-0">Manage and view year-wise fee details for this student.</p>
                </div>
                <div>
                    <button class="btn btn-outline-info btn-sm" onclick="window.print()"><i class="fa fa-print"></i> Print Fee Structure</button>
                </div>
            </div>
            <hr>
        </div>
    </div>

    @if(isset($feesSetup) && count($feesSetup) > 0)
        <div class="accordion" id="feeAccordion">
            @foreach($feesSetup as $year => $setup)
                <div class="card fee-card">
                    <!-- Card Header -->
                    <div class="card-header fee-card-header {{ $setup['is_current_year'] ? 'current-year' : 'other-year' }}"
                         id="headingYear{{ $year }}"
                         data-toggle="collapse"
                         data-target="#collapseYear{{ $year }}"
                         aria-expanded="{{ $setup['is_current_year'] ? 'true' : 'false' }}"
                         aria-controls="collapseYear{{ $year }}">

                        <div class="d-flex align-items-center">
                            <span class="fee-year-badge mr-3">
                                <i class="fa fa-graduation-cap"></i> Year {{ $setup['year'] }}
                            </span>
                            <span class="badge {{ $setup['is_current_year'] ? 'badge-light text-primary' : 'badge-secondary' }} mr-2 px-2 py-1" style="font-size: 12px;">
                                Session: {{ $setup['session'] }}
                            </span>
                            @if($setup['is_current_year'])
                                <span class="badge badge-success px-2 py-1" style="font-size: 12px;"><i class="fa fa-check-circle"></i> Current Active</span>
                            @endif
                        </div>

                        <div class="d-flex align-items-center">
                            <span class="mr-4" style="font-size: 1.2rem; font-weight: bold;">
                                Total: ₹{{ number_format($setup['total_fees'], 2) }}
                                <span class="text-success ml-2" style="font-size: 0.9rem;">(Paid: ₹{{ number_format($setup['total_paid'], 2) }})</span>
                                <span class="text-danger ml-2" style="font-size: 0.9rem;">(Due: ₹{{ number_format($setup['total_due'], 2) }})</span>
                            </span>
                            <!-- Pay Button Linked to Modal -->
                            @if($setup['total_due'] > 0)
                                <button type="button" class="btn {{ $setup['is_current_year'] ? 'btn-light text-primary' : 'btn-primary' }} btn-sm pay-btn"
                                    data-year="{{ $setup['year'] }}"
                                    data-session="{{ $setup['session'] }}"
                                    data-total="{{ $setup['total_fees'] }}"
                                    data-fees="{{ json_encode($setup['fees']) }}">
                                    <i class="fa fa-credit-card"></i> Pay Fees
                                </button>
                            @else
                                <button type="button" class="btn btn-success btn-sm disabled">
                                    <i class="fa fa-check"></i> Fully Paid
                                </button>
                            @endif
                            <i class="fa fa-chevron-down ml-3"></i>
                        </div>
                    </div>

                    <!-- Card Body (Collapsible Table) -->
                    <div id="collapseYear{{ $year }}"
                         class="collapse {{ $setup['is_current_year'] ? 'show' : '' }}"
                         aria-labelledby="headingYear{{ $year }}"
                         data-parent="#feeAccordion">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0 fee-table">
                                    <thead>
                                        <tr>
                                            <th width="10%" class="text-center">S.No</th>
                                            <th width="30%">Fee Head Name</th>
                                            <th width="15%" class="text-center">Fee Type</th>
                                            <th width="15%" class="text-right">Total (₹)</th>
                                            <th width="15%" class="text-right">Paid (₹)</th>
                                            <th width="15%" class="text-right">Due (₹)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($setup['fees'] as $index => $fee)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td class="font-weight-bold text-dark">{{ $fee->fees_name }}</td>
                                                <td class="text-center">
                                                    <span class="badge badge-info">{{ $fee->fees_type }}</span>
                                                </td>
                                                <td class="text-right font-weight-bold">₹{{ number_format($fee->general_fees, 2) }}</td>
                                                <td class="text-right text-success">
                                                    ₹{{ number_format($fee->paid_amount, 2) }}
                                                    @if(isset($fee->payment_history) && count($fee->payment_history) > 0)
                                                        <div class="mt-1">
                                                            @foreach($fee->payment_history as $ph)
                                                                <small class="text-muted d-block" style="font-size: 11px; line-height: 1.2;">+ ₹{{ $ph['amount'] }} <br>({{ $ph['date'] }})</small>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="text-right text-danger">₹{{ number_format($fee->due_amount, 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">
                                                    <i class="fa fa-info-circle fa-2x mb-2"></i>
                                                    <p class="mb-0">No specific fee heads configured for this year.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr class="fee-total-row">
                                            <td colspan="3" class="text-right text-uppercase">Grand Total for Year {{ $setup['year'] }}:</td>
                                            <td class="text-right text-primary">₹{{ number_format($setup['total_fees'], 2) }}</td>
                                            <td class="text-right text-success">₹{{ number_format($setup['total_paid'], 2) }}</td>
                                            <td class="text-right text-danger">₹{{ number_format($setup['total_due'], 2) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-light text-center p-5 border" style="border-radius: 10px;">
            <i class="fa fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
            <h5 class="text-dark">No Fee Structure Found</h5>
            <p class="text-muted">There is no fee setup configured for this student's course and session currently.</p>
            <button class="btn btn-primary mt-2"><i class="fa fa-cogs"></i> Go to Fee Settings</button>
        </div>
    @endif
</div>

<!-- Pay Fee Modal -->
<div class="modal fade" id="payFeeModal" tabindex="-1" role="dialog" aria-labelledby="payFeeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <!-- Update the action URL according to your exact submit_fees route needs -->
      <form action="{{ route('submit_fees', ['client' => $client ?? 'default']) }}" method="POST">
        @csrf
        <input type="hidden" name="roll_no" value="{{ $student->roll_no ?? '' }}">
        <input type="hidden" name="session" id="modal_session" value="">
        <input type="hidden" name="year" id="modal_year" value="">
        <input type="hidden" name="selectedMonths[]" value="4">
        <input type="hidden" name="total" id="form_total" value="0">
        <input type="hidden" name="cheque_number" value="">
        <input type="hidden" name="cheque_issue_date" value="">
        <input type="hidden" name="upi_transaction_number" value="">
        <input type="hidden" name="upi_transaction_datetime" value="">
        <input type="hidden" name="fine" value="0">
        <input type="hidden" name="submitted_by" value="{{ auth()->id() ?? 0 }}">

        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="payFeeModalLabel"><i class="fa fa-money"></i> Pay Fees - Year <span id="modal_year_display"></span></h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
            <div class="row">
                <!-- Dynamic Fee Table -->
                <div class="col-md-12 form-group">
                    <table class="table table-bordered table-sm text-center">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-left">Fee Head</th>
                                <th>Total (₹)</th>
                                <th width="25%">Paying Now (₹)</th>
                                <th>Due (₹)</th>
                            </tr>
                        </thead>
                        <tbody id="modal_fees_table_body">
                            <!-- Rows will be added dynamically via JS -->
                        </tbody>
                        <tfoot class="bg-light font-weight-bold">
                            <tr>
                                <td class="text-right">Grand Total</td>
                                <td id="modal_grand_total">0.00</td>
                                <td id="modal_grand_paying">0.00</td>
                                <td id="modal_grand_due">0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="col-md-6 form-group">
                    <label>Payment Mode</label>
                    <select name="payment_mode" class="form-control" required>
                        <option value="CASH">Cash</option>
                        <option value="ONLINE">Online/UPI</option>
                        <option value="CHEQUE">Cheque</option>
                        <option value="DD">Demand Draft</option>
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label>Date of Submit</label>
                    <input type="date" name="date_of_submit" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-12 form-group">
                    <label>Remark</label>
                    <textarea id="general_remark" name="payment_remark" class="form-control" rows="2" placeholder="Any remarks regarding this payment..."></textarea>
                </div>
            </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Submit Payment</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Receipt Modal -->
@if(session('success') && session('receipt_no'))
<div class="modal fade" id="receiptModal" tabindex="-1" role="dialog" aria-labelledby="receiptModalLabel" aria-hidden="true" data-backdrop="static">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="receiptModalLabel"><i class="fa fa-check-circle"></i> Payment Successful</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-0" id="receiptContent">
        <div class="receipt-container">
            <!-- Student Copy -->
            <div class="receipt-copy">
                <div class="receipt-header">
                    <h4 class="mb-0">{{ session('client_name') ?? 'Degree College' }}</h4>
                    <p class="mb-0" style="font-size: 12px;">Student Copy</p>
                    <h6 class="receipt-title mt-2">Fee Receipt</h6>
                </div>
                <div class="receipt-info">
                    <div>
                        <strong>Receipt No:</strong> {{ session('receipt_no') }}<br>
                        <strong>Date:</strong> {{ session('date_of_submit') }}<br>
                        <strong>Name:</strong> {{ $student->first_name ?? '' }} {{ $student->middle_name ?? '' }} {{ $student->last_name ?? '' }}<br>
                        <strong>Roll No:</strong> {{ $student->roll_no ?? '' }}
                    </div>
                    <div class="text-right">
                        <strong>Session:</strong> {{ session('submitFeesDetail') ? session('submitFeesDetail')->first()->session : '' }}<br>
                        <strong>Payment Mode:</strong> {{ session('paymentHistory') ? session('paymentHistory')->payment_mode : '' }}
                    </div>
                </div>
                <div class="receipt-details">
                    <table class="table table-bordered table-sm mb-0">
                        <thead>
                            <tr class="bg-light">
                                <th>S.No</th>
                                <th>Fee Head</th>
                                <th class="text-right">Amount (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(session('submitFeesDetail'))
                                @foreach(session('submitFeesDetail') as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $detail->fees_type }}</td>
                                    <td class="text-right">{{ number_format($detail->paid_amount, 2) }}</td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-right">Total Paid:</th>
                                <th class="text-right font-weight-bold">₹{{ number_format(session('totalPaidAmount'), 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="mt-4 text-right" style="font-size: 12px;">
                    <p>Authorized Signatory</p>
                </div>
            </div>

            <!-- College Copy -->
            <div class="receipt-copy">
                <div class="receipt-header">
                    <h4 class="mb-0">{{ session('client_name') ?? 'Degree College' }}</h4>
                    <p class="mb-0" style="font-size: 12px;">College Copy</p>
                    <h6 class="receipt-title mt-2">Fee Receipt</h6>
                </div>
                <div class="receipt-info">
                    <div>
                        <strong>Receipt No:</strong> {{ session('receipt_no') }}<br>
                        <strong>Date:</strong> {{ session('date_of_submit') }}<br>
                        <strong>Name:</strong> {{ $student->first_name ?? '' }} {{ $student->middle_name ?? '' }} {{ $student->last_name ?? '' }}<br>
                        <strong>Roll No:</strong> {{ $student->roll_no ?? '' }}
                    </div>
                    <div class="text-right">
                        <strong>Session:</strong> {{ session('submitFeesDetail') ? session('submitFeesDetail')->first()->session : '' }}<br>
                        <strong>Payment Mode:</strong> {{ session('paymentHistory') ? session('paymentHistory')->payment_mode : '' }}
                    </div>
                </div>
                <div class="receipt-details">
                    <table class="table table-bordered table-sm mb-0">
                        <thead>
                            <tr class="bg-light">
                                <th>S.No</th>
                                <th>Fee Head</th>
                                <th class="text-right">Amount (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(session('submitFeesDetail'))
                                @foreach(session('submitFeesDetail') as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $detail->fees_type }}</td>
                                    <td class="text-right">{{ number_format($detail->paid_amount, 2) }}</td>
                                </tr>
                                @endforeach
                            @endif
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2" class="text-right">Total Paid:</th>
                                <th class="text-right font-weight-bold">₹{{ number_format(session('totalPaidAmount'), 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="mt-4 text-right" style="font-size: 12px;">
                    <p>Authorized Signatory</p>
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" onclick="sendWhatsapp()"><i class="fa fa-whatsapp"></i> WhatsApp Receipt</button>
        <button type="button" class="btn btn-primary" onclick="printReceipt()"><i class="fa fa-print"></i> Print Receipt</button>
      </div>
    </div>
  </div>
</div>
@endif

<script>
    function sendWhatsapp() {
        var mobile = '{{ $student->whatsapp_no ?? $student->contact_no ?? '' }}';
        if (!mobile) {
            alert('Mobile number not found for this student.');
            return;
        }

        // Optional prefix if 10 digits
        if (mobile.length === 10) {
            mobile = '91' + mobile;
        }

        var text = "*Fee Payment Receipt*\n\n" +
                   "College: {{ session('client_name') ?? 'Degree College' }}\n" +
                   "Receipt No: {{ session('receipt_no') }}\n" +
                   "Date: {{ session('date_of_submit') }}\n" +
                   "Student: {{ $student->first_name ?? '' }} {{ $student->middle_name ?? '' }} {{ $student->last_name ?? '' }}\n" +
                   "Roll No: {{ $student->roll_no ?? '' }}\n" +
                   "Session: {{ session('submitFeesDetail') && session('submitFeesDetail')->count() > 0 ? session('submitFeesDetail')->first()->session : '' }}\n" +
                   "Amount Paid: ₹{{ number_format(session('totalPaidAmount') ?? 0, 2) }}\n" +
                   "Payment Mode: {{ session('paymentHistory') ? session('paymentHistory')->payment_mode : '' }}\n\n" +
                   "Thank you!";
        
        var url = "https://wa.me/" + mobile + "?text=" + encodeURIComponent(text);
        window.open(url, '_blank');
    }

    function printReceipt() {
        document.body.classList.add('printing-receipt');
        window.print();
        setTimeout(function() {
            document.body.classList.remove('printing-receipt');
        }, 1000);
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Show receipt modal if present
        if ($('#receiptModal').length > 0) {
            $('#receiptModal').appendTo('body').modal('show');
        }

        // Handle Pay Button Click using JS to avoid conflict with Accordion
        $('.pay-btn').on('click', function(event) {
            event.stopPropagation(); // Prevents accordion from toggling

            var button = $(this);
            var year = button.data('year');
            var session = button.data('session');
            var total = button.data('total');

            // Parse Fees Data
            var fees = button.data('fees');
            if (typeof fees === 'string') {
                fees = JSON.parse(fees);
            }

            var modal = $('#payFeeModal');
            modal.find('#modal_year_display').text(year + ' (' + session + ')');
            modal.find('#modal_year').val(year);
            modal.find('#modal_session').val(session);

            // Populate the Fee Table
            var tbody = modal.find('#modal_fees_table_body');
            tbody.empty();

            fees.forEach(function(fee) {
                var totalAmount = parseFloat(fee.general_fees) || 0;
                var paidAmount = parseFloat(fee.paid_amount) || 0;
                var dueAmount = parseFloat(fee.due_amount) || 0;

                // Don't show fully paid fees in the pay modal
                if (dueAmount <= 0) return;

                var tr = `
                    <tr>
                        <td class="text-left font-weight-bold">
                            ${fee.fees_name} <br>
                            <small class="text-muted">Total: ₹${totalAmount.toFixed(2)} | Paid: ₹${paidAmount.toFixed(2)}</small>
                            <input type="hidden" name="for_month[]" value="4">
                            <input type="hidden" name="fees_submit_status[]" value="UNPAID">
                            <input type="hidden" name="fees_amount[]" value="${dueAmount}">
                            <input type="hidden" name="discount[]" value="0">
                            <input type="hidden" name="fees_type[]" value="${fee.slug || fee.fees_name}">
                            <input type="hidden" name="remark[]" value="Yearly Fee">
                        </td>
                        <td class="fee-total" data-amount="${dueAmount}">${dueAmount.toFixed(2)}</td>
                        <td>
                            <input type="number" name="paying_now[]" class="form-control form-control-sm paying-input text-center" max="${dueAmount}" min="0" value="${dueAmount}" step="0.01" required>
                        </td>
                        <td>
                            <span class="fee-due text-danger">0.00</span>
                            <input type="hidden" name="due_amount[]" class="due_amount_input" value="0">
                        </td>
                    </tr>
                `;
                tbody.append(tr);
            });

            // Event listener for calculation
            modal.find('.paying-input').on('input', function() {
                var grandTotal = 0, grandPaying = 0, grandDue = 0;

                modal.find('#modal_fees_table_body tr').each(function() {
                    var totalAmt = parseFloat($(this).find('.fee-total').data('amount')) || 0;
                    var payingAmt = parseFloat($(this).find('.paying-input').val()) || 0;

                    // Prevent paying more than total amount
                    if(payingAmt > totalAmt) {
                        payingAmt = totalAmt;
                        $(this).find('.paying-input').val(payingAmt);
                    }

                    var dueAmt = totalAmt - payingAmt;
                    $(this).find('.fee-due').text(dueAmt.toFixed(2));
                    $(this).find('.due_amount_input').val(dueAmt);

                    grandTotal += totalAmt;
                    grandPaying += payingAmt;
                    grandDue += dueAmt;
                });

                modal.find('#modal_grand_total').text(grandTotal.toFixed(2));
                modal.find('#modal_grand_paying').text(grandPaying.toFixed(2));
                modal.find('#form_total').val(grandPaying);
                modal.find('#modal_grand_due').text(grandDue.toFixed(2));
            });

            // Trigger calculation initially
            modal.find('.paying-input').first().trigger('input');

            // Sync general remark to all row remarks
            modal.find('#general_remark').off('input').on('input', function() {
                var remarkText = $(this).val();
                if (!remarkText.trim()) {
                    remarkText = 'Yearly Fee';
                }
                modal.find('input[name="remark[]"]').val(remarkText);
            });
            // Reset the remark textarea when modal opens
            modal.find('#general_remark').val('').trigger('input');

            // Show the modal programmatically
            modal.modal('show');
        });
    });
</script>
