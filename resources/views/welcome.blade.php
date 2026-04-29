@extends('base')
@section('title', 'Lumina — Un espace pour les idées qui inspirent')

@section('content')

{{-- ── HERO ─────────────────────────────────────────────── --}}
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>
    <div class="hero-orb hero-orb-3"></div>

    <div class="container">
        <div class="hero-content">
            <div class="hero-chip">Bienvenue sur Lumina</div>
            <h1 class="hero-title">
                Un espace pour les<br>
                <em>idées qui inspirent</em>
            </h1>
            <p class="hero-sub">
                Explorez des articles sur la technologie, le design, la culture et bien plus —
                écrits avec passion et partagés librement.
            </p>
            <div class="hero-btns">
                <a href="{{ route('blog.index') }}" class="btn btn-primary">
                    Lire les articles →
                </a>
                @auth
                    <a href="{{ route('blog.create') }}" class="btn btn-ghost">Écrire un article</a>
                @else
                    <a href="{{ route('auth.login') }}" class="btn btn-ghost">Se connecter</a>
                @endauth
            </div>
        </div>
    </div>
</section>

{{-- ── DERNIERS ARTICLES ────────────────────────────────── --}}
@if($posts->isNotEmpty())
<section style="padding:5rem 0;">
    <div class="container">
        <div style="text-align:center;margin-bottom:3rem;">
            <div class="sec-label">Derniers articles</div>
            <h2 class="sec-title">Frais du <span class="grad-txt">blog</span></h2>
        </div>

        @php
        $covers = [
            'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=640&q=85&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1518020382113-a7e8fc38eac9?w=640&q=85&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=640&q=85&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?w=640&q=85&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1501854140801-50d01698950b?w=640&q=85&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=640&q=85&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=640&q=85&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=640&q=85&auto=format&fit=crop',
        ];
        @endphp

        <div class="cards-grid">
            @foreach($posts as $post)
                <article class="post-card">
                    <div class="card-thumb">
                        @if($post->image)
                            <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
                        @else
                            <img src="{{ $covers[$post->id % count($covers)] }}" alt="{{ $post->title }}">
                        @endif
                        @if($post->category)
                            <div class="card-thumb-overlay">
                                <span class="badge badge-grad">{{ $post->category->name }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="card-body-area">
                        @if($post->tags->isNotEmpty())
                            <div class="card-tags">
                                @foreach($post->tags->take(3) as $tag)
                                    <span class="badge badge-violet">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @endif
                        <h3 class="card-title">{{ $post->title }}</h3>
                        <p class="card-excerpt">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                        <div class="card-foot">
                            <span class="card-date">{{ $post->created_at->diffForHumans() }}</span>
                            <a href="{{ route('blog.show', ['slug' => $post->slug, 'post' => $post->id]) }}"
                               class="btn btn-primary btn-sm">Lire →</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="text-align:center;margin-top:3rem;">
            <a href="{{ route('blog.index') }}" class="btn btn-outline">Voir tous les articles</a>
        </div>
    </div>
</section>
@endif

@endsection