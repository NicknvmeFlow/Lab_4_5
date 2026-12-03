<?php $__env->startSection('title', 'Подтверждение e-mail'); ?>

<?php $__env->startSection('content'); ?>
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <h1 class="h3 mb-3">Подтверждение e-mail</h1>

                    <p class="text-muted">
                        Спасибо за регистрацию! Перейдите по ссылке в письме, чтобы подтвердить
                        адрес электронной почты. Если письмо не пришло, запросите его повторно.
                    </p>

                    <?php if(session('status') == 'verification-link-sent'): ?>
                        <div class="alert alert-success">
                            Новая ссылка для подтверждения отправлена на указанный e-mail.
                        </div>
                    <?php endif; ?>

                    <div class="d-flex flex-wrap gap-2">
                        <form method="POST" action="<?php echo e(route('verification.send')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-primary">
                                Отправить письмо повторно
                            </button>
                        </form>

                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-outline-secondary">Выйти</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Nikita\Desktop\3 курс 1 семестр\ОТРПО\Lab_4\resources\views/auth/verify-email.blade.php ENDPATH**/ ?>