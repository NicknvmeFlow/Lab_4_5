<?php $__env->startSection('title', 'Лента друзей — Первые ракетки WTA'); ?>

<?php $__env->startSection('content'); ?>
<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h2 fw-normal mb-1">Лента друзей</h1>
            <p class="text-muted mb-0">
                Комментарии ваших друзей в обратном хронологическом порядке.
            </p>
        </div>

        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-primary">
            Найти друзей
        </a>
    </div>

    <?php if($friends->isEmpty()): ?>
        <div class="alert alert-info">
            У вас пока нет друзей. Откройте раздел «Пользователи» и добавьте кого-нибудь в друзья.
        </div>
    <?php else: ?>
        <p class="text-muted">
            Друзей: <strong><?php echo e($friends->count()); ?></strong>.
            Комментариев в ленте: <strong><?php echo e($comments->count()); ?></strong>.
        </p>

        <?php $__empty_1 = true; $__currentLoopData = $comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="card mb-3 border-warning">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                        <div>
                            <a href="<?php echo e(route('users.show', $comment->user)); ?>" class="fw-semibold">
                                <?php echo e($comment->user->name); ?>

                            </a>
                            <span class="text-muted">оставил(а) комментарий к</span>
                            <a href="<?php echo e(route('players.show', $comment->player)); ?>">
                                <?php echo e($comment->player->name); ?>

                            </a>
                        </div>

                        <span class="text-muted small">
                            <?php echo e($comment->created_at->format('d.m.Y H:i')); ?>

                        </span>
                    </div>

                    <p class="mb-0"><?php echo nl2br(e($comment->body)); ?></p>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="alert alert-info">
                Ваши друзья пока не оставляли комментариев.
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nikita\Desktop\3 курс 1 семестр\ОТРПО\Lab_4\resources\views/feed/index.blade.php ENDPATH**/ ?>