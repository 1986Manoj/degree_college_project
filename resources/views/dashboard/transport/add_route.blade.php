<!-- Other head elements -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<form id="dynamic-form" action="{{ url("{$client}/addTransportRoutes") }}" method="post" style="padding: 10px;">
    @csrf

    <div class='row'>
        <div class="col-md-4 col-sm-12">
            <div class="form-group">
                <label>Route Name</label>
                <input type="hidden"  id='totalStopage' value="{{ isset($selectedStopages) && $selectedStopages->count() > 0 ? $selectedStopages->count()  : 0 }}" class="form-control">
                <input type="text" id="routeInput" name="route" value="{{ isset($selectedRout)  ? $selectedRout : '' }}" class="form-control">
                @error('rout')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
           <div class="col-md-4 col-sm-12">
            <div class="form-group">
                <label>Session</label>
        <input type="text" name="session" value="{{ $selectedStopages->first()->session ?? getCurrentSession() }}" class="form-control" readonly>
        </div>
        </div>
    </div>

    <div class="row" style="background-color: #0e0c31;color:white;font-size: 15px; font-weight: bold; padding: 10px;">
        <div class="col-md-3 col-sm-3">
            <div class="text-center">
                Stopage Name
            </div>
        </div>
        <div class="col-md-3 col-sm-3">
            <div class="text-center">
                Distance
            </div>
        </div>
        <div class="col-md-3 col-sm-3">
            <div class="text-center">
                Charges
            </div>
        </div>
        <div class="col-md-3 col-sm-3">
            <div class="text-center">
                Timing
            </div>
        </div>
    </div>

    <div id="form-fields" class="row" style="padding: 10px;">
        <!-- Dynamic form fields will be added here -->

         <!-- Check if there are existing stopages and populate the form fields -->
         @if(isset($selectedStopages) && $selectedStopages->count() > 0)
         @foreach($selectedStopages as $stopage)
             <div class="col-md-12 col-sm-12">
                 <div class="form-group row">
                     <input type="hidden" name="dynamic_fields[{{ $loop->index }}][id]" value="{{ $stopage->id }}">
                     <input type="text" name="dynamic_fields[{{ $loop->index }}][stopage_name]" class="form-control col-3" value="{{ $stopage->stopage_name }}">
                     <input type="number" name="dynamic_fields[{{ $loop->index }}][distance]" class="form-control col-3" value="{{ $stopage->distance }}">
                     <input type="text" name="dynamic_fields[{{ $loop->index }}][charges]" class="form-control col-3" value="{{ $stopage->charges }}">
                     <input type="time" name="dynamic_fields[{{ $loop->index }}][time]" class="form-control col-3" value="{{ $stopage->time }}">
                     {{-- <button type="button" class="btn btn-danger col-1" onclick="deleteFormField(this)">Delete</button> --}}
                 </div>
             </div>
         @endforeach
         @endif
    </div>

    <button type="button" onclick="addFormField()" class="btn btn-primary">Add Stopage</button>
    <button type="submit" class="btn btn-success" id="submitButton" {{ isset($selectedRout) && $selectedRout != '' ? '' : 'disabled' }}>Submit</button>
</form>



<script>
    let fieldCounter = parseInt(document.getElementById('totalStopage').value);

    function addFormField() {
        // Create a new div for each field with Bootstrap grid classes
        let newFieldDiv = document.createElement('div');
        // fieldCounter = parseInt(document.getElementById('totalStopage').val);
        newFieldDiv.classList.add('col-md-12', 'col-sm-12');

        // Create a form group div
        let formGroupDiv = document.createElement('div');
        formGroupDiv.classList.add('form-group', 'row');

        // Create input fields for id, name, and salary
        let newStopageNameInput     = createInputElement('stopage_name', 'text', 'Stopage Name', 'col-3');
        let newDistanceInput        = createInputElement('distance', 'number', 'Distance (km)', 'col-2');
        let newChargesInput         = createInputElement('charges', 'text', 'Charges (₹)', 'col-2');
        let newTimeInput            = createInputElement('time', 'time', 'Time', 'col-2');

        // Create delete button with FontAwesome icon
        let deleteButton = document.createElement('button');
        deleteButton.type = 'button';
        deleteButton.classList.add('btn', 'btn-danger', 'col-1');
        deleteButton.innerHTML = '<i class="fas fa-trash"></i>';
        deleteButton.onclick = function() {
            document.getElementById('form-fields').removeChild(newFieldDiv);
        };

        // Append input fields and delete button to the form group div
        formGroupDiv.appendChild(newStopageNameInput);
        formGroupDiv.appendChild(newDistanceInput);
        formGroupDiv.appendChild(newChargesInput);
        formGroupDiv.appendChild(newTimeInput);
        formGroupDiv.appendChild(deleteButton);

        // Append the form group div to the col div
        newFieldDiv.appendChild(formGroupDiv);

        // Append the col div to the form
        document.getElementById('form-fields').appendChild(newFieldDiv);

        fieldCounter++;
    }

    function createInputElement(name, type, placeholder, columnClass) {
        let newInput = document.createElement('input');
        newInput.type = type;
        newInput.name = 'dynamic_fields[' + fieldCounter + '][' + name + ']';
        newInput.placeholder = placeholder;
        newInput.classList.add('form-control', columnClass); // Add Bootstrap form-control and column class
        return newInput;
    }
</script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Check if form fields exist in the form
            function checkFormFields() {
                var formFieldsContainer = document.getElementById("form-fields");
                var formFields = formFieldsContainer.querySelectorAll(".form-group");
                return formFields.length > 0;
            }

            // Function to enable or disable the submit button based on form fields
            function toggleSubmitButton() {
                var submitButton = document.getElementById("submitButton");
                submitButton.disabled = !checkFormFields();
            }

            // Call the function initially
            toggleSubmitButton();

            // Add event listener to form fields container to detect changes
            document.getElementById("form-fields").addEventListener("change", function() {
                toggleSubmitButton();
            });
        });
    </script>
