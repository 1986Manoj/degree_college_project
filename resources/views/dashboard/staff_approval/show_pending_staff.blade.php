<br><br>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Pic</th>
            <th>Name</th>
            <th>For Post</th>
            <th>Salary</th>
            <th>Approval Status</th>
            <!-- Add more columns based on your Staff model -->
        </tr>
    </thead>
    <tbody>
        @foreach($pendingStaff as $member)
            <tr>
                <td>{{ $member->staff_id }}</td>
                <td><img src="{{ asset('staff/' . $member->pic) }}" alt="Pic Preview" style="max-width: 100%; max-height: 50px;">
                <td>{{ $member->full_name }}</td>
                <td>{{ customTitleCase($member->post) }}</td>
                <td>{{  '₹' . $member->salary }}</td>
                <td>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#updateStatusModal{{ $member->id }}"
                        @if(!Str::contains(strtolower($member->active_status),strtolower(auth()->user()->job_title))) 
                        disabled 
                        @endif
                        >
                        {{customTitleCase( $member->active_status )}}
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="updateStatusModal{{ $member->id }}" tabindex="-1" role="dialog" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="updateStatusModalLabel">Update Status Confirmation</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to update the status?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <form action="{{ route('staff.update', ['client' => $client, 'id' => $member->id]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-primary">Approved</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
                <!-- Add more columns based on your Staff model -->
            </tr>
        @endforeach
    </tbody>
</table>
