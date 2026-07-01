<?php $__env->startSection('title', 'Edit Transaksi'); ?>
<?php $__env->startSection('header', 'Edit Transaksi Harian'); ?>

<?php $__env->startSection('sidebar-menu'); ?>
    <a href="<?php echo e(url('/timbangan/dashboard')); ?>" class="block py-2 px-4 rounded bg-blue-600 text-white font-medium">Dashboard</a>
    <a href="<?php echo e(url('/timbangan/input')); ?>" class="block py-2 px-4 rounded hover:bg-slate-800 transition text-slate-400">Input Transaksi</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gray-50">
            <h3 class="font-bold text-gray-800 text-lg">Edit Transaksi</h3>
            <p class="text-sm text-gray-500">Ubah data transaksi harian di bawah ini.</p>
        </div>
        
        <form action="<?php echo e(url('/timbangan/update/'.$transaksi->id)); ?>" method="POST" class="p-6 space-y-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Pemasok</label>
                <select name="pemasok_id" required class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <option value="">-- Pilih Pemasok --</option>
                    <?php $__currentLoopData = $pemasoks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pemasok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($pemasok->id); ?>" <?php echo e($transaksi->pemasok_id == $pemasok->id ? 'selected' : ''); ?>>
                            <?php echo e(ucwords($pemasok->nama)); ?> (<?php echo e(ucwords($pemasok->asal_daerah)); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['pemasok_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" required class="w-full p-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none" value="<?php echo e($transaksi->tanggal); ?>">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Berat Bersih (Tonase)</label>
                    <div class="relative">
                        <input type="number" name="jumlah" required placeholder="0.000" step="0.001" min="0" value="<?php echo e($transaksi->jumlah); ?>" class="w-full p-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <span class="absolute right-3 top-3 text-gray-400 font-bold">Ton</span>
                    </div>
                </div>

                <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kualitas Mutu</label>
                    <select name="jenis" required class="w-full p-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">-- Pilih Mutu --</option>
                        <option value="Kering" <?php echo e($transaksi->jenis == 'Kering' ? 'selected' : ''); ?>>A (Kering) - Bobot 5</option>
                        <option value="Basah" <?php echo e($transaksi->jenis == 'Basah' ? 'selected' : ''); ?>>B (Basah) - Bobot 3</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Potongan (%)</label>
                    <div class="relative">
                        <input type="number" name="potongan" required placeholder="0.00" step="0.01" min="0" value="<?php echo e($transaksi->potongan); ?>" class="w-full p-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <span class="absolute right-3 top-3 text-gray-400 font-bold">%</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                <a href="<?php echo e(url('/timbangan/dashboard')); ?>" class="px-6 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 shadow-lg shadow-indigo-200">Update Transaksi</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/timbangan/edit.blade.php ENDPATH**/ ?>