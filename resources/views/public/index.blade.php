@extends('layouts.app')

@section('content')
<h1 class="mb-4">Все путешествия</h1>

@if($travels->count() > 0)
    <div class="row">
        @foreach($travels as $travel)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($travel->image_path)
                        <img src="{{ asset('storage/'.$travel->image_path) }}" class="card-img-top" alt="{{ $travel->title }}">
                    @else
                        <div class="card-img-top bg-light text-center py-5">🌍</div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $travel->title }}</h5>
                        <p class="card-text">{{ Str::limit($travel->description, 100) }}</p>
                        <p class="text-muted">
                            <small>Автор: {{ $travel->user->name }}</small>
                        </p>
                        <a href="{{ route('public.show', $travel) }}" class="btn btn-primary">Подробнее</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    {{ $travels->links() }}
@else
    <p>Пока нет опубликованных путешествий.</p>
@endif
@endsection
