@extends('layouts.app')

@section('content')
<h1>Добавить путешествие</h1>

<form action="{{ route('travels.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('travel._form')
    <button type="submit" class="btn btn-primary">Сохранить</button>
</form>
@endsection
