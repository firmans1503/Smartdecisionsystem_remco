@extends('layouts.app')

@section('title', 'Riwayat Arsip Evaluasi')
@section('header', 'Arsip Hasil Evaluasi Pemasok')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Arsip MOORA</h2>
            <p class="text-gray-500 text-sm mt-1">Kumpulan hasil perhitungan yang telah disimpan secara permanen.</p>
        </div>
        <a href="{{ url('/laporan/evaluasi') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 shadow-sm font-bold text-sm transition-all">
            + Buat Evaluasi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-600 p-4 rounded-xl border border-emerald-200 font-bold text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 text-red-600 p-4 rounded-xl border border-red-200 font-bold text-sm">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 text-sm">
                        <th class="p-4 font-bold">Judul Arsip</th>
                        <th class="p-4 font-bold">Periode Transaksi</th>
                        <th class="p-4 font-bold text-center">Tgl Disimpan</th>
                        <th class="p-4 font-bold text-center">Jumlah Pemasok</th>
                        <th class="p-4 font-bold text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($arsip as $item)
                    <tr class="border-b hover:bg-slate-50 transition-colors">
                        <td class="p-4">
                            <h4 class="font-bold text-indigo-700">{{ $item->judul }}</h4>
                        </td>
                        <td class="p-4 text-sm text-gray-600 font-medium">
                            @if($item->start_date && $item->end_date)
                                {{ \Carbon\Carbon::parse($item->start_date)->format('d-m-Y') }} s/d {{ \Carbon\Carbon::parse($item->end_date)->format('d-m-Y') }}
                            @elseif($item->start_date)
                                Mulai {{ \Carbon\Carbon::parse($item->start_date)->format('d-m-Y') }}
                            @elseif($item->end_date)
                                S/d {{ \Carbon\Carbon::parse($item->end_date)->format('d-m-Y') }}
                            @else
                                Semua Waktu (Tanpa Filter)
                            @endif
                        </td>
                        <td class="p-4 text-center text-sm font-mono text-gray-500">
                            {{ $item->created_at->format('d-m-Y H:i') }}
                        </td>
                        <td class="p-4 text-center">
                            <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold border border-indigo-100">
                                {{ count($item->hasil_snapshot['hasil'] ?? []) }} Pemasok
                            </span>
                        </td>
                        <td class="p-4 text-center flex justify-center gap-2">
                            <a href="{{ url('/laporan/arsip/'.$item->id) }}" class="text-white bg-indigo-600 hover:bg-indigo-700 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors">Lihat Detail</a>
                            <form action="{{ url('/laporan/arsip/'.$item->id) }}" method="POST" onsubmit="return confirm('Hapus arsip ini permanen?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-white bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="font-medium">Belum ada arsip yang disimpan.</p>
                                <p class="text-xs mt-1">Gunakan fitur "Simpan Arsip" pada halaman Laporan Evaluasi.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($arsip->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $arsip->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
