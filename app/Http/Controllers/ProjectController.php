<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        return view('pages.projects.index');
    }

    public function data()
    {
        $projects = Project::with('users')->get();
        return response()->json(['data' => $projects]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $data = [
            'name' => $request->input('name'),
            'status_id' => 1, // Default status (e.g., "Not Started")  
            'created_by' => auth()->id(),
        ];
        if($request->start_date){
            $data['start_date'] =   $request->input('start_date');
        }
        if($request->end_date){
            $data['end_date'] = $request->input('end_date');
        }
        if($request->budget){
            $data['budget'] = $request->input('budget');
        }
        if($request->description){
            $data['description'] = $request->input('description');
        }

        $project = Project::create($data);


        if ($request->has('users')) {
            $project->users()->sync($request->input('users'));
        }

        return response()->json(['message' => 'Project created successfully']);
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function show(Project $project)
    {
        return view('pages.projects.view', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'users' => 'nullable|array',
            'users.*' => 'exists:users,id',
        ]);

        $project->update($request->only('name', 'description'));

        if ($request->has('users')) {
            $project->users()->sync($request->input('users'));
        } else {
            $project->users()->detach();
        }

        return response()->json(['message' => 'Project updated successfully']);
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return response()->json(['message' => 'Project deleted successfully']);
    }













    public function storeFile(Request $request, Project $project)
    {
     

        try {
        // $request->validate([
        //     'files.*' => 'required|file|max:10240', // Max 10MB per file
        // ]);

        foreach ($request->file('files') as $file) {
            $path = $file->store('projects/files','public');

        
            
            $project->files()->create([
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

    public function destroyFile(Project $project, $fileId)
    {
        $file = $project->files()->findOrFail($fileId);
        \Storage::delete($file->file_path);
        $file->delete();

        return response()->json(['success' => true, 'message' => 'File deleted successfully']);
    }

    public function filesIndex(Project $project)
    {
        $files = $project->files->map(fn($f) => [
            'name' => $f->file_name,
            'url' => asset('storage/' . $f->file_path),
        ]);

        return response()->json(['files' => $files]);
    }
}
