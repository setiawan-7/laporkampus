<?php

namespace App\Http\Controllers;

use App\Models\laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class laporanController extends Controller
{
    public function index()
    {
        $laporans = laporan::where('user_id', Auth::id())
        ->latest()
        ->get();
        return view('riwayat', compact('laporans'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'prioritas' => 'required|string|max:255',
'unit_tujuan' => 'required|string|max:255',
'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

       
$buktiPath = null;

if ($request->hasFile('bukti')) {
    $buktiPath = $request->file('bukti')->store('bukti-laporan', 'private');
}

\App\Models\Laporan::create([
    'user_id' => Auth::id(),
    'judul' => $data['judul'],
    'kategori' => $data['kategori'],
    'prioritas' => $data['prioritas'],
'unit_tujuan' => $data['unit_tujuan'],
'lokasi' => $data['lokasi'],
    'deskripsi' => $data['deskripsi'],
    'bukti' => $buktiPath,
    'status' => 'Menunggu',
]);

        return redirect('/riwayat')
    ->with('success', 'Laporan berhasil dikirim!');
    }
    public function bukti(int $id)
{
    $laporan = \App\Models\Laporan::findOrFail($id);

    $user = Auth::user();
    

    // Hanya mahasiswa pemilik laporan atau admin yang boleh melihat.
    if ($user->role === 'mahasiswa' && $laporan->user_id != $user->id) {
        abort(403, 'Kamu tidak memiliki akses ke foto ini.');
    }

    if (!in_array($user->role, ['mahasiswa', 'admin'])) {
        abort(403);
    }

    $path = $laporan->bukti;
    

    if (!$path) {
        abort(404);
    }

    // Foto baru tersimpan di penyimpanan privat.
 if (Storage::disk('private')->exists($path)) {

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    return response()->file(
        Storage::disk('private')->path($path),
        [
            'Content-Type' => Storage::disk('private')->mimeType($path),
            'Content-Disposition' => 'inline',
        ]
    );
}

    // Mendukung foto lama yang masih tersimpan di public.
    if (Storage::disk('public')->exists($path)) {
    return redirect(Storage::disk('public')->url($path));
}

    abort(404, 'Foto bukti tidak ditemukan.');
}
}


