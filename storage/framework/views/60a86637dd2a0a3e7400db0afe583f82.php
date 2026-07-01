<?php $__env->startSection('title', 'Manajemen Pengguna'); ?>
<?php $__env->startSection('header', 'Pengaturan Hak Akses Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    
    <?php if(session('success')): ?>
    <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm">
        <p class="text-sm font-bold text-emerald-800"><?php echo e(session('success')); ?></p>
    </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
        <p class="text-sm font-bold text-red-800"><?php echo e(session('error')); ?></p>
    </div>
    <?php endif; ?>

    
    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-slate-50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Daftar Pengguna Sistem</h3>
                <p class="text-xs text-gray-500">Kelola akun dan role akses untuk setiap staf.</p>
            </div>
            <button onclick="openModal('addModal')" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 font-bold text-sm shadow-md transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah User
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-[10px] uppercase tracking-widest font-black">
                        <th class="p-4 border-b">ID</th>
                        <th class="p-4 border-b">Nama Pengguna</th>
                        <th class="p-4 border-b">Email</th>
                        <th class="p-4 border-b">Role / Jabatan</th>
                        <th class="p-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4 text-xs font-mono text-gray-400">#<?php echo e($user->id); ?></td>
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs uppercase">
                                    <?php echo e(substr($user->name, 0, 1)); ?>

                                </div>
                                <span class="font-bold text-gray-800 text-sm"><?php echo e($user->name); ?></span>
                            </div>
                        </td>
                        <td class="p-4 text-sm text-gray-600"><?php echo e($user->email ?: '-'); ?></td>
                        <td class="p-4">
                            <?php
                                $roleColors = [
                                    'admin' => 'bg-red-100 text-red-700',
                                    'timbangan' => 'bg-blue-100 text-blue-700',
                                    'pembelian' => 'bg-emerald-100 text-emerald-700',
                                    'pimpinan' => 'bg-purple-100 text-purple-700'
                                ];
                            ?>
                            <span class="px-2 py-1 rounded-md text-[10px] font-black uppercase tracking-tight <?php echo e($roleColors[$user->role] ?? 'bg-gray-100'); ?>">
                                <?php echo e($user->role); ?>

                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex justify-center gap-2">
                                <button onclick="editUser(<?php echo e(json_encode($user)); ?>)" class="p-1.5 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors border border-indigo-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <form action="<?php echo e(url('/admin/users/' . $user->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition-colors border border-red-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div id="addModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeModal('addModal')"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="bg-indigo-600 p-4 text-white flex justify-between items-center">
                <h3 class="font-bold">Tambah Pengguna Baru</h3>
                <button onclick="closeModal('addModal')" class="text-white/80 hover:text-white">✕</button>
            </div>
            <form action="<?php echo e(url('/admin/users')); ?>" method="POST" class="p-6 space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email</label>
                    <input type="email" name="email" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Role / Jabatan</label>
                    <select name="role" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        <option value="admin">Admin</option>
                        <option value="timbangan">Juru Timbang</option>
                        <option value="pembelian">Kepala Pembelian</option>
                        <option value="pimpinan">Pimpinan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password</label>
                    <input type="password" name="password" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200">
                        Simpan Data User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div id="editModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black/50 transition-opacity" onclick="closeModal('editModal')"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
            <div class="bg-indigo-600 p-4 text-white flex justify-between items-center">
                <h3 class="font-bold">Edit Pengguna</h3>
                <button onclick="closeModal('editModal')" class="text-white/80 hover:text-white">✕</button>
            </div>
            <form id="editForm" method="POST" class="p-6 space-y-4">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="edit_name" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email</label>
                    <input type="email" name="email" id="edit_email" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Role / Jabatan</label>
                    <select name="role" id="edit_role" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        <option value="admin">Admin</option>
                        <option value="timbangan">Juru Timbang</option>
                        <option value="pembelian">Kepala Pembelian</option>
                        <option value="pimpinan">Pimpinan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password (Kosongkan jika tidak ganti)</label>
                    <input type="password" name="password" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200">
                        Update Data User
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

    function editUser(user) {
        document.getElementById('editForm').action = "<?php echo e(url('/admin/users')); ?>/" + user.id;
        document.getElementById('edit_name').value = user.name;
        document.getElementById('edit_email').value = user.email || '';
        document.getElementById('edit_role').value = user.role;
        openModal('editModal');
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/admin/users.blade.php ENDPATH**/ ?>