@extends('layouts.app')

@section('title', 'Our Programmes | MediGuide Rwanda')

@section('content')
    <x-site-header :links="$navigation" />

    <main>
        <x-page-hero
            label="Our free programmes"
            title="Care navigation for every stage of life &mdash; at no cost."
            description="Every MediGuide programme is free, structured, and designed to guide patients from uncertainty to a confident healthcare decision."
            primary-label="Request guidance"
            :primary-href="route('contact.create')"
            secondary-label="Browse facilities"
            :secondary-href="route('facilities.index')"
        >
            <div class="panel-stack">
                @foreach (array_slice($services, 0, 3) as $service)
                    <article class="panel-card">
                        <strong>{{ $service['title'] }}</strong>
                        <p>{{ $service['availability'] }}</p>
                    </article>
                @endforeach
            </div>
        </x-page-hero>

        <section class="section services-section">
            <div class="container">
                <x-section-heading
                    label="What we offer"
                    title="Free programmes for every healthcare need"
                    description="From maternity care to specialist referrals — every MediGuide programme is structured, free, and guided by healthcare navigators."
                />
                <div class="filter-tabs" data-reveal>
                    <button class="filter-tab active" data-filter="all">All programmes</button>
                    <button class="filter-tab" data-filter="maternity-navigation">Maternity</button>
                    <button class="filter-tab" data-filter="diagnostic-imaging">Diagnostics</button>
                    <button class="filter-tab" data-filter="chronic-care">Chronic care</button>
                    <button class="filter-tab" data-filter="pediatric-care">Paediatric</button>
                    <button class="filter-tab" data-filter="mental-health">Mental health</button>
                    <button class="filter-tab" data-filter="specialist-referral">Specialist</button>
                </div>
                <div class="services-grid services-grid-wide" id="services-grid">
                    @foreach ($services as $service)
                        <x-service-card :service="$service" :index="$loop->iteration" />
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container metrics-grid">
                @foreach ($metrics as $metric)
                    <x-info-card :icon="$metric['icon']" :title="$metric['title']" :description="$metric['description']" variant="metric" />
                @endforeach
            </div>
        </section>
    </main>

    <x-site-footer :navigation="$navigation" :contact="$contact" summary="{{ config('mediguide.mission') }}" />
@endsection
