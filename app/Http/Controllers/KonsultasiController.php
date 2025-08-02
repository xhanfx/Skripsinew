<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use App\Models\ReferensiFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KonsultasiController extends Controller
{
    public function show()
    {
        return view('Pages.consultations.show');
    }

    public function store(Request $request)
    {
        try {
            // Validation
            $validated = $request->validate([
                'nama_project' => 'required',
                'tipe_acara' => 'required|string',
                'budget' => 'required|numeric|min:0',
                'deskripsi' => 'nullable',
                'tanggal_acara' => [
                    'required',
                    'date',
                    'after_or_equal:' . now()->addDays(10)->format('Y-m-d'),
                    'before_or_equal:' . now()->addYears(3)->format('Y-m-d')
                ],
                'ukuran_venue' => 'required',
                'tipe_konsultasi' => 'required|in:online,offline',
                'referensi_foto.*' => 'nullable|image|mimes:jpeg,png,jpg|max:4000'
            ], [
                // Custom error message
                'tipe_acara.required' => 'Tipe acara harus diisi',
                'nama_project.required' => 'Nama project harus diisi',
                'budget.required' => 'Budget harus diisi',
                'budget.numeric' => 'Budget harus berupa angka',
                'budget.min' => 'Budget tidak boleh kurang dari 0',
                'tanggal_acara.required' => 'Tanggal acara harus diisi',
                'tanggal_acara.date' => 'Format tanggal tidak valid',
                'tanggal_acara.after_or_equal' => 'Tanggal acara tidak boleh di masa lalu',
                'tanggal_acara.before_or_equal' => 'Tanggal acara tidak boleh lebih dari 3 tahun',
                'ukuran_venue.required' => 'Ukuran venue harus diisi',
                'tipe_konsultasi.required' => 'Tipe konsultasi harus dipilih',
                'tipe_konsultasi.in' => 'Tipe konsultasi tidak valid',
                'referensi_foto.*.image' => 'File harus berupa gambar',
                'referensi_foto.*.mimes' => 'Format gambar harus jpeg, png, atau jpg',
                'referensi_foto.*.max' => 'Ukuran gambar maksimal 2MB'
            ]);

            DB::transaction(function () use ($request, $validated) {
                // Create konsultasi
                $konsultasi = Konsultasi::create([
                    'user_id' => Auth::id(),
                    'username' => Auth::user()->username,
                    'nama_project' => $validated['nama_project'],
                    'tipe_acara' => $validated['tipe_acara'],
                    'budget' => $validated['budget'],
                    'deskripsi' => $validated['deskripsi'],
                    'tanggal_acara' => $validated['tanggal_acara'],
                    'ukuran_venue' => $validated['ukuran_venue'],
                    'tipe_konsultasi' => $validated['tipe_konsultasi'],
                    'status' => 'pending'
                ]);

                // Handle file upload, jika form memiliki file referensi_foto -> simpan ke storage pada table referensi_foto
                if ($request->hasFile('referensi_foto')) {
                    foreach ($request->file('referensi_foto') as $foto) {
                        $path = $foto->store('referensi_foto', 'public');
                        ReferensiFoto::create([
                            'konsultasi_id' => $konsultasi->id,
                            'path' => $path
                        ]);
                    }
                }
            });

            return redirect()->route('dashboard')
                ->with('success', 'Konsultasi berhasil diajukan! Kami akan menghubungi Anda segera.'); //redirect ke dashboard -> tampilkan notif sukses
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput($request->except('referensi_foto'));
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Terjadi kesalahan. Silakan coba lagi.')
                ->withInput($request->except('referensi_foto'));
        }
    }

    public function history()
    {
        $userId = Auth::id();
        $consultations = Konsultasi::where('user_id', $userId)
            ->orderBy('tanggal_acara', 'desc')
            ->get();

        return view('Pages.consultations.history', compact('consultations'));
    }
}
