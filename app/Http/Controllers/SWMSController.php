<?php

namespace App\Http\Controllers;

// Used for creating downloadable word docs
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

// Used for creating downloadable pdf docs
use Dompdf\Dompdf;
use Dompdf\Options;

// Carbon dates
use Carbon\Carbon;

// Storage link
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\User;
use App\Models\Job;
use App\Models\SWMS;
use App\Models\SWMSTemplate;

use Illuminate\Support\Facades\Auth;

class SWMSController extends Controller
{
    // Force users to login before accessing any page
    function __construct(){
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // Start with the base query
        $query = SWMS::query();
    
        // Check if a search query is provided
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
    
            // Search by client name, job number, job type, site address, or completed by name
            $query->whereHas('client', function ($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%');
                })
                ->orWhereHas('job', function ($q) use ($searchTerm) {
                    $q->where('job_no', 'like', '%' . $searchTerm . '%')
                      ->orWhere('type', 'like', '%' . $searchTerm . '%');
                })
                ->orWhere('site_address', 'like', '%' . $searchTerm . '%')
                ->orWhere('completed_by', 'like', '%' . $searchTerm . '%');
        }
    
        // Get the results with pagination
        $swmsList = $query->orderBy('created_at', 'desc')->paginate(10);
    
        // Return the view with results
        return view('SWMS.index', compact('swmsList'));
    }
    

    public function create()
    {
        $swmsTemplates = SWMSTemplate::all();
        $clients = Client::all();
        $jobs = Job::all();
        $users = User::all();
        
        return view('SWMS.create', compact('swmsTemplates', 'clients', 'jobs', 'users'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'swms_template_id' => 'required|exists:swms_template,id',
            'client_id' => 'required|exists:clients,id',
            'job_id' => 'required|exists:jobs,id',
            'site_address' => 'required|string',
            'swms_data' => 'required|array',
            'completed_by_contact_number' => 'required|string',
            'expiry_date' => 'required|date',
            //'swms_title' => 'required|string',
            //'swms_description' => 'nullable|string',
        ]);

        $template = SWMSTemplate::findOrFail($validatedData['swms_template_id']);
        $workerData = $this->processWorkerData($request);
        $signed = $this->checkIfSigned($workerData);
        $swmsId = $this->generateSWMSId();

        $swms = SWMS::create([
            'swms_id' => $swmsId,
            'swms_template_id' => $validatedData['swms_template_id'],
            'completed_by_id' => Auth::id(),
            'completed_by_name' => Auth::user()->name,
            'completed_by_contact_number' => $validatedData['completed_by_contact_number'],
            'client_id' => $validatedData['client_id'],
            'job_id' => $validatedData['job_id'],
            'site_address' => $validatedData['site_address'],
            'expiry_date' => $validatedData['expiry_date'],
            //'swms_title' => $validatedData['swms_title'],
            //'swms_description' => $validatedData['swms_description'],
            'signed' => $signed, // Set signed field based on signatures
            'swms_data' => json_encode($validatedData['swms_data']),
            'worker_data' => json_encode($workerData),
        ]);

        // Attach internal users to the pivot table
        foreach ($workerData as $worker) {
            if ($worker['isInternal']) {
                $userId = $worker['user_id'];
                $signedByUser = !empty($worker['signature']); // true if signature is present

                // Attach or update the user in the pivot table
                $swms->users()->attach($userId, ['signed' => $signedByUser]);
            }
        }

        //return response()->json(['message' => 'SWMS created successfully', 'data' => $swms], 201);

        // Redirect to the detail view instead of returning a JSON response
        return redirect()->route('swms.show', $swms->id)
                         ->with('success', 'SWMS created successfully');
    }

    private function generateSWMSId()
    {
        $year = date('y');
        $month = date('n');
        $quarter = ceil($month / 3);
        $sequentialNumber = $this->getSequentialNumber($year, $quarter);
        return "SWMS{$year}{$quarter}{$sequentialNumber}";
    }

    private function getSequentialNumber($year, $quarter)
    {
        $lastRecord = SWMS::where('swms_id', 'like', "SWMS{$year}{$quarter}%")
            ->orderBy('swms_id', 'desc')
            ->first();

        if ($lastRecord) {
            $lastSequential = (int) substr($lastRecord->swms_id, -3);
            $nextSequential = str_pad($lastSequential + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nextSequential = '001';
        }

        return $nextSequential;
    }

    private function processWorkerData(Request $request)
    {
        $workers = [];
        $index = 0;
    
        // Use a loop until no more workers are found
        while (true) {
            // Check if any of the worker fields exist for this index
            if (!$request->has("worker_signature_$index")) {
                break; // Exit the loop if no more workers
            }
    
            $isInternal = $request->input("is_internal_user_$index") == 1; // '1' if checked, '0' if unchecked
    
            if ($isInternal) {
                $userId = $request->input("internal_user_$index");
                // Fetch the user from the database
                $user = User::find($userId);
    
                if ($user) {
                    $name = $user->name;
                } else {
                    // Handle the case where the user ID is invalid
                    return response()->json(['error' => "Internal user not found for index $index"], 400);
                }
    
                $worker = [
                    'isInternal' => true,
                    'user_id' => $userId, // Store the internal user's ID
                    'name' => $name, // Store the internal user's name
                    'organisation' => null,
                    'position' => null,
                    'legalAgreement' => $request->boolean("legal_agreement_$index"),
                    'signature' => $request->input("worker_signature_$index"),
                    'date' => $request->input("worker_date_$index"),
                ];
            } else {
                $worker = [
                    'isInternal' => false,
                    'user_id' => null, // No user ID for external users
                    'name' => $request->input("worker_name_$index"),
                    'organisation' => $request->input("worker_organisation_$index"),
                    'position' => $request->input("worker_position_$index"),
                    'legalAgreement' => $request->boolean("legal_agreement_$index"),
                    'signature' => $request->input("worker_signature_$index"),
                    'date' => $request->input("worker_date_$index"),
                ];
            }
    
            $workers[] = $worker;
            $index++;
        }
    
        return $workers;
    }

    private function checkIfSigned(array $workerData)
    {
        // Check if any worker has a non-null signature
        foreach ($workerData as $worker) {
            if (!empty($worker['signature'])) {
                return true; // If any signature is present, set signed to true
            }
        }

        return false; // If no signatures are present, set signed to false
    }

    public function show(string $id)
    {
        // Fetch the SWMS with related client, job, and completedBy
        $swms = SWMS::with(['client', 'job', 'completedBy', 'swmsTemplate'])->findOrFail($id);
    
        // Ensure main model dates are Carbon instances
        $swms->created_at = Carbon::parse($swms->created_at);
        $swms->updated_at = Carbon::parse($swms->updated_at);
        $swms->expiry_date = Carbon::parse($swms->expiry_date);
    
        // Decode JSON data
        $swms->template_structure = json_decode($swms->swmsTemplate->template_structure);
        $swms->swms_data = json_decode($swms->swms_data);
        $swms->worker_data = json_decode($swms->worker_data);
    
        // Parse worker dates as Carbon instances
        if (is_array($swms->worker_data)) {
            foreach ($swms->worker_data as $worker) {
                if (isset($worker->date)) {
                    $worker->date = Carbon::parse($worker->date);
                }
            }
        }
    
        return view('SWMS.show', compact('swms'));
    }

    public function edit($id)
    {
        // Find the SWMS by ID
        $swms = SWMS::findOrFail($id);

        // Check if the SWMS is signed
        if ($swms->signed) {
            // If signed, redirect to the edit workers route with a message
            return redirect()->route('swms.edit_workers', $id)
                             ->with('status', 'This SWMS has been signed and cannot be fully edited. You can only add or update workers.');
        }

        // Get necessary data for the form
        $swmsTemplates = SWMSTemplate::all();
        $clients = Client::all();
        $jobs = Job::all();
        $users = User::all();

        return view('SWMS.edit', compact('swms', 'swmsTemplates', 'clients', 'jobs', 'users'));
    }

    public function update(Request $request, $id)
    {
        $swms = SWMS::findOrFail($id);

        // Validate the request
        $validatedData = $request->validate([
            'swms_template_id' => 'required|exists:swms_template,id',
            'client_id' => 'required|exists:clients,id',
            'job_id' => 'required|exists:jobs,id',
            'site_address' => 'required|string',
            'swms_data' => 'required|array',
            'completed_by_contact_number' => 'required|string',
            'expiry_date' => 'required|date',
            //'swms_title' => 'required|string',
            //'swms_description' => 'nullable|string',
        ]);

        $template = SWMSTemplate::findOrFail($validatedData['swms_template_id']);
        
        $workerData = $this->processWorkerData($request);

        // Determine if the 'signed' field should be true or false
        $signed = $this->checkIfSigned($workerData);

        // Update the SWMS
        $swms->update([
            'swms_template_id' => $validatedData['swms_template_id'],
            'completed_by_id' => Auth::id(),
            'completed_by_name' => Auth::user()->name,
            'completed_by_contact_number' => $validatedData['completed_by_contact_number'],
            'client_id' => $validatedData['client_id'],
            'job_id' => $validatedData['job_id'],
            'site_address' => $validatedData['site_address'],
            'expiry_date' => $validatedData['expiry_date'],
            //'swms_title' => $validatedData['swms_title'],
            //'swms_description' => $validatedData['swms_description'],
            'signed' => $signed, // Set signed field based on signatures
            'swms_data' => json_encode($validatedData['swms_data']),
            'worker_data' => json_encode($workerData),
        ]);

        // Update the pivot table for internal users
        // Detach all users first
        $swms->users()->detach();

        // Then re-attach users
        foreach ($workerData as $worker) {
            if ($worker['isInternal']) {
                $userId = $worker['user_id'];
                $signedByUser = !empty($worker['signature']); // true if signature is present

                // Attach the user in the pivot table
                $swms->users()->attach($userId, ['signed' => $signedByUser]);
            }
        }

        //return redirect()->route('swms.index')->with('success', 'SWMS updated successfully');

        // Redirect to the detail view instead of the index
        return redirect()->route('swms.show', $swms->id)
                         ->with('success', 'SWMS updated successfully');
    }

    public function editWorkers($id)
    {
        $swms = SWMS::findOrFail($id);
        // Get necessary data for the form
        $users = User::all();
        return view('SWMS.edit_workers', compact('swms', 'users'));
    }
    
    public function updateWorkers(Request $request, $id)
    {
        // Find the existing SWMS
        $swms = SWMS::findOrFail($id);
    
        // Get the existing worker data
        $existingWorkerData = json_decode($swms->worker_data, true) ?? [];
    
        // Process new worker data
        $newWorkerData = $this->processWorkerData($request);
    
        // Merge existing and new worker data
        $mergedWorkerData = $this->mergeWorkerData($existingWorkerData, $newWorkerData);
    
        // Update the worker data
        $swms->worker_data = json_encode($mergedWorkerData);
    
        // Determine if the 'signed' field should be true or false
        $signed = $this->checkIfSigned($mergedWorkerData);
        $swms->signed = $signed;
    
        // Save the SWMS
        $swms->save();
    
        // Update the pivot table for internal users
        // Detach all users
        $swms->users()->detach();
    
        // Re-attach users
        foreach ($mergedWorkerData as $worker) {
            if ($worker['isInternal']) {
                $userId = $worker['user_id'];
                $signedByUser = !empty($worker['signature']);
                // Attach the user in the pivot table
                $swms->users()->attach($userId, ['signed' => $signedByUser]);
            }
        }
    
        // Redirect to the detail view
        return redirect()->route('swms.show', $swms->id)
            ->with('success', 'SWMS workers updated successfully');
    }
    
    private function mergeWorkerData($existingData, $newData)
    {
        $mergedData = $existingData;
    
        foreach ($newData as $newWorker) {
            // Check if this worker already exists (based on some unique identifier, e.g., name or ID)
            $existingWorkerIndex = array_search($newWorker['name'], array_column($existingData, 'name'));
    
            if ($existingWorkerIndex !== false) {
                // Update existing worker data
                $mergedData[$existingWorkerIndex] = array_merge($mergedData[$existingWorkerIndex], $newWorker);
            } else {
                // Add new worker data
                $mergedData[] = $newWorker;
            }
        }
    
        return $mergedData;
    }

    public function destroy(string $id)
    {
        $swms = SWMS::findOrFail($id);

        // Check if the SWMS is signed
        if ($swms->signed) {
            return back()->withErrors(['error' => 'Cannot delete a signed SWMS.']);
        }

        // Optional: Add authorization check here if needed
        // if (!$this->authorize('delete', $swms)) {
        //     return back()->withErrors(['error' => 'You do not have permission to delete this SWMS.']);
        // }

        $swms->delete();

        // Redirect to the detail view instead of the index
        return redirect()->route('swms.index')
                         ->with('success', 'SWMS Deleted');
        }

    public function generateSWMSDocument($swms, $id)
    {
        $phpWord = new PhpWord();
        
        // Add styles
        $phpWord->addTitleStyle(1, ['size' => 16, 'bold' => true]);
        $phpWord->addTitleStyle(2, ['size' => 14, 'bold' => true]);
        $sectionStyle = [
            'borderSize' => 1,
            'borderColor' => '888888',
            'spacing' => 300,
            'spaceAfter' => 300,
        ];
    
        $section = $phpWord->addSection();
    
        // Add footer for the first page
        $footer_first = $section->addFooter();
        $footer_first->firstPage();
        $footer_first->addPreserveText('Page {PAGE} of {NUMPAGES}', null, [
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
        ]);
    
        // Add footer for other pages
        $footer = $section->addFooter();
        $footer->addPreserveText('Page {PAGE} of {NUMPAGES}', null, [
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER
        ]);
    
        // Add header for first page
        $header_first = $section->addHeader();
        $header_first->firstPage();
        $headerTable_first = $header_first->addTable();
    
        // First row: Logo
        $headerTable_first->addRow();
        $logoCell_first = $headerTable_first->addCell(4500);
        $logoCell_first->addImage(public_path('img/GLEaTSHeader.png'), [
            'width' => 200, 
            'height' => 50, 
            'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT
        ]);
    
        // Add text content
        $headerCell_first = $headerTable_first->addCell(5500);
    
        // G L Electronic & Tech.
        $headerTextRun_first = $headerCell_first->addTextRun(['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]);
        $headerTextRun_first->addText('G L Electronic &amp; Tech.', ['color' => '000000', 'bold' => true]);
    
        // Solutions Pty Ltd
        $headerTextRun_first->addTextBreak();
        $headerTextRun_first->addText('Solutions Pty Ltd', ['color' => '000000', 'bold' => true]);
    
        // ABN
        $headerTextRun_first->addTextBreak();
        $headerTextRun_first->addText('ABN: 13 107 260 391', ['color' => '000000']);
    
        // Address and contact info
        $headerTextRun_first = $headerCell_first->addTextRun(['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
        $headerTextRun_first->addText('PO Box 315', ['color' => '000000', 'size' => 8]);
        $headerTextRun_first->addTextBreak();
        $headerTextRun_first->addText('Nathan Old 4111', ['color' => '000000', 'size' => 8]);
        $headerTextRun_first->addTextBreak();
        $headerTextRun_first->addText('Mobile: 0429 777 668', ['color' => '000000', 'size' => 8]);
        $headerTextRun_first->addTextBreak();
        $headerTextRun_first->addText('Web: www.gleats.com Email: admin@gleats.com', ['color' => '000000', 'size' => 8]);
    
        // Add header for all pages
        $header = $section->addHeader();
        $headerTable = $header->addTable();
        $headerTable->addRow();
        $headerTable->addCell(2000)->addImage(public_path('img/GLEaTSHeader.png'), [
            'width' => 100, 
            'height' => 25
        ]);
        $headerCell = $headerTable->addCell(6000);
        $headerTextRun = $headerCell->addTextRun(['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT]);
        $headerTextRun->addText('PO Box 315, Nathan Old 4111', ['size' => 8]);
        $headerTextRun->addTextBreak();
        $headerTextRun->addText('Mobile: 0429 777 668', ['size' => 8]);
        $headerTextRun->addTextBreak();
        $headerTextRun->addText('Web: www.gleats.com Email: admin@gleats.com', ['size' => 8]);
    
        // Add title
        $section->addTitle('Safe Work Method Statement', 1);
    
        // Add general information
        $section->addTitle('General Information', 2);
        $table = $section->addTable($sectionStyle);
        
        // Row 1: SWMS ID (spanning two columns)
        $table->addRow();
        $cell = $table->addCell(9000, ['gridSpan' => 2]);
        $cell->addText('SWMS ID: ' . ($swms->swms_id ?? 'N/A'));
        
        // Row 2: Completed By and Contact Number
        $table->addRow();
        $table->addCell(4500)->addText('Completed By: ' . ($swms->completed_by_name ?? 'N/A'));
        $table->addCell(4500)->addText('Contact Number: ' . ($swms->completed_by_contact_number ?? 'N/A'));
        
        // Row 3: Client and Job
        $table->addRow();
        $table->addCell(4500)->addText('Client: ' . ($swms->client->name ?? 'N/A'));
        $table->addCell(4500)->addText('Job: ' . ($swms->job->job_no ?? 'N/A') . ' - ' . ($swms->job->type ?? 'N/A'));
        
        // Row 4: Site Address (spanning two columns)
        $table->addRow();
        $cell = $table->addCell(9000, ['gridSpan' => 2]);
        $cell->addText('Site Address: ' . ($swms->site_address ?? 'N/A'));
        
        // Row 5: Expiry Date and Date Created
        $table->addRow();
        $table->addCell(4500)->addText('Expiry Date: ' . ($swms->expiry_date ? \Carbon\Carbon::parse($swms->expiry_date)->format('Y-m-d') : 'N/A'));
        $table->addCell(4500)->addText('Date Created: ' . ($swms->created_at->format('Y-m-d H:i:s') ?? 'N/A'));
        
        // Add page break after general information
        $section->addPageBreak();

        //

// Add SWMS data
$section->addTitle('SWMS Details', 1);

$templateStructure = json_decode($swms->template_structure, true);
$swmsData = $swms->swms_data; // No need to json_decode, it's already an object

if ($templateStructure && is_array($templateStructure)) {
    foreach ($templateStructure as $field) {
        switch ($field['type']) {
            case 'heading':
                $section->addTitle($field['text'], 2);
                break;
            
            case 'paragraph_text':
                $section->addText($field['text'], ['size' => 11]);
                break;
            
            case 'line_separator':
                $section->addLine(['weight' => 1, 'width' => 450, 'height' => 0]);
                break;
            
            default:
                $table = $section->addTable([
                    'borderSize' => 6,
                    'borderColor' => '999999',
                    'cellMargin' => 80
                ]);
                $table->addRow();
                
                // Question column
                $cell = $table->addCell(4500);
                $cell->addText($field['question_text'], ['bold' => true, 'size' => 11]);
                
                // Answer column
                $cell = $table->addCell(4500);
                $fieldValue = isset($swmsData->{$field['id']}) ? $swmsData->{$field['id']} : '';
                
                switch ($field['type']) {
                    case 'short_text':
                    case 'long_text':
                        $cell->addText($fieldValue, ['size' => 11]);
                        break;
                    
                    case 'date':
                        $formattedDate = $fieldValue ? date('d/m/Y', strtotime($fieldValue)) : '';
                        $cell->addText($formattedDate, ['size' => 11]);
                        break;
                    
                    case 'checkbox':
                        $checkboxSymbol = $fieldValue === 'on' ? '☑' : '☐';
                        $cell->addText($checkboxSymbol . ' ' . ($fieldValue === 'on' ? 'Yes' : 'No'), ['size' => 11]);
                        break;
                    
                    case 'multiple_choice':
                    case 'dropdown':
                        $cell->addText($fieldValue, ['size' => 11]);
                        break;
                    
                    case 'number':
                        $cell->addText($fieldValue, ['size' => 11]);
                        break;
                    
                    default:
                        $cell->addText($fieldValue, ['size' => 11]);
                        break;
                }
        }
        
        // Add space between elements
        $section->addTextBreak(1);
    }
} else {
    $section->addText('No SWMS data available.', ['bold' => true, 'size' => 12]);
}
        //
    
        // Initialize an array to track signature files for deletion
        $signatureFiles = [];
    
        // Add worker consultation
        $section->addPageBreak();
        $section->addTitle('Worker Consultation', 2);
        foreach ($swms->worker_data as $index => $worker) {
            $table = $section->addTable($sectionStyle);
            $table->addRow();
            $cell = $table->addCell(9000, ['gridSpan' => 2]);
            $cell->addText('Worker ' . ($index + 1), ['bold' => true]);
            $table->addRow();
            $table->addCell(4500)->addText('Name: ' . $worker->name);
            $table->addCell(4500)->addText('Type: ' . ($worker->isInternal ? 'Internal' : 'External'));
            if (!$worker->isInternal) {
                $table->addRow();
                $table->addCell(4500)->addText('Organisation: ' . ($worker->organisation ?? 'N/A'));
                $table->addCell(4500)->addText('Position: ' . ($worker->position ?? 'N/A'));
            }
            $table->addRow();
            $table->addCell(4500)->addText('Legal Agreement: ' . ($worker->legalAgreement ? 'Agreed' : 'Not Agreed'));
            $table->addCell(4500)->addText('Date: ' . $worker->date);
            $table->addRow();
            $cell = $table->addCell(9000, ['gridSpan' => 2]);
            
            // Add Signature
            if (!empty($worker->signature)) {
                // Extract base64 data
                $signatureData = $worker->signature;
                if (preg_match('/^data:image\/(\w+);base64,/', $signatureData, $type)) {
                    $data = substr($signatureData, strpos($signatureData, ',') + 1);
                    $type = strtolower($type[1]); // jpg, png, gif
    
                    if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png'])) {
                        // Invalid image type
                        $cell->addText('Signature: [Invalid image type]');
                    } else {
                        // Decode base64 data
                        $data = base64_decode($data);
                        if ($data === false) {
                            // Decoding failed
                            $cell->addText('Signature: [Invalid base64 data]');
                        } else {
                            // Generate a unique filename
                            $fileName = 'signature_' . $id . '_' . $index . '.' . $type;
                            $filePath = 'public/signatures/' . $fileName;
    
                            // Save the image to storage/app/public/signatures
                            Storage::put($filePath, $data);
    
                            // Add the file path to the signatureFiles array for later deletion
                            $signatureFiles[] = $filePath;
    
                            // Get the absolute path to the saved image
                            $absolutePath = storage_path('app/' . $filePath);
    
                            // Add signature text and image
                            $signatureTextRun = $cell->addTextRun();
                            $signatureTextRun->addText('Signature:', ['bold' => true]);
                            $signatureTextRun->addTextBreak();
                            $cell->addImage($absolutePath, [
                                'width' => 150, // Adjust size as needed
                                'height' => 50,
                                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::LEFT
                            ]);
                        }
                    }
                } else {
                    // Invalid data URI
                    $cell->addText('Signature: [Invalid data URI]');
                }
            } else {
                $cell->addText('Signature: N/A');
            }
    
            // Add a space between workers
            $section->addTextBreak();
        }
    
        return $phpWord;
    }

    public function exportToWord($id)
    {
        // Check if the user is authenticated
        if (!auth()->check()) {
            abort(401, 'Unauthorized');
        }

        // Check if the user has the correct role
        $allowedRoles = ['manager', 'contractor'];
        if (!in_array(auth()->user()->role, $allowedRoles)) {
            abort(403, 'Forbidden');
        }

        $swms = SWMS::with(['client', 'job', 'completedBy'])->findOrFail($id);
        $swms->swms_data = json_decode($swms->swms_data);
        $swms->worker_data = json_decode($swms->worker_data);
        $swms->template_structure = $swms->swmsTemplate ? $swms->swmsTemplate->template_structure : null; // Access template_structure through relationship

        // Generate document content with the correct ID
        $phpWord = $this->generateSWMSDocument($swms, $id);
    
        // Save the Word document to a temporary location within the Laravel project
        $fileName = $swms->swms_id . '.docx';
        $tempDir = storage_path('app/temp');
    
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
    
        $tempFile = $tempDir . '/' . $fileName;
    
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);
    
        // Optionally, delete the temp file after sending the response
        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function exportToPdf($id)
    {
        $swms = SWMS::with(['client', 'job', 'completedBy'])->findOrFail($id);
        $swms->swms_data = json_decode($swms->swms_data);
        $swms->worker_data = json_decode($swms->worker_data);
        $swms->template_structure = $swms->swmsTemplate ? $swms->swmsTemplate->template_structure : null; // Access template_structure through relationship

        // Generate document content with the correct ID
        $phpWord = $this->generateSWMSDocument($swms, $id);
    
        // Save the Word document to a temporary location
        $docxFileName = $swms->swms_id . '.docx';
        $tempDir = storage_path('app/temp');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $tempDocxFile = $tempDir . '/' . $docxFileName;
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempDocxFile);
    
        // Convert DOCX to PDF using LibreOffice
        $pdfFileName = $swms->swms_id . '.pdf';
        $tempPdfFile = $tempDir . '/' . $pdfFileName;
        
      
        $profileDir = "$tempDir/lo_profile";
        $soffice = env('LIBRE_OFFICE_BIN', 'soffice');
        $command = sprintf(
            "HOME=%s %s --headless --convert-to pdf:writer_pdf_Export --outdir %s %s 2>&1",
            escapeshellarg($profileDir),
            escapeshellarg($soffice),
            escapeshellarg($tempDir),
            escapeshellarg($tempDocxFile)
        );

        exec($command, $output, $returnVar);
    
        if ($returnVar !== 0) {
            // Handle error in conversion
            unlink($tempDocxFile);
            throw new \Exception('PDF conversion failed');
        }
    
        // Check if PDF file was created
        if (!file_exists($tempPdfFile)) {
            unlink($tempDocxFile);
            throw new \Exception('PDF file was not created');
        }
    
        // Delete the temporary DOCX file
        unlink($tempDocxFile);
    
        // Send the PDF file for download and delete it after sending
        return response()->download($tempPdfFile, $pdfFileName)->deleteFileAfterSend(true);
    }         
}
