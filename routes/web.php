
<?php

use App\Services\GeminiService;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Publik
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Autentikasi Mahasiswa
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Area Mahasiswa
|--------------------------------------------------------------------------
*/

Route::middleware('mahasiswa')->group(function () {

    Route::get('/laporan/{id}/bukti', [LaporanController::class, 'bukti'])
        ->name('laporan.bukti');

    Route::get('/dashboard', function () {
        $laporans = Laporan::where('user_id', Auth::id())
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
    })->name('dashboard');

    Route::get('/buat-laporan', function () {
        return view('buat-laporan');
    })->name('laporan.create');

    /*
    |--------------------------------------------------------------------------
    | Analisis AI Gabungan
    |--------------------------------------------------------------------------
    */

    Route::post('/laporan/analisis-ai', function (Request $request, GeminiService $gemini) {

        $data = $request->validate([
            'deskripsi' => 'required|string|min:10|max:5000',
        ]);

        $kategoriTersedia = [
            'Fasilitas Kampus',
            'Akademik',
            'Kebersihan',
            'Pelayanan Administrasi',
            'Teknologi dan Sistem Informasi',
            'Lainnya',
        ];

        $prioritasTersedia = [
            'Rendah',
            'Sedang',
            'Tinggi',
        ];

        $unitTersedia = [
            'Sarana dan Prasarana',
            'Akademik',
            'Teknologi Informasi',
            'Administrasi',
            'Kebersihan dan Lingkungan',
        ];

        try {
            $hasil = $gemini->analyzeReport(
                $data['deskripsi'],
                $kategoriTersedia,
                $prioritasTersedia,
                $unitTersedia
            );

            return response()->json($hasil);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'AI gagal menganalisis laporan. Silakan coba lagi.',
            ], 503);
        }
    })->name('laporan.analisis-ai');

    Route::get('/riwayat', [LaporanController::class, 'index'])
        ->name('riwayat');

    Route::post('/laporan/{id}/batalkan', function ($id) {
        $laporan = Laporan::where('user_id', Auth::id())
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
    })->name('laporan.batalkan');
});

// Catatan: route ini sebelumnya memang tanpa middleware 'auth', dibiarkan apa adanya.
Route::post('/laporan', [LaporanController::class, 'store'])
    ->middleware('mahasiswa')
    ->name('laporan.store');

/*
|--------------------------------------------------------------------------
| Autentikasi Admin
|--------------------------------------------------------------------------
*/

Route::get('/login-admin', function () {
    return view('login-admin');
})->name('login-admin');

Route::post('/login-admin', [AuthController::class, 'loginAdmin'])
    ->name('login-admin.process');

Route::post('/logout-admin', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login-admin');
})->name('logout-admin');

/*
|--------------------------------------------------------------------------
| Area Admin
|--------------------------------------------------------------------------
*/

Route::middleware('admin')->group(function () {

    Route::get('/admin/laporan/{id}/bukti', [LaporanController::class, 'bukti'])
        ->name('admin.laporan.bukti');

    Route::get('/dashboard-admin', function () {
        $totalLaporan = Laporan::count();
        $laporanBaru = Laporan::where('status', 'Menunggu')->count();
        $laporanDiproses = Laporan::where('status', 'Diproses')->count();
        $laporanSelesai = Laporan::where('status', 'Selesai')->count();

        $laporanTerbaru = Laporan::latest()
            ->take(5)
            ->get();

        return view('dashboard-admin', compact(
            'totalLaporan',
            'laporanBaru',
            'laporanDiproses',
            'laporanSelesai',
            'laporanTerbaru'
        ));
    })->name('dashboard-admin');

    Route::get('/admin/laporan', function () {
        $laporans = Laporan::latest()->get();

        return view('daftar-laporan', compact('laporans'));
    })->name('admin.laporan.index');

    Route::get('/admin/laporan/detail', function (Request $request) {
        $laporan = Laporan::findOrFail($request->query('id'));

        return view('detail-laporan-admin', compact('laporan'));
    })->name('admin.laporan.detail');

    Route::post('/admin/laporan/{id}/status', function (Request $request, $id) {
        $data = $request->validate([
            'status' => 'required|in:Menunggu,Diproses,Selesai',
            'catatan' => 'nullable|string|max:5000',
        ]);

        $laporan = Laporan::findOrFail($id);

        $laporan->update([
            'status' => $data['status'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        return redirect('/admin/laporan/detail?id=' . $id)
            ->with('success', 'Status dan catatan laporan berhasil disimpan.');
    })->name('admin.laporan.status');
});
