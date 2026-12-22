<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вхід до адмінпанелі · АвтоДоба</title>
    <style>
        body { margin:0; min-height:100vh; display:grid; place-items:center; background:#f3f3ed; color:#192820; font:1rem/1.5 system-ui,sans-serif; }
        main { width:min(24rem,calc(100% - 5rem)); padding:2rem; background:#fffef9; border:1px solid #dce1d5; border-radius:14px; }
        form,label { display:grid; gap:.5rem; } form { gap:1rem; margin-bottom:1rem; }
        input,button { box-sizing:border-box; padding:.65rem; font:inherit; border:1px solid #a7b4aa; border-radius:6px; }
        button { background:#246348; color:white; cursor:pointer; } a { color:#246348; }
        [role=alert] { color:#982d2d; }
    </style>
</head>
<body>
<main>
    <h1>Вхід до адмінпанелі</h1>
    @error('email') <p role="alert">{{ $message }}</p> @enderror
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Електронна пошта
            <input name="email" type="email" autocomplete="username" value="{{ old('email') }}" required autofocus>
        </label>
        <label>Пароль
            <input name="password" type="password" autocomplete="current-password" required>
        </label>
        <button type="submit">Увійти</button>
    </form>
    <a href="{{ route('catalog.index') }}">Публічний каталог</a>
</main>
</body>
</html>
