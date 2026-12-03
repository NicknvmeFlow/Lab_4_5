<?php $__env->startSection('title', isset($player) ? 'Редактирование — ' . $player->name : 'Добавление теннисистки'); ?>

<?php $__env->startSection('content'); ?>
<main class="container py-4">
    <h1 class="h2 fw-normal mb-4">
        <?php echo e(isset($player) ? 'Редактирование теннисистки' : 'Добавление теннисистки'); ?>

    </h1>

    <script type="application/json" id="existingPlayerNames"><?php echo json_encode($existingNames ?? [], 15, 512) ?></script>

    <form
        id="playerForm"
        action="<?php echo e(isset($player) ? route('players.update', $player) : route('players.store')); ?>"
        method="POST"
        enctype="multipart/form-data"
    >
        <?php echo csrf_field(); ?>

        <?php if(isset($player)): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <div class="mb-3">
            <label for="name" class="form-label">Имя и фамилия</label>
            <input
                type="text"
                class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                id="name"
                name="name"
                value="<?php echo e(old('name', $player->name ?? '')); ?>"
                required
                minlength="2"
                maxlength="255"
            >
            <div class="form-text">Имя и фамилия - минимум по 2 символа; первые буквы автоматически становятся заглавными.</div>
            <div class="invalid-feedback" data-error-for="name"><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        </div>

        <div class="mb-3">
            <label for="country" class="form-label">Страна</label>
            <select
                class="form-select <?php $__errorArgs = ['country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                id="country"
                name="country"
                required
            >
                <?php ($selectedCountry = old('country', $player->country ?? '')); ?>
                <option value="" disabled <?php if($selectedCountry === ''): echo 'selected'; endif; ?>>Выберите страну</option>
                <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($country); ?>" <?php if($selectedCountry === $country): echo 'selected'; endif; ?>><?php echo e($country); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <div class="invalid-feedback" data-error-for="country"><?php $__errorArgs = ['country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        </div>

        <div class="mb-3">
            <label for="birth_date" class="form-label">Дата рождения</label>
            <input
                type="date"
                class="form-control <?php $__errorArgs = ['birth_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                id="birth_date"
                name="birth_date"
                value="<?php echo e(old('birth_date', isset($player) ? $player->birth_date?->format('Y-m-d') : '')); ?>"
                max="<?php echo e(now()->format('Y-m-d')); ?>"
                required
            >
            <div class="invalid-feedback" data-error-for="birth_date"><?php $__errorArgs = ['birth_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        </div>

        <div class="mb-3">
            <label for="title_start" class="form-label">Начало титула</label>
            <input
                type="date"
                class="form-control <?php $__errorArgs = ['title_start'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                id="title_start"
                name="title_start"
                value="<?php echo e(old('title_start', isset($player) ? $player->title_start?->format('Y-m-d') : '')); ?>"
                required
            >
            <div class="form-text">Не раньше чем через 14 лет после даты рождения.</div>
            <div class="invalid-feedback" data-error-for="title_start"><?php $__errorArgs = ['title_start'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        </div>

        <div class="mb-3">
            <label for="title_end" class="form-label">Окончание титула</label>
            <input
                type="date"
                class="form-control <?php $__errorArgs = ['title_end'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                id="title_end"
                name="title_end"
                value="<?php echo e(old('title_end', isset($player) ? $player->title_end?->format('Y-m-d') : '')); ?>"
            >
            <div class="invalid-feedback" data-error-for="title_end"><?php $__errorArgs = ['title_end'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        </div>

        <div class="mb-3">
            <label for="biography" class="form-label">Биография</label>
            <textarea
                class="form-control <?php $__errorArgs = ['biography'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                id="biography"
                name="biography"
                rows="5"
                maxlength="20000"
                required
            ><?php echo e(old('biography', $player->biography ?? '')); ?></textarea>
            <div class="form-text">От 10 до 200 слов.</div>
            <div class="invalid-feedback" data-error-for="biography"><?php $__errorArgs = ['biography'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Фотография</label>

            <?php if(isset($player) && $player->image): ?>
                <div class="mb-2">
                    <img
                        src="<?php echo e(asset('storage/players/' . basename($player->image))); ?>"
                        alt="<?php echo e($player->name); ?>"
                        class="img-thumbnail player-image-preview"
                    >
                </div>
            <?php endif; ?>

            <input
                type="file"
                class="form-control <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                id="image"
                name="image"
                accept=".jpg,.jpeg,.png,.gif,.webp"
                <?php echo e(isset($player) ? '' : 'required'); ?>

            >

            <div class="form-text">
                JPG, PNG, GIF или WEBP, до 2 МБ. Изображение автоматически уменьшается до 800×800 px.
                <?php if(isset($player)): ?>
                    Оставьте поле пустым, чтобы сохранить текущую фотографию.
                <?php endif; ?>
            </div>

            <div class="invalid-feedback" data-error-for="image"><?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><?php echo e($message); ?><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
        </div>

        <button type="submit" class="btn btn-primary">
            <?php echo e(isset($player) ? 'Сохранить изменения' : 'Добавить теннисистку'); ?>

        </button>

        <a href="<?php echo e(isset($player) ? route('players.show', $player) : route('players.index')); ?>" class="btn btn-outline-secondary">
            Отмена
        </a>
    </form>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nikita\Desktop\3 курс 1 семестр\ОТРПО\Lab_4\resources\views/players/form.blade.php ENDPATH**/ ?>