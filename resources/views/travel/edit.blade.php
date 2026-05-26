@extends('layouts.app')

@section('content')
<h1>Редактировать путешествие</h1>

<form action="{{ route('travels.update', $travel) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('travel._form')
    <button type="submit" class="btn btn-primary">Обновить</button>
    <a href="{{ route('travels.index') }}" class="btn btn-secondary">Отмена</a>
</form>
@endsection
