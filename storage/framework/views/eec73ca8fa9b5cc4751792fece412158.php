<?php $__env->startSection('title', 'Dashboard Pimpinan'); ?>
<?php $__env->startSection('header', 'Laporan Keputusan Pimpinan'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
        <div class="relative z-10">
            <h2 class="text-2xl font-extrabold">Selamat Datang, Pimpinan 👋</h2>
            <p class="text-indigo-200 mt-1 text-sm">Dashboard ini menampilkan hasil pemeringkatan pemasok secara real-time menggunakan algoritma MOORA.</p>
            <a href="<?php echo e(url('/laporan/evaluasi')); ?>"
               class="mt-4 inline-block bg-white text-indigo-700 font-bold text-sm px-4 py-2 rounded-lg hover:bg-indigo-50 transition shadow-md">
                Lihat Laporan Lengkap →
            </a>
        </div>
        <div class="absolute right-0 top-0 opacity-10 -mr-10 -mt-10">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
        </div>
    </div>


    
    <div class="bg-white rounded-xl shadow-sm border p-4">
        <form method="GET" action="<?php echo e(url('/pimpinan')); ?>" class="flex flex-col md:flex-row items-end gap-4">
            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Periode Mulai</label>
                    <input type="date" name="start_date" value="<?php echo e($startDate); ?>" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Periode Selesai</label>
                    <input type="date" name="end_date" value="<?php echo e($endDate); ?>" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 font-bold text-sm shadow-md transition-all">
                    Terapkan Filter
                </button>
                <a href="<?php echo e(url('/pimpinan')); ?>" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg hover:bg-gray-200 font-bold text-sm transition-all">
                    Reset
                </a>
            </div>
        </form>
    </div>

    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        <div class="bg-white rounded-xl shadow-sm border p-5 border-t-4 border-indigo-500">
            <p class="text-xs text-gray-400 uppercase font-bold">Total Pemasok</p>
            <h4 class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo e($totalPemasok); ?></h4>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-5 border-t-4 border-blue-500">
            <p class="text-xs text-gray-400 uppercase font-bold">Total Transaksi</p>
            <h4 class="text-3xl font-extrabold text-gray-800 mt-1"><?php echo e(number_format($totalTransaksi, 0, ',', '.')); ?></h4>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-5 border-t-4 border-emerald-500">
            <p class="text-xs text-gray-400 uppercase font-bold">Total Tonase</p>
            <h4 class="text-2xl font-extrabold text-gray-800 mt-1"><?php echo e(number_format($totalTonase, 3, ',', '.')); ?></h4>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-5 border-t-4 border-green-500">
            <p class="text-xs text-gray-400 uppercase font-bold">Pemasok Diterima</p>
            <h4 class="text-3xl font-extrabold text-green-700 mt-1"><?php echo e($countDiterima); ?></h4>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        
        <div class="md:col-span-1 bg-white rounded-xl shadow-sm border p-5">
            <h3 class="font-bold text-gray-800 mb-4">🏆 Pemasok Unggulan</h3>
            <div class="space-y-4">
                <?php $__currentLoopData = $top5; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center font-extrabold text-sm flex-shrink-0
                        <?php echo e($i == 0 ? 'bg-yellow-400 text-white' : ($i == 1 ? 'bg-slate-400 text-white' : ($i == 2 ? 'bg-orange-400 text-white' : 'bg-indigo-50 text-indigo-600'))); ?>">
                        <?php echo e($i == 0 ? '🥇' : ($i == 1 ? '🥈' : ($i == 2 ? '🥉' : $i+1))); ?>

                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-gray-800 text-sm truncate"><?php echo e(ucwords($p['nama'])); ?></p>
                        <p class="text-xs text-gray-400 truncate"><?php echo e(ucwords($p['daerah'])); ?> · <?php echo e($p['c2']); ?>x pengiriman</p>
                    </div>
                    <div class="flex-shrink-0 text-right">
                        <span class="inline-block bg-green-100 text-green-800 text-xs font-bold px-2 py-0.5 rounded-full">Yi: <?php echo e(number_format($p['yi'], 4, ',', '.')); ?></span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-800">📊 Grafik Nilai Optimasi (Yi) — Top 10</h3>
                <span class="text-xs text-gray-400">Semakin panjang = semakin baik</span>
            </div>
            <?php
                $maxYi = count($chartData) > 0 ? max(array_column($chartData, 'yi')) : 1;
            ?>
            <div class="space-y-3">
                <?php $__currentLoopData = $chartData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $pct = $maxYi > 0 ? ($p['yi'] / $maxYi) * 100 : 0; ?>
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="font-semibold text-gray-700"><?php echo e($i+1); ?> <?php echo e(ucwords($p['nama'])); ?></span>
                        <span class="font-mono text-indigo-600 font-bold"><?php echo e(number_format($p['yi'], 4, ',', '.')); ?></span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-4">
                        <div class="h-4 rounded-full
                           <?php echo e($i < 3 ? 'bg-gradient-to-r from-green-400 to-green-600' : 'bg-gradient-to-r from-indigo-400 to-blue-500'); ?>"
                            style="width: <?php echo e(number_format($pct, 2)); ?>%">
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow-sm border p-6">
        <h3 class="font-bold text-gray-800 mb-5">📋 Distribusi Status Keseluruhan Pemasok</h3>
        <?php $totalAll = $countDiterima + $countTidak; ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="text-center bg-green-50 border border-green-100 rounded-xl p-5">
                <div class="text-5xl font-extrabold text-green-700"><?php echo e($countDiterima); ?></div>
                <div class="text-xs text-gray-400 mt-1">Peringkat 1 – 100</div>
                <?php if($totalAll > 0): ?>
                <div class="mt-3 w-full bg-green-200 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full" style="width: <?php echo e(number_format($countDiterima / $totalAll * 100, 1)); ?>%"></div>
                </div>
                <div class="text-xs text-green-700 mt-1 font-semibold"><?php echo e(number_format($countDiterima / $totalAll * 100, 1, ',', '.')); ?>%</div>
                <?php endif; ?>
            </div>
            <div class="text-center bg-red-50 border border-red-100 rounded-xl p-5">
                <div class="text-5xl font-extrabold text-red-700"><?php echo e($countTidak); ?></div>
                <div class="text-sm font-bold text-red-800 mt-2">✘ Tidak Dipertimbangkan</div>
                <div class="text-xs text-gray-400 mt-1">Peringkat > 100</div>
                <?php if($totalAll > 0): ?>
                <div class="mt-3 w-full bg-red-200 rounded-full h-2">
                    <div class="bg-red-500 h-2 rounded-full" style="width: <?php echo e(number_format($countTidak / $totalAll * 100, 1)); ?>%"></div>
                </div>
                <div class="text-xs text-red-700 mt-1 font-semibold"><?php echo e(number_format($countTidak / $totalAll * 100, 1, ',', '.')); ?>%</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/pimpinan/index.blade.php ENDPATH**/ ?>