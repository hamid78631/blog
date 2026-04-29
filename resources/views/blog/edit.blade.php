@extends('base')
@section('title', 'Modifier — ' . $post->title . ' — Lumina')

@section('content')
<div class="form-pg">
    <div class="form-pg-head">
        <h1 class="form-pg-title">Modifier <span class="grad-txt">l'article</span></h1>
        <p class="form-pg-sub">{{ $post->title }}</p>
    </div>
    @include('blog.Form')
</div>
@endsection