<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Buat query untuk mengambil data user
        $query = User::query();

        // Search fitur, jika search diisi -> filter berdasarkan isi search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan role, jika role diisi -> filter berdasarkan role
        $role = $request->input('role');
        if (!empty($role) && in_array($role, ['admin', 'user'])) {
            $query->where('role', $role);
        }

        // Sorting fitur
        $allowedSortFields = ['username', 'email', 'created_at', 'role']; //field yg bisa sorting
        $sortField = $request->input('sort_by', 'created_at'); // default sorting index
        $sortDirection = strtolower($request->input('sort_direction', 'desc')); // default sorting direction

        // Validasi field dan direction sorting
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'created_at';
        }

        // Validasi direction sorting
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        // aplikasi sorting pada query
        $query->orderBy($sortField, $sortDirection);

        // Pagination
        $users = $query->paginate(10)->withQueryString();

        return view('Pages.admins.users.index', compact('users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('Pages.admins.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // validasi data pada form edit user
        $validated = $request->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|digits_between:10,13|numeric',
            'role' => 'required|in:user,admin',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'Data user berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Data user berhasil dihapus.');
    }
}
