@extends('layouts.dashboardapp')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-white shadow-sm">
                    <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Exam Configuration</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-list-alt text-primary mr-2"></i>Exam Types</h5>
                    <span class="badge badge-primary">{{ count($examTypes) }} Total</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="examTypeTable">
                            <thead class="bg-light">
                                <tr>
                                    <th class="pl-4">#</th>
                                    <th>Exam Name</th>
                                    <th class="text-right pr-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($examTypes as $key => $type)
                                <tr>
                                    <td class="pl-4 text-muted">{{ $key + 1 }}</td>
                                    <td><strong>{{ $type->exam_name }}</strong></td>
                                
                                    <td class="text-right pr-4">
                                        <button class="btn btn-sm btn-outline-info edit-type" 
                                                data-id="{{ $type->id }}" 
                                                data-name="{{ $type->exam_name }}"
                                                title="Edit Exam Type">
                                            <i class="fa fa-edit"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">No Exam Types found. Add one on the right.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0" id="formContainer">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 font-weight-bold" id="formTitle">Add New Exam Type</h5>
                </div>
                <div class="card-body">
                    <form id="examTypeForm">
                        @csrf
                        <input type="hidden" name="type_id" id="type_id">
                        
                        <div class="form-group">
                            <label class="font-weight-bold">Exam Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="exam_name" 
                                   id="exam_name" 
                                   class="form-control form-control-lg" 
                                   placeholder="e.g. Quarterly Exam" 
                                   autocomplete="off" 
                                   required>
                            <small class="text-muted mt-2 d-block">
                                <i class="fa fa-info-circle mr-1"></i> Slug will be auto-generated (e.g. QUARTERLY_EXAM).
                            </small>
                        </div>

                        <hr>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary btn-block btn-lg shadow-sm" id="saveBtn">
                                <i class="fa fa-save mr-1"></i> Save Exam Type
                            </button>
                            <button type="button" class="btn btn-link btn-block text-muted d-none" id="cancelEdit">
                                Cancel Editing
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-light border-0">
                    <small class="text-secondary">Note: Duplicate names are not allowed to ensure data consistency.</small>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        // --- 1. Edit Mode Switcher ---
        $(document).on('click', '.edit-type', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');

            // Update Form UI
            $('#type_id').val(id);
            $('#exam_name').val(name).focus();
            $('#formTitle').text('Edit Exam Type');
            $('#saveBtn').html('<i class="fa fa-sync-alt mr-1"></i> Update Exam Type').removeClass('btn-primary').addClass('btn-info');
            $('#cancelEdit').removeClass('d-none');
            
            // Visual highlight for the card
            $('#formContainer').addClass('border border-info');
        });

        // --- 2. Cancel Edit Mode ---
        $('#cancelEdit').on('click', function() {
            resetForm();
        });

        function resetForm() {
            $('#examTypeForm')[0].reset();
            $('#type_id').val('');
            $('#formTitle').text('Add New Exam Type');
            $('#saveBtn').html('<i class="fa fa-save mr-1"></i> Save Exam Type').removeClass('btn-info').addClass('btn-primary');
            $('#cancelEdit').addClass('d-none');
            $('#formContainer').removeClass('border border-info text-dark');
        }

        // --- 3. AJAX Submission (Add/Update) ---
        $('#examTypeForm').on('submit', function(e) {
            e.preventDefault();
            
            let $btn = $('#saveBtn');
            let originalBtnHtml = $btn.html();
            let formData = $(this).serialize();

            $.ajax({
                url: "/{{ $client }}/storeExamType", // Ensure your route file matches this
                type: "POST",
                data: formData,
                beforeSend: function() {
                    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Validating...');
                },
                success: function(res) {
                    if (res.success) {
                        toastr.success(res.message, 'Success');
                        setTimeout(() => location.reload(), 800);
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html(originalBtnHtml);

                    if (xhr.status === 422) {
                        // Laravel Validation Error (Duplicate Entry)
                        let errors = xhr.responseJSON.errors;
                        if (errors.exam_name) {
                            toastr.warning(errors.exam_name[0], 'Duplicate Found');
                            $('#exam_name').addClass('is-invalid');
                        }
                    } else {
                        toastr.error('An unexpected error occurred. Please refresh.', 'Error');
                    }
                }
            });
        });

        // Clear invalid status when user types
        $('#exam_name').on('input', function() {
            $(this).removeClass('is-invalid');
        });
    });
</script>


<style>
    /* Professional UI Enhancements */
    .breadcrumb { border-radius: 10px; }
    .card { border-radius: 12px; }
    .table thead th { border-top: 0; font-size: 0.85rem; letter-spacing: 0.5px; text-transform: uppercase; color: #6c757d; }
    .table td { vertical-align: middle; font-size: 0.95rem; }
    .btn-sm { border-radius: 6px; }
    .is-invalid { border-color: #e3342f !important; }
    #formContainer { transition: all 0.3s ease; }
</style>
@endsection