<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function show(Request $request)
    {
        $query = Project::where('status', 'published');

        // Filter
        if ($request->filled('type') && $request->input('type') !== 'Semua') {
            $query->where('tipe_acara', $request->input('type'));
        }

        $projects = $query->paginate(15)->withQueryString();

        return view('Pages.projects.show', compact('projects'));
    }

    public function store(Request $request)
    {
        // Validasi
        $validatedData = $request->validate([
            'nama_project' => 'required|string|max:255',
            'tipe_acara' => 'required|in:wedding,seminar,pesta,formal,exhibition,fashion_show,other',
            'deskripsi' => 'nullable|string',
            'tanggal_acara' => 'required|date',
            'status' => 'required|string|in:pending,published,archived',
            'images.*' => 'required|image|mimes:jpeg,png,jpg|max:200000',
        ]);

        DB::transaction(function () use ($request, $validatedData) {
            $project = Project::create([
                'nama_project' => $validatedData['nama_project'],
                'tipe_acara' => $validatedData['tipe_acara'],
                'deskripsi' => $validatedData['deskripsi'],
                'tanggal_acara' => $validatedData['tanggal_acara'],
                'status' => $validatedData['status'],
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('project_images', 'public');
                    $project->images()->create(['image_path' => $path]);
                }
            }
        });

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil dibuat.');
    }

    public function detail(Project $project)
    {
        if ($project->status !== 'published') {
            abort(404);
        }

        $project->load('images');

        $previousProject = Project::where('status', 'published')
            ->where('id', '<', $project->id)
            ->orderBy('id', 'desc')
            ->first();

        $nextProject = Project::where('status', 'published')
            ->where('id', '>', $project->id)
            ->orderBy('id', 'asc')
            ->first();

        return view('Pages.projects.detail', compact('project', 'previousProject', 'nextProject'));
    }
}
