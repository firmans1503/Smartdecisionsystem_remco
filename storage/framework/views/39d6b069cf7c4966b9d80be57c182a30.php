<?php $__env->startSection('title', 'Data Pemasok'); ?>
<?php $__env->startSection('header', 'Informasi Mitra Pemasok'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center bg-slate-50 gap-4">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Daftar Pemasok</h3>
            <p class="text-xs text-gray-500">Gunakan daftar ini untuk verifikasi nama pemasok sebelum input transaksi.</p>
        </div>
        
        <form action="<?php echo e(url('/timbangan/pemasok')); ?>" method="GET" class="relative w-full md:w-64">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama/daerah..." 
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
                <?php $__empty_1 = true; $__currentLoopData = $pemasoks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-4 text-xs font-mono text-gray-400"><?php echo e($pemasoks->firstItem() + $loop->index); ?></td>
                    <td class="p-4">
                        <span class="font-bold text-gray-800 text-sm capitalize"><?php echo e($p->nama); ?></span>
                    </td>
                    <td class="p-4 text-sm text-gray-600 capitalize"><?php echo e($p->asal_daerah); ?></td>
                    <td class="p-4 text-sm text-gray-500 font-mono"><?php echo e($p->no_telp ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="p-10 text-center text-gray-400 italic">Data tidak ditemukan.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($pemasoks->hasPages()): ?>
    <div class="p-4 border-t border-gray-100 bg-slate-50">
        <?php echo e($pemasoks->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/timbangan/pemasok.blade.php ENDPATH**/ ?>