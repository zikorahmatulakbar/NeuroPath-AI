<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    /**
     * Display the user management table with search, filter, and pagination.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $school = $request->input('school');
        $role   = $request->input('role');

        $query = User::where('role', '!=', 'admin');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nomor_induk', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($school) {
            $query->where('school', $school);
        }

        if ($role && in_array($role, ['siswa', 'guru'])) {
            $query->where('role', $role);
        }

        $users   = $query->latest()->paginate(10)->withQueryString();
        $schools = User::where('role', '!=', 'admin')
                       ->distinct()
                       ->pluck('school')
                       ->sort()
                       ->values();

        return view('Admin.users', compact('users', 'schools', 'search', 'school', 'role'));
    }

    /**
     * Toggle a user's role between siswa and guru.
     * Admin role is protected and cannot be changed.
     */
    public function updateRole(Request $request, User $user)
    {
        // Protect admin role
        if ($user->role === 'admin') {
            return back()->with('error', 'Role admin tidak dapat diubah.');
        }

        $newRole = $user->role === 'siswa' ? 'guru' : 'siswa';
        $user->update(['role' => $newRole]);

        $roleName = $newRole === 'guru' ? 'Guru' : 'Siswa';

        return back()->with('success', "{$user->name} berhasil diubah menjadi {$roleName}.");
    }
}
