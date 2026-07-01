<?php $__env->startSection('title', 'Detail Arsip MOORA'); ?>
<?php $__env->startSection('header', 'Arsip: ' . $arsip->judul); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800"><?php echo e($arsip->judul); ?></h2>
            <p class="text-gray-500 text-sm mt-1">Disimpan pada: <?php echo e($arsip->created_at->format('d-m-Y H:i')); ?> | Periode: <?php echo e($arsip->start_date ? \Carbon\Carbon::parse($arsip->start_date)->format('d-m-Y') : 'Awal'); ?> s/d <?php echo e($arsip->end_date ? \Carbon\Carbon::parse($arsip->end_date)->format('d-m-Y') : 'Akhir'); ?></p>
        </div>
        <div class="flex gap-2">
            <a href="<?php echo e(url('/laporan/arsip')); ?>" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 shadow-sm font-bold text-sm transition-all">
                &laquo; Kembali ke Daftar Arsip
            </a>
        </div>
    </div>

    
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-2 md:space-x-8 flex-wrap">
            <button onclick="switchTab('ranking')" id="tab-ranking" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-all border-indigo-500 text-indigo-600">Hasil Akhir (Ranking)</button>
            <button onclick="switchTab('matriks')" id="tab-matriks" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-all border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">1 Matriks Keputusan</button>
            <button onclick="switchTab('normalisasi_awal')" id="tab-normalisasi_awal" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-all border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">2 Matriks Normalisasi</button>
            <button onclick="switchTab('normalisasi')" id="tab-normalisasi" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-all border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">3 Matriks Optimasi</button>
        </nav>
    </div>

    
    
    
    <div id="content-ranking">
        <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl mb-4 text-sm text-blue-800">
            <strong>Mode Arsip:</strong> Anda sedang melihat data lama yang bersifat <em>Read-Only</em>. Data ini adalah snapshot pada saat perhitungan disimpan dan tidak akan berubah.
        </div>

        
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-indigo-50 border-b border-indigo-100 text-indigo-900 text-sm">
                            <th class="p-3 font-semibold text-center w-16">Rank</th>
                            <th class="p-3 font-semibold">Nama Pemasok</th>
                            <th class="p-3 font-semibold">Asal Daerah</th>
                            <th class="p-3 font-semibold text-right">Nilai Yi</th>
                            <th class="p-3 font-semibold text-center">Status</th>
                            <th class="p-3 font-semibold text-center w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b hover:bg-gray-50 <?php echo e($row['rank'] <= 3 ? 'bg-yellow-50/30' : ''); ?>">
                            <td class="p-3 text-center font-bold text-gray-700">
                                <?php if($row['rank'] == 1): ?> 🥇
                                <?php elseif($row['rank'] == 2): ?> 🥈
                                <?php elseif($row['rank'] == 3): ?> 🥉
                                <?php else: ?> <span class="text-gray-500"><?php echo e($row['rank']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="p-3 font-semibold text-gray-800"><?php echo e(ucwords($row['nama'])); ?></td>
                            <td class="p-3 text-sm text-gray-500"><?php echo e(ucwords($row['daerah'])); ?></td>
                            <td class="p-3 text-right font-mono font-bold text-indigo-700"><?php echo e(number_format($row['yi'], 6)); ?></td>
                            <td class="p-3 text-center">
                                <?php if($row['status'] === 'Diterima'): ?>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold">✔ Diterima</span>
                                <?php else: ?>
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold">✘ Tidak Dipertimbangkan</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-3 text-center">
                                <button type="button" 
                                    onclick='showDetail(<?php echo json_encode($row, 15, 512) ?>, <?php echo json_encode($pembagi, 15, 512) ?>, <?php echo json_encode($bobot, 15, 512) ?>)'
                                    class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 p-1.5 rounded-lg transition-colors border border-indigo-200 inline-flex items-center">
                                    <span class="text-[10px] font-bold uppercase tracking-tight">Detail</span>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-400">Arsip kosong.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    
    
    <div id="content-matriks" class="hidden bg-white rounded-xl shadow-sm border p-6">
        <h3 class="font-bold text-lg mb-4">Matriks Keputusan Awal</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b text-gray-600">
                        <th class="p-3 font-semibold w-8">Rank</th>
                        <th class="p-3 font-semibold">Pemasok</th>
                        <th class="p-3 font-semibold text-right">C1 - Tonase</th>
                        <th class="p-3 font-semibold text-right">C2 - Frekuensi</th>
                        <th class="p-3 font-semibold text-right">C3 - Rata² Mutu</th>
                        <th class="p-3 font-semibold text-right">C4 - Potongan</th>
                    </tr>
                </thead>
                <tbody id="tbody-matriks">
                    <?php $__currentLoopData = $hasil_akhir_tab; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 text-gray-500 text-xs"><?php echo e($row['rank']); ?></td>
                        <td class="p-3 font-medium text-gray-800"><?php echo e(ucwords($row['nama'])); ?></td>
                        <td class="p-3 text-right"><?php echo e(number_format($row['c1'], 3)); ?> Ton</td>
                        <td class="p-3 text-right"><?php echo e($row['c2']); ?>x</td>
                        <td class="p-3 text-right"><?php echo e(number_format($row['c3'], 2)); ?></td>
                        <td class="p-3 text-right text-red-600"><?php echo e(number_format($row['c4'], 2)); ?>%</td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div id="pagination-matriks" class="mt-4 flex justify-end gap-2"></div>
    </div>

    
    
    
    <div id="content-normalisasi_awal" class="hidden bg-white rounded-xl shadow-sm border p-6">
        <h3 class="font-bold text-lg mb-1">2 Matriks Normalisasi</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-4 mt-4">
            <div class="bg-slate-50 p-2 rounded border text-[10px]"><span class="text-slate-400 block uppercase font-bold">Pembagi C1</span><span class="font-mono font-bold"><?php echo e(number_format($pembagi['c1'], 4)); ?></span></div>
            <div class="bg-slate-50 p-2 rounded border text-[10px]"><span class="text-slate-400 block uppercase font-bold">Pembagi C2</span><span class="font-mono font-bold"><?php echo e(number_format($pembagi['c2'], 4)); ?></span></div>
            <div class="bg-slate-50 p-2 rounded border text-[10px]"><span class="text-slate-400 block uppercase font-bold">Pembagi C3</span><span class="font-mono font-bold"><?php echo e(number_format($pembagi['c3'], 4)); ?></span></div>
            <div class="bg-slate-50 p-2 rounded border text-[10px]"><span class="text-slate-400 block uppercase font-bold">Pembagi C4</span><span class="font-mono font-bold"><?php echo e(number_format($pembagi['c4'], 4)); ?></span></div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b text-gray-600">
                        <th class="p-3 font-semibold w-8">Rank</th>
                        <th class="p-3 font-semibold">Pemasok</th>
                        <th class="p-3 font-semibold text-right">N1</th>
                        <th class="p-3 font-semibold text-right">N2</th>
                        <th class="p-3 font-semibold text-right">N3</th>
                        <th class="p-3 font-semibold text-right">N4</th>
                    </tr>
                </thead>
                <tbody id="tbody-normalisasi_awal">
                    <?php $__currentLoopData = $hasil_akhir_tab; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 text-gray-500 text-xs"><?php echo e($row['rank']); ?></td>
                        <td class="p-3 font-medium text-gray-800"><?php echo e(ucwords($row['nama'])); ?></td>
                        <td class="p-3 text-right font-mono"><?php echo e(number_format($row['n1'], 6)); ?></td>
                        <td class="p-3 text-right font-mono"><?php echo e(number_format($row['n2'], 6)); ?></td>
                        <td class="p-3 text-right font-mono"><?php echo e(number_format($row['n3'], 6)); ?></td>
                        <td class="p-3 text-right font-mono text-red-600"><?php echo e(number_format($row['n4'], 6)); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div id="pagination-normalisasi_awal" class="mt-4 flex justify-end gap-2"></div>
    </div>

    
    
    
    <div id="content-normalisasi" class="hidden bg-white rounded-xl shadow-sm border p-6">
        <h3 class="font-bold text-lg mb-1">3 Matriks Optimasi (Terbobot)</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mb-4 mt-4">
            <?php $__currentLoopData = $bobot; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-indigo-50 p-2 rounded border border-indigo-100 text-[10px]">
                <span class="text-indigo-400 block uppercase font-bold">Bobot <?php echo e(strtoupper($c)); ?></span>
                <span class="font-mono font-bold"><?php echo e($b * 100); ?>%</span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b text-gray-600">
                        <th class="p-3 font-semibold w-8">Rank</th>
                        <th class="p-3 font-semibold">Pemasok</th>
                        <th class="p-3 font-semibold text-right">NC1</th>
                        <th class="p-3 font-semibold text-right">NC2</th>
                        <th class="p-3 font-semibold text-right">NC3</th>
                        <th class="p-3 font-semibold text-right text-red-500">NC4</th>
                        <th class="p-3 font-semibold text-right text-indigo-700">Yi</th>
                    </tr>
                </thead>
                <tbody id="tbody-normalisasi">
                    <?php $__currentLoopData = $hasil_akhir_tab; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 text-gray-500 text-xs"><?php echo e($row['rank']); ?></td>
                        <td class="p-3 font-medium text-gray-800"><?php echo e(ucwords($row['nama'])); ?></td>
                        <td class="p-3 text-right font-mono"><?php echo e(number_format($row['nc1'], 6)); ?></td>
                        <td class="p-3 text-right font-mono"><?php echo e(number_format($row['nc2'], 6)); ?></td>
                        <td class="p-3 text-right font-mono"><?php echo e(number_format($row['nc3'], 6)); ?></td>
                        <td class="p-3 text-right font-mono text-red-600"><?php echo e(number_format($row['nc4'], 6)); ?></td>
                        <td class="p-3 text-right font-mono font-bold text-indigo-700"><?php echo e(number_format($row['yi'], 6)); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div id="pagination-normalisasi" class="mt-4 flex justify-end gap-2"></div>
    </div>
</div>


<div id="modalDetail" class="fixed inset-0 z-50 hidden items-center justify-center p-2">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
    <div class="relative w-full max-w-5xl bg-white rounded-2xl shadow-2xl overflow-hidden transform transition-all scale-95 opacity-0 duration-300" id="modalCard">
        <div class="bg-indigo-600 px-5 py-2 flex justify-between items-center text-white">
            <div class="flex items-center gap-3">
                <div class="w-6 h-6 bg-white/20 rounded-md flex items-center justify-center text-[10px] font-black" id="modalRank">1</div>
                <h3 class="text-[10px] font-bold uppercase tracking-widest truncate max-w-[400px]" id="modalSupplierName">-</h3>
            </div>
            <button onclick="closeModal()" class="text-white/60 hover:text-white transition-colors">✕</button>
        </div>
        <div class="p-4 bg-gray-50">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="space-y-4">
                    <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                        <h4 class="text-[9px] font-black text-indigo-600 uppercase mb-2 border-b pb-1">1. Matriks Keputusan</h4>
                        <div class="grid grid-cols-1 gap-1.5 text-[10px]">
                            <div class="flex justify-between p-1.5 bg-gray-50 rounded"><span class="text-gray-400 font-bold">C1 Tonase</span><span class="font-bold text-gray-700" id="m-c1">-</span></div>
                            <div class="flex justify-between p-1.5 bg-gray-50 rounded"><span class="text-gray-400 font-bold">C2 Frekuensi</span><span class="font-bold text-gray-700" id="m-c2">-</span></div>
                            <div class="flex justify-between p-1.5 bg-gray-50 rounded"><span class="text-gray-400 font-bold">C3 Mutu</span><span class="font-bold text-gray-700" id="m-c3">-</span></div>
                            <div class="flex justify-between p-1.5 bg-gray-50 rounded"><span class="text-gray-400 font-bold">C4 Potongan</span><span class="font-bold text-red-600" id="m-c4">-</span></div>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                    <h4 class="text-[9px] font-black text-indigo-600 uppercase mb-2 border-b pb-1">2. Normalisasi</h4>
                    <div class="space-y-1.5">
                        <div class="p-2 bg-indigo-50/30 rounded border border-indigo-100"><p class="text-[8px] font-mono text-gray-400 mb-0.5" id="calc-n1">-</p><p class="text-[10px] font-black text-indigo-700 text-right" id="n-n1">-</p></div>
                        <div class="p-2 bg-indigo-50/30 rounded border border-indigo-100"><p class="text-[8px] font-mono text-gray-400 mb-0.5" id="calc-n2">-</p><p class="text-[10px] font-black text-indigo-700 text-right" id="n-n2">-</p></div>
                        <div class="p-2 bg-indigo-50/30 rounded border border-indigo-100"><p class="text-[8px] font-mono text-gray-400 mb-0.5" id="calc-n3">-</p><p class="text-[10px] font-black text-indigo-700 text-right" id="n-n3">-</p></div>
                        <div class="p-2 bg-indigo-50/30 rounded border border-indigo-100"><p class="text-[8px] font-mono text-gray-400 mb-0.5" id="calc-n4">-</p><p class="text-[10px] font-black text-indigo-700 text-right" id="n-n4">-</p></div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                        <h4 class="text-[9px] font-black text-indigo-600 uppercase mb-2 border-b pb-1">3. Optimasi (Nij * Wj)</h4>
                        <div class="grid grid-cols-2 gap-1.5">
                            <div class="p-1.5 bg-emerald-50/50 rounded border border-emerald-100"><p class="text-[7px] font-mono text-emerald-400" id="calc-nc1">-</p><p class="text-[9px] font-black text-emerald-700" id="o-nc1">-</p></div>
                            <div class="p-1.5 bg-emerald-50/50 rounded border border-emerald-100"><p class="text-[7px] font-mono text-emerald-400" id="calc-nc2">-</p><p class="text-[9px] font-black text-emerald-700" id="o-nc2">-</p></div>
                            <div class="p-1.5 bg-emerald-50/50 rounded border border-emerald-100"><p class="text-[7px] font-mono text-emerald-400" id="calc-nc3">-</p><p class="text-[9px] font-black text-emerald-700" id="o-nc3">-</p></div>
                            <div class="p-1.5 bg-red-50/50 rounded border border-red-100"><p class="text-[7px] font-mono text-red-400" id="calc-nc4">-</p><p class="text-[9px] font-black text-red-700" id="o-nc4">-</p></div>
                        </div>
                    </div>
                    <div class="bg-slate-900 p-4 rounded-xl shadow-lg text-white">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="text-[7px] text-indigo-400 font-black uppercase tracking-widest mb-1">Skor Optimasi (Yi)</p>
                                <p class="text-[8px] font-mono text-indigo-300 mb-1" id="calc-yi">-</p>
                                <h2 class="text-2xl font-black text-white font-mono leading-none" id="final-yi">-</h2>
                            </div>
                            <span class="px-2 py-0.5 bg-indigo-500 text-white rounded text-[7px] font-black" id="final-status">-</span>
                        </div>
                        <div class="p-2 bg-white/5 rounded-lg border border-white/10"><p class="text-[9px] leading-tight italic text-indigo-100" id="modalAnalysis">-</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchTab(tabName) {
    document.getElementById('content-ranking').classList.add('hidden');
    document.getElementById('content-matriks').classList.add('hidden');
    document.getElementById('content-normalisasi_awal').classList.add('hidden');
    document.getElementById('content-normalisasi').classList.add('hidden');

    const tabs = ['ranking', 'matriks', 'normalisasi_awal', 'normalisasi'];
    tabs.forEach(t => {
        const el = document.getElementById('tab-' + t);
        if(el) { el.classList.remove('border-indigo-500', 'text-indigo-600'); el.classList.add('border-transparent', 'text-gray-500'); }
    });

    document.getElementById('content-' + tabName).classList.remove('hidden');
    const activeTab = document.getElementById('tab-' + tabName);
    if(activeTab) { activeTab.classList.remove('border-transparent', 'text-gray-500'); activeTab.classList.add('border-indigo-500', 'text-indigo-600'); }
}

function showDetail(data, pembagi, bobot) {
    document.getElementById('modalSupplierName').innerText = 'DETAIL ANALISIS: ' + data.nama.toUpperCase() + ' (' + data.daerah.toUpperCase() + ')';
    document.getElementById('modalRank').innerText = data.rank;

    document.getElementById('m-c1').innerText = data.c1.toLocaleString() + ' Ton';
    document.getElementById('m-c2').innerText = data.c2 + 'x Kirim';
    document.getElementById('m-c3').innerText = data.c3.toFixed(2);
    document.getElementById('m-c4').innerText = data.c4.toFixed(2) + '%';
    
    document.getElementById('calc-n1').innerText = data.c1.toFixed(3) + ' ÷ ' + pembagi.c1.toFixed(3);
    document.getElementById('n-n1').innerText = data.n1.toFixed(6);
    document.getElementById('calc-n2').innerText = data.c2 + ' ÷ ' + pembagi.c2.toFixed(3);
    document.getElementById('n-n2').innerText = data.n2.toFixed(6);
    document.getElementById('calc-n3').innerText = data.c3.toFixed(2) + ' ÷ ' + pembagi.c3.toFixed(3);
    document.getElementById('n-n3').innerText = data.n3.toFixed(6);
    document.getElementById('calc-n4').innerText = data.c4.toFixed(2) + ' ÷ ' + pembagi.c4.toFixed(3);
    document.getElementById('n-n4').innerText = data.n4.toFixed(6);
    
    document.getElementById('calc-nc1').innerText = data.n1.toFixed(6) + ' × ' + bobot.c1.toFixed(2);
    document.getElementById('o-nc1').innerText = data.nc1.toFixed(6);
    document.getElementById('calc-nc2').innerText = data.n2.toFixed(6) + ' × ' + bobot.c2.toFixed(2);
    document.getElementById('o-nc2').innerText = data.nc2.toFixed(6);
    document.getElementById('calc-nc3').innerText = data.n3.toFixed(6) + ' × ' + bobot.c3.toFixed(2);
    document.getElementById('o-nc3').innerText = data.nc3.toFixed(6);
    document.getElementById('calc-nc4').innerText = data.n4.toFixed(6) + ' × ' + bobot.c4.toFixed(2);
    document.getElementById('o-nc4').innerText = data.nc4.toFixed(6);
    
    document.getElementById('calc-yi').innerText = '(' + data.nc1.toFixed(4) + ' + ' + data.nc2.toFixed(4) + ' + ' + data.nc3.toFixed(4) + ') - ' + data.nc4.toFixed(4) + ' = ';
    document.getElementById('final-yi').innerText = data.yi.toFixed(6);
    document.getElementById('final-status').innerText = data.status;
    document.getElementById('modalAnalysis').innerText = data.catatan;

    const modal = document.getElementById('modalDetail');
    const card = document.getElementById('modalCard');
    modal.classList.remove('hidden'); modal.classList.add('flex');
    setTimeout(() => { card.classList.remove('scale-95', 'opacity-0'); card.classList.add('scale-100', 'opacity-100'); }, 10);
}

function closeModal() {
    const modal = document.getElementById('modalDetail');
    const card = document.getElementById('modalCard');
    card.classList.remove('scale-100', 'opacity-100'); card.classList.add('scale-95', 'opacity-0');
    setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 300);
}

function paginateTable(tbodyId, paginationId, rowsPerPage = 10) {
    const tbody = document.getElementById(tbodyId);
    const pagination = document.getElementById(paginationId);
    if (!tbody || !pagination) return;

    const rows = Array.from(tbody.querySelectorAll('tr'));
    const pageCount = Math.ceil(rows.length / rowsPerPage);
    let currentPage = 1;

    function showPage(page) {
        currentPage = page;
        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        rows.forEach((row, index) => { row.style.display = (index >= start && index < end) ? '' : 'none'; });
        renderPagination();
    }

    function renderPagination() {
        pagination.innerHTML = '';
        if (pageCount <= 1) return;
        
        const prev = document.createElement('button'); prev.innerHTML = '&laquo;'; prev.className = `px-3 py-1 border rounded text-sm ${currentPage === 1 ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-gray-50'}`; prev.onclick = () => currentPage > 1 && showPage(currentPage - 1); pagination.appendChild(prev);
        
        for (let i = 1; i <= pageCount; i++) {
            if (pageCount > 5 && i > 2 && i < pageCount - 1 && Math.abs(i - currentPage) > 1) {
                if (i === 3 || i === pageCount - 1) { const dot = document.createElement('span'); dot.innerText = '...'; dot.className = 'px-2'; pagination.appendChild(dot); }
                continue;
            }
            const btn = document.createElement('button'); btn.innerText = i; btn.className = `px-3 py-1 border rounded text-sm ${i === currentPage ? 'bg-indigo-600 text-white' : 'hover:bg-gray-50'}`; btn.onclick = () => showPage(i); pagination.appendChild(btn);
        }
        
        const next = document.createElement('button'); next.innerHTML = '&raquo;'; next.className = `px-3 py-1 border rounded text-sm ${currentPage === pageCount ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-gray-50'}`; next.onclick = () => currentPage < pageCount && showPage(currentPage + 1); pagination.appendChild(next);
    }
    showPage(1);
}

document.addEventListener('DOMContentLoaded', function () {
    switchTab('ranking');
    paginateTable('tbody-matriks', 'pagination-matriks');
    paginateTable('tbody-normalisasi_awal', 'pagination-normalisasi_awal');
    paginateTable('tbody-normalisasi', 'pagination-normalisasi');
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/pembelian/arsip_show.blade.php ENDPATH**/ ?>