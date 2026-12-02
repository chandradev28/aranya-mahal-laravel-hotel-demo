@extends('layouts.app')

@section('title', 'Find your stay — Aranya Mahal')

@section('content')
<section class="page-hero page-hero--short">
    <div class="wrap page-hero-content">
        <p class="eyebrow eyebrow--light"><span class="eyebrow-rule"></span> Your dates, considered</p>
        <h1>Find your <em>stay.</em></h1>
        <p>For {{ \Illuminate\Support\Carbon::parse($arrival)->format('M j') }} to {{ \Illuminate\Support\Carbon::parse($departure)->format('M j, Y') }} · {{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}</p>
    </div>
</section>

<section class="availability-results section-pad">
    <div class="wrap results-wrap">
        <div class="results-topline">
            <div>
                <p class="eyebrow"><span class="eyebrow-rule"></span> A good place to begin</p>
                <h2>{{ $rooms->count() ? 'A few stays for your dates.' : 'Let’s try another set of dates.' }}</h2>
            </div>
            <a class="text-link" href="{{ route('home') }}#availability">Change dates</a>
        </div>

        @if ($rooms->isEmpty())
            <div class="empty-state">
                <span class="empty-state-mark" aria-hidden="true">✦</span>
                <h3>Nothing available just yet.</h3>
                <p>Try a different arrival or departure date and we’ll look again.</p>
                <a class="button button--forest" href="{{ route('home') }}#availability">Choose new dates</a>
            </div>
        @else
            <div class="result-list">
                @foreach ($rooms as $room)
                    <article class="result-card">
                        <a class="result-image" href="{{ route('booking.create', ['roomType' => $room->slug, 'arrival_on' => $arrival, 'departure_on' => $departure, 'guests' => $guests]) }}" aria-label="Request {{ $room->name }}">
                            <img src="{{ asset($room->image) }}" alt="{{ $room->name }}" loading="lazy">
                        </a>
                        <div class="result-copy">
                            <p class="eyebrow"><span class="eyebrow-rule"></span> {{ $room->eyebrow }}</p>
                            <h3>{{ $room->name }}</h3>
                            <p>{{ $room->description }}</p>
                            <div class="result-features">
                                <span>{{ $room->size_sqft }} sq. ft.</span>
                                <span>Up to {{ $room->max_guests }} guests</span>
                                @foreach (array_slice($room->features ?? [], 0, 2) as $feature)
                                    <span>{{ $feature }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="result-action">
                            <span class="rate-note">Illustrative rate</span>
                            <strong>₹{{ number_format($room->starting_price) }}</strong>
                            <small>per night</small>
                            <a class="button button--forest" href="{{ route('booking.create', ['roomType' => $room->slug, 'arrival_on' => $arrival, 'departure_on' => $departure, 'guests' => $guests]) }}">Request this stay</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
        <p class="rate-note results-disclaimer">Availability is a demo estimate based on confirmed requests. The stay desk confirms every booking personally.</p>
    </div>
</section>
@endsection
