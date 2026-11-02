@extends('layouts.app')

@section('title', 'Weather')

@section('content')
    <header class="page-header">
        <h1>Weather</h1>

        <a href="{{ url('/admin') }}" class="admin-link">
            Admin
        </a>
    </header>

    <section class="city-search">
        <h2>Find out the weather in your city</h2>

        <input
            type="search"
            id="citySearch"
            placeholder="Enter a city name..."
            aria-label="Search for a city"
        >

        <button type="button" id="resetSearch">
            Reset
        </button>

        <p id="noCitiesFound" hidden>
            No cities found.
        </p>
    </section>

    <main class="weather-layout">
        <nav class="cities">
            @foreach($cities as $city)
                <a
                    href="{{ url('/weather/' . $city->id) }}"
                    class="city-link"
                >
                    {{ $city->name }}
                </a>
            @endforeach
        </nav>

        <section class="weather-widgets">
            <div class="weather-video">
                <video autoplay muted loop playsinline>
                    <source
                        src="{{ asset('videos/weather.mp4') }}"
                        type="video/mp4"
                    >
                    Your browser does not support the video tag.
                </video>
            </div>
        </section>
    </main>

    <a href="#top" class="back-to-top" aria-label="Наверх">↑</a>

    <script>
    const searchInput = document.getElementById('citySearch');
    const cityCards = document.querySelectorAll('.city-link');
    const noCitiesFound = document.getElementById('noCitiesFound');
    const resetButton = document.getElementById('resetSearch');

    searchInput.addEventListener('input', function() {
        const cityName = searchInput.value.trim().toLowerCase();

        let foundCities = 0;

        cityCards.forEach(function(cityCard) {
            const cityText = cityCard.textContent.trim().toLowerCase();

            const isMatch = cityText.includes(cityName);

            cityCard.hidden = !isMatch;

            if (isMatch) {
                foundCities++;
            }
        });

        noCitiesFound.hidden = foundCities > 0;
    });

    resetButton.addEventListener('click', function() {
        searchInput.value = '';

        cityCards.forEach(function(cityCard) {
            cityCard.hidden = false;
        });

        noCitiesFound.hidden = true;
    });
</script>
@endsection