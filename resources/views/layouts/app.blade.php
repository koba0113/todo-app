<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Todoアプリ')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container inner">
<<<<<<< HEAD
            <a href="/tasks">Todoアプリ</a>
=======
            <a href="{{ route('tasks.index') }}">Todoアプリ</a>
>>>>>>> upstream/solution
            <span class="sub">Laravel ハンズオン</span>
        </div>
    </header>

    <main>
        <div class="container">
<<<<<<< HEAD
=======
            {{-- 直前の処理からのお知らせ（フラッシュメッセージ） --}}
            @if (session('message'))
                <p class="alert">{{ session('message') }}</p>
            @endif

>>>>>>> upstream/solution
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
<<<<<<< HEAD
        <div class="container inner">小早川晃輝</div>
=======
        <div class="container inner">Todoアプリ - Laravel ハンズオン</div>
>>>>>>> upstream/solution
    </footer>
</body>
</html>
