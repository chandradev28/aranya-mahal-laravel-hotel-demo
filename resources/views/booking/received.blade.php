@extends('layouts.app')

@section('title', 'Request received — Aranya Mahal')

@section('content')
<section class="received-page section-pad">
    <div class="received-card">
        <span class="received-seal" aria-hidden="true">✦</span>
        <p class="eyebrow"><span class="eyebrow-rule"></span> Thank you</p>
        <h1>Your request is <em>with us.</em></h1>
        <p class="received-copy">The stay desk will review your dates and contact you to confirm availability. Your stay is not confirmed until the team follows up.</p>
        <div class="reference-box"><span>REQUEST REFERENCE</span><strong>{{ $reference }}</strong></div>
        <a class="button button--forest" href="{{ route('home') }}">Back to the palace</a>
    </div>
</section>
@endsection
