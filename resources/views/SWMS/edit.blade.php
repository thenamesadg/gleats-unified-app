@extends('master')
@section('title', 'Edit SWMS')
@section('content')

<style>
    .signature-pad {
        border: 1px solid black;
        width: 100%;
        max-width: 400px;
        height: 200px;
    }
    .signature-image {
        border: 1px solid black;
        width: 100%;
        max-width: 400px;
        height: 200px;
    }
</style>

<div class="container mt-5">
    <h1 class="mb-4">Edit Safe Work Method Statement</h1>
    <form method="POST" action="{{ route('swms.update', $swms->id) }}" id="swms-form">
        @csrf
        @method('PUT')
        <div id="form-steps">
            <!-- Step 1: Details -->
            <div class="form-step" id="step-0">
                <h2>Step 1: Details</h2>
                <!-- SWMS Template Selection -->
                <div class="mb-3">
                    <label for="swms-template-select" class="form-label">Select SWMS Template:</label>
                    <select id="swms-template-select" name="swms_template_id" class="form-select" required>
                        <option value="">Select a template</option>
                        @foreach($swmsTemplates as $template)
                            <option value="{{ $template->id }}" data-structure="{{ $template->template_structure }}" {{ $swms->swms_template_id == $template->id ? 'selected' : '' }}>
                                {{ $template->swms_template_id }} - {{ $template->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                                
                <!-- Client Selection -->
                <div class="mb-3">
                    <label for="client-select" class="form-label">Client</label>
                    <select id="client-select" name="client_id" class="form-select" required>
                        <option value="">Select a client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ $swms->client_id == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Job Selection -->
                <div class="mb-3">
                    <label for="job-select" class="form-label">Job</label>
                    <select id="job-select" name="job_id" class="form-select" required {{ empty($swms->client_id) ? 'disabled' : '' }}>
                        <option value="">Select a job</option>
                        @foreach($jobs as $job)
                            <option value="{{ $job->id }}" data-client-id="{{ $job->client_id }}" data-work-address="{{ $job->address->address }}"
                                {{ $swms->job_id == $job->id ? 'selected' : '' }}>
                                {{ $job->job_no }} - {{ $job->type }}
                            </option>
                        @endforeach
                    </select>
                    @error('client')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Site Address -->
                <div class="mb-3">
                    <label for="site-address" class="form-label">Site Address</label>
                    <input type="text" id="site-address" name="site_address" class="form-control" value="{{ $swms->site_address }}" readonly required>
                    @error('client')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Completed By Name -->
                <div class="mb-3">
                    <label class="form-label" for="completed_by_name">Completed By</label>
                    <input type="text" class="form-control" name="completed_by_name" id="completed_by_name" value="{{ $swms->completed_by_name }}" readonly>
                    <input type="hidden" name="completed_by_id" value="{{ $swms->completed_by_id }}">
                    @error('client')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Completed By Contact Number -->
                <div class="mb-3">
                    <label class="form-label" for="completed_by_contact_number">Contact Number</label>
                    @if(empty($swms->completed_by_contact_number))
                        <p>No contact number found, please enter.</p>
                    @endif
                    <input type="text" class="form-control" name="completed_by_contact_number" id="completed_by_contact_number" value="{{ $swms->completed_by_contact_number }}">
                    @error('client')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Expiry Date -->
                <div class="mb-3">
                    <label class="form-label" for="expiry_date">Expiry Date</label>
                    <input type="date" class="form-control" name="expiry_date" id="expiry_date" value="{{ $swms->expiry_date }}" required>
                    @error('client')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Step 2: SWMS Form (dynamically generated) -->
            <div class="form-step" id="step-1" style="display: none;">
                <h2>Step 2: SWMS Form</h2>
                <div id="template-container"></div>
            </div>

            <!-- Step 3: Worker Consultation and Sign Off -->
            <div class="form-step" id="step-2" style="display: none;">
                <h2>Step 3: Worker Consultation and Sign Off</h2>
                <div id="worker-consultation-container">
                    <!-- Workers will be added here dynamically -->
                </div>
                <button type="button" class="btn btn-secondary mt-3" id="add-worker-btn">Add Worker</button>
            </div>
        </div>

        <div class="form-navigation mt-4">
            <button type="button" class="btn btn-secondary" id="prev-btn" style="display: none;">Previous</button>
            <button type="button" class="btn btn-secondary" id="next-btn">Next</button>
            <button type="submit" class="btn btn-primary" id="submit-btn" style="display: none;">Update SWMS</button>
        </div>
    </form>
</div>

<!-- Include Signature Pad JS -->
<script src="{{ asset('js/signature_pad.umd.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const formSteps = document.querySelectorAll('.form-step');
    let currentStep = 0;
    let workerCounter = 0;
    let signaturePads = [];

    const initialSwmsData = {!! json_encode(json_decode($swms->swms_data)) !!};
    const initialWorkerData = {!! json_encode(json_decode($swms->worker_data)) !!};
    
    const form = document.querySelector('form');
    const nextBtn = document.getElementById('next-btn');
    const prevBtn = document.getElementById('prev-btn');

    const updateStepVisibility = () => {
        formSteps.forEach((step, index) => step.style.display = index === currentStep ? 'block' : 'none');
        prevBtn.style.display = currentStep > 0 ? 'inline-block' : 'none';
        nextBtn.style.display = currentStep < formSteps.length - 1 ? 'inline-block' : 'none';
        document.getElementById('submit-btn').style.display = currentStep === formSteps.length - 1 ? 'inline-block' : 'none';
    };

    nextBtn.addEventListener('click', () => {
        if (currentStep < formSteps.length - 1) {
            // If moving from Step 0 to Step 1, validate fields in Step 0
            if (currentStep === 0) {
                // Perform validation
                const clientSelect = document.getElementById('client-select');
                const jobSelect = document.getElementById('job-select');
                const completedByContactNumber = document.getElementById('completed_by_contact_number');
                const expiryDate = document.getElementById('expiry_date');

                let valid = true;
                let messages = [];

                // Reset any previous validation styles
                clientSelect.classList.remove('is-invalid');
                jobSelect.classList.remove('is-invalid');
                completedByContactNumber.classList.remove('is-invalid');
                expiryDate.classList.remove('is-invalid');

                if (!clientSelect.value) {
                    valid = false;
                    messages.push('Please select a client.');
                    clientSelect.classList.add('is-invalid');
                }
                if (!jobSelect.value) {
                    valid = false;
                    messages.push('Please select a job.');
                    jobSelect.classList.add('is-invalid');
                }
                if (!completedByContactNumber.value.trim()) {
                    valid = false;
                    messages.push('Please enter a contact number.');
                    completedByContactNumber.classList.add('is-invalid');
                }
                if (!expiryDate.value) {
                    valid = false;
                    messages.push('Please select an expiry date.');
                    expiryDate.classList.add('is-invalid');
                }

                if (!valid) {
                    return; // Stop from proceeding to next step
                }
            }

            currentStep++;
            updateStepVisibility();
        }
    });

    prevBtn.addEventListener('click', () => {
        if (currentStep > 0) {
            currentStep--;
            updateStepVisibility();
        }
    });

    const clientSelect = document.getElementById('client-select');
    const jobSelect = document.getElementById('job-select');
    const siteAddressInput = document.getElementById('site-address');

    // Store all job options initially before filtering
    const allJobOptions = Array.from(document.querySelectorAll('#job-select option[data-client-id]')).map(option => option.cloneNode(true));

    // Function to filter jobs based on the selected client
    function filterJobsByClient(clientId) {
        // Reset job dropdown and site address
        jobSelect.innerHTML = '<option value="">Select a job</option>';
        siteAddressInput.value = '';
        jobSelect.disabled = true;

        if (clientId) {
            // Filter relevant jobs that match the selected client ID from the stored job options
            const relevantJobs = allJobOptions.filter(option => option.dataset.clientId === clientId);

            relevantJobs.forEach(option => jobSelect.appendChild(option));

            if (relevantJobs.length > 0) {
                jobSelect.disabled = false;
            }
        }
    }

    // Handle client selection change
    clientSelect.addEventListener('change', function() {
        const clientId = this.value;
        filterJobsByClient(clientId);
    });

    // Handle job selection change to update site address
    jobSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        siteAddressInput.value = selectedOption.dataset.workAddress || '';
    });

    // If a client and job are already selected, filter the jobs on page load
    const selectedClientId = clientSelect.value;
    if (selectedClientId) {
        filterJobsByClient(selectedClientId);

        // Prepopulate site address if a job is already selected
        if (jobSelect.value) {
            const selectedOption = jobSelect.options[jobSelect.selectedIndex];
            siteAddressInput.value = selectedOption.dataset.workAddress || '';
        }
    }

    const swmsTemplateSelect = document.getElementById('swms-template-select');
    swmsTemplateSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const templateStructure = JSON.parse(selectedOption.getAttribute('data-structure'));
        console.log('Template Structure:', templateStructure); // For debugging
        displayForm(templateStructure, initialSwmsData);
    });

    function displayForm(templateStructure, swmsData = {}) {
        const templateContainer = document.getElementById('template-container');
        templateContainer.innerHTML = ''; // Clear previous content

        if (Array.isArray(templateStructure) && templateStructure.length > 0) {
            let groupDiv = null; // For grouping fields
            templateStructure.forEach((field, index) => {
                let fieldDiv;

                // Check if we need to start or continue a group
                if (field.group_with_last) {
                    if (!groupDiv) {
                        // Create a new groupDiv
                        groupDiv = document.createElement('div');
                        groupDiv.className = 'grouped-fields';
                    }
                } else {
                    // If there's an existing groupDiv, append it to the templateContainer
                    if (groupDiv) {
                        templateContainer.appendChild(groupDiv);
                        groupDiv = null;
                    }
                }

                // Create the fieldDiv
                fieldDiv = document.createElement('div');
                fieldDiv.className = 'mb-3';

                // Handle numbering
                let labelText = '';
                if (field.is_numbered && field.number) {
                    labelText += field.number + '. ';
                }

                switch(field.type) {
                    case 'heading':
                        let heading = document.createElement('h3');
                        heading.textContent = labelText + (field.text || '');
                        fieldDiv.appendChild(heading);
                        break;
                    case 'line_separator':
                        let hr = document.createElement('hr');
                        fieldDiv.appendChild(hr);
                        break;
                    case 'paragraph_text':
                        let paragraph = document.createElement('p');
                        paragraph.textContent = labelText + (field.text || '');
                        fieldDiv.appendChild(paragraph);
                        break;
                    default:
                        // For question fields
                        const label = document.createElement('label');
                        label.className = 'form-label';
                        label.setAttribute('for', field.id);
                        label.textContent = labelText + (field.question_text || '') + ':';

                        // Add numbered-label class if numbered
                        if (field.is_numbered && field.number) {
                            label.classList.add('numbered-label');
                        }

                        let input;
                        const fieldValue = swmsData[field.id] || '';
                        switch(field.type) {
                            case 'short_text':
                            case 'number':
                                input = document.createElement('input');
                                input.type = field.type === 'number' ? 'number' : 'text';
                                input.className = 'form-control';
                                input.id = field.id;
                                input.name = `swms_data[${field.id}]`;
                                input.value = fieldValue;
                                fieldDiv.appendChild(label);
                                fieldDiv.appendChild(input);
                                break;
                            case 'long_text':
                                input = document.createElement('textarea');
                                input.className = 'form-control';
                                input.id = field.id;
                                input.name = `swms_data[${field.id}]`;
                                input.rows = 3;
                                input.value = fieldValue;
                                fieldDiv.appendChild(label);
                                fieldDiv.appendChild(input);
                                break;
                            case 'checkbox':
                                input = document.createElement('input');
                                input.type = 'checkbox';
                                input.className = 'form-check-input';
                                input.id = field.id;
                                input.name = `swms_data[${field.id}]`;
                                if (fieldValue) {
                                    input.checked = true;
                                }
                                const checkboxDiv = document.createElement('div');
                                checkboxDiv.className = 'form-check';

                                // Append input and label inside checkboxDiv
                                checkboxDiv.appendChild(input);

                                const checkboxLabel = document.createElement('label');
                                checkboxLabel.className = 'form-check-label';
                                checkboxLabel.setAttribute('for', field.id);
                                checkboxLabel.textContent = labelText + (field.question_text || '');

                                // Add numbered-label class if numbered
                                if (field.is_numbered && field.number) {
                                    checkboxLabel.classList.add('numbered-label');
                                }

                                checkboxDiv.appendChild(checkboxLabel);

                                fieldDiv.appendChild(checkboxDiv);
                                break;
                            case 'date':
                                input = document.createElement('input');
                                input.type = 'date';
                                input.className = 'form-control';
                                input.id = field.id;
                                input.name = `swms_data[${field.id}]`;
                                input.value = fieldValue;
                                fieldDiv.appendChild(label);
                                fieldDiv.appendChild(input);
                                break;
                            case 'multiple_choice':
                                fieldDiv.appendChild(label);
                                if (field.options && Array.isArray(field.options)) {
                                    field.options.forEach((option, idx) => {
                                        const radioDiv = document.createElement('div');
                                        radioDiv.className = 'form-check';
                                        const radioInput = document.createElement('input');
                                        radioInput.type = 'radio';
                                        radioInput.className = 'form-check-input';
                                        radioInput.id = `${field.id}_${idx}`;
                                        radioInput.name = `swms_data[${field.id}]`;
                                        radioInput.value = option;
                                        if (fieldValue === option) {
                                            radioInput.checked = true;
                                        }
                                        const radioLabel = document.createElement('label');
                                        radioLabel.className = 'form-check-label';
                                        radioLabel.setAttribute('for', `${field.id}_${idx}`);
                                        radioLabel.textContent = option;
                                        radioDiv.appendChild(radioInput);
                                        radioDiv.appendChild(radioLabel);
                                        fieldDiv.appendChild(radioDiv);
                                    });
                                }
                                break;
                            case 'dropdown':
                                fieldDiv.appendChild(label);
                                input = document.createElement('select');
                                input.className = 'form-select';
                                input.id = field.id;
                                input.name = `swms_data[${field.id}]`;
                                if (field.options && Array.isArray(field.options)) {
                                    field.options.forEach(option => {
                                        const optionElement = document.createElement('option');
                                        optionElement.value = option;
                                        optionElement.textContent = option;
                                        if (fieldValue === option) {
                                            optionElement.selected = true;
                                        }
                                        input.appendChild(optionElement);
                                    });
                                }
                                fieldDiv.appendChild(input);
                                break;
                            default:
                                console.warn(`Unsupported field type: ${field.type}`);
                                return;
                        }
                        break;
                }

                // Append the fieldDiv to the appropriate container
                if (groupDiv) {
                    groupDiv.appendChild(fieldDiv);
                } else {
                    templateContainer.appendChild(fieldDiv);
                }
            });

            // Append any remaining groupDiv
            if (groupDiv) {
                templateContainer.appendChild(groupDiv);
            }
        } else {
            templateContainer.innerHTML = '<p>No template structure found or invalid structure.</p>';
        }
    }

    // Load the template on page load
    const selectedOption = swmsTemplateSelect.options[swmsTemplateSelect.selectedIndex];
    const templateStructure = JSON.parse(selectedOption.getAttribute('data-structure'));
    displayForm(templateStructure, initialSwmsData);

    const addWorkerFields = () => {
        // Capture the current value of workerCounter
        const currentWorkerIndex = workerCounter;

        const workerContainer = document.getElementById('worker-consultation-container');
        const workerFields = document.createElement('div');
        workerFields.className = 'worker-fields mt-3 p-2 border rounded';
        workerFields.id = `worker_${currentWorkerIndex}`;  // Use currentWorkerIndex here

        workerFields.innerHTML = `
            <h5>Worker</h5>
            <div class="mb-3">
                <div class="form-check">
                    <!-- Hidden input with default value 0 -->
                    <input type="hidden" name="is_internal_user_${currentWorkerIndex}" value="0">
                    <!-- Checkbox input -->
                    <input class="form-check-input is-internal-user-checkbox" type="checkbox" id="is_internal_user_${currentWorkerIndex}" name="is_internal_user_${currentWorkerIndex}" value="1" checked>
                    <label class="form-check-label" for="is_internal_user_${currentWorkerIndex}">
                        Is this an internal user?
                    </label>
                </div>
            </div>
            <div id="internal_user_fields_${currentWorkerIndex}">
                <div class="mb-3">
                    <label class="form-label" for="internal_user_${currentWorkerIndex}">Select Internal User</label>
                    <select class="form-select internal-user-select" name="internal_user_${currentWorkerIndex}" id="internal_user_${currentWorkerIndex}">
                        <option value="">Select a user</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div id="external_user_fields_${currentWorkerIndex}" style="display: none;">
                <div class="mb-3">
                    <label class="form-label" for="worker_name_${currentWorkerIndex}">Name</label>
                    <input class="form-control" type="text" name="worker_name_${currentWorkerIndex}" id="worker_name_${currentWorkerIndex}">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="worker_organisation_${currentWorkerIndex}">Organisation</label>
                    <input class="form-control" type="text" name="worker_organisation_${currentWorkerIndex}" id="worker_organisation_${currentWorkerIndex}">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="worker_position_${currentWorkerIndex}">Position</label>
                    <input class="form-control" type="text" name="worker_position_${currentWorkerIndex}" id="worker_position_${currentWorkerIndex}">
                </div>
            </div>

            <hr>

            <div class="mb-3">
                <!-- Legal agreement text -->
                <p>I have read and understood the Risk Assessment, and I agree to comply with the safety measures outlined.</p>
                <!-- Hidden input to store legal agreement status -->
                <input type="hidden" name="legal_agreement_${currentWorkerIndex}" id="legal_agreement_${currentWorkerIndex}" value="0">
            </div>
            <div class="mb-3">
                <label class="form-label" for="worker_signature_${currentWorkerIndex}">Signature</label>
                <div class="signature-pad-container">
                    <canvas id="signature-pad-${currentWorkerIndex}" class="signature-pad" width="400" height="200"></canvas>
                </div>
                <input type="hidden" name="worker_signature_${currentWorkerIndex}" id="worker_signature_${currentWorkerIndex}">
                <div id="signature-message-${currentWorkerIndex}" class="mt-2 alert alert-info">
                    Please save your signature to confirm your agreement.
                </div>
                <button type="button" class="btn btn-secondary mt-2" id="clear-signature-${currentWorkerIndex}">Clear Signature</button>
                <button type="button" class="btn btn-primary mt-2" id="sign-button-${currentWorkerIndex}">Save Signature</button>
            </div>
            <div class="mb-3">
                <label class="form-label" for="worker_date_${currentWorkerIndex}">Date</label>
                <input class="form-control" type="date" name="worker_date_${currentWorkerIndex}" id="worker_date_${currentWorkerIndex}" value="{{ date('Y-m-d') }}" readonly>
            </div>
        `;

        // Add Remove Worker Button
        const removeWorkerBtn = document.createElement('button');
        removeWorkerBtn.type = 'button';
        removeWorkerBtn.className = 'btn btn-danger mt-3';
        removeWorkerBtn.textContent = 'Remove Worker';
        removeWorkerBtn.onclick = function () {
            workerFields.remove(); // Remove the worker fields
            signaturePads = signaturePads.filter(pad => pad.workerIndex !== currentWorkerIndex); // Remove the signaturePad from the signaturePads array
        };
        workerFields.appendChild(removeWorkerBtn);

        workerContainer.appendChild(workerFields);

        const canvas = document.getElementById(`signature-pad-${currentWorkerIndex}`);

        // Adjust the canvas size for high-DPI screens
        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
        }
        resizeCanvas(); // Call it initially
        window.addEventListener('resize', resizeCanvas); // Optional: Update on window resize

        const signaturePad = new SignaturePad(canvas);

        document.getElementById(`clear-signature-${currentWorkerIndex}`).addEventListener('click', () => {
            signaturePad.clear();
        });

        document.getElementById(`sign-button-${currentWorkerIndex}`).addEventListener('click', () => {
            if (!signaturePad.isEmpty()) {
                const dataURL = signaturePad.toDataURL('image/png', 0.7);
                document.getElementById(`worker_signature_${currentWorkerIndex}`).value = dataURL;
                document.getElementById(`legal_agreement_${currentWorkerIndex}`).value = '1';
                
                // Add a data attribute to indicate the signature is complete
                document.getElementById(`worker_${currentWorkerIndex}`).setAttribute('data-signature-complete', 'true');

                // Hide the buttons and message
                document.getElementById(`sign-button-${currentWorkerIndex}`).style.display = 'none';
                document.getElementById(`clear-signature-${currentWorkerIndex}`).style.display = 'none';
                document.getElementById(`signature-message-${currentWorkerIndex}`).style.display = 'none';

                // Replace the canvas with the image
                const signaturePadContainer = document.querySelector(`#worker_${currentWorkerIndex} .signature-pad-container`);
                signaturePad.off();

                signaturePadContainer.innerHTML = '';

                const img = document.createElement('img');
                img.src = dataURL;
                img.alt = 'Signature';
                img.className = 'signature-image';

                signaturePadContainer.appendChild(img);

                // Display a confirmation message
                const confirmationMessage = document.createElement('div');
                confirmationMessage.className = 'mt-2 alert alert-success';
                confirmationMessage.id = `signature-confirmation-${currentWorkerIndex}`;
                confirmationMessage.textContent = 'Signature saved and agreement accepted.';
                document.getElementById(`worker_signature_${currentWorkerIndex}`).parentNode.appendChild(confirmationMessage);
            } else {
                alert('Signature pad is empty. Please provide a signature.');
            }
        });

        // Store the signaturePad and workerIndex in the array
        signaturePads.push({
            signaturePad: signaturePad,
            workerIndex: currentWorkerIndex
        });

        // Add event listener to the internal user checkbox
        const isInternalUserCheckbox = document.getElementById(`is_internal_user_${currentWorkerIndex}`);
        const internalUserFields = document.getElementById(`internal_user_fields_${currentWorkerIndex}`);
        const externalUserFields = document.getElementById(`external_user_fields_${currentWorkerIndex}`);
        const workerNameInput = document.getElementById(`worker_name_${currentWorkerIndex}`);
        const workerPositionInput = document.getElementById(`worker_position_${currentWorkerIndex}`);

        isInternalUserCheckbox.addEventListener('change', function () {
            if (this.checked) {
                internalUserFields.style.display = 'block';
                externalUserFields.style.display = 'none';
                workerNameInput.value = '';
                workerPositionInput.value = '';
            } else {
                internalUserFields.style.display = 'none';
                externalUserFields.style.display = 'block';
            }
        });

        // Add event listener to prevent duplicate internal users
        const internalUserSelect = document.getElementById(`internal_user_${currentWorkerIndex}`);
        internalUserSelect.addEventListener('change', function () {
            const selectedUserId = this.value;

            // Check if this user is already selected in another worker
            const allInternalUserSelects = document.querySelectorAll('.worker-fields .form-select.internal-user-select');

            let duplicateFound = false;
            allInternalUserSelects.forEach(select => {
                if (select !== this && select.value === selectedUserId && selectedUserId !== '') {
                    duplicateFound = true;
                }
            });

            if (duplicateFound) {
                // Create or update feedback message
                let feedbackElement = document.getElementById(`feedback-${currentWorkerIndex}`);
                if (!feedbackElement) {
                    feedbackElement = document.createElement('div');
                    feedbackElement.id = `feedback-${currentWorkerIndex}`;
                    feedbackElement.className = 'mt-2 text-danger';
                    this.parentNode.appendChild(feedbackElement);
                }
                feedbackElement.textContent = 'This internal user has already been selected. Please choose a different user.';
                
                // Disable the duplicate option
                const duplicateOption = this.querySelector(`option[value="${selectedUserId}"]`);
                duplicateOption.disabled = true;
                
                // Reset the select
                this.value = '';
            } else {
                // Clear feedback if it exists
                const feedbackElement = document.getElementById(`feedback-${currentWorkerIndex}`);
                if (feedbackElement) {
                    feedbackElement.textContent = '';
                }
            }
        });

        workerCounter++;
    };


    document.getElementById('add-worker-btn').addEventListener('click', addWorkerFields);

    const addRiskBtn = document.getElementById('add-risk-btn');
    if (addRiskBtn) {
        addRiskBtn.addEventListener('click', addRiskFields);
    }

    document.getElementById('submit-btn').addEventListener('click', function(event) {
        event.preventDefault(); // Prevent form submission
        let valid = true;
        let errorMessages = [];

        // Remove any existing error summary
        const existingErrorSummary = document.getElementById('error-summary');
        if (existingErrorSummary) {
            existingErrorSummary.remove();
        }

        // Get all worker fields
        const workerFields = document.querySelectorAll('.worker-fields');
        workerFields.forEach(function(workerField) {
            const workerIndex = workerField.id.split('_')[1];
            const isInternalUserCheckbox = document.getElementById(`is_internal_user_${workerIndex}`);
            
            if (isInternalUserCheckbox.checked) {
                // Internal user validation
                const internalUserSelect = document.getElementById(`internal_user_${workerIndex}`);
                if (!internalUserSelect.value) {
                    valid = false;
                    internalUserSelect.classList.add('is-invalid');
                    addErrorMessage(internalUserSelect, 'Please select an internal user.');
                    errorMessages.push(`Worker ${workerIndex}: Please select an internal user.`);
                } else {
                    internalUserSelect.classList.remove('is-invalid');
                    removeErrorMessage(internalUserSelect);
                }
            } else {
                // External user validation
                const nameInput = document.getElementById(`worker_name_${workerIndex}`);
                const organisationInput = document.getElementById(`worker_organisation_${workerIndex}`);
                const positionInput = document.getElementById(`worker_position_${workerIndex}`);
                
                if (!nameInput.value.trim()) {
                    valid = false;
                    nameInput.classList.add('is-invalid');
                    addErrorMessage(nameInput, 'Please enter a name.');
                    errorMessages.push(`Worker ${workerIndex}: Please enter a name.`);
                } else {
                    nameInput.classList.remove('is-invalid');
                    removeErrorMessage(nameInput);
                }
                
                if (!organisationInput.value.trim()) {
                    valid = false;
                    organisationInput.classList.add('is-invalid');
                    addErrorMessage(organisationInput, 'Please enter an organisation.');
                    errorMessages.push(`Worker ${workerIndex}: Please enter an organisation.`);
                } else {
                    organisationInput.classList.remove('is-invalid');
                    removeErrorMessage(organisationInput);
                }
                
                if (!positionInput.value.trim()) {
                    valid = false;
                    positionInput.classList.add('is-invalid');
                    addErrorMessage(positionInput, 'Please enter a position.');
                    errorMessages.push(`Worker ${workerIndex}: Please enter a position.`);
                } else {
                    positionInput.classList.remove('is-invalid');
                    removeErrorMessage(positionInput);
                }
            }
                // Check for signature
                if (workerField.getAttribute('data-signature-complete') !== 'true') {
                valid = false;
                errorMessages.push(`Worker ${workerIndex}: Signature is required.`);
                const signatureMessage = document.getElementById(`signature-message-${workerIndex}`);
                if (signatureMessage) {
                    signatureMessage.textContent = 'Signature is required.';
                    signatureMessage.className = 'mt-2 alert alert-danger';
                }
            }
        });

        if (!valid) {
            // Create error summary at the top of the form
            const form = this.closest('form');
            const errorSummary = document.createElement('div');
            errorSummary.id = 'error-summary';
            errorSummary.className = 'alert alert-danger mt-3';
            errorSummary.innerHTML = '<h4>Please correct all worker errors</h4><ul>'
            form.insertBefore(errorSummary, form.firstChild);
            
            // Scroll to the top of the form
            window.scrollTo(0, form.offsetTop);
        } else {
            // If validation passes, submit the form
            this.closest('form').submit();
        }
    });

    function addErrorMessage(element, message) {
        let errorDiv = element.nextElementSibling;
        if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback';
            element.parentNode.insertBefore(errorDiv, element.nextSibling);
        }
        errorDiv.textContent = message;
    }

    function removeErrorMessage(element) {
        const errorDiv = element.nextElementSibling;
        if (errorDiv && errorDiv.classList.contains('invalid-feedback')) {
            errorDiv.remove();
        }
    }

    updateStepVisibility(); // Initialize step visibility
});
</script>

@endsection