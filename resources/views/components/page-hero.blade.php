@props([
    'label',
    'title',
    'description',
    'primaryLabel' => null,
    'primaryHref' => null,
    'secondaryLabel' => null,
    'secondaryHref' => null,
])

<section class="page-hero">
    <div class="container page-hero-grid">
        <div class="page-hero-copy" data-reveal>
            <span class="eyebrow">{{ $label }}</span>
            <h1>{{ $title }}</h1>
            <p>{{ $description }}</p>

            @if (($primaryLabel && $primaryHref) || ($secondaryLabel && $secondaryHref))
                <div class="hero-actions">
                    @if ($primaryLabel && $primaryHref)
                        <a class="button" href="{{ $primaryHref }}">{{ $primaryLabel }}</a>
                    @endif

                    @if ($secondaryLabel && $secondaryHref)
                        <a class="button-secondary" href="{{ $secondaryHref }}">{{ $secondaryLabel }}</a>
                    @endif
                </div>
            @endif
        </div>

        <div class="page-hero-panel" data-reveal>
            {{ $slot }}
        </div>
    </div>
</section>
