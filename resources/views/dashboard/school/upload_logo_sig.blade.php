@extends('layouts.dashboardapp')

@section('content')
    <div class="container mt-4">
        <h4 class="text-center text-blue">Manage College Images</h4>
        <div class="row">
            <!-- College Logo Upload Form -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">Upload College Logo</div>
                    <div class="card-body">
                        <form id="schoolLogoForm" enctype="multipart/form-data" class="form-group">
                            @csrf
                            <label for="schoolLogoSelect">Select College</label>
                            <select id="schoolLogoSelect" name="school_id" class="form-control mb-2" required>
                                <option value="" disabled selected>Select a college</option>
                                @foreach ($schools as $school)
                                    <option value="{{ $school->slug }}">{{ $school->school_name }}</option>
                                @endforeach
                            </select>

                            <label for="logoInput">Select College Logo (Max 100KB)</label>
                            <input type="file" id="logoInput" name="school_logo" class="form-control mb-2"
                                onchange="previewImage('#logoInput', '#logoPreview', 200)">
                            <div class="text-center mb-2">
                                <img id="logoPreview" src="{{ asset('path-to-default-logo-icon.png') }}" alt="Logo Preview"
                                    class="img-thumbnail" width="150">
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Upload College Logo</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Slogan Image Upload Form -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">Upload College Slogan Logo</div>
                    <div class="card-body">
                        <form id="sloganImageForm" enctype="multipart/form-data" class="form-group">
                            @csrf
                            <label for="sloganSchoolSelect">Select College</label>
                            <select id="sloganSchoolSelect" name="school_id" class="form-control mb-2" required>
                                <option value="" disabled selected>Select a college</option>
                                @foreach ($schools as $school)
                                    <option value="{{ $school->slug }}">{{ $school->school_name }}</option>
                                @endforeach
                            </select>

                            <label for="sloganInput">Select College Slogan Image (Max 100KB)</label>
                            <input type="file" id="sloganInput" name="slogan_image" class="form-control mb-2"
                                onchange="previewImage('#sloganInput', '#sloganPreview', 200)">
                            <div class="text-center mb-2">
                                <img id="sloganPreview" src="{{ asset('path-to-default-logo-icon.png') }}"
                                    alt="Slogan Preview" class="img-thumbnail" width="150">
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Upload Slogan Logo</button>
                        </form>
                    </div>
                </div>
            </div>
            
            
            
                           <!-- Primary College Image Upload Form -->
                 <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">Upload Primary College Logo</div>
                        <div class="card-body">
                            <form id="primarySchoolLogoForm" enctype="multipart/form-data" class="form-group">
                                @csrf
                                <label for="primary_school_logoSelect">Select College</label>
                                <select id="primary_school_logoSelect" name="school_id" class="form-control mb-2" required>
                                    <option value="" disabled selected>Select a college</option>
                                    @foreach ($schools as $school)
                                        <option value="{{ $school->slug }}">{{ $school->school_name }}</option>
                                    @endforeach
                                </select>

                                <label for="primarySchoolLogoInput">Select College Slogan Image (Max 100KB)</label>
                                <input type="file" id="primary_school_logoInput" name="primary_school_logo" class="form-control mb-2"
                                    onchange="previewImage('#primary_school_logoInput', '#primary_school_logoInputPreview', 200)">
                                <div class="text-center mb-2">
                                    <img id="primary_school_logoInputPreview" src="{{ asset('path-to-default-logo-icon.png') }}"
                                        alt="primary_school_ Preview" class="img-thumbnail" width="150">
                                </div>
                                <button type="submit" class="btn btn-success btn-block">Upload Slogan Logo</button>
                            </form>
                        </div>
                    </div>
                </div>

        <!-- Senior College Logo Upload Form -->

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">Upload Senior College Logo</div>
                <div class="card-body">
                    <form id="seniorSchoolLogoForm" enctype="multipart/form-data" class="form-group">
                        @csrf
                        <label for="seniorprimary_school_logoSelect">Select College</label>
                        <select id="senior_school_logoSelect" name="school_id" class="form-control mb-2" required>
                            <option value="" disabled selected>Select a college</option>
                            @foreach ($schools as $school)
                                <option value="{{ $school->slug }}">{{ $school->school_name }}</option>
                            @endforeach
                        </select>

                        <label for="seniorSchoolLogoInput">Select College Slogan Image (Max 100KB)</label>
                        <input type="file" id="senior_school_logoInput" name="senior_school_logo" class="form-control mb-2"
                            onchange="previewImage('#senior_school_logoInput', '#senior_school_logoInputPreview', 200)">
                        <div class="text-center mb-2">
                            <img id="senior_school_logoInputPreview" src="{{ asset('path-to-default-logo-icon.png') }}"
                                alt="senior_school_ Preview" class="img-thumbnail" width="150">
                        </div>
                        <button type="submit" class="btn btn-success btn-block">Upload Slogan Logo</button>
                    </form>
                </div>
            </div>
        </div>

            <!-- Principal Logo Upload Form -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">Upload Principal Signature</div>
                    <div class="card-body">
                        <form id="principalLogoForm" enctype="multipart/form-data" class="form-group">
                            @csrf
                            <label for="principalSchoolSelect">Select College</label>
                            <select id="principalSchoolSelect" name="school_id" class="form-control mb-2" required>
                                <option value="" disabled selected>Select a college</option>
                                @foreach ($schools as $school)
                                    <option value="{{ $school->slug }}">{{ $school->school_name }}</option>
                                @endforeach
                            </select>

                            <label for="principalInput">Select Principal (Max 100KB)</label>
                            <input type="file" id="principalInput" name="principal_logo" class="form-control mb-2"
                                onchange="previewImage('#principalInput', '#principalPreview', 200)">
                            <div class="text-center mb-2">
                                <img id="principalPreview" src="{{ asset('path-to-default-logo-icon.png') }}"
                                    alt="Principal Preview" class="img-thumbnail" width="150">
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Upload Principal Signature</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Upload Manager Signature Image Upload Form -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">Upload Manager Signature</div>
                    <div class="card-body">
                        <form id="signatureImageForm" enctype="multipart/form-data" class="form-group">
                            @csrf
                            <label for="signatureSchoolSelect">Select College</label>
                            <select id="signatureSchoolSelect" name="school_id" class="form-control mb-2" required>
                                <option value="" disabled selected>Select a college</option>
                                @foreach ($schools as $school)
                                    <option value="{{ $school->slug }}">{{ $school->school_name }}</option>
                                @endforeach
                            </select>

                            <label for="signatureInput">Select Manager Signature Image (Max 100KB)</label>
                            <input type="file" id="signatureInput" name="signature_image" class="form-control mb-2"
                                onchange="previewImage('#signatureInput', '#signaturePreview', 200)">
                            <div class="text-center mb-2">
                                <img id="signaturePreview" src="{{ asset('path-to-default-logo-icon.png') }}"
                                    alt="Signature Preview" class="img-thumbnail" width="150">
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Upload Manager Signature</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <script>
        $(document).ready(function() {

            var client = "{{ $client }}"; // Client from Blade template
            // Function to preview images and check file size before upload (maxSize is in KB)
            function previewImage(inputSelector, previewSelector, maxSize) {
                var input = $(inputSelector)[0];
                var file = input.files[0];

                // Check if a file has been selected
                if (file) {
                    // Validate file size
                    if (file.size > maxSize * 1024) {

                        toastr.error("The selected image is too large. Maximum size allowed is " + maxSize + " KB.",
                            'Error');
                        //  alert("The selected image is too large. Maximum size allowed is " + maxSize + " KB.");
                        $(inputSelector).val(''); // Clear the file input
                        $(previewSelector).attr('src',
                            "{{ asset('path-to-default-logo-icon.png') }}"); // Reset preview
                        return;
                    }

                    // Create a FileReader to read the image file
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        // Set the preview image source to the file result
                        $(previewSelector).attr('src', e.target.result);
                    }

                    // Read the file as a data URL
                    reader.readAsDataURL(file);
                } else {
                    // If no file is selected, reset the preview
                    $(previewSelector).attr('src',
                        "{{ asset('path-to-default-logo-icon.png') }}"); // Reset preview
                }
            }

            // Bind the image preview function to the file input change event
            $('#logoInput').on('change', function() {
                previewImage('#logoInput', '#logoPreview', 100);
            });

            // Bind the image preview function to the file input change event
            $('#sloganInput').on('change', function() {
                previewImage('#sloganInput', '#sloganPreview', 100);
            });

            // Bind the image preview function to the file input change event
            $('#principalInput').on('change', function() {
                previewImage('#principalInput', '#principalPreview', 100);
            });

            // Bind the image preview function to the file input change event
            $('#signatureInput').on('change', function() {
                previewImage('#signatureInput', '#signaturePreview', 100);
            });

            // Handle College Logo form submission
            $('#schoolLogoForm').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    url: "/" + client + "/school/storeupdate/school_logo",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Reset the form fields
                        $('#schoolLogoForm')[0].reset();
                        toastr.success('Logo uploaded successfully.', 'Success');
                    },
                    error: function(response) {

                        toastr.error(response?.message, 'Error');

                    }
                });
            });

            // Handle Slogan logo form submission
            $('#sloganImageForm').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    url: "/" + client + "/school/storeupdate/slogan_logo",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Reset the form fields
                        $('#sloganImageForm')[0].reset();
                        toastr.success('Slogan Logo uploaded successfully.', 'Success');
                    },
                    error: function(xhr, status, error) {
                        // Error callback
                        if (xhr.status === 404) {
                            toastr.error(response?.message, 'Error');
                        } else if (xhr.status === 500) {
                            toastr.error('Error uploading slogan logo. ' + xhr.responseJSON
                                .message, 'Error');
                        } else {
                            toastr.error('Unexpected error occurred.', 'Error');
                        }
                    }
                });
            });

            // Handle Slogan logo form submission
            $('#principalLogoForm').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    url: "/" + client + "/school/storeupdate/principal_sign",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Reset the form fields
                        $('#principalLogoForm')[0].reset();
                        toastr.success('Principal Signature uploaded successfully.', 'Success');
                    },
                    error: function(xhr, status, error) {
                        // Error callback
                        if (xhr.status === 404) {
                            toastr.error(response?.message, 'Error');
                        } else if (xhr.status === 500) {
                            toastr.error('Error uploading principal signature. ' + xhr
                                .responseJSON.message, 'Error');
                        } else {
                            toastr.error('Unexpected error occurred.', 'Error');
                        }
                    }
                });
            });

            // Handle Manager Signature form submission
            $('#signatureImageForm').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    url: "/" + client + "/school/storeupdate/manager_sign",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Reset the form fields
                        $('#signatureImageForm')[0].reset();
                        toastr.success('Manager Signature uploaded successfully.', 'Success');
                    },
                    error: function(xhr, status, error) {
                        // Error callback
                        if (xhr.status === 404) {
                            toastr.error(response?.message, 'Error');
                        } else if (xhr.status === 500) {
                            toastr.error('Error uploading manager signature. ' + xhr
                                .responseJSON.message, 'Error');
                        } else {
                            toastr.error('Unexpected error occurred.', 'Error');
                        }
                    }
                });
            });
            
            
               // Handle Manager Signature form submission
            $('#primarySchoolLogoForm').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    url: "/" + client + "/school/storeupdate/primary_school_logo",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Reset the form fields
                        $('#signatureImageForm')[0].reset();
                        toastr.success('Manager Signature uploaded successfully.', 'Success');
                    },
                    error: function(xhr, status, error) {
                        // Error callback
                        if (xhr.status === 404) {
                            toastr.error(response?.message, 'Error');
                        } else if (xhr.status === 500) {
                            toastr.error('Error uploading manager signature. ' + xhr
                                .responseJSON.message, 'Error');
                        } else {
                            toastr.error('Unexpected error occurred.', 'Error');
                        }
                    }
                });
            });


            // Handle Manager Signature form submission
            $('#seniorSchoolLogoForm').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    url: "/" + client + "/school/storeupdate/senior_school_logo",
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        // Reset the form fields
                        $('#seniorSchoolLogoForm')[0].reset();
                        toastr.success('Manager Signature uploaded successfully.', 'Success');
                    },
                    error: function(xhr, status, error) {
                        // Error callback
                        if (xhr.status === 404) {
                            toastr.error(response?.message, 'Error');
                        } else if (xhr.status === 500) {
                            toastr.error('Error uploading manager signature. ' + xhr
                                .responseJSON.message, 'Error');
                        } else {
                            toastr.error('Unexpected error occurred.', 'Error');
                        }
                    }
                });
            });



        });
    </script>
@endsection


