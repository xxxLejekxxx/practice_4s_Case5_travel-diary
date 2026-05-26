@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>{{ $travel->title }}</h1>
    <div>
        <a href="{{ route('travels.edit', $travel) }}" class="btn btn-warning">Изменить</a>
        <form action="{{ route('travels.destroy', $travel) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
        </form>
    </div>
</div>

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
                <p><strong>Автор:</strong> {{ $travel->user->name }}</p>
                <p><strong>Дата:</strong> {{ $travel->created_at->format('d.m.Y') }}</p>
                @if($travel->cost)
                    <p><strong>Стоимость:</strong> {{ number_format($travel->cost, 2) }} ₽</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5>Рейтинги</h5>
                @if($travel->mobility_rating)
                    <p>Удобство передвижения:
                        @for($i=1; $i<=5; $i++)
                            <span class="text-warning">{{ $i <= $travel->mobility_rating ? '★' : '☆' }}</span>
                        @endfor
                    </p>
                @endif
                @if($travel->safety_rating)
                    <p>Безопасность:
                        @for($i=1; $i<=5; $i++)
                            <span class="text-warning">{{ $i <= $travel->safety_rating ? '★' : '☆' }}</span>
                        @endfor
                    </p>
                @endif
                @if($travel->population_rating)
                    <p>Населенность:
                        @for($i=1; $i<=5; $i++)
                            <span class="text-warning">{{ $i <= $travel->population_rating ? '★' : '☆' }}</span>
                        @endfor
                    </p>
                @endif
                @if($travel->vegetation_rating)
                    <p>Растительность:
                        @for($i=1; $i<=5; $i++)
                            <span class="text-warning">{{ $i <= $travel->vegetation_rating ? '★' : '☆' }}</span>
                        @endfor
                    </p>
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
