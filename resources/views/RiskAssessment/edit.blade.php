@extends('master')
@section('title', 'Edit Risk Assessment Form')
@section('content')

<style>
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
    <h1 class="mb-4">Edit Risk Assessment Form</h1>
    <form method="POST" action="{{ route('riskassessment.update', $riskAssessment->id) }}">
        @csrf
        @method('PUT')
        <div id="form-steps">
            <!-- Step 1: Details -->
            <div class="form-step" id="step-0">
                <h2>Step 1: Details</h2>

                <!-- Client Selection -->
                <div class="mb-3">
                    <label class="form-label" for="client">Client</label>
                    <select class="form-select @error('client') is-invalid @enderror" name="client" id="client">
                        <option value="">Select a client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client', $riskAssessment->client_id) == $client->id ? 'selected' : '' }}>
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
                    <label class="form-label" for="job">Job</label>
                    <select class="form-select @error('job') is-invalid @enderror" name="job" id="job" {{ empty($riskAssessment->job_id) ? 'disabled' : '' }}>
                        <option value="">Select a job</option>
                        @foreach($jobs as $job)
                            <option value="{{ $job->id }}" data-client-id="{{ $job->client_id }}" data-work-address="{{ $job->address->address }}" 
                                {{ old('job', $riskAssessment->job_id) == $job->id ? 'selected' : '' }}>
                                {{ $job->job_no }} - {{ $job->type }}
                            </option>
                        @endforeach
                    </select>
                    @error('job')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Site Address -->
                <div class="mb-3">
                    <label class="form-label" for="site_address">Site Address</label>
                    <input type="text" class="form-control @error('site_address') is-invalid @enderror" name="site_address" id="site_address"
                        value="{{ old('site_address', $riskAssessment->site_address) }}" readonly>
                    @error('site_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Completed By Name -->
                <div class="mb-3">
                    <label class="form-label" for="completed_by_name">Completed By</label>
                    <input type="text" class="form-control @error('completed_by_name') is-invalid @enderror" name="completed_by_name"
                        value="{{ old('completed_by_name', $riskAssessment->completed_by_name) }}" readonly>
                    <input type="hidden" name="completed_by_id" value="{{ $riskAssessment->completed_by_id }}">
                    @error('completed_by_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Completed By Contact Number -->
                <div class="mb-3">
                    <label class="form-label" for="completed_by_contact_number">Contact Number</label>
                    <input type="text" class="form-control @error('completed_by_contact_number') is-invalid @enderror"
                            name="completed_by_contact_number" id="completed_by_contact_number"
                            value="{{ old('completed_by_contact_number', $riskAssessment->completed_by_contact_number) }}">
                    @error('completed_by_contact_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Expiry Date -->
                <div class="mb-3">
                    <label class="form-label" for="expiry_date">Expiry Date</label>
                    <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" name="expiry_date" id="expiry_date"
                        value="{{ old('expiry_date', $riskAssessment->expiry_date) }}">
                    @error('expiry_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Step 2: Identify the Hazards -->
            <div class="form-step" id="step-1" style="display: none;">
                <h2>Step 2: Identify the Hazards</h2>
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

                <div id="risks-container"></div>
                <button type="button" class="btn btn-secondary mt-3" id="add-risk-btn">Add Risk</button>
            </div>

            <!-- Step 3: Worker Consultation and Sign Off -->
            <div class="form-step" id="step-2" style="display: none;">
                <h2>Step 3: Worker Consultation and Sign Off</h2>
                <div id="worker-consultation-container">
                    <!-- Workers added -->
                </div>
                <button type="button" class="btn btn-secondary mt-3" id="add-worker-btn">Add Worker</button>
            </div>

            <div class="form-navigation mt-4">
                <button type="button" class="btn btn-secondary" id="prev-btn" style="display: none;">Previous</button>
                <button type="button" class="btn btn-secondary" id="next-btn">Next</button>
                <button type="submit" class="btn btn-primary" id="submit-btn" style="display: none;">Update</button>
            </div>
        </div>
    </form>
</div>

<!-- Include Signature Pad JS -->
<script src="{{ asset('js/signature_pad.umd.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Fetch initial data from server
    const initialRiskData = {!! json_encode(json_decode($riskAssessment->risk_data)) !!};
    const initialWorkerData = {!! json_encode(json_decode($riskAssessment->worker_data)) !!};

    const formSteps = document.querySelectorAll('.form-step');
    let currentStep = 0;
    let riskCounter = 0;
    let workerCounter = 0;
    let signaturePads = [];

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
                const clientSelect = document.getElementById('client');
                const jobSelect = document.getElementById('job');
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

    //
    const clientSelect = document.getElementById('client');
    const jobSelect = document.getElementById('job');
    const siteAddressInput = document.getElementById('site_address');

    // Store all job options initially before filtering
    const allJobOptions = Array.from(document.querySelectorAll('#job option[data-client-id]')).map(option => option.cloneNode(true));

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

    const oldClientId = '{{ old('client') }}';
    const oldJobId = '{{ old('job') }}';

    // If there's an old client value, trigger the client change logic to restore jobs
    if (oldClientId) {
        clientSelect.value = oldClientId;
        clientSelect.dispatchEvent(new Event('change'));

        // If there's an old job value, set the selected job after the client jobs are populated
        if (oldJobId) {
            setTimeout(() => {
                jobSelect.value = oldJobId;
                jobSelect.dispatchEvent(new Event('change'));
            }, 100); // Adding a slight delay to ensure job options are populated
        }
    }
    //

    const addMitigationFields = (riskIndex, mitigationData = null) => {
        const mitigationContainer = document.getElementById(`mitigation_container_${riskIndex}`);
        const mitigationIndex = mitigationContainer.children.length; // Current number of mitigations for this risk

        const mitigationFields = document.createElement('div');
        mitigationFields.className = 'mitigation-fields mt-3 p-2 border rounded';
        mitigationFields.id = `mitigation_${riskIndex}_${mitigationIndex}`;

        const mitigationHtml = `
            <div class="mb-3">
                <label class="form-label" for="risk_mitigation_${riskIndex}_${mitigationIndex}">Risk Mitigation Strategy</label>
                <select class="form-select" name="risk_mitigation_${riskIndex}_${mitigationIndex}" id="risk_mitigation_${riskIndex}_${mitigationIndex}">
                    <option value="">Select a strategy</option>
                    <option value="Elimination">Elimination</option>
                    <option value="Substitution">Substitution</option>
                    <option value="Isolation">Isolation</option>
                    <option value="Engineering Controls">Engineering Controls</option>
                    <option value="Administrative Controls">Administrative Controls</option>
                    <option value="PPE">Personal Protective Equipment (PPE)</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="mitigation_description_${riskIndex}_${mitigationIndex}">Mitigation Description</label>
                <textarea class="form-control" name="mitigation_description_${riskIndex}_${mitigationIndex}" id="mitigation_description_${riskIndex}_${mitigationIndex}" rows="3"></textarea>
            </div>
        `;

        mitigationFields.innerHTML = mitigationHtml;

        // Add Remove Mitigation Button
        const removeMitigationBtn = document.createElement('button');
        removeMitigationBtn.type = 'button';
        removeMitigationBtn.className = 'btn btn-danger mt-3';
        removeMitigationBtn.textContent = 'Remove Mitigation';
        removeMitigationBtn.onclick = function() {
            mitigationFields.remove();
            if (mitigationContainer.children.length === 0) {
                document.getElementById(`mitigated_risk_section_${riskIndex}`).style.display = 'none';
            }
        };
        mitigationFields.appendChild(removeMitigationBtn);

        mitigationContainer.appendChild(mitigationFields);

        // Show the "Risk After Mitigation" section
        const mitigatedRiskSection = document.getElementById(`mitigated_risk_section_${riskIndex}`);
        mitigatedRiskSection.style.display = 'block';

        // Add event listeners for mitigated risk score calculation if not already added
        if (!mitigatedRiskSection.hasAttribute('data-listeners-added')) {
            const impactSelect = document.getElementById(`risk_impact_${riskIndex}`);
            const likelihoodSelect = document.getElementById(`risk_likelihood_${riskIndex}`);
            const scoreInput = document.getElementById(`risk_score_${riskIndex}`);
            const mitigatedImpactSelect = document.getElementById(`mitigated_risk_impact_${riskIndex}`);
            const mitigatedLikelihoodSelect = document.getElementById(`mitigated_risk_likelihood_${riskIndex}`);
            const mitigatedScoreInput = document.getElementById(`mitigated_risk_score_${riskIndex}`);
            const mitigatedAlertContainer = document.getElementById(`mitigated_alert_container_${riskIndex}`);

            const calculateMitigatedRiskScore = () => {
                const impact = +mitigatedImpactSelect.value || 0;
                const likelihood = +mitigatedLikelihoodSelect.value || 0;

                if (impact > 0 && likelihood > 0) {
                    const mitigatedScore = impact * likelihood;
                    mitigatedScoreInput.value = mitigatedScore || '';

                    let message = '';
                    let alertClass = 'info';

                    const initialRiskScore = +scoreInput.value || 0;

                    // Check if the mitigated risk score has reduced
                    if (mitigatedScore >= initialRiskScore) {
                        message = 'Warning: The mitigated risk score has not been reduced from the initial score.';
                        alertClass = 'danger';
                    } else if (mitigatedScore > 15) {
                        message = 'Warning: The mitigated risk score is still above 15. Further mitigation may be required.';
                        alertClass = 'warning';
                    } else {
                        message = 'Risk score successfully reduced.';
                        alertClass = 'success';
                    }

                    mitigatedAlertContainer.className = `alert alert-${alertClass}`;
                    mitigatedAlertContainer.textContent = message;
                    mitigatedAlertContainer.style.display = 'block';
                } else {
                    mitigatedScoreInput.value = '';  // Reset score if both fields are not selected
                    mitigatedAlertContainer.style.display = 'none';  // Hide alert if incomplete
                }
            };

            mitigatedImpactSelect.addEventListener('change', calculateMitigatedRiskScore);
            mitigatedLikelihoodSelect.addEventListener('change', calculateMitigatedRiskScore);

            mitigatedRiskSection.setAttribute('data-listeners-added', 'true');
        }

        // Pre-fill fields if mitigationData is provided
        if (mitigationData) {
            // Set the mitigation strategy
            const mitigationStrategySelect = document.getElementById(`risk_mitigation_${riskIndex}_${mitigationIndex}`);
            mitigationStrategySelect.value = mitigationData.strategy;

            // Set the mitigation description
            const mitigationDescriptionTextarea = document.getElementById(`mitigation_description_${riskIndex}_${mitigationIndex}`);
            mitigationDescriptionTextarea.value = mitigationData.description;
        }
    };

    const addRiskFields = (riskData = null) => {
        const risksContainer = document.getElementById('risks-container');
        const riskContainer = document.createElement('div');
        riskContainer.className = 'risk-container mb-4 p-3 border rounded';
        riskContainer.id = `risk_${riskCounter}`;

        // Add Risk Header
        riskContainer.innerHTML = `<h4>Risk ${riskCounter + 1}</h4>`;

        // Create hardcoded fields
        const fieldsHtml = `
            <div class="mb-3">
                <label class="form-label" for="hazard_selection_${riskCounter}">Select Hazard</label>
                <select class="form-select" name="hazard_selection_${riskCounter}" id="hazard_selection_${riskCounter}">
                    <option value="">Select a hazard</option>
                    <option value="Manual Handling">Manual Handling (lifting, awkward positions)</option>
                    <option value="Slips/Trips/Falls">Slips/trips, and falls (falling objects)</option>
                    <option value="Mechanical">Mechanical (struck by plant, moving parts)</option>
                    <option value="Electrical">Electrical (exposed, live conductors)</option>
                    <option value="Chemical">Chemical (inhaling, swallowing, touching acids)</option>
                    <option value="Pressure">Pressure (contact with pressurised fluids/gas)</option>
                    <option value="Noise">Noise (hearing damage, masking of emergency alarms)</option>
                    <option value="Biological">Biological (contracting diseases e.g. hepatitis)</option>
                    <option value="Radiation">Radiation (exposure to x-rays, sunlight, ultraviolet)</option>
                    <option value="Psychological">Psychological (stress, violence, fatigue, depression)</option>
                    <option value="Heat and Cold">Heat and Cold (working with hot or cold objects)</option>
                    <option value="Dust">Dust (asbestos)</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="risk_description_${riskCounter}">Describe the Risk</label>
                <textarea class="form-control" name="risk_description_${riskCounter}" id="risk_description_${riskCounter}" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label" for="risk_impact_${riskCounter}">Risk Impact (1-5)</label>
                <select class="form-select" name="risk_impact_${riskCounter}" id="risk_impact_${riskCounter}">
                    <option value="">Select Impact</option>
                    <option value="1">Insignificant (1)</option>
                    <option value="2">Minor (2)</option>
                    <option value="3">Significant (3)</option>
                    <option value="4">Major (4)</option>
                    <option value="5">Severe (5)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="risk_likelihood_${riskCounter}">Risk Likelihood (1-5)</label>
                <select class="form-select" name="risk_likelihood_${riskCounter}" id="risk_likelihood_${riskCounter}">
                    <option value="">Select Likelihood</option>
                    <option value="1">Rare (1)</option>
                    <option value="2">Unlikely (2)</option>
                    <option value="3">Moderate (3)</option>
                    <option value="4">Likely (4)</option>
                    <option value="5">Almost Certain (5)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="risk_score_${riskCounter}">Calculated Risk Score</label>
                <input type="text" class="form-control" name="risk_score_${riskCounter}" id="risk_score_${riskCounter}" readonly>
            </div>
            <div class="alert alert-info" id="alert_container_${riskCounter}" style="display: none;"></div>

            <div id="mitigation_container_${riskCounter}" class="mitigation-container mt-4"></div>

            <div id="mitigated_risk_section_${riskCounter}" style="display: none;">
                <br>
                <h5>Risk After Mitigation</h5>
                <div class="mb-3">
                    <label class="form-label" for="mitigated_risk_impact_${riskCounter}">Risk Impact After Mitigation (1-5)</label>
                    <select class="form-select" name="mitigated_risk_impact_${riskCounter}" id="mitigated_risk_impact_${riskCounter}">
                        <option value="">Select Impact</option>
                        <option value="1">Insignificant (1)</option>
                        <option value="2">Minor (2)</option>
                        <option value="3">Significant (3)</option>
                        <option value="4">Major (4)</option>
                        <option value="5">Severe (5)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="mitigated_risk_likelihood_${riskCounter}">Risk Likelihood After Mitigation (1-5)</label>
                    <select class="form-select" name="mitigated_risk_likelihood_${riskCounter}" id="mitigated_risk_likelihood_${riskCounter}">
                        <option value="">Select Likelihood</option>
                        <option value="1">Rare (1)</option>
                        <option value="2">Unlikely (2)</option>
                        <option value="3">Moderate (3)</option>
                        <option value="4">Likely (4)</option>
                        <option value="5">Almost Certain (5)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="mitigated_risk_score_${riskCounter}">Calculated Risk Score After Mitigation</label>
                    <input type="text" class="form-control" name="mitigated_risk_score_${riskCounter}" id="mitigated_risk_score_${riskCounter}" readonly>
                </div>
                <div class="alert alert-info" id="mitigated_alert_container_${riskCounter}" style="display: none;"></div>
            </div>
        `;

        riskContainer.innerHTML += fieldsHtml;

        // Add buttons for Mitigation and Removing Risk
        const buttonContainer = document.createElement('div');
        buttonContainer.className = 'button-container mt-3';

        const addMitigationBtn = document.createElement('button');
        addMitigationBtn.type = 'button';
        addMitigationBtn.className = 'btn btn-secondary me-2';
        addMitigationBtn.textContent = 'Add Risk Mitigation';
        addMitigationBtn.dataset.riskIndex = riskCounter;
        addMitigationBtn.onclick = function () {
            addMitigationFields(this.dataset.riskIndex);
        };
        buttonContainer.appendChild(addMitigationBtn);

        const removeRiskBtn = document.createElement('button');
        removeRiskBtn.type = 'button';
        removeRiskBtn.className = 'btn btn-danger';
        removeRiskBtn.textContent = 'Remove Risk';
        removeRiskBtn.onclick = function () {
            riskContainer.remove();
        };
        buttonContainer.appendChild(removeRiskBtn);

        riskContainer.appendChild(buttonContainer);
        risksContainer.appendChild(riskContainer);

        // Event listener for dynamically creating/removing "Hazard Title" field when "Other" is selected
        const hazardSelect = document.getElementById(`hazard_selection_${riskCounter}`);

        hazardSelect.addEventListener('change', function () {
            const existingHazardTitle = document.getElementById(`hazard_title_container_${riskCounter}`);

            if (this.value === 'Other' && !existingHazardTitle) {
                // Create the hazard title input field
                const hazardTitleContainer = document.createElement('div');
                hazardTitleContainer.className = 'mb-3';
                hazardTitleContainer.id = `hazard_title_container_${riskCounter}`;
                hazardTitleContainer.innerHTML = `
                    <label class="form-label" for="hazard_title_${riskCounter}">Hazard Title</label>
                    <input type="text" class="form-control" name="hazard_title_${riskCounter}" id="hazard_title_${riskCounter}" placeholder="Enter hazard title">
                `;
                this.parentNode.insertAdjacentElement('afterend', hazardTitleContainer);
            } else if (this.value !== 'Other' && existingHazardTitle) {
                // Remove the hazard title input field if "Other" is deselected
                existingHazardTitle.remove();
            }
        });

        // Add event listeners for risk score calculation
        const impactSelect = document.getElementById(`risk_impact_${riskCounter}`);
        const likelihoodSelect = document.getElementById(`risk_likelihood_${riskCounter}`);
        const scoreInput = document.getElementById(`risk_score_${riskCounter}`);
        const alertContainer = document.getElementById(`alert_container_${riskCounter}`);

        const calculateRiskScore = () => {
            const impact = +impactSelect.value || 0;
            const likelihood = +likelihoodSelect.value || 0;

            // Only calculate score if both impact and likelihood are selected
            if (impact > 0 && likelihood > 0) {
                const score = impact * likelihood;
                scoreInput.value = score || '';

                // Set the risk level message and alert class
                let alertClass = 'info';
                let message = '';

                if (score >= 1 && score <= 5) {
                    message = 'Level 1-5 (Acceptable): Low risk; generally acceptable with minimal controls or monitoring.';
                    alertClass = 'success';
                } else if (score >= 6 && score <= 10) {
                    message = 'Level 6-10 (Monitor): Medium risk; acceptable but may require additional controls or regular monitoring.';
                    alertClass = 'warning';
                } else if (score >= 11 && score <= 15) {
                    message = 'Level 11-15 (Action Required): High risk; actions are necessary to reduce the risk to an acceptable level.';
                    alertClass = 'danger';
                } else if (score >= 16 && score <= 20) {
                    message = 'Level 16-20 (Serious): Very high risk; requires immediate mitigation and control measures.';
                    alertClass = 'danger';
                } else if (score >= 21 && score <= 25) {
                    message = 'Level 21-25 (Unacceptable): Extreme risk; urgent intervention is required, activities may need to stop until risks are mitigated.';
                    alertClass = 'dark';
                }

                alertContainer.className = `alert alert-${alertClass}`;
                alertContainer.textContent = message;
                alertContainer.style.display = 'block';
            } else {
                scoreInput.value = '';  // Reset score if both fields are not selected
                alertContainer.style.display = 'none';  // Hide alert if incomplete
            }
        };

        impactSelect.addEventListener('change', calculateRiskScore);
        likelihoodSelect.addEventListener('change', calculateRiskScore);

        // Pre-fill fields if riskData is provided
        if (riskData) {
            // Set the hazard selection
            hazardSelect.value = riskData.hazard;

            // Trigger change event to handle 'Other' option
            const event = new Event('change');
            hazardSelect.dispatchEvent(event);

            // If 'Other' is selected and hazard title exists
            if (riskData.hazard === 'Other' && riskData.hazardTitle) {
                const hazardTitleInput = document.getElementById(`hazard_title_${riskCounter}`);
                if (hazardTitleInput) {
                    hazardTitleInput.value = riskData.hazardTitle;
                }
            }

            // Set the risk description
            const riskDescriptionField = document.getElementById(`risk_description_${riskCounter}`);
            if (riskDescriptionField) {
                riskDescriptionField.value = riskData ? riskData.description || '' : '';
            }

            // Set the impact and likelihood
            impactSelect.value = riskData.impact;
            likelihoodSelect.value = riskData.likelihood;

            // Calculate and set the risk score
            calculateRiskScore();

            // Handle mitigations
            if (riskData.mitigations && riskData.mitigations.length > 0) {
                riskData.mitigations.forEach((mitigation, index) => {
                    addMitigationFields(riskCounter, mitigation);
                });
            }

            // Handle mitigated risk
            if (riskData.mitigatedImpact) {
                // Show the "Risk After Mitigation" section
                const mitigatedRiskSection = document.getElementById(`mitigated_risk_section_${riskCounter}`);
                mitigatedRiskSection.style.display = 'block';

                // Set the mitigated impact and likelihood
                const mitigatedImpactSelect = document.getElementById(`mitigated_risk_impact_${riskCounter}`);
                const mitigatedLikelihoodSelect = document.getElementById(`mitigated_risk_likelihood_${riskCounter}`);
                const mitigatedScoreInput = document.getElementById(`mitigated_risk_score_${riskCounter}`);
                const mitigatedAlertContainer = document.getElementById(`mitigated_alert_container_${riskCounter}`);

                mitigatedImpactSelect.value = riskData.mitigatedImpact;
                mitigatedLikelihoodSelect.value = riskData.mitigatedLikelihood;

                // Function to calculate mitigated risk score
                const calculateMitigatedRiskScore = () => {
                    const impact = +mitigatedImpactSelect.value || 0;
                    const likelihood = +mitigatedLikelihoodSelect.value || 0;

                    if (impact > 0 && likelihood > 0) {
                        const mitigatedScore = impact * likelihood;
                        mitigatedScoreInput.value = mitigatedScore || '';

                        let message = '';
                        let alertClass = 'info';

                        const initialRiskScore = +scoreInput.value || 0;

                        // Check if the mitigated risk score has reduced
                        if (mitigatedScore >= initialRiskScore) {
                            message = 'Warning: The mitigated risk score has not been reduced from the initial score.';
                            alertClass = 'danger';
                        } else if (mitigatedScore > 15) {
                            message = 'Warning: The mitigated risk score is still above 15. Further mitigation may be required.';
                            alertClass = 'warning';
                        } else {
                            message = 'Risk score successfully reduced.';
                            alertClass = 'success';
                        }

                        mitigatedAlertContainer.className = `alert alert-${alertClass}`;
                        mitigatedAlertContainer.textContent = message;
                        mitigatedAlertContainer.style.display = 'block';
                    } else {
                        mitigatedScoreInput.value = '';  // Reset score if both fields are not selected
                        mitigatedAlertContainer.style.display = 'none';  // Hide alert if incomplete
                    }
                };

                mitigatedImpactSelect.addEventListener('change', calculateMitigatedRiskScore);
                mitigatedLikelihoodSelect.addEventListener('change', calculateMitigatedRiskScore);

                // Calculate and set the mitigated risk score
                calculateMitigatedRiskScore();
            }
        }

        riskCounter++;
    };

    // Initialize risks from initial data
    if (initialRiskData && initialRiskData.length > 0) {
        initialRiskData.forEach(risk => {
            addRiskFields(risk);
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