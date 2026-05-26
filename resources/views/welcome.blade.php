@extends('layouts.app')

@section('content')
<div class="text-center mt-5">
    <h1 class="display-4">🌍 Дневник путешествий</h1>
    <p class="lead">Делитесь своими путешествиями с миром!</p>
    <div class="mt-4">
        @auth
            <a href="{{ route('travels.index') }}" class="btn btn-primary btn-lg m-2">Мои путешествия</a>
        @else
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg m-2">Начать сейчас</a>
            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg m-2">Войти</a>
        @endauth
        <a href="{{ route('public.index') }}" class="btn btn-success btn-lg m-2">Смотреть все путешествия</a>
    </div>
</div>
@endsection
