<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Rute Trayek</title>
    <style>
        body { font-family: sans-serif; display: flex; }
        .sidebar { width: 30%; border-right: 1px solid #ccc; padding: 15px; height: 100vh; }
        .content { width: 70%; padding: 15px; }
        .sidebar h2 { margin-top: 0; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li a { display: block; padding: 8px; text-decoration: none; color: #007bff; border-radius: 4px; }
        .sidebar ul li a:hover { background-color: #f0f0f0; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Pilih Trayek</h2>
        <ul style="font-size: 14px;">
            <?php $__currentLoopData = $semua_trayek; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trayek): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <a href="<?php echo e(route('trayek.show', ['id_trayek' => $trayek['id']])); ?>">
                        <?php echo e($trayek['nama']); ?>

                    </a>
                    <div style="margin-left: 10px; margin-bottom: 10px;">
                        <a href="<?php echo e(route('trayek.edit', ['id_trayek' => $trayek['id']])); ?>" style="font-size: 12px;">Edit</a> |
                        <a href="<?php echo e(route('trayek.confirmDelete', ['id_trayek' => $trayek['id']])); ?>" style="font-size: 12px; color: red;">Hapus</a>
                    </div>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>

    <div class="content">
        <?php if(isset($trayek_dipilih)): ?>
            <h1>Rute: <?php echo e($trayek_dipilih['nama']); ?></h1>
            <p><strong>Jalur yang Dilewati:</strong></p>
            <p><?php echo e($trayek_dipilih['jalur_lewat']); ?></p>
            <hr>
            <img src="<?php echo e($trayek_dipilih['gambar_peta']); ?>" alt="Peta Simulasi">
        <?php else: ?>
            <h1>Selamat Datang</h1>
            <p>Silakan pilih salah satu trayek dari menu di samping untuk melihat detail rute pada peta.</p>
        <?php endif; ?>
    </div>

</body>
</html><?php /**PATH C:\xampp\htdocs\Laravel\blade\resources\views/trayek/index.blade.php ENDPATH**/ ?>