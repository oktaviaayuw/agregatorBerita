<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> [cite: 199, 200, 202, 203]
    <title><?php echo e($title ?? 'Aplikasi Berita SMKN 1 Bawang'); ?></title> [cite: 205]
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> [cite: 206]
    <style>
        body { background-color: #f4f6f9; } [cite: 208, 210]
        .navbar-brand { font-weight: 700; } [cite: 211, 212]
        .card-berita { transition: 0.2s ease-in-out; } [cite: 214, 216]
        .card-berita:hover { transform: translateY(-2px); box-shadow: 0 0.5rem 1rem rgba(0,0,0,.10); } [cite: 217, 219, 220]
        .deskripsi-ringkas { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; } [cite: 221, 224, 225, 226, 227]
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm"> [cite: 230]
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('berita.index')); ?>">Berita SMKN 1 Bawang</a> [cite: 231, 232, 237]
        </div>
    </nav>
    <main class="py-4">
        <?php echo $__env->yieldContent('content'); ?> [cite: 238, 239]
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> [cite: 241, 242, 243]
</body>
</html><?php /**PATH C:\xampp\htdocs\berita-smkn_19727\berita-smkn_19727\resources\views/layouts/app.blade.php ENDPATH**/ ?>