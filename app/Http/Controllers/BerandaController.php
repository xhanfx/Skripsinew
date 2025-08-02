<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Review;

class BerandaController extends Controller
{
    public function show()
    {
        $latestProject = Project::with('images')
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->first();

        $projects = Project::with('images')
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();


        $reviews = Review::with('user')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        return view('Pages.beranda.show', [
            'latestProject' => $latestProject,
            'projects' => $projects,
            'reviews' => $reviews
        ]);
    }
}
