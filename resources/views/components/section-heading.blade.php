@props([
    'label',
    'title',
    'description',
    'actionLabel' => null,
    'actionHref' => null,
])

@if ($actionLabel && $actionHref)
<div class="section-heading-flex">
    <div class="section-copy" data-reveal>
        <span class="label">{{ $label }}</span>
        <h2>{{ $title }}</h2>
        <p>{{ $description }}</p>
    </div>
    <a class="button-secondary" href="{{ $actionHref }}">{{ $actionLabel }}</a>
</div>
@else
<div class="section-heading" data-reveal>
    <span class="label">{{ $label }}</span>
    <h2>{{ $title }}</h2>
    <p>{{ $description }}</p>
</div>
@endif
