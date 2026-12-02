@extends('layouts.app')

@section('title', 'Request a stay — Aranya Mahal')

@section('content')
<section class="page-hero page-hero--booking">
    <div class="wrap page-hero-content">
        <p class="eyebrow eyebrow--light"><span class="eyebrow-rule"></span> A few details, then we’ll take it from here</p>
        <h1>Request your <em>stay.</em></h1>
    </div>
</section>

<section class="booking-page section-pad">
    <div class="wrap booking-layout">
        <div class="booking-form-column">
            <div class="form-heading">
                <p class="eyebrow"><span class="eyebrow-rule"></span> Your details</p>
                <h2>Tell us a little <em>about your visit.</em></h2>
                <p>Send a request and the stay desk will confirm availability with you. No payment is taken online in this demo.</p>
            </div>

            @if ($errors->any())
                <div class="form-alert" role="alert">Please review the highlighted details and try again.</div>
            @endif

            <form class="guest-form" action="{{ route('booking.store') }}" method="POST">
                @csrf
                <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">

                <div class="form-section-label"><span>01</span> Your dates</div>
                <div class="form-row form-row--two">
                    <label class="form-field">
                        <span>Check in</span>
                        <input type="date" name="arrival_on" min="{{ today()->toDateString() }}" value="{{ old('arrival_on', $arrival) }}" required>
                        @error('arrival_on')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="form-field">
                        <span>Check out</span>
                        <input type="date" name="departure_on" min="{{ today()->addDay()->toDateString() }}" value="{{ old('departure_on', $departure) }}" required>
                        @error('departure_on')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                </div>
                <div class="form-row form-row--two">
                    <label class="form-field">
                        <span>Adults</span>
                        <select name="adults" required>
                            @foreach (range(1, min($roomType->max_guests, 6)) as $count)
                                <option value="{{ $count }}" @selected((int) old('adults', $guests) === $count)>{{ $count }} {{ $count === 1 ? 'adult' : 'adults' }}</option>
                            @endforeach
                        </select>
                        @error('adults')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="form-field">
                        <span>Children</span>
                        <select name="children">
                            @foreach (range(0, min(4, $roomType->max_guests - 1)) as $count)
                                <option value="{{ $count }}" @selected((int) old('children', 0) === $count)>{{ $count }} {{ $count === 1 ? 'child' : 'children' }}</option>
                            @endforeach
                        </select>
                        @error('children')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                </div>

                <div class="form-section-label"><span>02</span> How can we reach you?</div>
                <div class="form-row form-row--two">
                    <label class="form-field">
                        <span>Full name</span>
                        <input type="text" name="guest_name" autocomplete="name" value="{{ old('guest_name') }}" placeholder="Your name" required>
                        @error('guest_name')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    <label class="form-field">
                        <span>Email address</span>
                        <input type="email" name="email" autocomplete="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                        @error('email')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                </div>
                <label class="form-field">
                    <span>Phone number</span>
                    <input type="tel" name="phone" autocomplete="tel" value="{{ old('phone') }}" placeholder="Include your country code" required>
                    @error('phone')<small class="field-error">{{ $message }}</small>@enderror
                </label>

                <div class="form-section-label"><span>03</span> Make it yours</div>
                <label class="form-field">
                    <span>Anything you’d like us to know <small>Optional</small></span>
                    <textarea name="notes" rows="4" maxlength="1000" placeholder="A celebration, a special request, or a question…">{{ old('notes') }}</textarea>
                    @error('notes')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <button class="button button--forest button--wide" type="submit">Send stay request</button>
                <p class="form-privacy">By sending this request, you agree that the stay desk may contact you about these dates.</p>
            </form>
        </div>

        <aside class="booking-summary">
            <div class="summary-image"><img src="{{ asset($roomType->image) }}" alt="{{ $roomType->name }}"></div>
            <div class="summary-content">
                <p class="eyebrow"><span class="eyebrow-rule"></span> Your selected stay</p>
                <h3>{{ $roomType->name }}</h3>
                <p>{{ $roomType->eyebrow }} · {{ $roomType->size_sqft }} sq. ft.</p>
                <ul>
                    @foreach ($roomType->features ?? [] as $feature)
                        <li><span aria-hidden="true">✦</span>{{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="summary-rate"><span>Illustrative rate, from</span><strong>₹{{ number_format($roomType->starting_price) }} <small>/ night</small></strong></div>
                <p class="summary-disclaimer">The stay desk will confirm the final price and room availability before your reservation is confirmed.</p>
            </div>
        </aside>
    </div>
</section>
@endsection
