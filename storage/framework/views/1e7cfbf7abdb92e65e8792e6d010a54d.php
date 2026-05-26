<?php $__env->startSection('content'); ?>
<h1>Редактировать путешествие</h1>

<form action="<?php echo e(route('travels.update', $travel)); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <?php echo $__env->make('travel._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <button type="submit" class="btn btn-primary">Обновить</button>
    <a href="<?php echo e(route('travels.index')); ?>" class="btn btn-secondary">Отмена</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\OSPanel\home\travel-diary\resources\views/travel/edit.blade.php ENDPATH**/ ?>