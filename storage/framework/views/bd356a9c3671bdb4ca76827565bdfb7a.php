<?php $__env->startSection('content'); ?>
<div class="text-center mt-5">
    <h1 class="display-4">🌍 Дневник путешествий</h1>
    <p class="lead">Делитесь своими путешествиями с миром!</p>
    <div class="mt-4">
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('travels.index')); ?>" class="btn btn-primary btn-lg m-2">Мои путешествия</a>
        <?php else: ?>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-lg m-2">Начать сейчас</a>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-primary btn-lg m-2">Войти</a>
        <?php endif; ?>
        <a href="<?php echo e(route('public.index')); ?>" class="btn btn-success btn-lg m-2">Смотреть все путешествия</a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\OSPanel\home\travel-diary\resources\views/welcome.blade.php ENDPATH**/ ?>