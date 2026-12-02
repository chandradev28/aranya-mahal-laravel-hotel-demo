@extends('layouts.app')

@section('title', 'Stay desk — Aranya Mahal')

@section('content')
<section class="page-hero page-hero--admin">
    <div class="wrap admin-hero-row">
        <div class="page-hero-content">
            <p class="eyebrow eyebrow--light"><span class="eyebrow-rule"></span> Aranya Mahal · Private stay desk</p>
            <h1>Booking <em>requests.</em></h1>
            <p>Review each enquiry and confirm dates directly with the guest.</p>
        </div>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="button button--outline-light" type="submit">Sign out</button>
        </form>
    </div>
</section>

<section class="admin-bookings-section section-pad">
    <div class="wrap">
        <div class="admin-toolbar">
            <div>
                <p class="eyebrow"><span class="eyebrow-rule"></span> Stay desk</p>
                <h2>{{ $requests->total() }} {{ $requests->total() === 1 ? 'request' : 'requests' }}</h2>
            </div>
            <span class="status-legend"><i></i> Pending · Needs your review</span>
        </div>

        @if ($requests->isEmpty())
            <div class="empty-state">
                <span class="empty-state-mark" aria-hidden="true">✦</span>
                <h3>No stay requests yet.</h3>
                <p>New guest enquiries will appear here.</p>
            </div>
        @else
            <div class="booking-request-list">
                @foreach ($requests as $bookingRequest)
                    <article class="admin-request-card">
                        <div class="admin-request-top">
                            <div>
                                <span class="request-reference">{{ $bookingRequest->reference }}</span>
                                <h3>{{ $bookingRequest->guest_name }}</h3>
                                <p>{{ $bookingRequest->email }} <span>·</span> {{ $bookingRequest->phone }}</p>
                            </div>
                            <span class="status-pill status-pill--{{ $bookingRequest->status }}">{{ ucfirst($bookingRequest->status) }}</span>
                        </div>
                        <div class="admin-request-details">
                            <div><span>Stay</span><strong>{{ $bookingRequest->roomType->name }}</strong></div>
                            <div><span>Dates</span><strong>{{ $bookingRequest->arrival_on->format('M j') }} – {{ $bookingRequest->departure_on->format('M j, Y') }}</strong></div>
                            <div><span>Guests</span><strong>{{ $bookingRequest->adults }} adults{{ $bookingRequest->children ? ', '.$bookingRequest->children.' children' : '' }}</strong></div>
                        </div>
                        @if ($bookingRequest->notes)
                            <p class="admin-note"><span>Guest note</span>{{ $bookingRequest->notes }}</p>
                        @endif
                        @if ($bookingRequest->status === 'pending')
                            <div class="admin-actions">
                                <form action="{{ route('admin.bookings.update', $bookingRequest) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="confirmed">
                                    <button class="button button--forest" type="submit">Mark confirmed</button>
                                </form>
                                <form action="{{ route('admin.bookings.update', $bookingRequest) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="declined">
                                    <button class="button button--quiet" type="submit">Decline request</button>
                                </form>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
            <div class="pagination-wrap">{{ $requests->links() }}</div>
        @endif
        @if ($errors->has('status'))
            <div class="form-alert" role="alert">{{ $errors->first('status') }}</div>
        @endif
    </div>
</section>
@endsection
