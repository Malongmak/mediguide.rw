@extends('layouts.app')

@section('title', 'Partner Facilities | MediGuide Rwanda')

@section('content')
    <x-site-header :links="$navigation" />

    <main>
        <x-page-hero
            label="Partner facility directory"
            title="Our trusted network of healthcare facilities across Rwanda."
            description="We partner with Rwanda's leading hospitals, clinics, and specialist centres to ensure patients always have accurate, actionable information."
            primary-label="Request guidance"
            :primary-href="route('contact.create')"
            secondary-label="View programmes"
            :secondary-href="route('services.index')"
        >
            <div class="panel-stack">
                @foreach ($citySummaries as $summary)
                    <article class="insight-row">
                        <strong>{{ $summary['city'] }}</strong>
                        <p>{{ $summary['count'] }} {{ $summary['count'] === 1 ? 'facility' : 'facilities' }} &bull; {{ $summary['types'] }}</p>
                    </article>
                @endforeach
            </div>
        </x-page-hero>

        <section class="section">
            <div class="container facilities-grid">
                @foreach ($facilities as $facility)
                    <x-facility-card :facility="$facility" />
                @endforeach
            </div>
        </section>

        <section class="section">
            <div class="container support-grid">
                @foreach ($support as $item)
                    <x-info-card :icon="$item['icon']" :title="$item['title']" :description="$item['description']" variant="support" />
                @endforeach
            </div>
        </section>
    </main>

    <x-site-footer :navigation="$navigation" :contact="$contact" summary="{{ config('mediguide.mission') }}" />
@endsection
