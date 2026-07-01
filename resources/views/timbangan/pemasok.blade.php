@extends('layouts.app')

@section('title', 'Data Pemasok')
@section('header', 'Informasi Mitra Pemasok')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center bg-slate-50 gap-4">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Daftar Pemasok</h3>
            <p class="text-xs text-gray-500">Gunakan daftar ini untuk verifikasi nama pemasok sebelum input transaksi.</p>
        </div>
        
        <form action="{{ url('/timbangan/pemasok') }}" method="GET" class="relative w-full md:w-64">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/daerah..." 
                class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest font-black border-b">
                    <th class="p-4">No.</th>
                    <th class="p-4">Nama Pemasok</th>
                    <th class="p-4">Asal Daerah</th>
                    <th class="p-4">No Telepon</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pemasoks as $p)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-4 text-xs font-mono text-gray-400">{{ $pemasoks->firstItem() + $loop->index }}</td>
                    <td class="p-4">
                        <span class="font-bold text-gray-800 text-sm capitalize">{{ $p->nama }}</span>
                    </td>
                    <td class="p-4 text-sm text-gray-600 capitalize">{{ $p->asal_daerah }}</td>
                    <td class="p-4 text-sm text-gray-500 font-mono">{{ $p->no_telp ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-10 text-center text-gray-400 italic">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pemasoks->hasPages())
    <div class="p-4 border-t border-gray-100 bg-slate-50">
        {{ $pemasoks->links() }}
    </div>
    @endif
</div>
@endsection
