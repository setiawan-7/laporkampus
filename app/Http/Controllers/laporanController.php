<?php

namespace App\Http\Controllers;

use App\Models\laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

       
$buktiPath = null;

if ($request->hasFile('bukti')) {
    $buktiPath = $request->file('bukti')->store('bukti-laporan', 'public');
}

\App\Models\Laporan::create([
    'user_id' => Auth::id(),
    'judul' => $data['judul'],
    'kategori' => $data['kategori'],
    'prioritas' => $data['prioritas'],
    'lokasi' => $data['lokasi'],
    'deskripsi' => $data['deskripsi'],
    'bukti' => $buktiPath,
    'status' => 'Menunggu',
]);

        return redirect('/riwayat')
    ->with('success', 'Laporan berhasil dikirim!');
    }
}


