@php
    $client = 'sister_neetu_inter_collage_lucknow';
@endphp
<table class="table hover data-table-export nowrap"
data-order='[[4, "desc"]]'
data-page-length="10"
data-info="true"
data-paging="true">
<thead>
    <tr>

        <th>Item Name</th>
        <th>Quantity</th>
        <th>Paid Amount(₹)/Amount(₹)</th>
        <th>Paid Status</th>
        <th>Upload Date</th>
        <th><i class="icon-copy fa fa-eye" aria-hidden="true"></i></th>
    </tr>
</thead>
<tbody>
    @foreach($inventoryTransactions as $transaction)
    <tr>
        @php
            $item = $transaction->itemBySlug();
        @endphp

        <td>{{  $item ?  $item->item_name : '' }}<br>({{ $transaction->category->category_name }})</td>
        <td>{{  $item ? $transaction->quantity. $item->unit :''}}</td>
        <td>₹ {{  $transaction->paid_amount }} / ₹ {{$transaction->bill}} </td>
        <td>{{ $transaction->bill_paid_status }}</td>
        <td>{{ $transaction->created_at->setTimezone('Asia/Kolkata')->format('d-m-Y h:i A') }}</td>
        <td>
            <button class="btn btn-info btn-sm view-transaction-details" data-transaction-id="{{ $transaction->id }}" data-toggle="modal" data-target="#transactionDetailsModal"><i class="icon-copy fa fa-eye" aria-hidden="true"></i></button>
        </td>
    </tr>
    @endforeach
</tbody>

</table>
<script src="{{ asset('src/plugins/datatables/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('src/plugins/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('src/plugins/datatables/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('src/plugins/datatables/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('vendors/scripts/dashboard.js') }}"></script>
<!-- buttons for Export datatable -->
<script src="{{ asset('src/plugins/datatables/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('src/plugins/datatables/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('src/plugins/datatables/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('src/plugins/datatables/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('src/plugins/datatables/js/buttons.flash.min.js') }}"></script>
<script src="{{ asset('src/plugins/datatables/js/pdfmake.min.js') }}"></script>
<script src="{{ asset('src/plugins/datatables/js/vfs_fonts.js') }}"></script>
<!-- Datatable Setting js -->
<script src="{{ asset('vendors/scripts/datatable-setting.js') }}"></script>
<script>
    $(document).ready(function() {
        // Event listener for the view details button
        $('.view-transaction-details').on('click', function() {
            var transactionId = $(this).data('transaction-id'); // Get the transaction ID

            // AJAX request to fetch transaction details
            $.ajax({
                url: '/{{ $client }}/inventory/transaction/' +
                transactionId, // Your route to fetch transaction details
                method: 'GET',
                success: function(response) {
                    // Populate the modal with the transaction details
                    $('#transaction-details-content').html(
                    response); // Assuming response contains HTML
                },
                error: function(xhr) {
                    $('#transaction-details-content').html(
                        'Error fetching transaction details.');
                }
            });
        });
    });
</script>
