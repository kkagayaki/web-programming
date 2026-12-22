<!doctype html>
<html lang="uk">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#f2efe7" />
    <title>@yield('title') · АвтоДоба</title>
    @viteReactRefresh
    @vite('resources/js/public.jsx')
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <script src="{{ asset('js/partners.js') }}" defer></script>
  </head>
  <body class="page">
    <a class="skip-link" href="#main-content">Перейти до вмісту</a>

    <header class="site-header">
      <a class="site-header__brand" href="{{ route('home') }}">
        <span class="site-header__mark" aria-hidden="true">M</span>
        <span>АвтоДоба</span>
      </a>
      <nav class="site-nav" aria-label="Навігація">
@foreach(['home'=>'Головна','catalog.index'=>'Каталог'] as $name=>$label)
<a @class(['site-nav__link','site-nav__link--active'=>request()->routeIs($name)]) href="{{ route($name) }}">{{ $label }}</a>
@endforeach
</nav>
      <div class="site-header__tools">

        <div id="product-notifications-root"></div>
      </div>
    </header>

    @yield('content')
    <footer class="site-footer">
      <p class="site-footer__text">Дядюренко Валерія Василівна · 6.1263 · ЛР №8</p>
      <p class="site-footer__meta">Варіант 2 · Оренда автомобілів · market-grid · {{ request()->getHttpHost() }} · Laravel {{ app()->version() }}</p>
    </footer>
      @auth
        <form method="POST" action="{{ route('logout') }}" style="text-align:center;padding:1rem">
            @csrf
            <button type="submit">Вийти</button>
        </form>
    @endauth
</body>
</html>
