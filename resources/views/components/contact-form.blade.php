@props([
    'services' => [],
    'facilities' => [],
    'inquiryTypes' => [],
])

<form class="form-card" method="POST" action="{{ route('contact.store') }}" novalidate>
    @csrf

    <div class="form-head">
        <span class="label">Request guidance</span>
        <h2>Send a care or appointment request</h2>
        <p>Share what you need and MediGuide can point you to the right facility, service track, or next action.</p>
    </div>

    @if ($errors->any())
        <div class="flash-message flash-error">
            Please review the highlighted fields and try again.
        </div>
    @endif

    <div class="form-grid">
        <label>
            <span>Full name</span>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name')<small>{{ $message }}</small>@enderror
        </label>
        <label>
            <span>Email address</span>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<small>{{ $message }}</small>@enderror
        </label>
        <label>
            <span>Phone number</span>
            <input type="text" name="phone" value="{{ old('phone') }}">
            @error('phone')<small>{{ $message }}</small>@enderror
        </label>
        <label>
            <span>City</span>
            <input type="text" name="city" value="{{ old('city') }}">
            @error('city')<small>{{ $message }}</small>@enderror
        </label>
        <label>
            <span>Inquiry type</span>
            <select name="inquiry_type" required>
                <option value="">Choose one</option>
                @foreach ($inquiryTypes as $type)
                    <option value="{{ $type['value'] }}" @selected(old('inquiry_type') === $type['value'])>{{ $type['label'] }}</option>
                @endforeach
            </select>
            @error('inquiry_type')<small>{{ $message }}</small>@enderror
        </label>
        <label>
            <span>Preferred contact</span>
            <select name="preferred_contact" required>
                <option value="">Choose one</option>
                <option value="email" @selected(old('preferred_contact') === 'email')>Email</option>
                <option value="phone" @selected(old('preferred_contact') === 'phone')>Phone</option>
                <option value="whatsapp" @selected(old('preferred_contact') === 'whatsapp')>WhatsApp</option>
            </select>
            @error('preferred_contact')<small>{{ $message }}</small>@enderror
        </label>
        <label>
            <span>Service of interest</span>
            <select name="service_id">
                <option value="">No preference</option>
                @foreach ($services as $service)
                    <option value="{{ $service['id'] ?? '' }}" @selected((string) old('service_id') === (string) ($service['id'] ?? ''))>{{ $service['title'] }}</option>
                @endforeach
            </select>
            @error('service_id')<small>{{ $message }}</small>@enderror
        </label>
        <label>
            <span>Facility of interest</span>
            <select name="facility_id">
                <option value="">No preference</option>
                @foreach ($facilities as $facility)
                    <option value="{{ $facility['id_numeric'] ?? '' }}" @selected((string) old('facility_id') === (string) ($facility['id_numeric'] ?? ''))>{{ $facility['name'] }}</option>
                @endforeach
            </select>
            @error('facility_id')<small>{{ $message }}</small>@enderror
        </label>
        <label>
            <span>Preferred date</span>
            <input type="date" name="preferred_date" value="{{ old('preferred_date') }}">
            @error('preferred_date')<small>{{ $message }}</small>@enderror
        </label>
    </div>

    <label class="form-block">
        <span>Message</span>
        <textarea name="message" rows="6" required>{{ old('message') }}</textarea>
        @error('message')<small>{{ $message }}</small>@enderror
    </label>

    <div class="form-actions">
        <button class="button" type="submit">Submit request</button>
        <p>Public inquiry form. No account required.</p>
    </div>
</form>