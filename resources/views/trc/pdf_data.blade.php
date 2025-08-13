<!DOCTYPE html>
<html>

<head>
    <title>Electrical Contractor's Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
        }

        table {
            font-size: 14px;
        }

        .header-logo {
            font-family: 'domb', sans-serif;
            text-align: left;
            font-size: 48px;
            margin-left: 20px;
        }

        .header-logo .gle {
            color: blue;
        }

        .header-logo .a {
            color: green;
        }

        .header-logo .ts {
            color: red;
        }

        .header-logo .electrical {
            color: blue;
        }

        .underline {
            border-bottom: 1px solid black;
            width: 100%;
            margin-top: 10px;
        }

        .report-title {
            text-align: left;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .report-title h1 {
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: left;
            margin-top: -5px;
            margin-bottom: -3px;
        }

        .job-no-box {
            float: right;
            border: 1px solid black;
            padding: 10px 5px;
            font-size: 14px;
            width: 100px;
            text-align: center;
            font-weight: bold;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .info-table td {
            border: 1px solid black;
            padding: 5px;
            vertical-align: top;
        }

        .full-width {
            width: 70%;
        }

        .small {
            font-size: 12px;
        }

        .justified {
            text-align: justify;
        }

        h3 {
            text-align: center;
            text-decoration: underline;
            page-break-before: always;
        }

        .signature {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    <div class="header">
        <div class="header-logo">
            <span class="gle">GLE</span><span class="a">a</span><span class="ts">TS</span> <span
                class="electrical">Electrical</span>
        </div>
        <div class="underline"></div>
    </div>

    <div class="report-title">
        <div class="job-no-box">
            {{ $test_report->job->job_no }}
        </div>
        <h1>Telecommunications customer cabling compliance form (TCA1 form)</h1>
        <small>Copies required for customer, cabler and employer (if applicable)</small>
    </div>

    <table
        style="width: 100%; margin-right: 10px; border: none; background-color: black; font-size: 10px; font-weight: bold;">
        <tr>
            <td style="padding: 5px; text-align: left; color: white;">
                Registered cabling provider
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td><strong>Name:</strong></td>
            <td class="full-width">{{ $test_report->job->supervisor->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Address:</strong></td>
            <td class="full-width">{{ $test_report->job->supervisor->address ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Mobile:</strong></td>
            <td class="full-width">{{ $test_report->job->supervisor->mobile ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Email:</strong></td>
            <td class="full-width">{{ $test_report->job->supervisor->email ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Registration details:</strong></td>
            <td class="full-width">
                {{ $test_report->job->license->license . ' (Valid until: ' . $test_report->job->license->expiry->format('d M y') . ')' ?? 'N/A' }}
            </td>
        </tr>
    </table>

    <table
        style="width: 100%; margin-right: 10px; border: none; background-color: black; font-size: 10px; font-weight: bold;">
        <tr>
            <td style="padding: 5px; text-align: left; color: white;">
                Employer (IF APPLICABLE)
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td><strong>Name:</strong></td>
            <td class="full-width">G L ELECTRONIC & TECH SOLUTIONS PTY LTD</td>
        </tr>
        <tr>
            <td><strong>Address:</strong></td>
            <td class="full-width">P.O. BOX 315 NATHAN QLD 4111</td>
        </tr>
        <tr>
            <td><strong>License:</strong></td>
            <td class="full-width">70387</td>
        </tr>
        <tr>
            <td><strong>Phone:</strong></td>
            <td class="full-width">07 3193 9791</td>
        </tr>
        <tr>
            <td><strong>Mobile:</strong></td>
            <td class="full-width">0429 777 668</td>
        </tr>
        <tr>
            <td><strong>Email:</strong></td>
            <td class="full-width">admin@gleats.com</td>
        </tr>
    </table>

    <table
        style="width: 100%; margin-right: 10px; border: none; background-color: black; font-size: 10px; font-weight: bold;">
        <tr>
            <td style="padding: 5px; text-align: left; color: white;">
                Description of work (INCLUDING ANY SUPERVISION)
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td><strong>Work Details:</strong></td>
            <td class="full-width">{{ $test_report->work_details ?? 'N/A' }}</td>
        </tr>
    </table>

    <table
        style="width: 100%; margin-right: 10px; border: none; background-color: black; font-size: 10px; font-weight: bold;">
        <tr>
            <td style="padding: 5px; text-align: left; color: white;">
                Customer details
            </td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td><strong>Client's Name:</strong></td>
            <td class="full-width">{{ $test_report->job->client->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Client's Phone:</strong></td>
            <td class="full-width">{{ $test_report->job->client->phone ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Client's Mobile:</strong></td>
            <td class="full-width">{{ $test_report->job->client->mobile ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Client's Postal Address:</strong></td>
            <td class="full-width">{{ $test_report->job->client->postal_address ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td><strong>Address:</strong></td>
            <td class="full-width">{{ $test_report->job->address->address ?? 'N/A' }}</td>
        </tr>
    </table>

    <div class="signature">
        <div
            style="padding: 5px; text-align: left; color: white; width: 100%; margin-right: 10px; border: none; background-color: black; font-size: 10px; font-weight: bold;">
            <span style="padding: 5px; text-align: left; color: white;">
                Certification
            </span>
        </div>
        <br>
        <small>I hereby certify the cabling work described in this advice complies with the
            Wiring Rules (AS/CA
            S009:2020 Installation Requirements for Customer Cabling or its replacement).</small>
        <table width="100%">
            <tr>
                <td style="text-align: center; vertical-align: top;">
                    <img src="{{ $test_report->supervisor_signature }}" alt="Employer Signature"
                        style="max-width: 250px;">
                    <p><strong>{{ $test_report->job->supervisor->name }} (Employer)</strong></p>
                    <p><strong>Date: {{ $test_report->contractor_signature_date->format('d M Y') }}</strong></p>
                </td>
                <td style="text-align: center; vertical-align: top;">
                    <img src="{{ $test_report->contractor_signature }}" alt="Contractor Signature"
                        style="max-width: 250px;">
                    <p><strong>{{ $test_report->contractor_name }} (Contractor)</strong></p>
                    <p><strong>Date: {{ $test_report->contractor_signature_date->format('d M Y') }}</strong></p>
                </td>
            </tr>
        </table>
    </div>

</body>

</html>
