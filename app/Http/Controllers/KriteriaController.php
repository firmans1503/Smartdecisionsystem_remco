<?php
namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::all();
        return view('admin.kriteria', compact('kriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|unique:kriteria,kode',
            'nama' => 'required|string',
            'bobot' => 'required|numeric',
            'jenis' => 'required|in:Benefit,Cost'
        ]);

        Kriteria::create($request->all());

        return redirect()->back()->with('success', 'Kriteria baru berhasil ditambahkan!');
    }

    public function update(Request $request)
    {
        $data = $request->input('kriteria'); // array of id => [bobot, jenis, nama, kode]

        foreach ($data as $id => $values) {
            Kriteria::where('id', $id)->update([
                'kode' => $values['kode'],
                'nama' => $values['nama'],
                'bobot' => $values['bobot'],
                'jenis' => $values['jenis']
            ]);
        }

        return redirect()->back()->with('success', 'Kriteria berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();

        return redirect()->back()->with('success', 'Kriteria berhasil dihapus!');
    }

    public function hitungROC()
    {
        $kriterias = Kriteria::orderBy('kode', 'asc')->get();
        $n = $kriterias->count();

        if ($n == 0) {
            return redirect()->back()->with('error', 'Tidak ada kriteria untuk dihitung.');
        }

        foreach ($kriterias as $index => $k) {
            $rank = $index + 1;
            $weight = 0;
            for ($i = $rank; $i <= $n; $i++) {
                $weight += (1 / $i);
            }
            $weight = $weight / $n;
            
            $k->update(['bobot' => round($weight, 2)]);
        }

        return redirect()->back()->with('success', 'Bobot berhasil dihitung ulang secara otomatis menggunakan rumus ROC (Rank Order Centroid)!');
    }
}
