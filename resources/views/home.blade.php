@extends('layouts.app')

@section('title', 'Aranya Mahal — A royal escape, made for slowing down')
@section('body-class', 'home-page')

@section('content')
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-image" aria-hidden="true"></div>
    <div class="hero-content wrap">
        <p class="eyebrow eyebrow--light"><span class="eyebrow-rule"></span> An intimate heritage stay · Jaipur</p>
        <h1 id="hero-title">A royal escape,<br><em>made for slowing down.</em></h1>
        <p class="hero-copy">Step into a quieter rhythm of carved stone, warm light and gardens that invite you to stay a little longer.</p>
        <a class="text-link text-link--light" href="#stays">Discover the stays</a>
    </div>
    <div class="hero-caption"><span>26° 59' N</span><span class="caption-line"></span><span>JAIPUR, INDIA</span></div>
</section>

<section class="booking-dock wrap" id="availability" aria-label="Search stay availability">
    <div class="dock-intro">
        <span class="dock-kicker">Your stay begins here</span>
        <strong>Find your dates</strong>
    </div>
    <form class="availability-form" action="{{ route('availability.index') }}" method="GET">
        <label class="field field--date">
            <span>Check in</span>
            <input type="date" name="arrival_on" min="{{ today()->toDateString() }}" value="{{ old('arrival_on', today()->addDay()->toDateString()) }}" required>
        </label>
        <label class="field field--date">
            <span>Check out</span>
            <input type="date" name="departure_on" min="{{ today()->addDays(2)->toDateString() }}" value="{{ old('departure_on', today()->addDays(3)->toDateString()) }}" required>
        </label>
        <label class="field field--guests">
            <span>Guests</span>
            <select name="guests" aria-label="Number of guests">
                @foreach (range(1, 6) as $guestCount)
                    <option value="{{ $guestCount }}" @selected($guestCount === 2)>{{ $guestCount }} {{ $guestCount === 1 ? 'guest' : 'guests' }}</option>
                @endforeach
            </select>
        </label>
        <button class="button button--forest" type="submit">Search stays</button>
    </form>
</section>

<section class="intro-section section-pad" id="story">
    <div class="wrap intro-grid">
        <div>
            <p class="eyebrow"><span class="eyebrow-rule"></span> The art of a slower stay</p>
            <h2>Come for the palace.<br><em>Stay for the feeling.</em></h2>
        </div>
        <div class="intro-copy">
            <p class="lead-copy">A private garden. The hush of the hills. A welcome that feels like it has been waiting just for you.</p>
            <p>Aranya Mahal is a fictional heritage-resort concept shaped around the pleasures of unhurried travel: thoughtful suites, generous spaces, and small moments that make a stay feel personal.</p>
            <a class="text-link" href="#experience">A little more about us</a>
        </div>
    </div>
</section>

<section class="stays-section section-pad" id="stays">
    <div class="wrap">
        <div class="section-heading">
            <div>
                <p class="eyebrow"><span class="eyebrow-rule"></span> Room to be yourself</p>
                <h2>Find your <em>kind of stay.</em></h2>
            </div>
            <a class="text-link" href="#availability">Check your dates</a>
        </div>
        <div class="stay-grid">
            @foreach ($featuredRooms as $room)
                <article class="stay-card">
                    <a class="stay-image-link" href="{{ route('booking.create', ['roomType' => $room->slug]) }}" aria-label="Explore {{ $room->name }}">
                        <img src="{{ asset($room->image) }}" alt="{{ $room->name }} at Aranya Mahal" loading="lazy">
                        <span class="image-stamp">{{ $room->eyebrow }}</span>
                    </a>
                    <div class="stay-card-copy">
                        <div>
                            <p class="room-meta">{{ $room->size_sqft }} sq. ft. <span>·</span> Up to {{ $room->max_guests }} guests</p>
                            <h3>{{ $room->name }}</h3>
                        </div>
                        <p class="stay-rate"><small>From</small><strong>₹{{ number_format($room->starting_price) }}</strong><small>per night</small></p>
                    </div>
                    <p class="stay-description">{{ $room->description }}</p>
                    <div class="stay-card-bottom">
                        <div class="feature-list">
                            @foreach (array_slice($room->features ?? [], 0, 2) as $feature)
                                <span>{{ $feature }}</span>
                            @endforeach
                        </div>
                        <a class="round-link" href="{{ route('booking.create', ['roomType' => $room->slug]) }}" aria-label="Request {{ $room->name }}"><span aria-hidden="true">+</span></a>
                    </div>
                </article>
            @endforeach
        </div>
        <p class="rate-note">Illustrative demo rates. Final availability and pricing are confirmed by the stay desk.</p>
    </div>
</section>

<section class="experience-section section-pad" id="experience">
    <div class="wrap experience-grid">
        <div class="experience-image-wrap">
            <img src="{{ asset('/images/courtyard-dining.jpg') }}" alt="A candlelit dinner in a sandstone courtyard" loading="lazy">
            <span class="photo-caption">An evening, at your own pace</span>
        </div>
        <div class="experience-copy">
            <p class="eyebrow"><span class="eyebrow-rule"></span> Stay for the moments</p>
            <h2>Let the day<br><em>unfold naturally.</em></h2>
            <p>Take a slow breakfast in the courtyard. Find a shaded corner by the water. Let dinner stretch into the evening beneath a canopy of lantern light.</p>
            <ul class="experience-list">
                <li><span>01</span> A private table in the garden</li>
                <li><span>02</span> Quiet afternoons by the pool</li>
                <li><span>03</span> A little more room for celebration</li>
            </ul>
            <a class="text-link" href="#availability">Plan a few days away</a>
        </div>
    </div>
</section>

<section class="quote-band">
    <div class="wrap quote-inner">
        <span class="quote-mark" aria-hidden="true">“</span>
        <p>Some places ask you to do more.<br><em>This one simply invites you to be.</em></p>
        <span class="quote-signature">THE ARANYA MAHAL FEELING</span>
    </div>
</section>

<section class="faq-section section-pad" id="faq">
    <div class="wrap faq-grid">
        <div class="faq-intro">
            <p class="eyebrow"><span class="eyebrow-rule"></span> Before you arrive</p>
            <h2>A few things<br><em>to know.</em></h2>
            <p>Every booking starts with a simple request. The stay desk checks your dates and follows up with the details.</p>
        </div>
        <div class="faq-list">
            <details open>
                <summary>Is my room confirmed when I send a request?<span aria-hidden="true">+</span></summary>
                <p>Not yet. This demo sends a request to the stay desk. The team reviews availability and confirms the reservation with you.</p>
            </details>
            <details>
                <summary>Can I ask for a special arrangement?<span aria-hidden="true">+</span></summary>
                <p>Yes. Add a note in the booking request and the team can follow up about celebrations, dietary needs or arrival plans.</p>
            </details>
            <details>
                <summary>Are the room rates live prices?<span aria-hidden="true">+</span></summary>
                <p>No. The room descriptions and rates on this independent portfolio concept are illustrative, not live offers.</p>
            </details>
        </div>
    </div>
</section>

<section class="closing-cta">
    <div class="closing-image" aria-hidden="true"></div>
    <div class="wrap closing-content">
        <p class="eyebrow eyebrow--light"><span class="eyebrow-rule"></span> A little space to breathe</p>
        <h2>Your next few days<br><em>could feel different.</em></h2>
        <a class="button button--cream" href="#availability">Begin with your dates</a>
    </div>
</section>
@endsection
