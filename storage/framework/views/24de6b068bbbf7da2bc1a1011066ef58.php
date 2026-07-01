<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('header', 'Dashboard Juru Timbang'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <div class="neo-card bg-white p-4">
        <form method="GET" action="<?php echo e(url('/timbangan/dashboard')); ?>" class="flex flex-col md:flex-row items-end gap-4">
            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                <div>
                    <label class="block text-xs font-black text-black uppercase mb-1">Periode Dari</label>
                    <input type="date" name="start_date" value="<?php echo e($startDate); ?>" 
                        class="neo-input w-full bg-white text-sm">
                </div>
                <div>
                    <label class="block text-xs font-black text-black uppercase mb-1">Sampai Dengan</label>
                    <input type="date" name="end_date" value="<?php echo e($endDate); ?>" 
                        class="neo-input w-full bg-white text-sm">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="neo-btn bg-[#86efac] text-black px-6 py-2 flex items-center gap-2 text-sm">
                    Filter Data
                </button>
                <a href="<?php echo e(url('/timbangan/dashboard')); ?>" class="neo-btn bg-white text-black px-4 py-2 border-2 border-black text-sm text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="neo-card bg-white p-6 flex items-center gap-4">
            <div class="w-12 h-12 bg-[#bae6fd] border-2 border-black rounded shadow-[2px_2px_0px_0px_black] text-black flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-black uppercase font-black tracking-widest">Transaksi Periode Ini</p>
                <h4 class="text-xl font-black text-black"><?php echo e($transaksiHitung); ?> Slip</h4>
            </div>
        </div>
        <div class="neo-card bg-white p-6 flex items-center gap-4">
            <div class="w-12 h-12 bg-[#86efac] border-2 border-black rounded shadow-[2px_2px_0px_0px_black] text-black flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 01-6.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-black uppercase font-black tracking-widest">Total Tonase</p>
                <h4 class="text-xl font-black text-black"><?php echo e(number_format($tonaseHitung, 3)); ?> Ton</h4>
            </div>
        </div>
        <div class="neo-card bg-white p-6 flex items-center gap-4">
            <div class="w-12 h-12 bg-[#fbcfe8] border-2 border-black rounded shadow-[2px_2px_0px_0px_black] text-black flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-black uppercase font-black tracking-widest">Master Pemasok</p>
                <h4 class="text-xl font-black text-black"><?php echo e($totalPemasok); ?></h4>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="md:col-span-1">
            <div class="neo-card bg-[#fde047] p-4 text-black inline-block w-full">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-black uppercase">Input Baru</h4>
                        <p class="text-black font-bold text-[10px]">Catat timbangan.</p>
                    </div>
                    <a href="<?php echo e(url('/timbangan/input')); ?>" class="neo-btn bg-white text-black px-3 py-1.5 text-xs text-center">
                        Input Slip
                    </a>
                </div>
            </div>
        </div>

        
        <div class="md:col-span-2 neo-card bg-white p-0 overflow-hidden">
            <div class="bg-[#38bdf8] p-4 border-b-4 border-black flex justify-between items-center">
                <h3 class="font-black text-black uppercase text-sm">Transaksi Terakhir</h3>
                <a href="<?php echo e(url('/timbangan/riwayat')); ?>" class="text-xs text-black font-black hover:underline">Lihat Semua</a>
            </div>
            <div class="divide-y-2 divide-black">
                <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="p-3 flex items-center justify-between hover:bg-yellow-50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded bg-white border-2 border-black shadow-[2px_2px_0px_0px_black] flex items-center justify-center text-black text-[10px] font-black">
                            <?php echo e($loop->iteration); ?>

                        </div>
                        <div>
                            <p class="text-xs font-black text-black capitalize"><?php echo e($rt->pemasok->nama ?? '-'); ?></p>
                            <p class="text-[10px] font-bold text-black"><?php echo e(\Carbon\Carbon::parse($rt->tanggal)->format('d/m/Y')); ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-black text-black"><?php echo e(number_format($rt->jumlah, 1)); ?> Ton</p>
                        <p class="text-[10px] font-black uppercase <?php echo e($rt->jenis == 'Kering' ? 'text-emerald-600' : 'text-amber-600'); ?>"><?php echo e($rt->jenis); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-10 text-center text-black font-bold text-sm italic">Tidak ada transaksi.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystem\resources\views/timbangan/index.blade.php ENDPATH**/ ?>