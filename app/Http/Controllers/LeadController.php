<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;

class LeadController extends Controller
{
    public function index()
    {
        return view('pages.leads.index');
    }

    public function data(Request $request)
{
    // Base query → ONLY leads
    $query = Lead::where('stage', 'lead');

    // Search
    $searchValue = $request->input('search.value');
    if ($searchValue) {
        $query->where(function ($q) use ($searchValue) {
            $q->where('name', 'like', "%{$searchValue}%")
              ->orWhere('email', 'like', "%{$searchValue}%")
              ->orWhere('phone', 'like', "%{$searchValue}%");
        });
    }

    // Total records (only leads)
    $recordsTotal = Lead::where('stage', 'lead')->count();

    // Filtered records
    $recordsFiltered = $query->count();

    // Ordering
    $columns = ['id', 'name', 'phone', 'email', 'address1'];
    $orderColumnIndex = $request->input('order.0.column', 0);
    $orderDir = $request->input('order.0.dir', 'desc');
    $orderColumn = $columns[$orderColumnIndex] ?? 'id';

    // Pagination
    $start  = $request->input('start', 0);
    $length = $request->input('length', 10);

    $data = $query
        ->orderBy($orderColumn, $orderDir)
        ->skip($start)
        ->take($length)
        ->get();

    return response()->json([
        'draw'            => intval($request->input('draw')),
        'recordsTotal'    => $recordsTotal,
        'recordsFiltered' => $recordsFiltered,
        'data'            => $data,
    ]);
}

    public function store(Request $request)
    {
        try {
            Lead::create([
                'title' => $request->title,
                'name' => $request->name,
                'phone' => $request->phone,
                'alt_phone' => $request->alt_phone,
                'email' => $request->email,
                'lead_gen' => $request->lead_gen,
                'building' => $request->building,
                'postcode' => $request->postcode,
                'city' => $request->city,
                'address1' => $request->address1,
                'address2' => $request->address2,
                'source' => $request->source,
                'notes' => $request->notes,
            ]);
        } catch(Exception $e) {
            dd($e->getMessage());
        }

        return redirect()->route('leads')->with('success', 'Lead created successfully.');
    }

    public function edit(Lead $lead)
    {
        return response()->json($lead);
    }

    public function show(Lead $lead)
    {
        return view('pages.leads.show', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'nullable|string',
            'alt_phone' => 'nullable|string',
            'email' => 'nullable|email',
            'lead_gen' => 'nullable|exists:users,id',
            'building' => 'nullable|string',
            'postcode' => 'nullable|string',
            'city' => 'nullable|string',
            'address1' => 'nullable|string',
            'address2' => 'nullable|string',
            'source' => 'nullable|string',
            'notes' => 'nullable|string',
            'measures' => 'nullable|array',
        ]);

        $lead->update($request->all());

        return redirect()->route('leads')->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return response()->json(['success' => true]);
    }

    public function updateStatus(Request $request, Lead $lead)
{
    $request->validate([
        'lead_status' => 'required'
    ]);

    $lead->update([
        'lead_status' => $request->lead_status
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Lead status updated successfully'
    ]);
}

    public function view(Lead $lead)
    {
        return view('pages.leads.view', compact('lead'));
    }

    public function storeFile(Request $request, Lead $lead)
    {
     

        try {
        // $request->validate([
        //     'files.*' => 'required|file|max:10240', // Max 10MB per file
        // ]);

        foreach ($request->file('files') as $file) {
            $path = $file->store('leads/files');

        
            
            $lead->files()->create([
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'upload_by' => auth()->id(),
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Files uploaded successfully']);
        } catch(Exception $e) {
            return response()->json(['success' => false, 'message' => 'File upload failed: ' . $e->getMessage()]);
        }
    }   

    public function destroyFile(Lead $lead, $fileId)
    {
        $file = $lead->files()->findOrFail($fileId);
        \Storage::delete($file->file_path);
        $file->delete();

        return response()->json(['success' => true, 'message' => 'File deleted successfully']);
    }

    public function filesIndex(Lead $lead)
    {
        $files = $lead->files->map(fn($f) => [
            'name' => $f->file_name,
            'url' => asset('storage/' . $f->file_path),
        ]);

        return response()->json(['files' => $files]);
    }
}
