<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Trayek: <?php echo e($trayek['nama']); ?></title>
</head>
<body>
    <h1>Edit Trayek: <?php echo e($trayek['nama']); ?></h1>

    <form action="<?php echo e(route('trayek.update', ['id_trayek' => $trayek['id']])); ?>" method="post">
        <?php echo csrf_field(); ?>
        <label for="nama">Nama Trayek:</label><br>
        <input type="text" id="nama" name="nama" value="<?php echo e($trayek['nama']); ?>" style="width: 300px;"><br><br>

        <label for="jalur_lewat">Jalur yang Dilewati:</label><br>
        <textarea id="jalur_lewat" name="jalur_lewat" rows="4" cols="50"><?php echo e($trayek['jalur_lewat']); ?></textarea><br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>
    <br>
    <a href="<?php echo e(route('trayek.index')); ?>">Batal</a>
</body>
</html><?php /**PATH C:\xampp\htdocs\Laravel\blade\resources\views/trayek/edit.blade.php ENDPATH**/ ?>