<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

// 1. Halaman Login (Akses Pertama Kali)
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') return redirect('/admin');
        if ($role === 'timbangan') return redirect('/timbangan/dashboard');
        if ($role === 'pembelian') return redirect('/pembelian');
        if ($role === 'pimpinan') return redirect('/pimpinan');
    }
    return view('auth.login');
})->name('login');

Route::get('/login', function() {
    return redirect('/');
});
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\PemasokController;
use App\Http\Controllers\TransaksiController;

Route::middleware('auth')->group(function () {
    // 2. Role Admin
    Route::get('/admin', function () {
        $totalUser = \App\Models\User::count();
        $totalPemasok = \App\Models\Pemasok::count();
        $totalKriteria = \App\Models\Kriteria::count();
        $totalTransaksi = \App\Models\Transaksi::count();
        
        // Data untuk grafik distribusi role
        $roleStats = \App\Models\User::select('role', \DB::raw('count(*) as total'))
            ->groupBy('role')
            ->get();

        // Data Pemasok per Daerah
        $pemasokDaerah = \App\Models\Pemasok::select('asal_daerah', \DB::raw('count(*) as total'))
            ->groupBy('asal_daerah')
            ->get();

        // Data Transaksi per Bulan
        $transaksiBulan = \App\Models\Transaksi::select(\DB::raw('YEAR(tanggal) as tahun'), \DB::raw('MONTH(tanggal) as bulan'), \DB::raw('count(*) as total'))
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        return view('admin.index', compact('totalUser', 'totalPemasok', 'totalKriteria', 'totalTransaksi', 'roleStats', 'pemasokDaerah', 'transaksiBulan'));
    });
    Route::get('/admin/pemasok', [PemasokController::class, 'index']);
    Route::post('/admin/pemasok', [PemasokController::class, 'store']);
    Route::put('/admin/pemasok/{id}', [PemasokController::class, 'update']);
    Route::delete('/admin/pemasok/{id}', [PemasokController::class, 'destroy']);

    Route::get('/admin/users', [\App\Http\Controllers\UserController::class, 'index']);
    Route::post('/admin/users', [\App\Http\Controllers\UserController::class, 'store']);
    Route::put('/admin/users/{id}', [\App\Http\Controllers\UserController::class, 'update']);
    Route::delete('/admin/users/{id}', [\App\Http\Controllers\UserController::class, 'destroy']);

    Route::get('/admin/transaksi', [\App\Http\Controllers\AdminTransaksiController::class, 'index']);
    Route::post('/admin/transaksi', [\App\Http\Controllers\AdminTransaksiController::class, 'store']);
    Route::put('/admin/transaksi/{id}', [\App\Http\Controllers\AdminTransaksiController::class, 'update']);
    Route::delete('/admin/transaksi/{id}', [\App\Http\Controllers\AdminTransaksiController::class, 'destroy']);

    Route::get('/admin/kriteria', [\App\Http\Controllers\KriteriaController::class, 'index']);
    Route::post('/admin/kriteria', [\App\Http\Controllers\KriteriaController::class, 'store']);
    Route::post('/admin/kriteria/update', [\App\Http\Controllers\KriteriaController::class, 'update']);
    Route::post('/admin/kriteria/roc', [\App\Http\Controllers\KriteriaController::class, 'hitungROC']);
    Route::delete('/admin/kriteria/{id}', [\App\Http\Controllers\KriteriaController::class, 'destroy']);

    // 3. Role Juru Timbang
    Route::group(['prefix' => 'timbangan'], function() {
        Route::get('/dashboard', [TransaksiController::class, 'dashboard']);
        Route::get('/riwayat', [TransaksiController::class, 'index']);
        Route::get('/input', [TransaksiController::class, 'create']);
        Route::post('/input', [TransaksiController::class, 'store']);
        Route::get('/edit/{id}', [TransaksiController::class, 'edit']);
        Route::put('/update/{id}', [TransaksiController::class, 'update']);
        Route::delete('/hapus/{id}', [TransaksiController::class, 'destroy']);
        Route::get('/pemasok', [PemasokController::class, 'index']); // Gunakan controller yang sama
    });

    // Laporan Evaluasi Pemasok (Bisa diakses Pembelian & Pimpinan)
    Route::get('/laporan/evaluasi', [\App\Http\Controllers\LaporanController::class, 'moora']);
    Route::get('/laporan/evaluasi/excel', [\App\Http\Controllers\LaporanController::class, 'exportExcel']);

    // Arsip MOORA
    Route::get('/laporan/arsip', [\App\Http\Controllers\PerhitunganMooraController::class, 'index']);
    Route::post('/laporan/arsip', [\App\Http\Controllers\PerhitunganMooraController::class, 'store']);
    Route::get('/laporan/arsip/{id}', [\App\Http\Controllers\PerhitunganMooraController::class, 'show']);
    Route::delete('/laporan/arsip/{id}', [\App\Http\Controllers\PerhitunganMooraController::class, 'destroy']);

    // 4. Role Kepala Pembelian
    Route::get('/pembelian', [\App\Http\Controllers\LaporanController::class, 'dashboard']);

    // 5. Role Pimpinan
    Route::get('/pimpinan', [\App\Http\Controllers\LaporanController::class, 'dashboard']);
});