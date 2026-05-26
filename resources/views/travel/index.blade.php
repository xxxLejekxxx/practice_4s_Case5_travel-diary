@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Мои путешествия</h1>
    <a href="{{ route('travels.create') }}" class="btn btn-primary">Добавить путешествие</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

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
                            <small>{{ $travel->created_at->format('d.m.Y') }}</small>
                        </p>
                        <div class="btn-group">
                            <a href="{{ route('travels.show', $travel) }}" class="btn btn-sm btn-outline-primary">Просмотр</a>
                            <a href="{{ route('travels.edit', $travel) }}" class="btn btn-sm btn-outline-secondary">Изменить</a>
                            <form action="{{ route('travels.destroy', $travel) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить?')">Удалить</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    {{ $travels->links() }}
@else
    <p>У вас пока нет путешествий. <a href="{{ route('travels.create') }}">Добавить первое</a></p>
@endif
@endsection
