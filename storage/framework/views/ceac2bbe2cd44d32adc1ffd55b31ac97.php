<!DOCTYPE html>
<html>
<head>
    <title>Pencarian Rute Navigasi</title>
</head>
<body>
    <h2>Cari Rute Perjalanan Anda</h2>

    <?php if(session('error')): ?>
        <p style="color:red;"><?php echo e(session('error')); ?></p>
    <?php endif; ?>

    <form action="<?php echo e(route('navigasi.cari')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <label>Titik Awal:</label><br>
        <input type="text" name="titik_awal" placeholder="Contoh: Stasiun Bandung"><br><br>

        <label>Tujuan:</label><br>
        <input type="text" name="tujuan" placeholder="Contoh: Gedung Sate"><br><br>

        <button type="submit">Cari Rute</button>
    </form>
</body>
</html><?php /**PATH C:\xampp\htdocs\Laravel\blade\resources\views/navigasi/index.blade.php ENDPATH**/ ?>