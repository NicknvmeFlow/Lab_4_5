<?php $__env->startSection('title', $player->name . ' — Первые ракетки WTA'); ?>

<?php $__env->startSection('content'); ?>
<main class="container py-4">
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?php echo e(route('players.index')); ?>" class="btn btn-outline-primary">
            Мои теннисистки
        </a>

        <?php if($player->user): ?>
            <a href="<?php echo e(route('users.show', $player->user)); ?>" class="btn btn-outline-secondary">
                Список пользователя <?php echo e($player->user->name); ?>

            </a>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="row g-0">
            <div class="col-md-5">
                <img
                    src="<?php echo e(asset('storage/players/' . basename($player->image))); ?>"
                    class="img-fluid rounded-start w-100 h-100 object-fit-cover"
                    alt="<?php echo e($player->name); ?>"
                >
            </div>

            <div class="col-md-7">
                <div class="card-body">
                    <h1 class="card-title h3 mb-2"><?php echo e($player->name); ?></h1>

                    <p class="text-muted mb-4">
                        Автор записи:
                        <?php if($player->user): ?>
                            <a href="<?php echo e(route('users.show', $player->user)); ?>"><?php echo e($player->user->name); ?></a>
                        <?php else: ?>
                            <span>неизвестен</span>
                        <?php endif; ?>
                    </p>

                    <p><strong>Страна:</strong> <?php echo e($player->country); ?></p>
                    <p><strong>Дата рождения:</strong> <?php echo e($player->birth_date->format('d.m.Y')); ?></p>
                    <p><strong>Начало титула:</strong> <?php echo e($player->title_start->format('d.m.Y')); ?></p>
                    <p>
                        <strong>Окончание титула:</strong>
                        <?php echo e($player->title_end?->format('d.m.Y') ?? 'Не указано'); ?>

                    </p>

                    <hr>

                    <h2 class="h5">Биография</h2>
                    <p><?php echo nl2br(e($player->biography)); ?></p>

                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update-player', $player)): ?>
                            <a href="<?php echo e(route('players.edit', $player)); ?>" class="btn btn-primary">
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
    </div>

    <section class="mt-5">
        <h2 class="h3 mb-3">
            Комментарии
            <span class="badge text-bg-secondary"><?php echo e($player->comments->count()); ?></span>
        </h2>

        <?php $__empty_1 = true; $__currentLoopData = $player->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $isFriendComment = in_array($comment->user_id, $friendIds, true)
                    && $comment->user_id !== auth()->id();
            ?>

            <article class="card mb-3 <?php echo e($isFriendComment ? 'border-warning bg-warning-subtle' : ''); ?>">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                        <div>
                            <a href="<?php echo e(route('users.show', $comment->user)); ?>" class="fw-semibold">
                                <?php echo e($comment->user->name); ?>

                            </a>

                            <?php if($isFriendComment): ?>
                                <span class="badge text-bg-warning">ваш друг</span>
                            <?php endif; ?>
                        </div>

                        <div class="text-muted small">
                            <?php echo e($comment->created_at->format('d.m.Y H:i')); ?>

                        </div>
                    </div>

                    <p class="mb-0"><?php echo nl2br(e($comment->body)); ?></p>

                    <?php if($comment->user_id === auth()->id() || auth()->user()->isAdmin()): ?>
                        <form
                            action="<?php echo e(route('comments.destroy', $comment)); ?>"
                            method="POST"
                            class="mt-3"
                            onsubmit="return confirm('Удалить комментарий?');"
                        >
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>

                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                Удалить комментарий
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="alert alert-info">
                Комментариев пока нет. Оставьте первый!
            </div>
        <?php endif; ?>

        <div class="card mt-4">
            <div class="card-body">
                <h3 class="h5 mb-3">Добавить комментарий</h3>

                <form action="<?php echo e(route('comments.store', $player)); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label for="body" class="form-label">Комментарий</label>
                        <textarea
                            id="body"
                            name="body"
                            rows="3"
                            maxlength="2000"
                            class="form-control <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            required
                        ><?php echo e(old('body')); ?></textarea>
                        <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Отправить
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nikita\Desktop\3 курс 1 семестр\ОТРПО\Lab_4\resources\views/players/show.blade.php ENDPATH**/ ?>