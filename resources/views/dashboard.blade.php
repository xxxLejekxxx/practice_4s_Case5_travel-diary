@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">{{ __('Панель управления') }}</div>

            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <h5>Добро пожаловать, {{ Auth::user()->name }}!</h5>
                <p class="mb-3">Вы вошли в систему как {{ Auth::user()->email }}</p>

                <div class="row mt-4">
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('travels.index') }}" class="btn btn-primary w-100">
                            📝 Мои путешествия
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('travels.create') }}" class="btn btn-success w-100">
                            ➕ Добавить путешествие
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('public.index') }}" class="btn btn-info w-100">
                            🌍 Все путешествия
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
