@extends('base')
@section('title', 'Nouvel article — Lumina')

@section('content')
<div class="form-pg">
    <div class="form-pg-head">
        <h1 class="form-pg-title">Nouvel <span class="grad-txt">article</span></h1>
        <p class="form-pg-sub">Partagez votre histoire avec le monde.</p>
    </div>
    @include('blog.Form')
</div>
@endsection
