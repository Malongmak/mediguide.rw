@props(['service', 'index'])

<article class="service-card" data-reveal data-category="{{ $service['slug'] ?? 'all' }}">
    <div class="service-icon">{{ str_pad((string) $index, 2, '0', STR_PAD_LEFT) }}</div>
    <h3>{{ $service['title'] }}</h3>
    <p>{{ $service['description'] }}</p>
    <span class="service-availability">{{ $service['availability'] }}</span>
    <div class="tag-list">
        @foreach ($service['highlights'] as $highlight)
            <span class="tag">{{ $highlight }}</span>
        @endforeach
    </div>
    <div class="service-card-cta">
        <span>Get guidance</span>
        <span class="service-cta-arrow">&#8594;</span>
    </div>
</article>
