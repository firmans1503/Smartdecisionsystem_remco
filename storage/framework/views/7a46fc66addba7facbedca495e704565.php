<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .header { text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 20px; }
        .info { margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="header">
        LAPORAN HASIL PEMERINGKATAN PEMASOK (MOORA)<br>
        PT. REMCO RUBBER INDONESIA
    </div>

    <div class="info">
        <strong>Periode:</strong> <?php echo e($startDate ?: 'Semua'); ?> s/d <?php echo e($endDate ?: 'Semua'); ?><br>
        <strong>Status Filter:</strong> <?php echo e(strtoupper($status)); ?><br>
        <strong>Dicetak pada:</strong> <?php echo e(date('d-m-Y H:i:s')); ?>

    </div>

    <table>
        <thead>
            <tr>
                <th>Ranking</th>
                <th>Nama Pemasok</th>
                <th>Asal Daerah</th>
                <th>Tonase (C1)</th>
                <th>Frekuensi (C2)</th>
                <th>Mutu (C3)</th>
                <th>Potongan (C4)</th>
                <th>Nilai Yi (Optimization)</th>
                <th>Status Kelayakan</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($row['rank']); ?></td>
                <td><?php echo e(strtoupper($row['nama'])); ?></td>
                <td><?php echo e(strtoupper($row['daerah'])); ?></td>
                <td><?php echo e(number_format($row['c1'], 3, ',', '.')); ?></td>
                <td><?php echo e($row['c2']); ?></td>
                <td><?php echo e(number_format($row['c3'], 2, ',', '.')); ?></td>
                <td><?php echo e(number_format($row['c4'], 2, ',', '.')); ?>%</td>
                <td><?php echo e(number_format($row['yi'], 6, ',', '.')); ?></td>
                <td><?php echo e($row['status']); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH D:\laragon\www\SmartDecisionSystemm\resources\views/pembelian/excel.blade.php ENDPATH**/ ?>