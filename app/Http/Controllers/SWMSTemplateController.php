<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SWMSTemplate;
use Illuminate\Support\Facades\Auth;

class SWMSTemplateController extends Controller
{
    // Force users to login before accessing any page
    function __construct(){
        $this->middleware('auth');
        $this->middleware('can:access-swms-templates');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SWMSTemplate::with('createdBy');

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->whereHas('createdBy', function ($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%');
            })->orWhere('id', 'like', '%' . $searchTerm . '%');
        }

        // Pagination
        $swmsTemplates = $query->latest()->paginate(15);

        return view('SWMSTemplate.index', compact('swmsTemplates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        return view('SWMSTemplate.create', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'template_structure' => 'required|json',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $swmsTemplateId = $this->generateSWMSTemplateId();

        $swmsTemplate = SWMSTemplate::create([
            'template_structure' => $validatedData['template_structure'],
            'created_by' => Auth::id(),
            'swms_template_id' => $swmsTemplateId,
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
        ]);

        //return response()->json(['message' => 'SWMS Template created successfully', 'data' => $swmsTemplate], 201);

        return redirect()->route('swmstemplate.show', $swmsTemplate->id)
                         ->with('success', 'SWMS Template created successfully');
    }

    private function generateSWMSTemplateId()
    {
        // Get the current year and quarter
        $year = date('y'); // Last two digits of the current year
        $month = date('n'); // Current month as a number (1-12)
        $quarter = ceil($month / 3); // Calculate the quarter (1-4)

        // Generate a sequential number based on the current year and quarter
        $sequentialNumber = $this->getSequentialNumber($year, $quarter);

        // Combine to form the SWMS Template ID
        return "SWMS{$year}{$quarter}{$sequentialNumber}";
    }

    private function getSequentialNumber($year, $quarter)
    {
        // Get the last record for the current year and quarter
        $lastRecord = SWMSTemplate::where('swms_template_id', 'like', "SWMS{$year}{$quarter}%")
            ->orderBy('swms_template_id', 'desc')
            ->first();

        if ($lastRecord) {
            // Extract the last sequential number and increment it
            $lastSequential = (int) substr($lastRecord->swms_template_id, -3);
            $nextSequential = str_pad($lastSequential + 1, 3, '0', STR_PAD_LEFT);
        } else {
            // Start with 001 if no records exist
            $nextSequential = '001';
        }

        return $nextSequential;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $swmsTemplate = SWMSTemplate::with('createdBy')->findOrFail($id);
        $canDelete = !$swmsTemplate->swms()->exists();
        
        // Decode the JSON structure if it's stored as a JSON string
        $templateStructure = json_decode($swmsTemplate->template_structure, true);
    
        // If decoding failed or result is not an array, set to empty array
        if (!is_array($templateStructure)) {
            $templateStructure = [];
        }
    
        return view('SWMSTemplate.show', compact('swmsTemplate', 'templateStructure', 'canDelete'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $swmsTemplate = SWMSTemplate::findOrFail($id);
        
        // Check if the template can be edited
        if ($swmsTemplate->swms()->exists()) {
            return redirect()->route('swmstemplate.show', $swmsTemplate->id)
                ->with('error', 'This SWMS Template cannot be edited as it is referenced by one or more SWMS.');
        }
        
        $templateStructure = json_decode($swmsTemplate->template_structure, true);
        // Ensure $templateStructure is an array
        if (!is_array($templateStructure)) {
            $templateStructure = [];
        }
        return view('SWMSTemplate.edit', compact('swmsTemplate', 'templateStructure'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $swmsTemplate = SWMSTemplate::findOrFail($id);
        
        // Check if the template can be updated
        if ($swmsTemplate->swms()->exists()) {
            return redirect()->route('swmstemplate.show', $swmsTemplate->id)
                ->with('error', 'This SWMS Template cannot be updated as it is referenced by one or more SWMS.');
        }
        
        $validatedData = $request->validate([
            'template_structure' => 'required|json',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $swmsTemplate->update([
            'template_structure' => $validatedData['template_structure'],
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
        ]);

        return redirect()->route('swmstemplate.show', $swmsTemplate->id)
            ->with('success', 'SWMS Template updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $swmsTemplate = SWMSTemplate::findOrFail($id);
    
        // Check if the template is referenced by any SWMS
        if ($swmsTemplate->swms()->exists()) {
            return redirect()->route('swmstemplate.index')
                ->with('error', 'Cannot delete this template as it is referenced by one or more SWMS.');
        }
    
        // Check if the user has permission to delete this template
        /*if (Auth::id() !== $swmsTemplate->created_by) {
            return response()->json([
                'message' => 'You do not have permission to delete this template.'
            ], 403);
        }*/
    
        $swmsTemplate->delete();
    
        return redirect()->route('swmstemplate.index')
            ->with('success', 'SWMS Template deleted successfully');
    }
}
