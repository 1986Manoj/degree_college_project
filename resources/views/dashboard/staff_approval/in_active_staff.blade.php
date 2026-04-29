<br><br>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Pic</th>
            <th>Name</th>
            <th>For Post</th>
            <th>Salary</th>
            <!-- Add more columns based on your Staff model -->
        </tr>
    </thead>
    <tbody>
        @foreach($inactiveStaff as $member)
            <tr>
                <td>{{ $member->staff_id }}</td>
                <td><img src="{{ asset('staff/' . $member->pic) }}" alt="Pic Preview" style="max-width: 100%; max-height: 50px;">
                <td>{{ $member->full_name }}</td>
                <td>{{ customTitleCase($member->post) }}</td>
                <td>{{  '₹' . $member->salary }}</td>
                <!-- Add more columns based on your Staff model -->
            </tr>
        @endforeach
    </tbody>
</table>
