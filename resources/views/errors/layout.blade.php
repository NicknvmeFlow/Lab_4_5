<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ошибка') — Первые ракетки WTA</title>
    <style>
        :root {
            color-scheme: light;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #f4f6fb;
            color: #1f2937;
        }

        .error-card {
            width: 100%;
            max-width: 560px;
            padding: 40px 32px;
            text-align: center;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        .error-code {
            margin: 0;
            font-size: 64px;
            font-weight: 700;
            line-height: 1;
            color: #0d6efd;
        }

        .error-title {
            margin: 16px 0 8px;
            font-size: 24px;
            font-weight: 600;
        }

        .error-message {
            margin: 0 0 24px;
            font-size: 16px;
            line-height: 1.6;
            color: #6b7280;
        }

        .error-link {
            display: inline-block;
            padding: 10px 20px;
            font-size: 15px;
            font-weight: 500;
            color: #ffffff;
            text-decoration: none;
            background: #0d6efd;
            border-radius: 8px;
        }

        .error-link:hover {
            background: #0b5ed7;
        }
    </style>
</head>
<body>
    <main class="error-card">
        <p class="error-code">@yield('code')</p>
        <h1 class="error-title">@yield('title')</h1>
        <p class="error-message">@yield('message')</p>
        <a class="error-link" href="{{ url('/') }}">На главную</a>
    </main>
</body>
</html>
