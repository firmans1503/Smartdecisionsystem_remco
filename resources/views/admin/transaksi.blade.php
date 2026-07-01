@extends('layouts.app')

@section('title', 'Data Transaksi')
@section('header', 'Manajemen Transaksi Harian')

@section('content')
<div class="space-y-6">
    {{-- Notifikasi --}}
    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm">
        <p class="text-sm font-bold text-emerald-800">{{ session('success') }}</p>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center bg-slate-50 gap-4">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Log Transaksi Masuk</h3>
                <p class="text-xs text-gray-500">Admin dapat memantau, memperbaiki, atau menghapus riwayat transaksi.</p>
            </div>
            
            <div class="flex items-center gap-3 w-full md:w-auto">
                <form action="{{ url('/admin/transaksi') }}" method="GET" class="relative flex-1 md:w-64">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pemasok..." 
                        class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </form>
                
                <button onclick="openModal('addTransaksiModal')" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 font-bold text-sm shadow-md transition-all flex items-center gap-2 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Input Transaksi
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest font-black border-b">
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Pemasok</th>
                        <th class="p-4">Jenis</th>
                        <th class="p-4 text-right">Berat (kg)</th>
                        <th class="p-4 text-right">Potongan</th>
                        <th class="p-4">Oleh</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transaksis as $t)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4 text-sm font-medium text-gray-600">
                            {{ \Carbon\Carbon::parse($t->tanggal)->format('d-m-Y') }}
                        </td>
                        <td class="p-4">
                            <span class="font-bold text-indigo-600 text-sm capitalize">{{ $t->pemasok->nama ?? '-' }}</span>
                        </td>
                        <td class="p-4 text-sm">
                            <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase {{ $t->jenis == 'Kering' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $t->jenis }}
                            </span>
                        </td>
                        <td class="p-4 text-sm text-right font-bold text-gray-800">
                            {{ number_format($t->jumlah * 1000, 0, ',', '.') }} kg
                        </td>
                        <td class="p-4 text-sm text-right font-bold text-red-500">
                            {{ (float) $t->potongan == (int) $t->potongan ? number_format($t->potongan, 0, ',', '.') : rtrim(rtrim(number_format($t->potongan, 2, ',', '.'), '0'), ',') }}%
                        </td>
                        <td class="p-4 text-[10px] text-gray-400 font-bold uppercase">
                            {{ $t->user->name ?? 'System' }}
                        </td>
                        <td class="p-4">
                            <div class="flex justify-center gap-2">
                                <button onclick="editTransaksi({{ json_encode($t) }})" class="p-1.5 text-indigo-600 hover:bg-indigo-50 rounded-lg border border-indigo-100 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form action="{{ url('/admin/transaksi/' . $t->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini? Ini akan mengubah hasil pemeringkatan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg border border-red-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-10 text-center text-gray-400 italic">Tidak ada transaksi ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transaksis->hasPages())
        <div class="p-4 border-t border-gray-100 bg-slate-50">
            {{ $transaksis->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Add Modal --}}
<div id="addTransaksiModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeModal('addTransaksiModal')"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="bg-indigo-600 p-4 text-white flex justify-between items-center">
                <h3 class="font-bold">Input Transaksi Baru (Admin)</h3>
                <button onclick="closeModal('addTransaksiModal')" class="text-white/80 hover:text-white">✕</button>
            </div>
            <form action="{{ url('/admin/transaksi') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal</label>
                        <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}" class="w-full border-gray-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Jenis Karet</label>
                        <select name="jenis" required class="w-full border-gray-300 rounded-lg text-sm">
                            <option value="Kering">Kering</option>
                            <option value="Basah">Basah</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Pilih Pemasok</label>
                    <select name="pemasok_id" required class="w-full border-gray-300 rounded-lg text-sm select2">
                        @foreach($pemasoks as $p)
                        <option value="{{ $p->id }}">{{ strtoupper($p->nama) }} - {{ $p->asal_daerah }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Berat Bersih (kg)</label>
                        <input type="number" step="1" name="jumlah" required class="w-full border-gray-300 rounded-lg text-sm font-bold" placeholder="Masukkan berat dalam kg">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Potongan (%)</label>
                        <input type="number" step="0.01" name="potongan" required class="w-full border-gray-300 rounded-lg text-sm font-bold">
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-bold hover:bg-indigo-700 transition-all shadow-lg">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editTransaksiModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeModal('editTransaksiModal')"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="bg-indigo-600 p-4 text-white flex justify-between items-center">
                <h3 class="font-bold">Perbaiki Data Transaksi</h3>
                <button onclick="closeModal('editTransaksiModal')" class="text-white/80 hover:text-white">✕</button>
            </div>
            <form id="editForm" method="POST" class="p-6 space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal</label>
                        <input type="date" name="tanggal" id="edit_tanggal" required class="w-full border-gray-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Jenis Karet</label>
                        <select name="jenis" id="edit_jenis" required class="w-full border-gray-300 rounded-lg text-sm">
                            <option value="Kering">Kering</option>
                            <option value="Basah">Basah</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Pilih Pemasok</label>
                    <select name="pemasok_id" id="edit_pemasok_id" required class="w-full border-gray-300 rounded-lg text-sm">
                        @foreach($pemasoks as $p)
                        <option value="{{ $p->id }}">{{ strtoupper($p->nama) }} - {{ $p->asal_daerah }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Berat Bersih (kg)</label>
                        <input type="number" step="1" name="jumlah" id="edit_jumlah" required class="w-full border-gray-300 rounded-lg text-sm font-bold" placeholder="Masukkan berat dalam kg">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Potongan (%)</label>
                        <input type="number" step="0.01" name="potongan" id="edit_potongan" required class="w-full border-gray-300 rounded-lg text-sm font-bold">
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-bold hover:bg-indigo-700 transition-all shadow-lg">
                        Update Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    function editTransaksi(data) {
        document.getElementById('editForm').action = "{{ url('/admin/transaksi') }}/" + data.id;
        document.getElementById('edit_tanggal').value = data.tanggal;
        document.getElementById('edit_pemasok_id').value = data.pemasok_id;
        document.getElementById('edit_jenis').value = data.jenis;
        document.getElementById('edit_jumlah').value = data.jumlah * 1000;
        document.getElementById('edit_potongan').value = data.potongan;
        openModal('editTransaksiModal');
    }
</script>
@endsection
