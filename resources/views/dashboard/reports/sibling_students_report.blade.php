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
            <th>Sr No</th>
            @foreach ($columns as $col)
                <th>{{ ucwords(str_replace('_',' ', $col)) }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        @foreach ($students as $groupKey => $group)

            {{-- 🔥 Hidden group marker row (Excel uses this to detect groups) --}}
            <tr>
                <td style="display:none">__GROUP_START__</td>
            </tr>

            @foreach ($group as $student)
                <tr>
                    <td>{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>

                    @foreach ($columns as $col)
                        <td>
                            @if (in_array($col, ['dob', 'admission_date']))
                                {{ optional(\Carbon\Carbon::parse($student->$col))->format('d/m/Y') }}
                            @else
                                {{ $student->$col }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach

        @endforeach
    </tbody>
</table>
