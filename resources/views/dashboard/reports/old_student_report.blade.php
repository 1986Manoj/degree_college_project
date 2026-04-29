
<table>
    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
</table>

<table border="1">
    <thead>
        <tr>
            <th>Sr. No</th>
            @foreach ($columns as $col)
                <th>{{ ucwords(str_replace('_', ' ', $col)) }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        @foreach ($students as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                
                @foreach ($columns as $col)
                    <td>
                        @if (($col === 'dob' || $col === 'admission_date') && $student->$col)
                            {{ \Carbon\Carbon::parse($student->$col)->format('d/m/Y') }}
                        @else
                            {{ $student->$col }}
                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
