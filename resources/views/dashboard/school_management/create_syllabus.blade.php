@extends('layouts.dashboardapp')

@section('content')
<div class="row">
    <div class="col-md-8">
        <!-- Page Header -->
        <div class="clearfix mb-4">
            <h4 class="text-blue h4 pull-left" style="font-size: 1.2rem;">Create Syllabus</h4>
        </div>

        <!-- Dropdowns for Class and Subject -->
        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="form-group" style="font-size: 0.9rem;">
                    <label for="classSelect">Select Class</label>
                    <select id="classSelect" class="form-control form-control-sm">
                        <option value="">-- Select Class --</option>
                        @foreach($schoolclasses as $class)
                            <option value="{{ $class->class_slug }}">{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group" style="font-size: 0.9rem;">
                    <label for="subject">Select Subject</label>
                    <select id="subject" class="form-control form-control-sm">
                        <option value="">-- Select Subject --</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->slug }}">{{ $subject->subject_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Book Name and Description -->
        <div class="row mb-3">
            <div class="col-sm-6">
                <div class="form-group" style="font-size: 0.9rem;">
                    <label for="bookName">Book Name</label>
                    <input type="text" id="bookName" class="form-control form-control-sm" placeholder="Enter Book Name">
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group" style="font-size: 0.9rem;">
                    <label for="description">Description</label>
                    <input type="text" id="description" class="form-control form-control-sm" placeholder="Enter Description">
                </div>
            </div>
        </div>

        <!-- Dynamic Rows for Chapters -->
        <div class="row mb-4">
            <div class="col-12">
                <label style="font-size: 0.9rem;">Chapters</label>
                <table class="table table-bordered table-sm" id="chaptersTable">
                    <thead class="thead-light">
                        <tr style="font-size: 0.85rem;">
                            <th>Chapter No</th>
                            <th>Chapter Name</th>
                            <th>Completion Date</th>
                            <th>Activity</th>
                            <th>Video Link</th>
                            <th>Exam Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Initial Row -->
                        <tr>
                            <td><input type="text" class="form-control form-control-sm" name="chapter_no[]" placeholder="Chapter No"></td>
                            <td><input type="text" class="form-control form-control-sm" name="chapter_name[]" placeholder="Chapter Name"></td>
                            <td><input type="date" class="form-control form-control-sm" name="completion_date[]"></td>
                            <td><input type="text" class="form-control form-control-sm" name="activity[]" placeholder="Activity"></td>
                            <td><input type="text" class="form-control form-control-sm" name="video_link[]" placeholder="Video Link"></td>
                            <td>
                                <select class="form-control form-control-sm" name="exam_type[]">
                                    <option value="">-- Select Exam --</option>
                                    <option value="quiz">Quiz</option>
                                    <option value="midterm">Midterm</option>
                                    <option value="final">Final</option>
                                </select>
                            </td>
                            <td><button type="button" class="btn btn-danger btn-sm removeRow">Remove</button></td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" class="btn btn-primary btn-sm" id="addRow">Add Row</button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Dynamic Rows -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chaptersTable = document.querySelector('#chaptersTable tbody');
        const addRowButton = document.querySelector('#addRow');

        // Add Row
        addRowButton.addEventListener('click', () => {
            const newRow = `
                <tr>
                    <td><input type="text" class="form-control form-control-sm" name="chapter_no[]" placeholder="Chapter No"></td>
                    <td><input type="text" class="form-control form-control-sm" name="chapter_name[]" placeholder="Chapter Name"></td>
                    <td><input type="date" class="form-control form-control-sm" name="completion_date[]"></td>
                    <td><input type="text" class="form-control form-control-sm" name="activity[]" placeholder="Activity"></td>
                    <td><input type="text" class="form-control form-control-sm" name="video_link[]" placeholder="Video Link"></td>
                    <td>
                        <select class="form-control form-control-sm" name="exam_type[]">
                            <option value="">-- Select Exam --</option>
                            <option value="quiz">Quiz</option>
                            <option value="midterm">Midterm</option>
                            <option value="final">Final</option>
                        </select>
                    </td>
                    <td><button type="button" class="btn btn-danger btn-sm removeRow">Remove</button></td>
                </tr>`;
            chaptersTable.insertAdjacentHTML('beforeend', newRow);
        });

        // Remove Row
        chaptersTable.addEventListener('click', (event) => {
            if (event.target.classList.contains('removeRow')) {
                event.target.closest('tr').remove();
            }
        });
    });
</script>
@endsection
