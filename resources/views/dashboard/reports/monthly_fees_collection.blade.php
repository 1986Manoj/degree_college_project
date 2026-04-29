<table>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
</table>
<table>
    <thead>
        <tr>
            <th>Receipt No</th>
            <th>Student Name</th>
            <th>Roll No</th>
            {{-- <th>Father Name</th>
                    <th>Father Contact</th> --}}
            <th>Class</th>
            {{-- <th>Total Fees</th> --}}
            <th>Paid Amount</th>
            {{-- <th>Due Amount</th> --}}
            <th>Discount</th>
            <th>Payment Mode</th>
            <th>UPI Transaction ID / Cheque No</th>
            <th>Date of Submit</th>
            <th>Submitted By</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($feesReceipts as $receipt)
            <tr>
                <td>{{ $receipt['Receipt No'] }}</td>
                <td>{{ $receipt['Student Name'] }}</td>
                <td>{{ $receipt['Roll No'] }}</td>
                {{-- <td>{{ $receipt['Father Name'] }}</td>
                        <td>{{ $receipt['Father Contact'] }}</td> --}}
                <td>{{ $receipt['Class'] }}</td>
                {{-- <td>{{ $receipt['Total Fees'] }}</td> --}}
                <td>₹{{ $receipt['Paid Amount'] }}</td>
                {{-- <td>{{ $receipt['Due Amount'] }}</td> --}}
                <td>₹{{ $receipt['Discount'] }}</td>
                <td>{{ $receipt['Payment Mode'] }}</td>
                <td>{{ $receipt['Transaction ID/Cheque No'] }}</td>
                <td>{{ $receipt['Date of Submit'] }}</td>
                <td>{{ $receipt['Submitted By'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
