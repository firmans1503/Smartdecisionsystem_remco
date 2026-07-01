<?php $__env->startSection('title', 'Manajemen Kriteria & Bobot'); ?>
<?php $__env->startSection('header', 'Pengaturan Parameter MOORA'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto space-y-6">
    <?php if(session('success')): ?>
    <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm">
        <p class="text-sm font-bold text-emerald-800"><?php echo e(session('success')); ?></p>
    </div>
    <?php endif; ?>

    <div class="bg-blue-50 border border-blue-200 p-5 rounded-2xl shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h4 class="font-bold text-blue-900 text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
                Pembobotan Otomatis (Metode ROC)
            </h4>
            <p class="text-xs text-blue-700 mt-1 max-w-2xl">
                Metode <strong>Rank Order Centroid (ROC)</strong> menghitung bobot kriteria secara dinamis berdasarkan urutan kepentingannya. Sistem akan membaca <strong>Kode Kriteria</strong> (C1 = Prioritas 1, C2 = Prioritas 2, dst) dan menggunakan rumus <code>W = (1/K) * Σ(1/j)</code>.
            </p>
        </div>
        <form action="<?php echo e(url('/admin/kriteria/roc')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" onclick="return confirm('Sistem akan menghitung ulang dan menimpa semua bobot kriteria saat ini menggunakan rumus ROC. Lanjutkan?')" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl hover:bg-blue-700 font-bold text-sm shadow-md transition-all flex items-center gap-2 whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Generate Bobot ROC
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-xl border overflow-hidden">
        <div class="bg-indigo-600 p-6 flex justify-between items-center">
            <div>
                <h3 class="text-white font-bold text-lg">Konfigurasi Kriteria & Bobot</h3>
                <p class="text-indigo-100 text-xs mt-1">Total bobot ideal adalah 1.00 (100%).</p>
            </div>
            <button onclick="openModal('addKriteriaModal')" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-bold text-sm transition-all flex items-center gap-2 border border-white/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kriteria
            </button>
        </div>
        
        <form action="<?php echo e(url('/admin/kriteria/update')); ?>" method="POST" class="p-6">
            <?php echo csrf_field(); ?>
            <div class="space-y-4">
                <?php $__currentLoopData = $kriterias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 group relative">
                    
                    <button type="button" 
                        onclick="confirmDelete('<?php echo e(url('/admin/kriteria/' . $k->id)); ?>')"
                        class="absolute -top-2 -right-2 w-8 h-8 bg-white border border-red-100 text-red-500 rounded-full shadow-md hover:bg-red-500 hover:text-white transition-all flex items-center justify-center opacity-0 group-hover:opacity-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                        <div class="md:col-span-2">
                            <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Kode</label>
                            <input type="text" name="kriteria[<?php echo e($k->id); ?>][kode]" value="<?php echo e($k->kode); ?>" 
                                class="w-full bg-white border-gray-200 rounded-lg text-sm font-black text-indigo-600 focus:ring-indigo-500">
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Nama Kriteria</label>
                            <input type="text" name="kriteria[<?php echo e($k->id); ?>][nama]" value="<?php echo e($k->nama); ?>" 
                                class="w-full bg-white border-gray-200 rounded-lg text-sm font-bold text-gray-700 focus:ring-indigo-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Bobot</label>
                            <input type="number" step="0.01" name="kriteria[<?php echo e($k->id); ?>][bobot]" value="<?php echo e($k->bobot); ?>" 
                                class="w-full bg-white border-gray-200 rounded-lg text-sm font-bold text-gray-700 focus:ring-indigo-500">
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-[9px] font-bold text-gray-400 uppercase mb-1">Jenis</label>
                            <select name="kriteria[<?php echo e($k->id); ?>][jenis]" 
                                class="w-full bg-white border-gray-200 rounded-lg text-sm font-bold text-gray-700 focus:ring-indigo-500">
                                <option value="Benefit" <?php echo e($k->jenis == 'Benefit' ? 'selected' : ''); ?>>Benefit (+)</option>
                                <option value="Cost" <?php echo e($k->jenis == 'Cost' ? 'selected' : ''); ?>>Cost (-)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl hover:bg-indigo-700 font-bold shadow-lg transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Simpan Semua Perubahan
                </button>
            </div>
        </form>
    </div>
</div>


<div id="addKriteriaModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeModal('addKriteriaModal')"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="bg-indigo-600 p-4 text-white flex justify-between items-center">
                <h3 class="font-bold">Tambah Kriteria Baru</h3>
                <button onclick="closeModal('addKriteriaModal')" class="text-white/80 hover:text-white">✕</button>
            </div>
            <form action="<?php echo e(url('/admin/kriteria')); ?>" method="POST" class="p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kode Kriteria (Contoh: C5)</label>
                    <input type="text" name="kode" required placeholder="C5" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Kriteria</label>
                    <input type="text" name="nama" required placeholder="Contoh: Kedisiplinan" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Bobot (0.00)</label>
                        <input type="number" step="0.01" name="bobot" required value="0.10" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Jenis</label>
                        <select name="jenis" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                            <option value="Benefit">Benefit</option>
                            <option value="Cost">Cost</option>
                        </select>
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-bold hover:bg-indigo-700 transition-all shadow-lg">
                        Tambah Kriteria
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<form id="deleteForm" method="POST" class="hidden">
    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
</form>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    function confirmDelete(url) {
        if (confirm('Yakin ingin menghapus kriteria ini? Ini akan mempengaruhi perhitungan sistem.')) {
            const form = document.getElementById('deleteForm');
            form.action = url;
            form.submit();
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/admin/kriteria.blade.php ENDPATH**/ ?>