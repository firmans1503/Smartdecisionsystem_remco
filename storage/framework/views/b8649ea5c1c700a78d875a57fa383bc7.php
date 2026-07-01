<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startSection('header', 'Panel Kontrol Admin Utama'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8">
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="neo-card bg-[#fef08a] p-6 flex items-center gap-4">
            <div class="w-12 h-12 bg-white border-2 border-black text-black rounded shadow-[2px_2px_0px_0px_black] flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-black uppercase font-black tracking-widest">Total User</p>
                <h4 class="text-xl font-black text-black"><?php echo e($totalUser); ?></h4>
            </div>
        </div>
        <div class="neo-card bg-[#fbcfe8] p-6 flex items-center gap-4">
            <div class="w-12 h-12 bg-white border-2 border-black text-black rounded shadow-[2px_2px_0px_0px_black] flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-black uppercase font-black tracking-widest">Kriteria MOORA</p>
                <h4 class="text-xl font-black text-black"><?php echo e($totalKriteria); ?></h4>
            </div>
        </div>
        <div class="neo-card bg-[#86efac] p-6 flex items-center gap-4">
            <div class="w-12 h-12 bg-white border-2 border-black text-black rounded shadow-[2px_2px_0px_0px_black] flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-black uppercase font-black tracking-widest">Pemasok</p>
                <h4 class="text-xl font-black text-black"><?php echo e($totalPemasok); ?></h4>
            </div>
        </div>
        <div class="neo-card bg-[#bae6fd] p-6 flex items-center gap-4">
            <div class="w-12 h-12 bg-white border-2 border-black text-black rounded shadow-[2px_2px_0px_0px_black] flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-black uppercase font-black tracking-widest">Total Transaksi</p>
                <h4 class="text-xl font-black text-black"><?php echo e(number_format($totalTransaksi)); ?></h4>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <div class="neo-card p-6">
            <h3 class="font-black text-black mb-6 uppercase border-b-2 border-black pb-2">Distribusi Role User</h3>
            <div class="space-y-4">
                <?php $__currentLoopData = $roleStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs font-black text-black uppercase"><?php echo e($stat->role); ?></span>
                        <span class="text-xs font-black text-black"><?php echo e($stat->total); ?> User</span>
                    </div>
                    <div class="w-full bg-white border-2 border-black h-4 rounded overflow-hidden">
                        <div class="bg-[#38bdf8] h-full border-r-2 border-black" style="width: <?php echo e(($stat->total / max($totalUser, 1)) * 100); ?>%"></div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="md:col-span-2 neo-card p-6">
            <h3 class="font-black text-black mb-6 uppercase border-b-2 border-black pb-2">Akses Cepat Pengaturan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="<?php echo e(url('/admin/users')); ?>" class="neo-btn bg-white flex items-center p-4 hover:bg-[#fde047] group">
                    <div class="w-10 h-10 bg-white border-2 border-black rounded flex items-center justify-center text-black group-hover:-rotate-12 transition-transform shadow-[2px_2px_0px_0px_black]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="ml-4 text-left">
                        <h4 class="text-sm font-black text-black">Manajemen User</h4>
                        <p class="text-[10px] text-gray-700 font-bold normal-case">Atur hak akses dan akun staf.</p>
                    </div>
                </a>
                <a href="<?php echo e(url('/admin/kriteria')); ?>" class="neo-btn bg-white flex items-center p-4 hover:bg-[#fde047] group">
                    <div class="w-10 h-10 bg-white border-2 border-black rounded flex items-center justify-center text-black group-hover:rotate-12 transition-transform shadow-[2px_2px_0px_0px_black]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="ml-4 text-left">
                        <h4 class="text-sm font-black text-black">Kriteria MOORA</h4>
                        <p class="text-[10px] text-gray-700 font-bold normal-case">Sesuaikan bobot kepentingan penilaian.</p>
                    </div>
                </a>
                <a href="<?php echo e(url('/admin/pemasok')); ?>" class="neo-btn bg-white flex items-center p-4 hover:bg-[#fde047] group">
                    <div class="w-10 h-10 bg-white border-2 border-black rounded flex items-center justify-center text-black group-hover:-rotate-12 transition-transform shadow-[2px_2px_0px_0px_black]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="ml-4 text-left">
                        <h4 class="text-sm font-black text-black">Data Pemasok</h4>
                        <p class="text-[10px] text-gray-700 font-bold normal-case">Master data seluruh mitra karet.</p>
                    </div>
                </a>
                <a href="<?php echo e(url('/laporan/evaluasi')); ?>" class="neo-btn bg-white flex items-center p-4 hover:bg-[#fde047] group">
                    <div class="w-10 h-10 bg-white border-2 border-black rounded flex items-center justify-center text-black group-hover:rotate-12 transition-transform shadow-[2px_2px_0px_0px_black]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="ml-4 text-left">
                        <h4 class="text-sm font-black text-black">Laporan Evaluasi</h4>
                        <p class="text-[10px] text-gray-700 font-bold normal-case">Hasil perhitungan ranking MOORA.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystem\resources\views/admin/index.blade.php ENDPATH**/ ?>