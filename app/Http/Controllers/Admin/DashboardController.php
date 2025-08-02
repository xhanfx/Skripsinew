<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Konsultasi;
use App\Models\Project;


class DashboardController extends Controller
{
    public function index()
    {
        // Fetching data konsultasi
        $userCount = User::count();
        $pendingConsultations = Konsultasi::where('status', 'pending')->count();
        $onProgressConsultations = Konsultasi::where('status', 'on_progress')->count();
        $approvedConsultations = Konsultasi::where('status', 'approved')->count();
        $completedProjects = Konsultasi::where('status', 'completed')->count();
        $rejectedProjects = Konsultasi::where('status', 'rejected')->count();

        // Fetching data projects
        $publishedProjects = Project::where('status', 'published')->count();
        $pendingProjects = Project::where('status', 'pending')->count();
        $archivedProjects = Project::where('status', 'archived')->count();

        // Fetching recent consultations 
        $recentConsultations = Konsultasi::with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('Pages.admins.dashboard', compact(
            'pendingConsultations',
            'userCount',
            'onProgressConsultations',
            'approvedConsultations',
            'completedProjects',
            'rejectedProjects',
            'publishedProjects',
            'pendingProjects',
            'archivedProjects',
            'recentConsultations'
        ));
    }
}
