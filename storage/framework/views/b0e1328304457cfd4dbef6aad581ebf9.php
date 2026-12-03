<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Первые ракетки мира'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/fontawesome.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(mix('css/styles.css')); ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg lab-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-3" href="<?php echo e(url('/')); ?>">
                <span class="navbar-logo">d</span>
                <span class="navbar-title text-primary">Первые ракетки WTA</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav"
                aria-expanded="false" aria-label="Переключить меню">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('players.index') ? 'active' : ''); ?>"
                                href="<?php echo e(route('players.index')); ?>">Мои теннисистки</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>"
                                href="<?php echo e(route('users.index')); ?>">Пользователи</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('feed.*') ? 'active' : ''); ?>"
                                href="<?php echo e(route('feed.index')); ?>">Лента друзей</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('players.create') ? 'active' : ''); ?>"
                                href="<?php echo e(route('players.create')); ?>">Добавить</a>
                        </li>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view-trashed-players')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('players.trashed') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('players.trashed')); ?>">Корзина</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('users.show', auth()->user())); ?>">
                                <i class="fa-solid fa-user" aria-hidden="true"></i>
                                <?php echo e(auth()->user()->name); ?>

                                <?php if(auth()->user()->isAdmin()): ?>
                                    <span class="badge text-bg-danger">админ</span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                    Выйти
                                </button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>">Вход</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('register')); ?>">Регистрация</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php if(session('success')): ?>
        <div class="container">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if(session('status')): ?>
        <div class="container">
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo e(session('status')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="container">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
            </div>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

    <footer class="lab-footer">
        <div class="container">Выполнил: Якимов Никита</div>
    </footer>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="downloadToast" class="toast align-items-center text-bg-warning border-0"
            role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-notch fa-spin" aria-hidden="true"></i>
                    <span id="downloadToastMessage">На текущий момент этот функционал недоступен</span>
                </div>
                <button type="button" class="btn-close me-2 m-auto"
                    data-bs-dismiss="toast" aria-label="Закрыть"></button>
            </div>
        </div>
    </div>

    <!-- Окно подтверждения удаления -->
    <div class="modal fade" id="deletePlayerModal" tabindex="-1" aria-labelledby="deletePlayerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deletePlayerModalLabel">
                        Удаление теннисистки
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                </div>

                <div class="modal-body">
                    Вы действительно хотите удалить теннисистку
                    <strong id="deletePlayerName"></strong>?
                    <p class="text-muted small mb-0 mt-2">
                        Запись будет перемещена в корзину. Администратор сможет её восстановить.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Отмена
                    </button>

                    <button type="button" class="btn btn-danger" id="confirmPlayerDelete">
                        Удалить
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo e(mix('js/main.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\Users\Nikita\Desktop\3 курс 1 семестр\ОТРПО\Lab_4\resources\views/layouts/app.blade.php ENDPATH**/ ?>