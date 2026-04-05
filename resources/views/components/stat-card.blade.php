@props(['value', 'title', 'description'])

<article class="stat-card" data-reveal>
    <strong>{{ $value }}</strong>
    <span class="stat-title">{{ $title }}</span>
    <p>{{ $description }}</p>
</article>
