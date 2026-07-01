<?php $__env->startSection('title', 'Dashboard Kepala Pembelian'); ?>
<?php $__env->startSection('header', 'Monitoring & Rekapitulasi Pemasok'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">


    
    <div class="bg-white rounded-xl shadow-sm border p-4">
        <form method="GET" action="<?php echo e(url('/pembelian')); ?>" class="flex flex-col md:flex-row items-end gap-4">
            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="<?php echo e($startDate); ?>" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="<?php echo e($endDate); ?>" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 font-bold text-sm shadow-md transition-all">
                    Filter Data
                </button>
                <a href="<?php echo e(url('/pembelian')); ?>" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg hover:bg-gray-200 font-bold text-sm transition-all">
                    Reset
                </a>
            </div>
        </form>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="bg-white rounded-xl shadow-sm border p-5 border-l-4 border-emerald-500">
            <p class="text-xs text-gray-400 uppercase font-bold tracking-widest">Total Pemasok</p>
            <h4 class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo e($totalPemasok); ?></h4>
            <p class="text-xs text-emerald-600 mt-1">Telah dievaluasi bulan ini</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-5 border-l-4 border-blue-500">
            <p class="text-xs text-gray-400 uppercase font-bold tracking-widest">Total Transaksi</p>
            <h4 class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo e(number_format($totalTransaksi, 0, ',', '.')); ?></h4>
            <p class="text-xs text-blue-600 mt-1">Data pengiriman tercatat</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-5 border-l-4 border-indigo-500">
            <p class="text-xs text-gray-400 uppercase font-bold tracking-widest">Total Tonase</p>
            <h4 class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo e(number_format($totalTonase, 3, ',', '.')); ?></h4>
            <p class="text-xs text-indigo-600 mt-1">Ton total diterima</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-5 border-l-4 border-green-500">
            <p class="text-xs text-gray-400 uppercase font-bold tracking-widest">Pemasok Diterima</p>
            <h4 class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo e($countDiterima); ?></h4>
            <p class="text-xs text-green-600 mt-1">Memenuhi kriteria evaluasi</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        
        <div class="md:col-span-1 bg-white rounded-xl shadow-sm border p-5">
            <h3 class="font-bold text-gray-800 mb-4">🏆 Top 5 Pemasok Terbaik</h3>
            <div class="space-y-3">
                <?php $__currentLoopData = $top5; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0
                        <?php echo e($i == 0 ? 'bg-yellow-400 text-white' : ($i == 1 ? 'bg-slate-400 text-white' : ($i == 2 ? 'bg-orange-400 text-white' : 'bg-gray-100 text-gray-600'))); ?>">
                        <?php echo e($i + 1); ?>

                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-800 text-sm truncate"><?php echo e(ucwords($p['nama'])); ?></p>
                        <p class="text-xs text-gray-400 truncate"><?php echo e(ucwords($p['daerah'])); ?></p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="font-mono font-bold text-indigo-600 text-xs"><?php echo e(number_format($p['yi'], 4, ',', '.')); ?></p>
                        <p class="text-xs text-green-600 font-semibold"><?php echo e($p['c2']); ?>x kirim</p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <a href="<?php echo e(url('/laporan/evaluasi')); ?>" class="mt-4 block text-center text-sm text-indigo-600 hover:underline font-semibold">
                Lihat Semua Perankingan →
            </a>
        </div>

        
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border p-5">
            <h3 class="font-bold text-gray-800 mb-4">📊 Grafik Nilai Yi — Top 10 Pemasok</h3>
            <?php
                $maxYi = count($chartData) > 0 ? max(array_column($chartData, 'yi')) : 1;
            ?>
            <div class="space-y-2">
                <?php $__currentLoopData = $chartData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $pct = $maxYi > 0 ? ($p['yi'] / $maxYi) * 100 : 0; ?>
                <div class="flex items-center gap-2 text-sm">
                    <span class="w-4 text-right text-gray-400 text-xs flex-shrink-0"><?php echo e($i+1); ?></span>
                    <span class="w-28 truncate text-gray-700 font-medium flex-shrink-0 text-xs"><?php echo e(ucwords($p['nama'])); ?></span>
                    <div class="flex-1 bg-gray-100 rounded-full h-5 overflow-hidden">
                        <div class="h-5 rounded-full flex items-center justify-end pr-2 transition-all duration-700
                            <?php echo e($i < 3 ? 'bg-gradient-to-r from-emerald-500 to-green-400' : 'bg-gradient-to-r from-indigo-500 to-blue-400'); ?>"
                            style="width: <?php echo e(number_format($pct, 2)); ?>%">
                        </div>
                    </div>
                    <span class="w-16 text-right font-mono text-xs text-indigo-700 font-bold flex-shrink-0"><?php echo e(number_format($p['yi'], 4, ',', '.')); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-sm border p-5">
        <h3 class="font-bold text-gray-800 mb-4">📋 Distribusi Status Pemasok</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-green-50 rounded-xl p-4 border border-green-100 text-center">
                <p class="text-4xl font-extrabold text-green-700"><?php echo e($countDiterima); ?></p>
                <p class="text-sm font-semibold text-green-800 mt-1">✔ Pemasok Diterima</p>
                <p class="text-xs text-gray-400 mt-1">Peringkat 1 – 100</p>
            </div>
            <div class="bg-red-50 rounded-xl p-4 border border-red-100 text-center">
                <p class="text-4xl font-extrabold text-red-700"><?php echo e($countTidak); ?></p>
                <p class="text-sm font-semibold text-red-800 mt-1">✘ Tidak Dipertimbangkan</p>
                <p class="text-xs text-gray-400 mt-1">Peringkat > 100</p>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/pembelian/index.blade.php ENDPATH**/ ?>