@php
    $item =  $transaction->itemBySlug();
@endphp

<!-- Printable Content -->
<div class="card p-4 mb-4 shadow-sm" id="printable-area">

    <div class="row mb-2">
        <div class="col-md-6">
            <h5 class="mb-3">Inventory ID:
                <span class="text-primary">{{ $transaction->id ?? '' }}</span>
            </h5>
        </div>
        <div class="col-md-6">
            <h5 class="mb-3">Item Name:
                <span class="text-primary">{{ $item ? $item->item_name : '' }}</span>
            </h5>
        </div>
    </div>

    <!-- First row (Category and Transaction Type) -->
    <div class="row mb-2">
        <div class="col-md-12">
            <p><strong>Category:</strong> <span class="text-muted">{{ $transaction->category->category_name }}</span></p>
        </div>
    </div>

    <!-- Second row (Bill No and Bill) -->
    <div class="row mb-2">
        <div class="col-md-6">
            <p><strong>Bill No:</strong> <span class="text-muted">{{ $transaction->bill_no }}</span></p>
        </div>
        <div class="col-md-6">
            <p><strong>Bill:</strong> <span class="text-muted"> ₹ {{ $transaction->bill }}</span></p>
        </div>
    </div>

    <!-- Third row (Paid Amount and Payment Mode) -->
    <div class="row mb-2">
        <div class="col-md-6">
            <p><strong>Paid Amount:</strong> <span class="text-muted"> ₹ {{ $transaction->paid_amount }}</span></p>
        </div>
        <div class="col-md-6">
            <p><strong>Payment Mode:</strong> <span class="text-muted">{{ $transaction->payment_mode }}</span></p>
        </div>
    </div>

    <!-- Fourth row (Payment Mode ID and Quantity) -->
    <div class="row mb-2">
        <div class="col-md-6">
            <p><strong>Payment Mode ID:</strong> <span class="text-muted">{{ $transaction->payment_mode_id }}</span></p>
        </div>
        <div class="col-md-6">
            <p><strong>Quantity:</strong> <span class="text-muted">{{ $transaction->quantity }}{{ $item ? $item->unit : ''}}</span></p>
        </div>
    </div>

    <!-- Fifth row (Current Quantity and Vehicle Number) -->
    <div class="row mb-2">
        <div class="col-md-6">
            <p><strong>Current Quantity:</strong> <span class="text-muted">{{ $transaction->current_quantity }}{{ $transaction->current_quantity && $item ? $item->unit : '' }}</span></p>
        </div>
        <div class="col-md-6">
            <p><strong>Vehicle Number:</strong> <span class="text-muted">{{ $transaction->vehicle_number }}</span></p>
        </div>
    </div>

    <!-- Sixth row (Current Meter Reading and Billing Date) -->
    <div class="row mb-2">
        <div class="col-md-6">
            <p><strong>Current Meter Reading:</strong> <span class="text-muted">{{ $transaction->current_meter_reading }}</span></p>
        </div>
        <div class="col-md-6">
            <p><strong>Billing Date:</strong> <span class="text-muted">{{ $transaction->billing_date }}</span></p>
        </div>
    </div>

    <!-- Seventh row (Bill Paid Status and Created By) -->
    <div class="row mb-2">
        <div class="col-md-6">
            <p><strong>Bill Paid Status:</strong>
                <span class="badge {{ $transaction->bill_paid_status == 'Paid' ? 'bg-success' : 'bg-warning' }}">
                    {{ $transaction->bill_paid_status }}
                </span>
            </p>
        </div>
        <div class="col-md-6">
            <p><strong>Created By:</strong> <span class="text-muted">{{ $transaction->created_by }}</span></p>
        </div>
    </div>

    <!-- Last row for Remarks -->
    <div class="row mt-3">
        <div class="col-12">
            <p><strong>Remarks:</strong> <span class="text-muted">{{ $transaction->remarks }}</span></p>
        </div>
    </div>
</div>

<!-- Print Button -->
<button type="button" class="btn btn-primary mt-3" onclick="printDiv()">Print</button>

<!-- Print Style -->
<style>
    @media print {
        /* Hide the print button in the print view */
        button {
            display: none;
        }

        /* Optional: Ensure content fits well on printed page */
        body * {
            visibility: hidden;
        }

        #printable-area, #printable-area * {
            visibility: visible;
        }

        #printable-area {
            position: absolute;
            top: 0;
            left: 0;
        }

        /* Optional: Adjust the layout to look better in print */
        .card {
            border: none !important;
            box-shadow: none !important;
        }

        /* Set any additional print-specific styles */
        h5, p, strong {
            color: black !important; /* Ensure text color is printed clearly */
        }
    }
</style>

<!-- Print Function -->
<script>
    function printDiv() {
        window.print();
    }
</script>
