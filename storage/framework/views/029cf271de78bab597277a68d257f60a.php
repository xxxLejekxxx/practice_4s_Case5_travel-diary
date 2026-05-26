<div class="mb-3">
    <label class="form-label">Название</label>
    <input type="text" name="title" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('title', $travel->title ?? '')); ?>" required>
    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-3">
    <label class="form-label">Описание</label>
    <textarea name="description" class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="4" required><?php echo e(old('description', $travel->description ?? '')); ?></textarea>
    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Широта</label>
        <input type="number" step="any" name="latitude" id="latitude" class="form-control <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('latitude', $travel->latitude ?? '55.7558')); ?>" required>
        <?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="col-md-6">
        <label class="form-label">Долгота</label>
        <input type="number" step="any" name="longitude" id="longitude" class="form-control <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('longitude', $travel->longitude ?? '37.6173')); ?>" required>
        <?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
</div>

<div id="map" class="map-container mb-3"></div>

<div class="mb-3">
    <label class="form-label">Изображение</label>
    <input type="file" name="image" class="form-control <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-3">
    <label class="form-label">Стоимость путешествия (₽)</label>
    <input type="number" step="0.01" name="cost" class="form-control <?php $__errorArgs = ['cost'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('cost', $travel->cost ?? '')); ?>">
    <?php $__errorArgs = ['cost'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-3">
    <label class="form-label">Места культурного наследия (через запятую)</label>
    <input type="text" name="cultural_places" class="form-control <?php $__errorArgs = ['cultural_places'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('cultural_places', isset($travel) && $travel->cultural_places ? implode(',', $travel->cultural_places) : '')); ?>">
    <?php $__errorArgs = ['cultural_places'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<div class="mb-3">
    <label class="form-label">Места для посещения</label>
    <textarea name="visit_places" class="form-control <?php $__errorArgs = ['visit_places'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="3"><?php echo e(old('visit_places', $travel->visit_places ?? '')); ?></textarea>
    <?php $__errorArgs = ['visit_places'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>

<h4 class="mb-3">Оценки (1-5)</h4>
<div class="row mb-3">
    <div class="col-md-3">
        <label class="form-label">Удобство передвижения</label>
        <input type="number" min="1" max="5" name="mobility_rating" class="form-control" value="<?php echo e(old('mobility_rating', $travel->mobility_rating ?? '')); ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Безопасность</label>
        <input type="number" min="1" max="5" name="safety_rating" class="form-control" value="<?php echo e(old('safety_rating', $travel->safety_rating ?? '')); ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Населенность</label>
        <input type="number" min="1" max="5" name="population_rating" class="form-control" value="<?php echo e(old('population_rating', $travel->population_rating ?? '')); ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Растительность</label>
        <input type="number" min="1" max="5" name="vegetation_rating" class="form-control" value="<?php echo e(old('vegetation_rating', $travel->vegetation_rating ?? '')); ?>">
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    ymaps.ready(function () {
        var latInput = document.getElementById('latitude');
        var lngInput = document.getElementById('longitude');

        var lat = parseFloat(latInput.value) || 55.7558;
        var lng = parseFloat(lngInput.value) || 37.6173;

        var map = new ymaps.Map('map', {
            center: [lat, lng],
            zoom: 5,
            controls: ['zoomControl', 'searchControl', 'typeSelector']
        });

        var marker = new ymaps.Placemark([lat, lng], {
            hintContent: 'Перетащите метку или кликните по карте'
        }, {
            draggable: true,
            preset: 'islands#redDotIcon'
        });

        map.geoObjects.add(marker);

        // Обновление координат при перетаскивании метки
        marker.events.add('dragend', function (e) {
            var coords = marker.geometry.getCoordinates();
            latInput.value = coords[0].toFixed(7);
            lngInput.value = coords[1].toFixed(7);
        });

        // Обновление координат при клике по карте
        map.events.add('click', function (e) {
            var coords = e.get('coords');
            marker.geometry.setCoordinates(coords);
            latInput.value = coords[0].toFixed(7);
            lngInput.value = coords[1].toFixed(7);
        });

        // Поиск места
        var searchControl = new ymaps.control.SearchControl({
            options: {
                provider: 'yandex#search',
                noPlacemark: true
            }
        });

        map.controls.add(searchControl);

        searchControl.events.add('resultselect', function (e) {
            var index = e.get('index');
            searchControl.getResult(index).then(function (result) {
                var coords = result.geometry.getCoordinates();
                marker.geometry.setCoordinates(coords);
                map.setCenter(coords, 15);
                latInput.value = coords[0].toFixed(7);
                lngInput.value = coords[1].toFixed(7);
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\OSPanel\home\travel-diary\resources\views/travel/_form.blade.php ENDPATH**/ ?>