<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('header', 'Dashboard Juru Timbang'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-4">

    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        
        <div class="md:col-span-4 bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
            <form method="GET" action="<?php echo e(url('/timbangan/dashboard')); ?>" class="flex flex-col md:flex-row items-end gap-3">
                <div class="flex-1 grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Periode Dari</label>
                        <input type="date" name="start_date" value="<?php echo e($startDate); ?>"
                            class="w-full border-gray-200 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1">Sampai Dengan</label>
                        <input type="date" name="end_date" value="<?php echo e($endDate); ?>"
                            class="w-full border-gray-200 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold text-sm shadow-sm transition-all">Filter</button>
                    <a href="<?php echo e(url('/timbangan/dashboard')); ?>" class="bg-slate-100 text-gray-600 px-4 py-2 rounded-lg hover:bg-slate-200 font-bold text-sm transition-all">Reset</a>
                </div>
            </form>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl shadow-sm border-y border-r border-slate-100 border-l-4 border-l-blue-500 flex items-center gap-4">
            <div class="w-11 h-11 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Transaksi Periode Ini</p>
                <h4 class="text-xl font-bold text-blue-600"><?php echo e($transaksiHitung); ?> Slip</h4>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border-y border-r border-slate-100 border-l-4 border-l-emerald-500 flex items-center gap-4">
            <div class="w-11 h-11 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 01-6.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Total Tonase</p>
                <h4 class="text-xl font-bold text-emerald-600"><?php echo e(number_format($tonaseHitung, 3, ',', '.')); ?></h4>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border-y border-r border-slate-100 border-l-4 border-l-purple-500 flex items-center gap-4">
            <div class="w-11 h-11 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Master Pemasok</p>
                <h4 class="text-xl font-bold text-purple-600"><?php echo e($totalPemasok); ?></h4>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        
        <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-gray-800">📈 Transaksi 7 Hari Terakhir</h3>
                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-full">Tonase (Ton)</span>
            </div>
            <div class="relative h-52">
                <canvas id="hariChart"></canvas>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-gray-800">⚖️ Jenis Karet</h3>
                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Semua Data</span>
            </div>
            <div class="relative h-40">
                <canvas id="jenisChart"></canvas>
            </div>
            
            <div class="mt-3 space-y-1">
                <?php $__currentLoopData = $distribusiJenis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex justify-between items-center text-xs">
                    <span class="font-bold <?php echo e($j->jenis == 'Kering' ? 'text-emerald-600' : 'text-amber-500'); ?>">
                        <?php echo e($j->jenis == 'Kering' ? '🟢' : '🟡'); ?> <?php echo e($j->jenis); ?>

                    </span>
                    <span class="font-black text-gray-700"><?php echo e($j->total); ?> transaksi</span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        
        <div class="flex flex-col gap-3">
            <a href="<?php echo e(url('/timbangan/input')); ?>" class="flex items-center gap-4 p-4 bg-blue-600 rounded-2xl shadow-lg text-white hover:bg-blue-700 transition-all group">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <div>
                    <p class="font-bold text-sm">Input Transaksi Baru</p>
                    <p class="text-blue-200 text-[10px]">Catat timbangan masuk</p>
                </div>
            </a>
            <a href="<?php echo e(url('/timbangan/riwayat')); ?>" class="flex items-center gap-4 p-4 bg-white rounded-2xl shadow-sm border border-slate-100 hover:bg-slate-50 transition-all group">
                <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-500 group-hover:scale-110 transition-transform">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="font-bold text-sm text-gray-700">Riwayat Transaksi</p>
                    <p class="text-gray-400 text-[10px]">Lihat semua data</p>
                </div>
            </a>
        </div>

        
        <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-4 border-b border-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 text-sm">🕐 Transaksi Terakhir</h3>
                <a href="<?php echo e(url('/timbangan/riwayat')); ?>" class="text-xs text-blue-600 font-bold hover:underline">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="px-4 py-2.5 flex items-center justify-between hover:bg-slate-50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg <?php echo e($rt->jenis == 'Kering' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600'); ?> flex items-center justify-center text-[10px] font-bold">
                            <?php echo e($loop->iteration); ?>

                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-800 capitalize"><?php echo e($rt->pemasok->nama ?? '-'); ?></p>
                            <p class="text-[9px] text-gray-400"><?php echo e(\Carbon\Carbon::parse($rt->tanggal)->format('d/m/Y')); ?></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-bold text-blue-600"><?php echo e(number_format($rt->jumlah * 1000, 0, ',', '.')); ?> kg</p>
                        <span class="text-[9px] font-black uppercase <?php echo e($rt->jenis == 'Kering' ? 'text-emerald-500' : 'text-amber-500'); ?>"><?php echo e($rt->jenis); ?></span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="p-10 text-center text-gray-400 text-sm italic">Tidak ada transaksi.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    // --- Chart 1: Transaksi & Tonase per Hari (7 hari terakhir) ---
    const hariLabels = <?php echo json_encode($transaksiPerHari->pluck('tanggal_hari')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))); ?>;
    const hariTonase = <?php echo json_encode($transaksiPerHari->pluck('total_tonase')); ?>;
    const hariTotal  = <?php echo json_encode($transaksiPerHari->pluck('total')); ?>;

    new Chart(document.getElementById('hariChart'), {
        type: 'line',
        data: {
            labels: hariLabels,
            datasets: [
                {
                    label: 'Tonase (Ton)',
                    data: hariTonase,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59,130,246,0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#3b82f6',
                    pointRadius: 4,
                    yAxisID: 'yTonase'
                },
                {
                    label: 'Jumlah Slip',
                    data: hariTotal,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16,185,129,0.08)',
                    fill: false,
                    tension: 0.4,
                    pointBackgroundColor: '#10b981',
                    pointRadius: 4,
                    borderDash: [4,3],
                    yAxisID: 'ySlip'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', labels: { boxWidth: 10, font: { size: 11 } } },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                yTonase: { type: 'linear', position: 'left', beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } },
                ySlip:   { type: 'linear', position: 'right', beginAtZero: true, grid: { display: false }, ticks: { font: { size: 10 }, stepSize: 1 } },
                x: { grid: { display: false }, ticks: { font: { size: 11 } } }
            }
        }
    });

    // --- Chart 2: Distribusi Jenis (Kering vs Basah) ---
    const jenisLabels = <?php echo json_encode($distribusiJenis->pluck('jenis')); ?>;
    const jenisData   = <?php echo json_encode($distribusiJenis->pluck('total')); ?>;

    new Chart(document.getElementById('jenisChart'), {
        type: 'doughnut',
        data: {
            labels: jenisLabels,
            datasets: [{
                data: jenisData,
                backgroundColor: ['#10b981', '#f59e0b'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.label}: ${ctx.raw} transaksi`
                    }
                }
            }
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/timbangan/index.blade.php ENDPATH**/ ?>