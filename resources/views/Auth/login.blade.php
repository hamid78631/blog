@extends('base')
@section('title', 'Connexion — Lumina')

@section('content')
<div class="auth-pg">
    <div class="auth-card">

        <div class="auth-logo">
            <div class="auth-logo-txt">Lumina</div>
        </div>

        <h1 class="auth-title">Bon retour !</h1>
        <p class="auth-sub">Connectez-vous pour gérer vos articles.</p>

        <form action="{{ route('auth.login') }}" method="post">
            @csrf

            <div class="fgrp">
                <label for="email" class="flabel">Adresse e-mail</label>
                <input type="email" id="email" name="email" class="finput"
                       placeholder="vous@exemple.com"
                       value="{{ old('email') }}" autocomplete="email">
                @error('email')
                    <div class="ferror">{{ $message }}</div>
                @enderror
            </div>

            <div class="fgrp">
                <label for="password" class="flabel">Mot de passe</label>
                <input type="password" id="password" name="password" class="finput"
                       placeholder="••••••••" autocomplete="current-password">
                @error('password')
                    <div class="ferror">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:.8rem;">
                Se connecter →
            </button>
        </form>

    </div>
</div>
@endsection