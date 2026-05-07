 [cite: 249]
<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-1">Daftar Berita</h2> [cite: 251, 252, 253, 254]
            <p class="text-muted mb-0">Data berita diambil dari website SMKN 1 Bawang.</p> [cite: 255, 256]
        </div>
        <div class="col-lg-4 d-flex gap-2 justify-content-lg-end mt-3 mt-lg-0"> [cite: 260, 261]
            <a href="<?php echo e(route('berita.sync')); ?>" class="btn btn-success">Sinkronkan Berita</a> [cite: 263, 265]
            <form action="<?php echo e(route('berita.truncate')); ?>" method="POST" onsubmit="return confirm('Yakin?')"> [cite: 266, 267, 268]
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-danger">Hapus Semua</button> [cite: 271]
            </form>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div> [cite: 277, 278]
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="<?php echo e(route('berita.index')); ?>" method="GET"> [cite: 286, 287, 288]
                <div class="row g-2">
                    <div class="col-md-10">
                        <input type="text" name="keyword" class="form-control" placeholder="Cari..." value="<?php echo e($keyword); ?>"> [cite: 290, 291, 293, 294, 295, 297]
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">Cari</button> [cite: 300, 301]
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $beritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $berita): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card card-berita border-0 shadow-sm mb-3"> [cite: 308, 309]
            <div class="card-body">
                <h4 class="fw-bold mb-2"><?php echo e($berita->judul); ?></h4> [cite: 310]
                <div class="mb-2 text-muted small">
                    <span><strong>Tanggal:</strong> <?php echo e($berita->tanggal_publish ? $berita->tanggal_publish->format('d-m-Y H:i') : '-'); ?></span> [cite: 311, 312, 315]
                    <span class="ms-3"><strong>Author:</strong> <?php echo e($berita->author ?: '-'); ?></span> [cite: 316, 317, 318]
                </div>
                <div class="mb-2"><strong>Kategori:</strong> <span class="text-primary"><?php echo e($berita->kategori); ?></span></div> [cite: 324, 325]
                <p class="deskripsi-ringkas text-secondary mb-3"><?php echo e($berita->deskripsi ?: 'Tidak ada deskripsi.'); ?></p> [cite: 327, 329]
                <a href="<?php echo e($berita->link); ?>" target="_blank" class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a> [cite: 330, 331, 332]
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="alert alert-secondary text-center">Belum ada data berita.</div> [cite: 336, 337]
    <?php endif; ?>

    <div class="mt-4"><?php echo e($beritas->links('pagination::bootstrap-5')); ?></div> [cite: 341, 342]
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\berita-smkn_19727\berita-smkn_19727\resources\views/berita/index.blade.php ENDPATH**/ ?>