@extends('base')
@section('title', 'Blog — Lumina')

@section('content')

{{-- ── Page Header ─────────────────────────────────────── --}}
<div class="pg-head" style="background: linear-gradient(135deg, rgba(109,40,217,0.78) 0%, rgba(244,63,94,0.75) 100%), url('https://images.unsplash.com/photo-1519681393784-d120267933ba?w=1600&q=80&auto=format&fit=crop') center/cover no-repeat;">
    <div class="container">
        <div class="pg-head-inner">
            <h1 class="pg-title">Le Blog</h1>
            <p class="pg-sub">Idées, tutoriels et inspirations — à lire sans modération.</p>
        </div>
    </div>
</div>

{{-- ── Content ──────────────────────────────────────────── --}}
<div class="container" style="padding-top:3.5rem; padding-bottom:4rem;">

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

    @if($posts->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📝</div>
            <h3>Pas encore d'articles</h3>
            <p>Soyez le premier à partager une idée avec le monde.</p>
            @auth
                <a href="{{ route('blog.create') }}" class="btn btn-primary">Écrire le premier article</a>
            @endauth
        </div>
    @else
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
                        <h2 class="card-title">{{ $post->title }}</h2>
                        <p class="card-excerpt">{{ Str::limit(strip_tags($post->content), 130) }}</p>
                        <div class="card-foot">
                            <span class="card-date">{{ $post->created_at->diffForHumans() }}</span>
                            <a href="{{ route('blog.show', ['slug' => $post->slug, 'post' => $post->id]) }}"
                               class="btn btn-primary btn-sm">Lire →</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div>{{ $posts->links() }}</div>
    @endif

</div>
@endsection