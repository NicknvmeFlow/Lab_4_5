<?php $__env->startSection('title', 'Первые ракетки мира — WTA'); ?>

<?php $__env->startSection('content'); ?>
<main class="container pb-4">
    <h1 class="h2 fw-normal mb-4">Мои теннисистки</h1>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?php echo e(route('players.create')); ?>" class="btn btn-primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Добавить теннисистку
        </a>
        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-primary">
            Списки других пользователей
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 justify-content-center g-4">
        <?php $__empty_1 = true; $__currentLoopData = $players; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col">
                <div class="card h-100">
                    <div class="card-img-holder">
                        <span class="player-badge">Теннисистка</span>
                        <img
                            src="<?php echo e(asset('storage/players/' . basename($player->image))); ?>"
                            class="img-fluid"
                            alt="<?php echo e($player->name); ?>"
                            title="<?php echo e($player->name); ?>"
                            loading="lazy"
                        >
                    </div>

                    <div class="card-body">
                        <h2 class="h5 card-title"><?php echo e($player->name); ?></h2>

                        <div class="card-text-muted">
                            <p class="mb-1"><strong>Страна:</strong> <?php echo e($player->country); ?></p>
                            <p class="mb-1"><strong>Дата рождения:</strong> <?php echo e($player->birth_date->format('d.m.Y')); ?></p>
                            <p class="mb-1"><strong>Начало титула:</strong> <?php echo e($player->title_start->format('d.m.Y')); ?></p>
                            <p class="mb-0">
                                <strong>Окончание титула:</strong>
                                <?php echo e($player->title_end?->format('d.m.Y') ?? 'Не указано'); ?>

                            </p>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <a href="<?php echo e(route('players.show', $player)); ?>" class="btn btn-primary">
                                Подробнее
                            </a>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update-player', $player)): ?>
                                <a href="<?php echo e(route('players.edit', $player)); ?>" class="btn btn-outline-primary">
                                    Редактировать
                                </a>
                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete-player', $player)): ?>
                                <form
                                    action="<?php echo e(route('players.destroy', $player)); ?>"
                                    method="POST"
                                    class="js-delete-form"
                                    data-player-name="<?php echo e($player->name); ?>"
                                >
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>

                                    <button type="submit" class="btn btn-outline-danger">
                                        Удалить
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="alert alert-info mb-0">
                    У вас пока нет ни одной теннисистки. Нажмите «Добавить теннисистку», чтобы создать первую запись.
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nikita\Desktop\3 курс 1 семестр\ОТРПО\Lab_4\resources\views/players/index.blade.php ENDPATH**/ ?>