<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startSection('header', 'Panel Kontrol Admin Utama'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-4">
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl shadow-sm border-y border-r border-slate-100 border-l-4 border-l-blue-500 flex items-center gap-4">
            <div class="w-11 h-11 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Total User</p>
                <h4 class="text-xl font-bold text-blue-600"><?php echo e($totalUser); ?></h4>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border-y border-r border-slate-100 border-l-4 border-l-purple-500 flex items-center gap-4">
            <div class="w-11 h-11 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Kriteria MOORA</p>
                <h4 class="text-xl font-bold text-purple-600"><?php echo e($totalKriteria); ?></h4>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border-y border-r border-slate-100 border-l-4 border-l-emerald-500 flex items-center gap-4">
            <div class="w-11 h-11 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Pemasok</p>
                <h4 class="text-xl font-bold text-emerald-600"><?php echo e($totalPemasok); ?></h4>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border-y border-r border-slate-100 border-l-4 border-l-orange-500 flex items-center gap-4">
            <div class="w-11 h-11 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Total Transaksi</p>
                <h4 class="text-xl font-bold text-orange-600"><?php echo e(number_format($totalTransaksi, 0, ',', '.')); ?></h4>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="<?php echo e(url('/admin/users')); ?>" class="flex items-center gap-3 p-3 bg-white rounded-2xl shadow-sm border border-slate-100 hover:bg-blue-50 hover:border-blue-100 transition-all group">
            <div class="w-9 h-9 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 group-hover:scale-105 transition-transform flex-shrink-0">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800 group-hover:text-blue-700">Manajemen User</p>
                <p class="text-[10px] text-gray-400">Kelola akun & hak akses</p>
            </div>
        </a>
        <a href="<?php echo e(url('/admin/kriteria')); ?>" class="flex items-center gap-3 p-3 bg-white rounded-2xl shadow-sm border border-slate-100 hover:bg-purple-50 hover:border-purple-100 transition-all group">
            <div class="w-9 h-9 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 group-hover:scale-105 transition-transform flex-shrink-0">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800 group-hover:text-purple-700">Kriteria MOORA</p>
                <p class="text-[10px] text-gray-400">Atur bobot penilaian</p>
            </div>
        </a>
        <a href="<?php echo e(url('/admin/pemasok')); ?>" class="flex items-center gap-3 p-3 bg-white rounded-2xl shadow-sm border border-slate-100 hover:bg-emerald-50 hover:border-emerald-100 transition-all group">
            <div class="w-9 h-9 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600 group-hover:scale-105 transition-transform flex-shrink-0">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800 group-hover:text-emerald-700">Data Pemasok</p>
                <p class="text-[10px] text-gray-400">Master data mitra karet</p>
            </div>
        </a>
        <a href="<?php echo e(url('/laporan/evaluasi')); ?>" class="flex items-center gap-3 p-3 bg-white rounded-2xl shadow-sm border border-slate-100 hover:bg-orange-50 hover:border-orange-100 transition-all group">
            <div class="w-9 h-9 bg-orange-100 rounded-xl flex items-center justify-center text-orange-600 group-hover:scale-105 transition-transform flex-shrink-0">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800 group-hover:text-orange-700">Laporan Evaluasi</p>
                <p class="text-[10px] text-gray-400">Hasil ranking MOORA</p>
            </div>
        </a>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-gray-800">🗺️ Pemasok per Daerah</h3>
                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-full"><?php echo e($pemasokDaerah->sum('total')); ?> pemasok</span>
            </div>
            <div class="relative h-72">
                <canvas id="pemasokChart"></canvas>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-gray-800">📊 Transaksi per Bulan</h3>
                <span class="text-xs font-bold text-purple-600 bg-purple-50 px-2 py-1 rounded-full"><?php echo e(number_format($totalTransaksi, 0, ',', '.')); ?> transaksi</span>
            </div>
            <div class="relative h-72">
                <canvas id="transaksiChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Palette warna yang cukup untuk semua daerah
        const colorPalette = [
            '#3b82f6','#8b5cf6','#10b981','#f59e0b','#ef4444','#6366f1',
            '#ec4899','#14b8a6','#f97316','#84cc16','#06b6d4','#a855f7',
            '#e11d48','#0ea5e9','#22c55e','#eab308','#dc2626','#7c3aed',
            '#0891b2','#16a34a','#ca8a04','#b91c1c','#4f46e5','#0d9488'
        ];

        // Data Pemasok per Daerah
        const daerahLabels = <?php echo json_encode($pemasokDaerah->pluck('asal_daerah')); ?>;
        const daerahData = <?php echo json_encode($pemasokDaerah->pluck('total')); ?>;
        const daerahColors = daerahLabels.map((_, i) => colorPalette[i % colorPalette.length]);

        new Chart(document.getElementById('pemasokChart'), {
            type: 'doughnut',
            data: {
                labels: daerahLabels,
                datasets: [{
                    data: daerahData,
                    backgroundColor: daerahColors,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.label}: ${ctx.raw} pemasok`
                        }
                    }
                }
            }
        });

        // Data Transaksi per Bulan
        const namaBulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        const namaBulanSingkat = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
        const bulanRaw = <?php echo json_encode($transaksiBulan->pluck('bulan')); ?>;
        const tahunRaw = <?php echo json_encode($transaksiBulan->pluck('tahun')); ?>;
        const bulanLabels = bulanRaw.map(b => namaBulanSingkat[b - 1]);
        const bulanData = <?php echo json_encode($transaksiBulan->pluck('total')); ?>;

        new Chart(document.getElementById('transaksiChart'), {
            type: 'bar',
            data: {
                labels: bulanLabels,
                datasets: [{
                    label: 'Transaksi',
                    data: bulanData,
                    backgroundColor: bulanLabels.map((_, i) => colorPalette[i % colorPalette.length]),
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            title: (items) => {
                                const i = items[0].dataIndex;
                                return `${namaBulan[bulanRaw[i] - 1]} ${tahunRaw[i]}`;
                            },
                            label: (ctx) => ` ${ctx.raw} transaksi`
                        }
                    }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } },
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } }
                }
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/admin/index.blade.php ENDPATH**/ ?>