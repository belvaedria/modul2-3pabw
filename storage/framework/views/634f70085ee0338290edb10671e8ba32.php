<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title'); ?> | Praktikum Laravel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        header, footer { background: #f5f5f5; padding: 10px; text-align: center; }
        nav a { margin: 0 10px; text-decoration: none; }
        .card { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 6px; }
        .course { background: #eef; margin: 3px; padding: 5px; display: inline-block; border-radius: 4px; }
    </style>
</head>
<body>
    <header>
        <h1>Praktikum Laravel</h1>
        <nav>
            <a href="<?php echo e(route('students.index')); ?>">Mahasiswa</a>
        </nav>
    </header>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    
    <footer>
        <p>&copy; 2025 Praktikum Laravel Edliza Belvaedria</p>
    </footer>
</body>
</html><?php /**PATH C:\xampp\htdocs\Laravel\blade\resources\views/layouts/main.blade.php ENDPATH**/ ?>