<?php $__env->startSection('content'); ?>
<h1 class="mb-4">Все путешествия</h1>

<?php if($travels->count() > 0): ?>
    <div class="row">
        <?php $__currentLoopData = $travels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $travel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if($travel->image_path): ?>
                        <img src="<?php echo e(asset('storage/'.$travel->image_path)); ?>" class="card-img-top" alt="<?php echo e($travel->title); ?>">
                    <?php else: ?>
                        <div class="card-img-top bg-light text-center py-5">🌍</div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo e($travel->title); ?></h5>
                        <p class="card-text"><?php echo e(Str::limit($travel->description, 100)); ?></p>
                        <p class="text-muted">
                            <small>Автор: <?php echo e($travel->user->name); ?></small>
                        </p>
                        <a href="<?php echo e(route('public.show', $travel)); ?>" class="btn btn-primary">Подробнее</a>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php echo e($travels->links()); ?>

<?php else: ?>
    <p>Пока нет опубликованных путешествий.</p>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\OSPanel\home\travel-diary\resources\views/public/index.blade.php ENDPATH**/ ?>