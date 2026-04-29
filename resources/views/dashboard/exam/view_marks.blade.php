@extends('layouts.dashboardapp')


@section('content')

<div class="row">

     <div class="col-md-12">


<div class="clearfix">
    <div class="pull-left">
        <h4 class="text-blue h4">Marks</h4>
    </div>
</div>


<table class="table hover data-table-export nowrap">
    <thead>
        <tr>
            {{-- <th class="table-plus datatable-nosort">Sr. No.</th> --}}
            <th>Id</th>
            <th>Roll No</th>
            <th>Name</th>
            <th>Father Name</th>
            <th>Class</th>
            <th>Subject</th>
            <th>ut_1_or_internal_1_marks</th>
            <th>term_1_or_external_1_marks</th>
            <th>ut_2_or_internal_2_marks</th>
            <th>term_2_or_external_2_marks</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @php $counter = 1 @endphp
        @foreach($marks as $mark)
        <tr>
            {{-- <td class="table-plus">{{ $counter++ }}</td> --}}
            <td>{{ $mark->id }}</td>
            <td>{{ $mark->roll_no }}</td>
            <td>{{ $mark->student ? getFullname($mark->student->first_name , $mark->student->middle_name , $mark->student->last_name) : null  }}</td>
            <td>{{ $mark->student->father_name ?? null }}</td>
            <td>{{ $mark->schoolClass->class_name ?? null }}</td>
            <td>{{ $mark->subject }}</td>
            <td>{{ $mark->ut_1_or_internal_1_marks }}</td>
            <td>{{ $mark->term_1_or_external_1_marks }}</td>
            <td>{{ $mark->ut_2_or_internal_2_marks }}</td>
            <td>{{ $mark->term_2_or_external_2_marks }}</td>
            <td>
                <div class="dropdown">
                    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <i class="dw dw-more"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
                        <span class="btn btn-primary editButton" data-toggle="modal" data-target="#editModal">  <i class="icon-copy fa fa-edit" aria-hidden="true"></i> Edit</span>
                    </div>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>
</div>



<!-------------------modal code ----------------->

<!-- Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Marks</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" action="{{ url("{$client}/updateMarks") }}" id="editForm">
            @csrf
        <div class="modal-body">
          <!-- Form fields for editing marks -->

            <div class="form-group">
              <label for="id">Id:</label>
              <input type="text" class="form-control" id="id" name="id" readonly>
            </div>
            <div class="form-group">
              <label for="ut1Marks">UT 1 or Internal 1 Marks:</label>
              <input type="text" class="form-control" id="ut1Marks" name="ut_1_or_internal_1_marks">
            </div>
            <div class="form-group">
              <label for="ut2Marks">UT 2 or Internal 2 Marks:</label>
              <input type="text" class="form-control" id="ut2Marks" name="ut_2_or_internal_2_marks">
            </div>
            <div class="form-group">
              <label for="term1Marks">Term 1 or External 1 Marks:</label>
              <input type="text" class="form-control" id="term1Marks" name="term_1_or_external_1_marks">
            </div>
            <div class="form-group">
              <label for="term2Marks">Term 2 or External 2 Marks:</label>
              <input type="text" class="form-control" id="term2Marks" name="term_2_or_external_2_marks">
            </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="saveChanges">Submit</button>
        </div>
    </form>
      </div>
    </div>
  </div>

  <!-- JavaScript -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script>
    // JavaScript code to handle click event on "Edit" button
    $(document).ready(function() {
      // Event listener for "Edit" button
      $('.editButton').click(function() {
        // Get the data from the table row
        var id = $(this).closest('tr').find('td:eq(0)').text();
        var ut1Marks = $(this).closest('tr').find('td:eq(6)').text();
        var ut2Marks = $(this).closest('tr').find('td:eq(7)').text();
        var term1Marks = $(this).closest('tr').find('td:eq(8)').text();
        var term2Marks = $(this).closest('tr').find('td:eq(9)').text();

        // Populate the form fields in the modal with data
        $('#id').val(id);
        $('#ut1Marks').val(ut1Marks);
        $('#ut2Marks').val(ut2Marks);
        $('#term1Marks').val(term1Marks);
        $('#term2Marks').val(term2Marks);

        // Show the modal
        $('#editModal').modal('show');
      });

      // Event listener for "Save Changes" button
      $('#saveChanges').click(function() {
        // Get data from form fields
        var id = $('#id').val();
        var ut1Marks = $('#ut1Marks').val();
        var ut2Marks = $('#ut2Marks').val();
        var term1Marks = $('#term1Marks').val();
        var term2Marks = $('#term2Marks').val();

        // Perform AJAX request to save changes
        // For example:
        // $.ajax({
        //   url: 'your-endpoint',
        //   method: 'POST',
        //   data: { rollNo: rollNo, ut1Marks: ut1Marks, ut2Marks: ut2Marks, term1Marks: term1Marks, term2Marks: term2Marks },
        //   success: function(response) {
        //     // Handle success
        //   },
        //   error: function(xhr, status, error) {
        //     // Handle error
        //   }
        // });

        // Close the modal
        $('#editModal').modal('hide');
      });
    });
  </script>


@endsection

