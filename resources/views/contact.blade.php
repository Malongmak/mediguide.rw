@extends('layouts.app')

@section('title', 'Contact MediGuide Rwanda | Free Patient Navigation')

@section('content')
    <x-site-header :links="$navigation" />

    <main>
        <x-page-hero
            label="Get free guidance"
            title="Request care navigation &mdash; no account needed."
            description="Use our free contact form to ask for help choosing a facility, understanding a care programme, or planning your next healthcare step. Our team responds within 24 hours."
            primary-label="Browse programmes"
            :primary-href="route('services.index')"
            secondary-label="Browse facilities"
            :secondary-href="route('facilities.index')"
        >
            <div class="panel-stack">
                @foreach ($contactHighlights as $item)
                    <article class="panel-card">
                        <strong>{{ $item['title'] }}</strong>
                        <p>{{ $item['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </x-page-hero>

        <section class="section">
            <div class="container contact-layout">
                <div class="contact-stack">
                    <article class="detail-card" data-reveal>
                        <span class="label">Email</span>
                        <strong>{{ $contact['email'] }}</strong>
                        <p>Best for care guidance questions, programme discovery, and referral support.</p>
                    </article>
                    <article class="detail-card" data-reveal>
                        <span class="label">Phone</span>
                        <strong>{{ $contact['phone'] }}</strong>
                        <p>Use phone contact when timing matters and you need faster directional guidance.</p>
                    </article>
                    <article class="detail-card" data-reveal>
                        <span class="label">Location</span>
                        <strong>{{ $contact['address'] }}</strong>
                        <p>{{ $contact['city'] }}</p>
                    </article>
                    <article class="detail-card" data-reveal>
                        <span class="label">Hours</span>
                        <strong>Monday &ndash; Friday, 8 am &ndash; 6 pm</strong>
                        <p>All services are free. No appointment required for remote guidance.</p>
                    </article>
                </div>

                <x-contact-form :services="$services" :facilities="$facilities" :inquiry-types="$inquiryTypes" />
            </div>
        </section>

        {{-- ── LOCATION MAP ─────────────────────────────────── --}}
        <section class="section section-alt">
            <div class="container">
                <x-section-heading
                    label="Find us"
                    title="MediGuide Rwanda &mdash; Kigali office"
                    description="Walk-in guidance is welcome Monday to Friday, 8 am &ndash; 6 pm. No appointment needed."
                />
                <div class="map-wrap" data-reveal>
                    <iframe
                        class="map-iframe"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=30.0519%2C-1.9541%2C30.0819%2C-1.9241&amp;layer=mapnik&amp;marker=-1.9391%2C30.0669"
                        title="MediGuide Rwanda office — KG 7 Ave, Kigali Innovation District"
                        loading="lazy"
                        allowfullscreen>
                    </iframe>

                    <div class="map-pin-card">
                        <div class="map-pin-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M8 1.5C5.52 1.5 3.5 3.52 3.5 6c0 3.75 4.5 8.5 4.5 8.5S12.5 9.75 12.5 6c0-2.48-2.02-4.5-4.5-4.5Z" fill="currentColor" opacity=".9"/>
                                <circle cx="8" cy="6" r="1.5" fill="#fff"/>
                            </svg>
                        </div>
                        <span class="map-pin-name">MediGuide Rwanda</span>
                        <span class="map-pin-addr">{{ $contact['address'] }}<br>{{ $contact['city'] }}</span>
                        <div class="map-pin-hours">
                            <span>Mon &ndash; Fri</span>
                            <strong>8 am &ndash; 6 pm</strong>
                        </div>
                        <a class="map-directions-btn"
                           href="https://www.openstreetmap.org/?mlat=-1.9391&amp;mlon=30.0669#map=16/-1.9391/30.0669"
                           target="_blank"
                           rel="noopener noreferrer">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" aria-hidden="true"><path d="M1 6h10M7 2l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Get directions
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <x-site-footer :navigation="$navigation" :contact="$contact" summary="{{ config('mediguide.mission') }}" />
@endsection