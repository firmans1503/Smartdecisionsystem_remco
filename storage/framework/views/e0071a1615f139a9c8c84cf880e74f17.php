<?php $__env->startSection('title', 'Riwayat Transaksi'); ?>
<?php $__env->startSection('header', 'Riwayat Transaksi Harian'); ?>

<?php $__env->startSection('sidebar-menu'); ?>
    <a href="<?php echo e(url('/timbangan/dashboard')); ?>" class="block py-2 px-4 rounded hover:bg-slate-800 transition">Dashboard</a>
    <a href="<?php echo e(url('/timbangan/input')); ?>" class="block py-2 px-4 rounded hover:bg-slate-800 transition">Input Transaksi</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* Styling Pagination Laravel - Force White/Blue Theme */
    nav[role="navigation"] .hidden.sm\:flex-1.sm\:flex {
        background: transparent !important;
    }
    nav[role="navigation"] .relative.z-0.inline-flex {
        box-shadow: none !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 0.5rem !important;
        overflow: hidden !important;
        background: white !important;
    }
    nav[role="navigation"] .relative.z-0.inline-flex > * {
        background-color: white !important;
        color: #2563eb !important; /* Modern Blue */
        border-right: 1px solid #e5e7eb !important;
        padding: 0.5rem 1rem !important;
        font-weight: 600 !important;
    }
    nav[role="navigation"] .relative.z-0.inline-flex > *:last-child {
        border-right: none !important;
    }
    nav[role="navigation"] .relative.z-0.inline-flex span[aria-current="page"] span {
        background-color: #2563eb !important; /* Active Page */
        color: white !important;
        border-color: #2563eb !important;
    }
    nav[role="navigation"] .relative.z-0.inline-flex a:hover {
        background-color: #eff6ff !important;
        color: #1d4ed8 !important;
    }
    /* Info Text */
    nav[role="navigation"] p.text-sm.text-gray-700 {
        color: #6b7280 !important;
    }
    nav[role="navigation"] p.text-sm.text-gray-700 span {
        color: #2563eb !important;
        font-weight: 800 !important;
    }
</style>
<div class="bg-white rounded-xl shadow-sm border p-6">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <h3 class="font-bold text-lg">Data Transaksi Bulan Ini</h3>
        
        <div class="flex gap-2 w-full md:w-auto">
            <!-- Form Search -->
            <form action="<?php echo e(url('/timbangan/riwayat')); ?>" method="GET" class="relative flex-1 md:w-64">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari pemasok..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </form>
            
            <?php if(auth()->user()->role === 'timbangan' || auth()->user()->role === 'admin'): ?>
            <a href="<?php echo e(url('/timbangan/input')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-bold whitespace-nowrap flex items-center">
                + Tambah Transaksi
            </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse mb-4">
            <thead>
                <tr class="bg-gray-50 border-b">
                    <th class="p-3 text-sm font-semibold text-gray-600">Tanggal</th>
                    <th class="p-3 text-sm font-semibold text-gray-600">Nama Pemasok</th>
                    <th class="p-3 text-sm font-semibold text-gray-600">Jenis</th>
                    <th class="p-3 text-sm font-semibold text-gray-600 text-right">Berat (kg)</th>
                    <th class="p-3 text-sm font-semibold text-gray-600 text-right">Potongan</th>
                    <?php if(auth()->user()->role === 'timbangan' || auth()->user()->role === 'admin'): ?>
                    <th class="p-3 text-sm font-semibold text-gray-600 text-center">Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $transaksis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 text-sm font-mono text-gray-500"><?php echo e(\Carbon\Carbon::parse($t->tanggal)->format('d-m-Y')); ?></td>
                    <td class="p-3 text-sm font-medium text-blue-600"><?php echo e($t->pemasok->nama ?? '-'); ?></td>
                    <td class="p-3 text-sm">
                        <span class="px-2 py-1 text-xs rounded-full <?php echo e($t->jenis == 'Kering' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                            <?php echo e($t->jenis); ?>

                        </span>
                    </td>
                    <td class="p-3 text-sm text-right font-bold"><?php echo e(number_format($t->jumlah * 1000, 0, ',', '.')); ?> kg</td>
                    <td class="p-3 text-sm text-right text-red-600"><?php echo e((float) $t->potongan == (int) $t->potongan ? number_format($t->potongan, 0, ',', '.') : rtrim(rtrim(number_format($t->potongan, 2, ',', '.'), '0'), ',')); ?>%</td>
                    <?php if(auth()->user()->role === 'timbangan' || auth()->user()->role === 'admin'): ?>
                    <td class="p-3 text-sm flex justify-center gap-2">
                        <a href="<?php echo e(url('/timbangan/edit/'.$t->id)); ?>" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 px-2 py-1 rounded text-xs font-semibold">Edit</a>
                        <form action="<?php echo e(url('/timbangan/hapus/'.$t->id)); ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');" class="inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 px-2 py-1 rounded text-xs font-semibold">Hapus</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">Belum ada transaksi atau tidak ditemukan.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <!-- Pagination Links -->
        <div class="mt-4">
            <?php echo e($transaksis->withQueryString()->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/timbangan/transaksi.blade.php ENDPATH**/ ?>