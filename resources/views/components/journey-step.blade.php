@props(['step'])

<article class="journey-step" data-reveal>
    <div class="journey-number">{{ $step['number'] }}</div>
    <div>
        <strong>{{ $step['title'] }}</strong>
        <p>{{ $step['description'] }}</p>
    </div>
</article>
