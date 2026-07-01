

<?php $__env->startSection('title', 'Input Transaksi'); ?>
<?php $__env->startSection('header', 'Input Transaksi Baru'); ?>

<?php $__env->startSection('sidebar-menu'); ?>
    <a href="<?php echo e(url('/timbangan/dashboard')); ?>" class="block py-2 px-4 rounded hover:bg-slate-800 transition text-slate-400">Dashboard</a>
    <a href="<?php echo e(url('/timbangan/input')); ?>" class="block py-2 px-4 rounded bg-blue-600 text-white font-medium">Input Transaksi</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gray-50">
            <h3 class="font-bold text-gray-800 text-lg">Form Penimbangan Karet</h3>
            <p class="text-sm text-gray-500">Silahkan isi data transaksi harian di bawah ini.</p>
        </div>
        
        <form action="<?php echo e(url('/timbangan/input')); ?>" method="POST" class="p-6 space-y-6">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Pemasok</label>
                <select name="pemasok_id" required class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    <option value="">-- Pilih Pemasok --</option>
                    <?php $__currentLoopData = $pemasoks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pemasok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($pemasok->id); ?>"><?php echo e(ucwords($pemasok->nama)); ?> (<?php echo e(ucwords($pemasok->asal_daerah)); ?>)</option>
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
                    <input type="date" name="tanggal" required class="w-full p-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none" value="<?php echo e(date('Y-m-d')); ?>">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Berat Bersih (kg)</label>
                    <div class="relative">
                        <input type="number" name="jumlah" id="jumlah_kg" required placeholder="Masukkan berat dalam kg" step="1" min="0" class="w-full p-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none" oninput="updateTonPreview()">
                        <span class="absolute right-3 top-3 text-gray-400 font-bold">kg</span>
                    </div>
                    <p class="text-xs text-indigo-600 mt-1" id="ton_preview">Setara dengan: <strong>0,000</strong> Ton</p>
                </div>

                <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kualitas Mutu</label>
                    <select name="jenis" required class="w-full p-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">-- Pilih Mutu --</option>
                        <option value="Kering">A (Kering) - Bobot 5</option>
                        <option value="Basah">B (Basah) - Bobot 3</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Potongan (%)</label>
                    <div class="relative">
                        <input type="number" name="potongan" required placeholder="0.00" step="0.01" min="0" value="0" class="w-full p-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <span class="absolute right-3 top-3 text-gray-400 font-bold">%</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
                <a href="<?php echo e(url('/timbangan/dashboard')); ?>" class="px-6 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 shadow-lg shadow-indigo-200">Simpan Transaksi</button>
            </div>
        </form>

<script>
function updateTonPreview() {
    const kg = parseFloat(document.getElementById('jumlah_kg').value) || 0;
    const ton = kg / 1000;
    const formatted = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 3, maximumFractionDigits: 3 }).format(ton);
    document.getElementById('ton_preview').innerHTML = 'Setara dengan: <strong>' + formatted + '</strong> Ton';
}
</script>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/timbangan/create.blade.php ENDPATH**/ ?>