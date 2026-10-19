<?php
use App\Http\Controllers\laporanController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
    $laporans = \App\Models\laporan::where('user_id', \Illuminate\Support\Facades\Auth::id())
        ->latest()
        ->get();

    $totalLaporan = $laporans->count();

    $laporanDiproses = $laporans->where('status', 'Diproses')->count();

    $laporanSelesai = $laporans->where('status', 'Selesai')->count();

    return view('dashboard', compact(
        'laporans',
        'totalLaporan',
        'laporanDiproses',
        'laporanSelesai'
    ));
});

    Route::get('/buat-laporan', function () {
        return view('buat-laporan');
    });

    Route::get('/riwayat', [LaporanController::class, 'index'])
        ->name('riwayat');
    Route::post('/laporan', [LaporanController::class, 'store'])
        ->name('laporan.store');
        
Route::post('/laporan/{id}/batalkan', function ($id) {
    $laporan = \App\Models\Laporan::where('user_id', \Illuminate\Support\Facades\Auth::id())
        ->findOrFail($id);

    if ($laporan->status !== 'Menunggu') {
        return redirect('/riwayat')
            ->with('error', 'Laporan tidak dapat dibatalkan karena sudah ditangani.');
    }

    $laporan->update([
        'status' => 'Dibatalkan',
    ]);

    return redirect('/riwayat')
        ->with('success', 'Laporan berhasil dibatalkan.');
})->middleware('auth')->name('laporan.batalkan');

    Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');
});


Route::get('/login-admin', function () {
    return view('login-admin');
});

Route::post('/login-admin', [\App\Http\Controllers\AuthController::class, 'loginAdmin']);
Route::post('/logout-admin', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login-admin');
})->name('logout-admin');

Route::get('/dashboard-admin', function () {
    return view('dashboard-admin');
})->middleware('admin');

Route::get('/admin/laporan', function () {
    $laporans = \App\Models\Laporan::latest()->get();
    return view('daftar-laporan', compact('laporans'));
})->middleware('admin');

Route::get('/admin/laporan/detail', function (\Illuminate\Http\Request $request) {
    $laporan = \App\Models\Laporan::findOrFail($request->query('id'));
    return view('detail-laporan-admin', compact('laporan'));
})->middleware('admin');

Route::post('/admin/laporan/{id}/status', function (\Illuminate\Http\Request $request, $id) {
    $data = $request->validate([
        'status' => 'required|in:Menunggu,Diproses,Selesai',
        'catatan' => 'nullable|string|max:5000',
    ]);

    $laporan = \App\Models\Laporan::findOrFail($id);

    $laporan->update([
        'status' => $data['status'],
        'catatan' => $data['catatan'] ?? null,
    ]);

    return redirect('/admin/laporan/detail?id=' . $id)
        ->with('success', 'Status dan catatan laporan berhasil disimpan.');
})->name('admin.laporan.status')->middleware('admin');

;
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');