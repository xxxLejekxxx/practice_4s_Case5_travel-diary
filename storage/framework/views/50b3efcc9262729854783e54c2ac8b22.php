<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><?php echo e($travel->title); ?></h1>
    <div>
        <a href="<?php echo e(route('travels.edit', $travel)); ?>" class="btn btn-warning">Изменить</a>
        <form action="<?php echo e(route('travels.destroy', $travel)); ?>" method="POST" class="d-inline">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <?php if($travel->image_path): ?>
            <img src="<?php echo e(asset('storage/'.$travel->image_path)); ?>" class="img-fluid rounded mb-3" alt="<?php echo e($travel->title); ?>">
        <?php endif; ?>

        <p><?php echo e($travel->description); ?></p>

        <div id="map" class="map-container mb-3 rounded"></div>

        <?php if($travel->visit_places): ?>
            <h4>Места для посещения</h4>
            <p><?php echo e($travel->visit_places); ?></p>
        <?php endif; ?>

        <?php if($travel->cultural_places): ?>
            <h4>Культурное наследие</h4>
            <ul>
                <?php $__currentLoopData = $travel->cultural_places; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $place): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e(trim($place)); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        <?php endif; ?>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body">
                <h5>Информация</h5>
                <p><strong>Автор:</strong> <?php echo e($travel->user->name); ?></p>
                <p><strong>Дата:</strong> <?php echo e($travel->created_at->format('d.m.Y')); ?></p>
                <?php if($travel->cost): ?>
                    <p><strong>Стоимость:</strong> <?php echo e(number_format($travel->cost, 2)); ?> ₽</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5>Рейтинги</h5>
                <?php if($travel->mobility_rating): ?>
                    <p>Удобство передвижения:
                        <?php for($i=1; $i<=5; $i++): ?>
                            <span class="text-warning"><?php echo e($i <= $travel->mobility_rating ? '★' : '☆'); ?></span>
                        <?php endfor; ?>
                    </p>
                <?php endif; ?>
                <?php if($travel->safety_rating): ?>
                    <p>Безопасность:
                        <?php for($i=1; $i<=5; $i++): ?>
                            <span class="text-warning"><?php echo e($i <= $travel->safety_rating ? '★' : '☆'); ?></span>
                        <?php endfor; ?>
                    </p>
                <?php endif; ?>
                <?php if($travel->population_rating): ?>
                    <p>Населенность:
                        <?php for($i=1; $i<=5; $i++): ?>
                            <span class="text-warning"><?php echo e($i <= $travel->population_rating ? '★' : '☆'); ?></span>
                        <?php endfor; ?>
                    </p>
                <?php endif; ?>
                <?php if($travel->vegetation_rating): ?>
                    <p>Растительность:
                        <?php for($i=1; $i<=5; $i++): ?>
                            <span class="text-warning"><?php echo e($i <= $travel->vegetation_rating ? '★' : '☆'); ?></span>
                        <?php endfor; ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    ymaps.ready(function () {
        var map = new ymaps.Map('map', {
            center: [<?php echo e($travel->latitude); ?>, <?php echo e($travel->longitude); ?>],
            zoom: 13,
            controls: ['zoomControl', 'fullscreenControl']
        });

        var marker = new ymaps.Placemark(
            [<?php echo e($travel->latitude); ?>, <?php echo e($travel->longitude); ?>],
            {
                hintContent: '<?php echo e($travel->title); ?>',
                balloonContent: '<strong><?php echo e($travel->title); ?></strong><br><?php echo e(Str::limit($travel->description, 100)); ?>'
            },
            {
                preset: 'islands#redDotIcon'
            }
        );

        map.geoObjects.add(marker);
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\OSPanel\home\travel-diary\resources\views/travel/show.blade.php ENDPATH**/ ?>