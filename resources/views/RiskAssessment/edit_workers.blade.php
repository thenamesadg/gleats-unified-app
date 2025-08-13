@extends('master')
@section('title', 'Update Workers - Risk Assessment')
@section('content')

<style>
    /* Include your existing styles here */
    .image-container {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .image-wrapper {
        flex: 1;
    }
    .image-wrapper img {
        max-width: 100%;
        height: auto;
    }
    @media (min-width: 768px) {
        .image-container {
            flex-direction: row;
        }
    }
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
    <h1 class="mb-4">Update Workers - Risk Assessment</h1>

    @if(session('status'))
        <div class="alert alert-info">
            {{ session('status') }}
        </div>
    @endif
    
    <form method="POST" action="{{ route('riskassessment.update_workers', $riskAssessment->id) }}">
        @csrf
        @method('PUT')
        <div id="form-steps">
            <!-- Step 1: Details (Read-only) -->
            <div class="form-step" id="step-0">
                <h2>Details</h2>
                <!-- Display details in read-only format -->
                <div class="mb-3">
                    <label class="form-label">Client</label>
                    <input type="text" class="form-control" value="{{ $riskAssessment->client->name }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Job</label>
                    <input type="text" class="form-control" value="{{ $riskAssessment->job->job_no }} - {{ $riskAssessment->job->type }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Site Address</label>
                    <input type="text" class="form-control" value="{{ $riskAssessment->site_address }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Completed By</label>
                    <input type="text" class="form-control" value="{{ $riskAssessment->completed_by_name }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" class="form-control" value="{{ $riskAssessment->completed_by_contact_number }}" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label">Expiry Date</label>
                    <input type="date" class="form-control" value="{{ $riskAssessment->expiry_date }}" readonly>
                </div>
            </div>

            <!-- Step 2: Identify the Hazards (Read-only) -->
            <div class="form-step" id="step-1" style="display: none;">
                <h2>Identified Hazards</h2>
                <div class="image-container mb-4">
                    <div class="image-wrapper">
                        <img src="{{ asset('img/RiskMatrix.png') }}" alt="Risk Matrix" class="img-fluid">
                        <!-- Risk Level Breakdown -->
                        <div class="mb-4">
                            <h5>Risk Level Breakdown</h5>
                            <ul>
                                <li><strong>1-5 (Acceptable):</strong> Low risk; generally acceptable with minimal controls or monitoring.</li>
                                <li><strong>6-10 (Monitor):</strong> Medium risk; acceptable but may require additional controls or regular monitoring.</li>
                                <li><strong>11-15 (Action Required):</strong> High risk; actions are necessary to reduce the risk to an acceptable level.</li>
                                <li><strong>16-20 (Serious):</strong> Very high risk; requires immediate mitigation and control measures.</li>
                                <li><strong>21-25 (Unacceptable):</strong> Extreme risk; urgent intervention is required, activities may need to stop until risks are mitigated.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="image-wrapper">
                        <img src="{{ asset('img/HierarchyofControls.png') }}" alt="Hierarchy of Controls" class="img-fluid">
                    </div>
                </div>
                <!-- Display risks in read-only format -->
                @php
                    $riskData = json_decode($riskAssessment->risk_data, true);
                @endphp
                @foreach($riskData as $index => $risk)
                    <div class="risk-container mb-4 p-3 border rounded">
                        <h4>Risk {{ $index + 1 }}</h4>
                        <div class="mb-3">
                            <label class="form-label">Hazard</label>
                            <input type="text" class="form-control" value="{{ $risk['hazard'] }}" readonly>
                        </div>
                        @if($risk['hazard'] === 'Other' && isset($risk['hazardTitle']))
                            <div class="mb-3">
                                <label class="form-label">Hazard Title</label>
                                <input type="text" class="form-control" value="{{ $risk['hazardTitle'] }}" readonly>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">Risk Description</label>
                            <textarea class="form-control" rows="3" readonly>{{ $risk['description'] }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Impact</label>
                            <input type="text" class="form-control" value="{{ $risk['impact'] }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Likelihood</label>
                            <input type="text" class="form-control" value="{{ $risk['likelihood'] }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Risk Score</label>
                            <input type="text" class="form-control" value="{{ $risk['score'] }}" readonly>
                        </div>
                        @if(isset($risk['mitigations']) && count($risk['mitigations']) > 0)
                            <h5>Mitigations</h5>
                            @foreach($risk['mitigations'] as $mitigation)
                                <div class="mitigation-container mb-3 p-2 border rounded">
                                    <div class="mb-3">
                                        <label class="form-label">Strategy</label>
                                        <input type="text" class="form-control" value="{{ $mitigation['strategy'] }}" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" rows="3" readonly>{{ $mitigation['description'] }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                        @if(isset($risk['mitigatedImpact']))
                            <h5>Risk After Mitigation</h5>
                            <div class="mb-3">
                                <label class="form-label">Mitigated Impact</label>
                                <input type="text" class="form-control" value="{{ $risk['mitigatedImpact'] }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mitigated Likelihood</label>
                                <input type="text" class="form-control" value="{{ $risk['mitigatedLikelihood'] }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mitigated Risk Score</label>
                                <input type="text" class="form-control" value="{{ $risk['mitigatedScore'] }}" readonly>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Step 3: Worker Consultation and Sign Off -->
            <div class="form-step" id="step-2" style="display: none;">
                <h2>Worker Consultation and Sign Off</h2>

                <!-- Existing Workers (Read-only) -->
                <div id="existing-workers-container">
                    <h3>Existing Workers</h3>
                    <!-- Existing workers will be populated here -->
                </div>

                <div id="worker-consultation-container">
                    <!-- Workers added -->
                </div>
                <button type="button" class="btn btn-secondary mt-3" id="add-worker-btn">Add Worker</button>
            </div>

            <div class="form-navigation mt-4">
                <button type="button" class="btn btn-secondary" id="prev-btn" style="display: none;">Previous</button>
                <button type="button" class="btn btn-secondary" id="next-btn">Next</button>
                <button type="submit" class="btn btn-primary" id="submit-btn" style="display: none;">Update Workers</button>
            </div>
        </div>
    </form>
</div>

<!-- Include Signature Pad JS -->
<script src="{{ asset('js/signature_pad.umd.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Fetch initial data from server
    const initialWorkerData = {!! json_encode(json_decode($riskAssessment->worker_data)) !!};

    const formSteps = document.querySelectorAll('.form-step');
    let currentStep = 0;
    let workerCounter = 0;
    let signaturePads = [];

    const updateStepVisibility = () => {
        formSteps.forEach((step, index) => step.style.display = index === currentStep ? 'block' : 'none');
        document.getElementById('prev-btn').style.display = currentStep > 0 ? 'inline-block' : 'none';
        document.getElementById('next-btn').style.display = currentStep < formSteps.length - 1 ? 'inline-block' : 'none';
        document.getElementById('submit-btn').style.display = currentStep === formSteps.length - 1 ? 'inline-block' : 'none';
    };

    document.getElementById('next-btn').addEventListener('click', () => {
        if (currentStep < formSteps.length - 1) {
            currentStep++;
            updateStepVisibility();
        }
    });

    document.getElementById('prev-btn').addEventListener('click', () => {
        if (currentStep > 0) {
            currentStep--;
            updateStepVisibility();
        }
    });

    const displayExistingWorker = (workerData, index) => {
        const existingWorkersContainer = document.getElementById('existing-workers-container');
        const workerDiv = document.createElement('div');
        workerDiv.className = 'worker-fields mt-3 p-2 border rounded';
        workerDiv.innerHTML = `
            <h5>Worker ${index + 1}</h5>
            <p><strong>Name:</strong> ${workerData.name}</p>
            <p><strong>Type:</strong> ${workerData.isInternal ? 'Internal' : 'External'}</p>
            ${workerData.isInternal ? `
                <p><strong>User ID:</strong> ${workerData.user_id || 'N/A'}</p>
            ` : `
                <p><strong>Organisation:</strong> ${workerData.organisation || 'N/A'}</p>
                <p><strong>Position:</strong> ${workerData.position || 'N/A'}</p>
            `}
            <p><strong>Legal Agreement:</strong> ${workerData.legalAgreement ? 'Agreed' : 'Not Agreed'}</p>
            <p><strong>Date:</strong> ${workerData.date}</p>
            ${workerData.signature ? `
                <p><strong>Signature:</strong></p>
                <img src="${workerData.signature}" alt="Signature" class="signature-image">
            ` : '<p><strong>Signature:</strong> No signature provided</p>'}
        `;
        existingWorkersContainer.appendChild(workerDiv);
    };
    
    // Display existing workers
    if (initialWorkerData && initialWorkerData.length > 0) {
        initialWorkerData.forEach((worker, index) => {
            displayExistingWorker(worker, index);
        });
    }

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

    document.getElementById('submit-btn').addEventListener('click', function(event) {
    event.preventDefault(); // Prevent form submission
    let valid = true;
    let errorMessages = [];

    // Remove any existing error summary
    const existingErrorSummary = document.getElementById('error-summary');
    if (existingErrorSummary) {
        existingErrorSummary.remove();
    }

    // Get all new worker fields
    const newWorkerFields = document.querySelectorAll('#worker-consultation-container .worker-fields');
    newWorkerFields.forEach(function(workerField) {
        const workerIndex = workerField.id.split('_')[1];
        const isInternalUserCheckbox = document.getElementById(`is_internal_user_${workerIndex}`);
        
        if (isInternalUserCheckbox && isInternalUserCheckbox.checked) {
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
        errorSummary.innerHTML = '<h4>Please correct all errors</h4>'
        form.insertBefore(errorSummary, form.firstChild);
        
        // Scroll to the top of the form
        window.scrollTo(0, form.offsetTop);
    } else {
        // Start with the existing worker data
        const allWorkerData = [...initialWorkerData];

        // Gather new worker data
        newWorkerFields.forEach((workerField) => {
            const workerIndex = workerField.id.split('_')[1];
            const isInternal = document.getElementById(`is_internal_user_${workerIndex}`).checked;
            
            const workerData = {
                isInternal: isInternal,
                name: isInternal ? document.getElementById(`internal_user_${workerIndex}`).options[document.getElementById(`internal_user_${workerIndex}`).selectedIndex].text : document.getElementById(`worker_name_${workerIndex}`).value,
                organisation: isInternal ? '' : document.getElementById(`worker_organisation_${workerIndex}`).value,
                position: isInternal ? '' : document.getElementById(`worker_position_${workerIndex}`).value,
                legalAgreement: document.getElementById(`legal_agreement_${workerIndex}`).value === '1',
                signature: document.getElementById(`worker_signature_${workerIndex}`).value,
                date: document.getElementById(`worker_date_${workerIndex}`).value
            };
            
            allWorkerData.push(workerData);
        });

        // Add the combined worker data to the form
        const workerDataInput = document.createElement('input');
        workerDataInput.type = 'hidden';
        workerDataInput.name = 'worker_data';
        workerDataInput.value = JSON.stringify(allWorkerData);
        this.closest('form').appendChild(workerDataInput);

        // Submit the form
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