<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminKonsultasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Konsultasi::with(['user', 'referensiFoto']);

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_project', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q2) use ($search) {
                        $q2->where('username', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by tipe_konsultasi
        if ($request->filled('tipe_konsultasi')) {
            $query->where('tipe_konsultasi', $request->input('tipe_konsultasi'));
        }

        // Filter by tipe_acara
        if ($request->filled('tipe_acara')) {
            $query->where('tipe_acara', $request->input('tipe_acara'));
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDirection = $request->input('sort_direction', 'desc');

        $allowedSortFields = ['created_at', 'nama_project', 'tipe_acara', 'username'];
        if (!in_array($sortBy, $allowedSortFields)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query->orderBy($sortBy, $sortDirection);

        $konsultasi = $query->paginate(10)->withQueryString();

        return view('Pages.admins.konsultasi.index', compact('konsultasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Konsultasi $konsultasi)
    {
        return view('Pages.admins.konsultasi.edit', compact('konsultasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Konsultasi $konsultasi)
    {
        // validasi
        $validated = $request->validate([
            'nama_project' => 'required',
            'tipe_acara' => 'required|string',
            'budget' => 'required|numeric|min:0',
            'deskripsi' => 'nullable',
            'tanggal_acara' => [
                'required',
                'date',
            ],
            'ukuran_venue' => 'required',
            'tipe_konsultasi' => 'required|in:online,offline',
            'status' => 'required|in:pending,approved,rejected,on_progress,completed',
            'referensi_foto.*' => 'nullable|image|mimes:jpeg,png,jpg|max:4000'
        ]);

        $konsultasi->update($validated);

        return redirect()->route('admin.konsultasi.index')
            ->with('success', 'Data konsultasi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Konsultasi $konsultasi)
    {
        // hapus referensi foto jika ada pada storage dan db
        foreach ($konsultasi->referensiFoto as $foto) {
            if (Storage::disk('public')->exists($foto->path)) {
                Storage::disk('public')->delete($foto->path);
            }
            $foto->delete();
        }

        $konsultasi->delete();
        return redirect()->route('admin.konsultasi.index') // Redirect ke halaman daftar konsultasi setelah penghapusan
            ->with('success', 'Data konsultasi berhasil dihapus'); // Tampilkan notif sukses
    }
}
