@extends('master')

@section('title', 'Edit Job')

@section('content')
<div class="container mt-3">
<h1 class="mb-4">Edit Job {{ $job->job_no }}</h1>

        <form method="POST" action="{{ route('jobs.update', $job->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group mb-4">
                <label for="job_no">Job Number</label>
                <input id="job_no" type="text" class="form-control @error('job_no') is-invalid @enderror" name="job_no"
                    value="{{ old('job_no', $job->job_no) }}" readonly>
                @error('job_no')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="client_id">Client</label>
                <select id="client_id" class="form-control @error('client_id') is-invalid @enderror" name="client_id"
                    required>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ old('client_id', $job->client_id) == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
                @error('client_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="employee_id">Employer</label>
                <select id="employee_id" class="form-control @error('employee_id') is-invalid @enderror"
                    name="employee_id">
                    <option value="">Unassigned</option>
                    @foreach ($supervisors as $supervisor)
                        <option value="{{ $supervisor->id }}"
                            {{ old('employee_id', $job->employee_id) == $supervisor->id ? 'selected' : '' }}>
                            {{ $supervisor->name }}
                        </option>
                    @endforeach
                </select>
                @error('employee_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mb-4" id="license_group"
                style="{{ old('employee_id', $job->employee_id) ? '' : 'display: none;' }}">
                <label for="license_id">License</label>
                <select id="license_id" class="form-control @error('license_id') is-invalid @enderror" name="license_id">
                    <option value="">Select License</option>
                    @foreach ($licenses as $license)
                        <option value="{{ $license->id }}"
                            {{ old('license_id', $job->license_id) == $license->id ? 'selected' : '' }}>
                            {{ $license->type }}
                        </option>
                    @endforeach
                </select>
                @error('license_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="type">Job Type</label>
                <select id="type" class="form-control @error('type') is-invalid @enderror" name="type" required>
                    <option value="electrical" {{ old('type', $job->type) == 'electrical' ? 'selected' : '' }}>Electrical
                    </option>
                    <option value="hardware" {{ old('type', $job->type) == 'hardware' ? 'selected' : '' }}>Hardware
                    </option>
                    <option value="data" {{ old('type', $job->type) == 'data' ? 'selected' : '' }}>Data</option>
                </select>
                @error('type')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="work_address_id">Work Address</label>
                <select id="work_address_id" class="form-control @error('work_address_id') is-invalid @enderror"
                    name="work_address_id" required>
                    <option value="">Select Address</option>
                    @foreach ($job->client->addresses as $address)
                        <option value="{{ $address->id }}"
                            {{ old('work_address_id', $job->work_address_id) == $address->id ? 'selected' : '' }}>
                            {{ $address->name }} - {{ $address->address }}
                        </option>
                    @endforeach
                </select>
                @error('work_address_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="description">Description (Optional)</label>
                <textarea id="description" class="form-control @error('description') is-invalid @enderror" name="description">{{ old('description', $job->description) }}</textarea>
                @error('description')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="status">Status</label>
                <select id="status" class="form-control @error('status') is-invalid @enderror" name="status" required>
                    <option value="pending" {{ old('status', $job->status) == 'pending' ? 'selected' : '' }}>Pending
                    </option>
                    <option value="completed" {{ old('status', $job->status) == 'completed' ? 'selected' : '' }}>Completed
                    </option>
                </select>
                @error('status')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <a href="{{ route('jobs.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // License change on Edit
            const supervisor_element = document.getElementById('employee_id');
            const license_group = document.getElementById('license_group');
            const license_select = document.getElementById('license_id');

            function fetch_and_populate_licenses(employee_id) {
                if (employee_id) {
                    license_group.style.display = 'block';

                    fetch(`/api/users/${employee_id}/licenses`)
                        .then(response => response.json())
                        .then(data => {
                            license_select.innerHTML = '';

                            if (data.licenses.length > 0) {
                                const default_option = document.createElement('option');
                                default_option.value = "";
                                default_option.textContent = 'Select License';
                                license_select.appendChild(default_option);

                                data.licenses.forEach(license => {
                                    const option = document.createElement('option');
                                    option.value = license.id;
                                    option.textContent = license.type;

                                    if (license.id == "{{ old('license_id', $job->license_id) }}") {
                                        option.selected = true;
                                    }

                                    license_select.appendChild(option);
                                });
                            } else {
                                const no_license_option = document.createElement('option');
                                no_license_option.value = "";
                                no_license_option.textContent = 'No licenses found';
                                license_select.appendChild(no_license_option);
                            }
                        })
                        .catch(() => {
                            license_select.innerHTML = '<option value="">Unable to fetch licenses</option>';
                        });
                } else {
                    license_group.style.display = 'none';
                    license_select.innerHTML = '<option value="">Select Employer</option>';
                }
            }

            supervisor_element.addEventListener('change', function() {
                const selected_employee_id = this.value;
                fetch_and_populate_licenses(selected_employee_id);
            });

            const employee_id = supervisor_element.value;
            if (employee_id) {
                fetch_and_populate_licenses(employee_id);
            }

            // Address changes on Edit
            const client_id_element = document.getElementById('client_id');
            const address_select = document.getElementById('work_address_id');

            function fetch_and_populate_addresses(client_id) {
                if (client_id) {
                    fetch(`/api/clients/${client_id}/addresses`)
                        .then(response => response.json())
                        .then(data => {
                            address_select.innerHTML = '';

                            if (data.addresses.length > 0) {
                                const default_option = document.createElement('option');
                                default_option.value = "";
                                default_option.textContent = 'Select Address';
                                address_select.appendChild(default_option);

                                data.addresses.forEach(address => {
                                    const option = document.createElement('option');
                                    option.value = address.id;
                                    option.textContent = `${address.name} - ${address.address}`;

                                    if (address.id  == "{{ old('work_address_id', $job->work_address_id) }}") {
                                        option.selected = true;
                                    }

                                    address_select.appendChild(option);
                                });
                            } else {
                                const option = document.createElement('option');
                                option.value = "";
                                option.textContent = 'No addresses';
                                address_select.appendChild(option);
                            }
                        })
                        .catch(error => {
                            address_select.innerHTML = '<option value="">Unable to fetch addresses</option>';
                        });
                } else {
                    address_select.innerHTML = '<option value="">Select Client</option>';
                }
            }

            const client_id = client_id_element.value;
            if (client_id) {
                fetch_and_populate_addresses(client_id);
            }

            client_id_element.addEventListener('change', function() {
                const selected_client_id = this.value;
                fetch_and_populate_addresses(selected_client_id);
            });
        });
    </script>
@endsection
