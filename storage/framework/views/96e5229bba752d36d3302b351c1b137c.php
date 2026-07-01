<?php $__env->startSection('title', 'Data Pemasok'); ?>
<?php $__env->startSection('header', 'Manajemen Data Pemasok'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <?php if(session('success')): ?>
    <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm">
        <p class="text-sm font-bold text-emerald-800"><?php echo e(session('success')); ?></p>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center bg-slate-50 gap-4">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Basis Data Pemasok</h3>
                <p class="text-xs text-gray-500">Kelola informasi mitra pemasok karet PT. Remco Rubber.</p>
            </div>
            
            <div class="flex items-center gap-3 w-full md:w-auto">
                
                <form action="<?php echo e(url('/admin/pemasok')); ?>" method="GET" class="relative flex-1 md:w-64">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama/daerah..." 
                        class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </form>
                
                <button onclick="openModal('addPemasokModal')" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 font-bold text-sm shadow-md transition-all flex items-center gap-2 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Pemasok
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest font-black border-b">
                        <th class="p-4">No.</th>
                        <th class="p-4">Nama Pemasok</th>
                        <th class="p-4">Asal Daerah</th>
                        <th class="p-4">No Telepon</th>
                        <th class="p-4 text-center">Aksi</th>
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
                        <td class="p-4">
                            <div class="flex justify-center gap-2">
                                <button onclick="editPemasok(<?php echo e(json_encode($p)); ?>)" class="p-1.5 text-indigo-600 hover:bg-indigo-50 rounded-lg border border-indigo-100 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form action="<?php echo e(url('/admin/pemasok/' . $p->id)); ?>" method="POST" onsubmit="return confirm('Hapus pemasok ini? Semua riwayat transaksinya juga akan terhapus.')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg border border-red-100 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="p-10 text-center text-gray-400 italic">Data tidak ditemukan.</td>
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
</div>


<div id="addPemasokModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeModal('addPemasokModal')"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="bg-indigo-600 p-4 text-white flex justify-between items-center">
                <h3 class="font-bold">Tambah Pemasok Baru</h3>
                <button onclick="closeModal('addPemasokModal')" class="text-white/80 hover:text-white">✕</button>
            </div>
            <form action="<?php echo e(url('/admin/pemasok')); ?>" method="POST" class="p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Pemasok</label>
                    <input type="text" name="nama" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Asal Daerah</label>
                    <input type="text" name="asal_daerah" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nomor Telepon</label>
                    <input type="text" name="no_telp" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-bold hover:bg-indigo-700 transition-all shadow-lg">
                        Simpan Data Pemasok
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div id="editPemasokModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeModal('editPemasokModal')"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="bg-indigo-600 p-4 text-white flex justify-between items-center">
                <h3 class="font-bold">Edit Data Pemasok</h3>
                <button onclick="closeModal('editPemasokModal')" class="text-white/80 hover:text-white">✕</button>
            </div>
            <form id="editForm" method="POST" class="p-6 space-y-4">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Pemasok</label>
                    <input type="text" name="nama" id="edit_nama" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Asal Daerah</label>
                    <input type="text" name="asal_daerah" id="edit_daerah" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nomor Telepon</label>
                    <input type="text" name="no_telp" id="edit_telp" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-bold hover:bg-indigo-700 transition-all shadow-lg">
                        Update Data Pemasok
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
    function editPemasok(data) {
        document.getElementById('editForm').action = "<?php echo e(url('/admin/pemasok')); ?>/" + data.id;
        document.getElementById('edit_nama').value = data.nama;
        document.getElementById('edit_daerah').value = data.asal_daerah;
        document.getElementById('edit_telp').value = data.no_telp || '';
        openModal('editPemasokModal');
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/admin/pemasok.blade.php ENDPATH**/ ?>