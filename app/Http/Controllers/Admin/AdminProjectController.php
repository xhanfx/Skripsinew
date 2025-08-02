<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Project::with('images');

        // Search by project name or event type
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_project', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by tipe_acara
        if ($request->filled('tipe_acara')) {
            $query->where('tipe_acara', $request->input('tipe_acara'));
        }

        // Sorting
        $allowedSortFields = ['nama_project', 'tipe_acara', 'tanggal_acara', 'status', 'created_at'];
        $sortField = $request->input('sort_by', 'created_at');
        $sortDirection = $request->input('sort_direction', 'desc');

        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'created_at';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query->orderBy($sortField, $sortDirection);

        $projects = $query->paginate(10)->withQueryString();

        return view('Pages.admins.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Pages.admins.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_project' => 'required|string|max:255',
            'tipe_acara' => 'required|string',
            'deskripsi' => 'nullable|string',
            'tanggal_acara' => 'required|date',
            'status' => 'required|string|in:pending,published,archived',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:500000',
        ]);

        $project = Project::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('project_images', 'public');
                $project->images()->create([
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil dibuat.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('Pages.admins.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        // validasi
        $validated = $request->validate([
            'nama_project' => 'required|string|max:255',
            'tipe_acara' => 'required|string',
            'deskripsi' => 'nullable|string',
            'tanggal_acara' => 'required|date',
            'status' => 'required|string|in:pending,published,archived',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:500000',
        ]);

        // Delete selected images
        if ($request->has('delete_images')) {
            $images = \App\Models\ProjectImage::whereIn('id', $request->delete_images)->get();
            foreach ($images as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        // Update project
        $project->update($validated);

        // validasi project foto baru 
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('project_images', 'public');
                $project->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil diupdate.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        // hapus foto project jika ada pada storage dan db
        foreach ($project->images as $image) {
            if (Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
            $image->delete();
        }
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil dihapus.');
    }
}
