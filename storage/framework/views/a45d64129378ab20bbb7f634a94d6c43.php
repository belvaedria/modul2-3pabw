<!DOCTYPE html>
<html>
<head>
    <title>Hasil Rute Navigasi</title>
</head>
<body>
    <h2>Hasil Pencarian Rute</h2>
    <p>Menampilkan rute dari:</p>
    <h3><strong><?php echo e($titik_awal); ?></strong> ke <strong><?php echo e($tujuan); ?></strong></h3>

    <hr>

    <div style="border: 1px solid black; padding: 10px; text-align: center;">
        <p><strong>[Ini adalah simulasi tampilan peta]</strong></p>
        <img src="https://via.placeholder.com/600x400.png?text=Peta+Rute+Jalan" alt="Simulasi Peta">
        <p>Petunjuk jalan akan ditampilkan di sini.</p>
    </div>
    <br>
    <a href="<?php echo e(route('navigasi.index')); ?>">Cari Rute Lain</a>
</body>
</html><?php /**PATH C:\xampp\htdocs\Laravel\blade\resources\views/navigasi/hasil.blade.php ENDPATH**/ ?>