<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Мои путешествия</h1>
    <a href="<?php echo e(route('travels.create')); ?>" class="btn btn-primary">Добавить путешествие</a>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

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
                            <small><?php echo e($travel->created_at->format('d.m.Y')); ?></small>
                        </p>
                        <div class="btn-group">
                            <a href="<?php echo e(route('travels.show', $travel)); ?>" class="btn btn-sm btn-outline-primary">Просмотр</a>
                            <a href="<?php echo e(route('travels.edit', $travel)); ?>" class="btn btn-sm btn-outline-secondary">Изменить</a>
                            <form action="<?php echo e(route('travels.destroy', $travel)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить?')">Удалить</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php echo e($travels->links()); ?>

<?php else: ?>
    <p>У вас пока нет путешествий. <a href="<?php echo e(route('travels.create')); ?>">Добавить первое</a></p>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\OSPanel\home\travel-diary\resources\views/travel/index.blade.php ENDPATH**/ ?>