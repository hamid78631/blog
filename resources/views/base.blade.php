<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lumina')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">
</head>
<body>

@php $route = request()->route()?->getName() ?? ''; @endphp

<header class="lmn-nav">
    <div class="container">
        <div class="lmn-nav-inner">

            <a href="/" class="lmn-brand">Lumina</a>

            <ul class="lmn-links">
                <li>
                    <a href="{{ route('blog.index') }}"
                       class="lmn-link {{ str_starts_with($route,'blog.') ? 'active' : '' }}">
                        Blog
                    </a>
                </li>
            </ul>

            <div class="lmn-end">
                @auth
                    <div class="user-pill">
                        <div class="user-av">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                    <a href="{{ route('blog.create') }}" class="btn btn-primary btn-sm">Écrire</a>
                    <form action="{{ route('auth.logout') }}" method="post" style="margin:0">
                        @method('delete')
                        @csrf
                        <button type="submit" class="btn-nav-logout">Déconnexion</button>
                    </form>
                @endauth
                @guest
                    <a href="{{ route('auth.login') }}" class="btn btn-primary">Se connecter</a>
                @endguest
            </div>

        </div>
    </div>
</header>

<main>
    @if(session('success'))
        <div class="container">
            <div class="lmn-alert lmn-alert-success">{{ session('success') }}</div>
        </div>
    @endif

    @yield('content')
</main>

<footer class="lmn-foot">
    <div class="container">
        <div class="lmn-foot-brand">Lumina</div>
        <p>Un espace pour les idées qui inspirent &mdash; {{ date('Y') }}</p>
    </div>
</footer>

<script>
/* Auto-génération du slug depuis le titre */
document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.getElementById('title');
    const slugInput  = document.getElementById('slug');
    if (!titleInput || !slugInput) return;

    titleInput.addEventListener('input', function () {
        if (slugInput.dataset.manual === 'true') return;
        slugInput.value = this.value
            .toLowerCase()
            .normalize('NFD').replace(/[̀-ͯ]/g, '')
            .replace(/[^a-z0-9\s-]/g, '')
            .trim().replace(/\s+/g, '-');
    });
    slugInput.addEventListener('input', function () {
        this.dataset.manual = 'true';
    });
});
</script>

</body>
</html>