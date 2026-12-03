<?php $__env->startSection('title', 'Теннисистки пользователя ' . $user->name); ?>

<?php $__env->startSection('content'); ?>
<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h2 fw-normal mb-1">Теннисистки пользователя <?php echo e($user->name); ?></h1>
            <p class="text-muted mb-0">
                &#64;<?php echo e($user->username); ?>

                <?php if($user->isAdmin()): ?>
                    <span class="badge text-bg-danger">админ</span>
                <?php endif; ?>
                <?php if($isFriend): ?>
                    <span class="badge text-bg-warning">друг</span>
                <?php endif; ?>
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <?php if(! $user->is(auth()->user())): ?>
                <?php if($isFriend): ?>
                    <form action="<?php echo e(route('friends.destroy', $user)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>

                        <button type="submit" class="btn btn-outline-danger">
                            Удалить из друзей
                        </button>
                    </form>
                <?php else: ?>
                    <form action="<?php echo e(route('friends.store', $user)); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <button type="submit" class="btn btn-success">
                            Добавить в друзья
                        </button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>

            <a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-secondary">
                Все пользователи
            </a>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 g-4">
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
                    У этого пользователя пока нет добавленных теннисисток.
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php if($comments->isNotEmpty()): ?>
        <section class="mt-5">
            <h2 class="h4 mb-3">Последние комментарии пользователя</h2>

            <?php $__currentLoopData = $comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                            <a href="<?php echo e(route('players.show', $comment->player)); ?>" class="fw-semibold">
                                <?php echo e($comment->player->name); ?>

                            </a>
                            <span class="text-muted small">
                                <?php echo e($comment->created_at->format('d.m.Y H:i')); ?>

                            </span>
                        </div>

                        <p class="mb-0"><?php echo nl2br(e($comment->body)); ?></p>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nikita\Desktop\3 курс 1 семестр\ОТРПО\Lab_4\resources\views/users/show.blade.php ENDPATH**/ ?>