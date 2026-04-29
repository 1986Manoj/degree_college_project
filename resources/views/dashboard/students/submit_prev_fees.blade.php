<h5 class="m-2 p-3">Previous Balance Fees: <span id="prevBalance">{{ $student->previous_session_fees_balance }}</span></h5>

<form id="prevFeesForm" action="{{ url("{$client}/submitprevsessionfees") }}" method="POST" class="m-2 p-3 shadow-sm">
    @csrf
    <input type="hidden" name="roll_no" value="{{ $student->roll_no }}">

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Paid Amount</label>
                <input type="number" class="form-control" name="paid_amount" required>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Discount</label>
                <input type="number" class="form-control" name="discount" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Payment Mode</label>
                <select class="form-control" name="payment_mode" id="prvpaymentMode" required>
                    <option value="">Select Payment Mode</option>
                    <option value="UPI">UPI</option>
                    <option value="Cash">Cash</option>
                    <option value="Check">Check</option>
                </select>
            </div>
        </div>

        <!-- Transaction ID (for UPI) -->
        <div class="col-md-6" id="transactionIdField" style="display: none;">
            <div class="mb-3">
                <label class="form-label">Transaction ID</label>
                <input type="text" class="form-control" name="transaction_id" id="transactionIdInput">
            </div>
        </div>

        <!-- Check Number (for Check) -->
        <div class="col-md-6" id="checkNoField" style="display: none;">
            <div class="mb-3">
                <label class="form-label">Check No.</label>
                <input type="text" class="form-control" name="check_no" id="checkNoInput">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Submitted By</label>
                <input type="text" class="form-control" name="submitted_by" required>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Remark</label>
                <input type="text" class="form-control" name="remark">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-success">Submit</button>
</form>

<div id="responseMessage" class="mt-3"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Disable form if previous balance fees is 0
        let prevBalance = parseFloat($("#prevBalance").text());
        if (prevBalance === 0) {
            $("#prevFeesForm :input").prop("disabled", true);
            $("#prevFeesForm button[type='submit']").prop("disabled", true);
        }

        // Show/hide fields based on payment mode selection
        $('#prvpaymentMode').change(function() {
            let selectedMode = $(this).val();
            $('#transactionIdField, #checkNoField').hide().find('input').removeAttr('required');

            if (selectedMode === 'UPI') {
                $('#transactionIdField').show().find('input').attr('required', 'required');
            } else if (selectedMode === 'Check') {
                $('#checkNoField').show().find('input').attr('required', 'required');
            }
        });
    });
</script>
