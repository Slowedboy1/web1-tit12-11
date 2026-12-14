<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/christmas.css') }}">
</head>
<body>
    <div class="site-frame">
        <header class="site-header">
            <a class="wordmark" href="{{ route('card.index') }}">
                <span class="wordmark-star" aria-hidden="true">&#10022;</span>
                <span>ฤดูแห่งความสุข</span>
            </a>
            <span class="edition-label">CHRISTMAS LETTERS <span>·</span> 2026</span>
        </header>

        @yield('content')

        <footer class="site-footer">
            <span>ส่งความสุขผ่านตัวอักษร</span>
            <span class="footer-mark" aria-hidden="true">&#10022;</span>
            <span>MADE WITH A LITTLE MAGIC</span>
        </footer>
    </div>
</body>
</html>