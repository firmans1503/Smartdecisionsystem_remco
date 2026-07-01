<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pemasok;
use Illuminate\Http\Request;

class AdminTransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('pemasok', 'user')->orderBy('tanggal', 'desc');

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('pemasok', function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%');
            });
        }

        $transaksis = $query->paginate(15);
        $pemasoks   = Pemasok::all();
        return view('admin.transaksi', compact('transaksis', 'pemasoks'));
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

        return redirect()->back()->with('success', 'Transaksi berhasil ditambahkan');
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

        return redirect()->back()->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus');
    }
}
