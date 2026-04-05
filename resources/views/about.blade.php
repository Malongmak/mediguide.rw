@extends('layouts.app')

@section('title', 'About MediGuide Rwanda | Non-Profit Patient Navigation')

@section('content')
    <x-site-header :links="$navigation" />

    <main>

        {{-- PAGE HERO --}}
        <x-page-hero
            label="About MediGuide Rwanda"
            title="A non-profit mission to make healthcare navigation free for all."
            description="MediGuide Rwanda helps every patient across the country navigate the healthcare system with clarity and confidence — at no cost, with no barriers."
            primary-label="Our free programmes"
            :primary-href="route('services.index')"
            secondary-label="Contact us"
            :secondary-href="route('contact.create')"
        >
            <div class="panel-stack">
                <article class="insight-row">
                    <strong>{{ $stats[0]['value'] }}</strong>
                    <p>{{ $stats[0]['description'] }}</p>
                </article>
                <article class="insight-row">
                    <strong>{{ $stats[3]['value'] }}</strong>
                    <p>{{ $stats[3]['description'] }}</p>
                </article>
            </div>
        </x-page-hero>

        {{-- MISSION + VISION STRIP --}}
        <section class="mission-strip">
            <div class="container">
                <div class="mission-vision-grid">
                    <div class="mission-block" data-reveal>
                        <span class="mv-label">Our mission</span>
                        <p class="mv-text">{{ config('mediguide.mission') }}</p>
                    </div>
                    <div class="mission-block" data-reveal>
                        <span class="mv-label">Our vision</span>
                        <p class="mv-text">{{ config('mediguide.vision') }}</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- OUR STORY --}}
        <section class="section">
            <div class="container">
                <x-section-heading
                    label="Our story"
                    title="Built to make healthcare feel less overwhelming and more human."
                    description="MediGuide was founded to close the information gap that leaves patients confused about where to go, what to do next, and whether their needs are being met."
                />
                <div class="detail-grid detail-grid-three">
                    @foreach ($story as $item)
                        <article class="detail-card" data-reveal>
                            <strong>{{ $item['title'] }}</strong>
                            <p>{{ $item['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- OUR VALUES --}}
        <section class="section">
            <div class="container">
                <x-section-heading
                    label="Our values"
                    title="The principles behind every patient interaction."
                    description="These values guide how we build our programmes, train our navigators, and measure our impact across Rwanda."
                />
                <div class="values-grid">
                    @foreach ($values as $value)
                        <article class="value-card" data-reveal>
                            <div class="value-icon">{{ $value['icon'] }}</div>
                            <strong>{{ $value['title'] }}</strong>
                            <p>{{ $value['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- GUIDING PRINCIPLES --}}
        <section class="section">
            <div class="container">
                <x-section-heading
                    label="Our principles"
                    title="How we design every service we offer."
                    description="These guiding principles shape how every MediGuide programme is structured, delivered, and measured."
                />
                <div class="metrics-grid">
                    @foreach ($principles as $principle)
                        <x-info-card :icon="$principle['icon']" :title="$principle['title']" :description="$principle['description']" variant="metric" />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- GET INVOLVED --}}
        <section class="section">
            <div class="container support-grid">
                @foreach ($support as $item)
                    <x-info-card :icon="$item['icon']" :title="$item['title']" :description="$item['description']" variant="support" />
                @endforeach
            </div>
        </section>

    </main>

    <x-site-footer
        :navigation="$navigation"
        :contact="$contact"
        summary="{{ config('mediguide.mission') }}"
    />
@endsection
