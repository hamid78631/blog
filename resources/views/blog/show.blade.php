@extends('base')
@section('title', $post->title . ' — Lumina')

@section('content')

{{-- ── Article Hero ─────────────────────────────────────── --}}
<div class="art-hero">
    <div class="container">
        <div class="art-hero-inner">

            @if($post->category)
                <div class="art-category">{{ $post->category->name }}</div>
            @endif

            <h1 class="art-title">{{ $post->title }}</h1>

            <div class="art-meta">
                <span>{{ $post->created_at->format('d M Y') }}</span>
                @if($post->tags->isNotEmpty())
                    <span>·</span>
                    @foreach($post->tags as $tag)
                        <span class="badge badge-violet" style="background:rgba(255,255,255,.18);color:#fff;">{{ $tag->name }}</span>
                    @endforeach
                @endif
            </div>

        </div>
    </div>
</div>

{{-- ── Body ─────────────────────────────────────────────── --}}
<div class="container">

    @if($post->image)
        <div class="art-img-wrap">
            <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
        </div>
    @else
        <div style="margin-top:3.5rem;"></div>
    @endif

    {{-- Admin actions --}}
    @auth
        <div class="art-admin">
            <a href="{{ route('blog.edit', $post) }}" class="btn btn-outline btn-sm">✎ Modifier</a>
            <form action="{{ route('blog.destroy', $post) }}" method="post"
                  onsubmit="return confirm('Supprimer cet article définitivement ?')">
                @method('delete')
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">✕ Supprimer</button>
            </form>
        </div>
    @endauth

    {{-- Content --}}
    <div class="art-body">
        @foreach(explode("\n", $post->content) as $paragraph)
            @if(trim($paragraph) !== '')
                <p>{{ $paragraph }}</p>
            @endif
        @endforeach

        {{-- Tags --}}
        @if($post->tags->isNotEmpty())
            <div class="art-tags">
                @foreach($post->tags as $tag)
                    <span class="badge badge-violet">{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Back --}}
    <div style="text-align:center; padding-bottom:4rem;">
        <a href="{{ route('blog.index') }}" class="btn btn-outline">← Retour au blog</a>
    </div>

</div>
@endsection