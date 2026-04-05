@props(['facility'])

<article class="facility-card" data-reveal>

    @if (!empty($facility['image']))
        <div class="facility-img">
            <img src="{{ $facility['image'] }}" alt="{{ $facility['name'] }}" loading="lazy">
        </div>
    @endif

    <div class="facility-body">

    <div class="facility-head">
        <div>
            <span class="facility-type">{{ $facility['type'] }}</span>
            <strong>{{ $facility['name'] }}</strong>
        </div>
        <span class="availability">{{ $facility['city'] }}</span>
    </div>

    <p>{{ $facility['description'] }}</p>

    <dl class="facility-meta">
        <div>
            <dt>Wait window</dt>
            <dd>{{ $facility['wait_time'] }}</dd>
        </div>
        <div>
            <dt>Insurance</dt>
            <dd>{{ $facility['insurance'] }}</dd>
        </div>
    </dl>

    <div class="tag-list">
        @foreach ($facility['specialties'] as $specialty)
            <span class="tag">{{ $specialty }}</span>
        @endforeach
    </div>

    </div>{{-- /.facility-body --}}
</article>
