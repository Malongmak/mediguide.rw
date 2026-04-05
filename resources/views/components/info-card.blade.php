@props(['icon', 'title', 'description', 'variant' => 'metric'])

<article class="{{ $variant }}-card" data-reveal>
    <div class="{{ $variant }}-icon">{{ $icon }}</div>
    <strong>{{ $title }}</strong>
    <p>{{ $description }}</p>
</article>
