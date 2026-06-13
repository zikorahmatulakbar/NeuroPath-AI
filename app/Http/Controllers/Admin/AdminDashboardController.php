<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminDashboardController extends Controller
{
    /**
     * Show the admin dashboard with stats and recent activity.
     */
    public function index()
    {
        $totalUsers    = User::where('role', '!=', 'admin')->count();
        $totalStudents = User::where('role', 'siswa')->count();
        $totalTeachers = User::where('role', 'guru')->count();

        // Recent registrations as activity feed
        $recentUsers = User::where('role', '!=', 'admin')
            ->latest()
            ->take(5)
            ->get();

        return view('Admin.dashboard', compact(
            'totalUsers',
            'totalStudents',
            'totalTeachers',
            'recentUsers'
        ));
    }
}
