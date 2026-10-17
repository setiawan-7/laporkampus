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
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        laporan::create([
            'user_id' => Auth::id(),
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'lokasi' => $data['lokasi'],
            'deskripsi' => $data['deskripsi'],
            'status' => 'Menunggu',
        ]);

        return redirect('/riwayat')
    ->with('success', 'Laporan berhasil dikirim!');
    }
}


