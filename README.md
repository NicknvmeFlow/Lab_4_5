# «Первые ракетки WTA» — лабораторные работы №4 и №5

CRUD-приложение на Laravel 12, дополненное многопользовательской авторизацией,
комментариями и социальными связями между пользователями.

Проект развивает CRUD из лабораторной работы №3: добавлены Laravel Breeze,
владельцы записей, роли администратора, мягкое удаление с корзиной, комментарии
и дружба между пользователями.

## Стек

- PHP 8.3+ (проверено на PHP 8.4)
- Laravel 12
- SQLite
- Laravel Breeze (Blade)
- Laravel Mix (Webpack), Bootstrap 5, jQuery, Font Awesome
- SCSS

## Возможности

### Лабораторная работа №4 — авторизация и права доступа

- Регистрация и вход через Laravel Breeze: `/register`, `/login`.
- У каждого пользователя есть `username`, используемый в URL списка: `/users/{username}`.
- Поле `players.user_id` связывает теннисистку с автором записи.
- На главной странице `/players` отображается только список текущего пользователя.
- Любой авторизованный пользователь может открыть список другого пользователя
  и посмотреть его теннисисток.
- Создавать записи может любой авторизованный пользователь; автор записи
  определяется автоматически.
- Редактировать и удалять запись может только её автор.
- Пользователь с флагом `users.is_admin = true` может редактировать и удалять
  любые записи.
- Администратор видит корзину (`/admin/players/trashed`), может восстанавливать
  и окончательно удалять записи.
- Права проверяются на трёх уровнях:
  1. в интерфейсе — директивы `@can`;
  2. в контроллере — Gates (`update-player`, `delete-player`,
     `restore-player`, `force-delete-player`, `view-trashed-players`);
  3. в модели `Player` — события `updating`, `deleting`, `restoring`,
     `forceDeleting`, которые запрещают обход проверок.
- Мягкое удаление (`SoftDeletes`) позволяет администратору восстановить запись.

### Лабораторная работа №5 — Eloquent-связи

- Сущность `Comment` связана с `Player` и `User`.
- Комментарии можно оставлять как к своим, так и к чужим теннисисткам.
- На странице теннисистки отображаются комментарии и форма добавления.
- Автор комментария и администратор могут удалить комментарий.
- Связь «многие ко многим» `friendships` реализует дружбу пользователей.
- При добавлении друга автоматически создаётся взаимная связь, при удалении —
  удаляются обе записи.
- Раздел «Пользователи» позволяет добавлять и удалять друзей.
- Лента друзей (`/feed`) показывает комментарии друзей в обратном
  хронологическом порядке.
- Комментарии друзей на чужих страницах подсвечиваются и получают бейдж
  «ваш друг».

## Правила валидации формы

- Имя и фамилия - минимум по 2 символа каждое; первые буквы автоматически
  становятся заглавными.
- Страна выбирается из выпадающего списка (12 стран).
- Начало титула - не раньше чем через 14 лет после даты рождения.
- Окончание титула - строго позже начала титула (даты не могут совпадать).
- Биография - от 10 до 200 слов.
- В списке одного пользователя имя и фамилия не должны повторяться
  (регистр и лишние пробелы не учитываются). Одинаковые имена у разных
  пользователей разрешены.
- Проверки выполняются моментально в браузере и повторно на сервере.
- Интерфейс и сообщения валидации — на русском языке (`lang/ru`), нативные
  подсказки браузера отключены через `novalidate`.

## Установка

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run production
php artisan serve
```

Приложение будет доступно по адресу `http://127.0.0.1:8000`.

### Windows

```powershell
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File -Force
php artisan migrate --seed
php artisan storage:link
npm install
npm run production
php artisan serve
```

## Тестовые аккаунты

После `php artisan migrate --seed` создаются пользователи:

| E-mail | Пароль | Роль |
|---|---|---|
| `admin@example.com` | `password` | администратор |
| `user@example.com` | `password` | обычный пользователь |
| `anna@example.com` | `password` | обычный пользователь |
| `olga@example.com` | `password` | обычный пользователь |

Также создаются 8 теннисисток (5 у администратора, 2 у Анны и 1 у Ольги),
дружба между демо-пользователями и несколько комментариев для ленты.

## Назначение администратора через tinker

```bash
php artisan tinker
```

```php
$user = App\Models\User::where('email', 'user@example.com')->first();
$user->is_admin = true;
$user->save();
```

Либо одной командой:

```bash
php artisan tinker --execute="App\Models\User::where('email', 'user@example.com')->first()->forceFill(['is_admin' => true])->save();"
```

## Основные маршруты

| Метод | URI | Назначение |
|---|---|---|
| GET | `/login`, `/register` | вход и регистрация |
| GET | `/players` | список текущего пользователя |
| GET | `/players/create` | форма добавления |
| POST | `/players` | создание записи |
| GET | `/players/{player}` | просмотр записи и комментариев |
| GET | `/players/{player}/edit` | редактирование своей записи |
| PUT/PATCH | `/players/{player}` | обновление |
| DELETE | `/players/{player}` | мягкое удаление |
| GET | `/users` | список пользователей и друзей |
| GET | `/users/{username}` | список теннисисток пользователя |
| GET | `/feed` | лента комментариев друзей |
| POST | `/friends/{username}` | добавить друга |
| DELETE | `/friends/{username}` | удалить друга |
| POST | `/players/{player}/comments` | добавить комментарий |
| DELETE | `/comments/{comment}` | удалить свой комментарий |
| GET | `/admin/players/trashed` | корзина (только админ) |
| PATCH | `/admin/players/{player}/restore` | восстановить запись |
| DELETE | `/admin/players/{player}/force-delete` | удалить окончательно |

## Тестирование

```bash
php artisan test
```

Проверяются CRUD, авторизация, права владельца и администратора, корзина,
комментарии, взаимная дружба, лента друзей и подсветка комментариев друзей.
Отдельные тесты проверяют русские сообщения валидации и страницы ошибок 403/404.

Текущий результат: **75 тестов, 244 assertions**.

## Структура проекта

```text
app/
  Http/Controllers/
    PlayerController.php          — CRUD теннисисток, корзина
    UserController.php            — списки пользователей
    CommentController.php         — комментарии
    FriendController.php          — добавление/удаление друзей
    FeedController.php            — лента друзей
    Auth/                         — контроллеры Laravel Breeze
  Models/
    Player.php                    — SoftDeletes, связи, события прав
    User.php                      — is_admin, друзья, комментарии
    Comment.php                   — комментарий к теннисистке
  Providers/AppServiceProvider.php — Gates
database/
  migrations/                     — users, players, comments, friendships
  seeders/                        — пользователи, теннисистки, соц. данные
resources/
  views/auth/                     — Bootstrap-шаблоны входа и регистрации
  views/players/                  — index, show, form, trashed
  views/users/                    — список пользователей и записей
  views/feed/                     — лента друзей
routes/web.php                    — маршруты приложения и авторизации
tests/Feature/                    — функциональные тесты
```

## Примечание о фронтенде

Laravel Breeze установлен для маршрутов, контроллеров и логики авторизации.
Шаблоны Breeze переработаны под существующий стек Bootstrap 5 + Laravel Mix,
поэтому Vite и Tailwind в проекте не используются.
