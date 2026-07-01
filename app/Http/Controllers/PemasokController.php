<?php

namespace App\Http\Controllers;

use App\Models\Pemasok;
use Illuminate\Http\Request;

class PemasokController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemasok::query();
        
        if ($request->has('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('asal_daerah', 'like', '%' . $request->search . '%');
        }

        $pemasoks = $query->orderBy('id', 'asc')->paginate(10);
        
        $view = auth()->user()->role === 'admin' ? 'admin.pemasok' : 'timbangan.pemasok';
        return view($view, compact('pemasoks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'asal_daerah' => 'required|string|max:255',
            'no_telp' => 'nullable|string|max:20'
        ]);

        Pemasok::create($request->all());

        return redirect()->back()->with('success', 'Pemasok berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $pemasok = Pemasok::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'asal_daerah' => 'required|string|max:255',
            'no_telp' => 'nullable|string|max:20'
        ]);

        $pemasok->update($request->all());

        return redirect()->back()->with('success', 'Data pemasok berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pemasok = Pemasok::findOrFail($id);
        $pemasok->delete();

        return redirect()->back()->with('success', 'Pemasok berhasil dihapus!');
    }
}
