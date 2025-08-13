@extends('master')

@section('title', 'Create TRC')

@section('content')
<div class="container mt-3">
<h1 class="mb-4">Data Report Preview for Job #{{ $job->job_no }}</h1>

        <form class="mt-4" id="test-report-form" method="POST" action="{{ route('trc.store') }}">
            @csrf
            <input type="hidden" name="job_id" value="{{ $job->id }}">
            <div class="form-group mb-3">
                <label for="work_details">Work Details</label>
                <textarea name="work_details" id="work_details" class="form-control" rows="3" placeholder="Details of work"></textarea>
                @error('work_details')
                    <span class="text-danger" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="supervisor_name">Employer Name</label>
                <p><strong>{{ $job->supervisor->name }}</strong></p>
            </div>
            <div class="form-group mb-3">
                <label for="supervisor_name">Employer No. of Certificate of Competency</label>
                <p><strong>{{ $job->license->license }}</strong></p>
            </div>
            <div class="form-group mb-3">
                <label for="signature">Employer Signature</label>

                <div class="d-flex flex-column">
                    <canvas id="signature-pad" class="signature-pad signature" width="400" height="200"></canvas>
                    <input type="hidden" name="signature" id="signature">
                    @error('signature')
                        <span class="text-danger" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    <button type="button" id="clear-signature" class="btn btn-warning mt-2 align-self-start">Clear
                        Signature</button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var canvas = document.getElementById('signature-pad');
            var signaturePad = new SignaturePad(canvas);

            var form = document.getElementById('test-report-form');
            form.addEventListener('submit', function(e) {
                if (signaturePad.isEmpty()) {
                    e.preventDefault();
                    alert('Provide a signature to proceed.');
                    document.getElementById('signature-error').style.display =
                        'block';
                    return false;
                } else {
                    var signatureData = signaturePad.toDataURL('image/png');
                    document.getElementById('signature').value = signatureData;
                }
            });

            document.getElementById('clear-signature').addEventListener('click', function() {
                signaturePad.clear();
            });
        });
    </script>
@endsection
