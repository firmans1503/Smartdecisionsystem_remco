<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pemasok;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function dashboard(Request $request)
    {
        $startDate = $request->input('start_date', date('Y-m-d'));
        $endDate   = $request->input('end_date', date('Y-m-d'));

        $transaksiFilter = Transaksi::whereBetween('tanggal', [$startDate, $endDate]);
        
        $transaksiHitung = $transaksiFilter->count();
        $tonaseHitung    = $transaksiFilter->sum('jumlah');
        $totalPemasok    = Pemasok::count();
        
        // Selalu tampilkan 5 transaksi terakhir yang masuk ke sistem (tanpa filter tanggal)
        $recentTransactions = Transaksi::with('pemasok')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Transaksi per hari (7 hari terakhir) untuk chart
        $transaksiPerHari = Transaksi::selectRaw('DATE(tanggal) as tanggal_hari, COUNT(*) as total, SUM(jumlah) as total_tonase')
            ->where('tanggal', '>=', now()->subDays(6)->toDateString())
            ->groupBy('tanggal_hari')
            ->orderBy('tanggal_hari')
            ->get();

        // Distribusi jenis (Kering vs Basah)
        $distribusiJenis = Transaksi::selectRaw('jenis, COUNT(*) as total')
            ->groupBy('jenis')
            ->get();

        return view('timbangan.index', compact(
            'transaksiHitung', 'tonaseHitung', 'totalPemasok',
            'recentTransactions', 'startDate', 'endDate',
            'transaksiPerHari', 'distribusiJenis'
        ));
    }

    public function index(Request $request)
    {
        $query = Transaksi::with('pemasok', 'user')->orderBy('tanggal', 'desc');

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('pemasok', function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%');
            });
        }

        $transaksis = $query->paginate(10);
        return view('timbangan.transaksi', compact('transaksis'));
    }

    public function create()
    {
        $pemasoks = Pemasok::all();
        return view('timbangan.create', compact('pemasoks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'pemasok_id' => 'required|exists:pemasok,id',
            'jenis' => 'required|in:Kering,Basah',
            'jumlah' => 'required|numeric|min:0',
            'potongan' => 'required|numeric|min:0',
        ]);

        Transaksi::create([
            'tanggal' => $request->tanggal,
            'pemasok_id' => $request->pemasok_id,
            'jenis' => $request->jenis,
            'jumlah' => $request->jumlah / 1000,
            'potongan' => $request->potongan,
            'user_id' => auth()->id(),
        ]);

        return redirect('/timbangan/riwayat')->with('success', 'Transaksi berhasil diproses');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $pemasoks = Pemasok::all();
        return view('timbangan.edit', compact('transaksi', 'pemasoks'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'pemasok_id' => 'required|exists:pemasok,id',
            'jenis' => 'required|in:Kering,Basah',
            'jumlah' => 'required|numeric|min:0',
            'potongan' => 'required|numeric|min:0',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'tanggal' => $request->tanggal,
            'pemasok_id' => $request->pemasok_id,
            'jenis' => $request->jenis,
            'jumlah' => $request->jumlah / 1000,
            'potongan' => $request->potongan,
        ]);

        return redirect('/timbangan/dashboard')->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect('/timbangan/riwayat')->with('success', 'Transaksi berhasil diproses');
    }
}
