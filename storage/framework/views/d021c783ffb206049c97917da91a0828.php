<?php $__env->startSection('title', 'Корзина — Первые ракетки WTA'); ?>

<?php $__env->startSection('content'); ?>
<main class="container py-4">
    <h1 class="h2 fw-normal mb-4">Корзина: удалённые теннисистки</h1>

    <p class="text-muted">
        Восстанавливать и окончательно удалять записи может только администратор.
    </p>

    <?php if($players->isEmpty()): ?>
        <div class="alert alert-info">Корзина пуста.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Имя</th>
                        <th>Страна</th>
                        <th>Автор</th>
                        <th>Удалена</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $players; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($player->id); ?></td>
                            <td><?php echo e($player->name); ?></td>
                            <td><?php echo e($player->country); ?></td>
                            <td>
                                <?php if($player->user): ?>
                                    <a href="<?php echo e(route('users.show', $player->user)); ?>"><?php echo e($player->user->name); ?></a>
                                <?php else: ?>
                                    <span class="text-muted">неизвестен</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e($player->deleted_at?->format('d.m.Y H:i')); ?></td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end flex-wrap gap-2">
                                    <form action="<?php echo e(route('players.restore', $player)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>

                                        <button type="submit" class="btn btn-sm btn-success">
                                            Восстановить
                                        </button>
                                    </form>

                                    <form
                                        action="<?php echo e(route('players.force-destroy', $player)); ?>"
                                        method="POST"
                                        onsubmit="return confirm('Удалить запись окончательно? Это действие нельзя отменить.');"
                                    >
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Удалить окончательно
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nikita\Desktop\3 курс 1 семестр\ОТРПО\Lab_4\resources\views/players/trashed.blade.php ENDPATH**/ ?>