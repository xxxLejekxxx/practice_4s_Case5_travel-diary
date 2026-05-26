@extends('layouts.app')

@section('content')
<h1>{{ $travel->title }}</h1>
<p class="text-muted">Автор: {{ $travel->user->name }} | {{ $travel->created_at->format('d.m.Y') }}</p>

<div class="row">
    <div class="col-md-8">
        @if($travel->image_path)
            <img src="{{ asset('storage/'.$travel->image_path) }}" class="img-fluid rounded mb-3" alt="{{ $travel->title }}">
        @endif

        <p>{{ $travel->description }}</p>

        <div id="map" class="map-container mb-3 rounded"></div>

        @if($travel->visit_places)
            <h4>Места для посещения</h4>
            <p>{{ $travel->visit_places }}</p>
        @endif

        @if($travel->cultural_places)
            <h4>Культурное наследие</h4>
            <ul>
                @foreach($travel->cultural_places as $place)
                    <li>{{ trim($place) }}</li>
                @endforeach
            </ul>
        @endif
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body">
                <h5>Информация</h5>
                @if($travel->cost)
                    <p><strong>Стоимость:</strong> {{ number_format($travel->cost, 2) }} ₽</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5>Рейтинги</h5>
                @if($travel->mobility_rating)
                    <p>Удобство передвижения: {{ str_repeat('⭐', $travel->mobility_rating) }}</p>
                @endif
                @if($travel->safety_rating)
                    <p>Безопасность: {{ str_repeat('⭐', $travel->safety_rating) }}</p>
                @endif
                @if($travel->population_rating)
                    <p>Населенность: {{ str_repeat('⭐', $travel->population_rating) }}</p>
                @endif
                @if($travel->vegetation_rating)
                    <p>Растительность: {{ str_repeat('⭐', $travel->vegetation_rating) }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    ymaps.ready(function () {
        var map = new ymaps.Map('map', {
            center: [{{ $travel->latitude }}, {{ $travel->longitude }}],
            zoom: 13,
            controls: ['zoomControl', 'fullscreenControl']
        });

        var marker = new ymaps.Placemark(
            [{{ $travel->latitude }}, {{ $travel->longitude }}],
            {
                hintContent: '{{ $travel->title }}',
                balloonContent: '<strong>{{ $travel->title }}</strong><br>{{ Str::limit($travel->description, 100) }}'
            },
            {
                preset: 'islands#redDotIcon'
            }
        );

        map.geoObjects.add(marker);
    });
</script>
@endpush
@endsection
