<?php

namespace App\Http\Controllers;

use App\Models\PerhitunganMoora;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class PerhitunganMooraController extends Controller
{
    public function index()
    {
        $arsip = PerhitunganMoora::orderBy('created_at', 'desc')->paginate(10);
        return view('pembelian.arsip_index', compact('arsip'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date'
        ]);

        $laporanCtrl = app(LaporanController::class);
        $mooraData = $laporanCtrl->hitungMoora($request->start_date, $request->end_date);

        if (empty($mooraData['hasil'])) {
            return redirect()->back()->with('error', 'Tidak ada data transaksi untuk diarsipkan pada periode tersebut.');
        }

        $kriteriaSnapshot = [
            'bobot' => $mooraData['bobot'],
            'kriteria_detail' => Kriteria::all()->toArray()
        ];

        PerhitunganMoora::create([
            'judul' => $request->judul,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'kriteria_snapshot' => $kriteriaSnapshot,
            'hasil_snapshot' => [
                'hasil' => $mooraData['hasil'],
                'pembagi' => $mooraData['pembagi']
            ],
        ]);

        return redirect('/laporan/arsip')->with('success', 'Arsip MOORA berhasil disimpan!');
    }

    public function show($id)
    {
        $arsip = PerhitunganMoora::findOrFail($id);
        
        $semua = $arsip->hasil_snapshot['hasil'];
        $pembagi = $arsip->hasil_snapshot['pembagi'];
        $bobot = $arsip->kriteria_snapshot['bobot'];

        $matriks = array_column($semua, null, 'id');
        $hasil_akhir_tab = $semua;

        $total = count($semua);
        $items = $semua; // Tampilkan semua tanpa pagination karena ini arsip
        $page = 1;
        $lastPage = 1;

        return view('pembelian.arsip_show', compact(
            'arsip', 'items', 'page', 'lastPage', 'total',
            'matriks', 'hasil_akhir_tab',
            'pembagi', 'bobot'
        ));
    }

    public function destroy($id)
    {
        $arsip = PerhitunganMoora::findOrFail($id);
        $arsip->delete();

        return redirect()->back()->with('success', 'Arsip berhasil dihapus!');
    }
}
