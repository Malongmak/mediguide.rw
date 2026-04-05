@props([
    'navigation' => [],
    'contact'    => [],
    'summary'    => 'MediGuide Rwanda provides free healthcare navigation to patients across Rwanda — connecting people to the right care, at the right time.',
])

<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-grid">

            {{-- Column 1: Brand, mission & social --}}
            <div class="footer-brand-col" data-reveal>
                <a class="footer-brand" href="{{ route('home') }}">
                    <span class="brand-mark">M+</span>
                    <strong>MediGuide Rwanda</strong>
                </a>
                <p class="footer-summary">{{ $summary }}</p>
                <span class="footer-nonprofit-tag">Registered Non-Profit Organisation</span>
                <div class="footer-social">
                    <a href="#" class="social-link" aria-label="Facebook">f</a>
                    <a href="#" class="social-link" aria-label="X / Twitter">&#120143;</a>
                    <a href="#" class="social-link" aria-label="LinkedIn">in</a>
                    <a href="#" class="social-link" aria-label="YouTube">&#9654;</a>
                </div>
            </div>

            {{-- Column 2: Explore links --}}
            <div class="footer-col" data-reveal>
                <strong class="footer-col-heading">Explore</strong>
                <ul class="footer-links">
                    @foreach ($navigation as $link)
                        <li><a href="{{ route($link['route']) }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            {{-- Column 3: Programs --}}
            <div class="footer-col" data-reveal>
                <strong class="footer-col-heading">Programs</strong>
                <ul class="footer-links">
                    <li><a href="{{ route('services.index') }}">Maternity Navigation</a></li>
                    <li><a href="{{ route('services.index') }}">Chronic Care</a></li>
                    <li><a href="{{ route('services.index') }}">Pediatric Access</a></li>
                    <li><a href="{{ route('services.index') }}">Mental Health</a></li>
                    <li><a href="{{ route('services.index') }}">Specialist Referral</a></li>
                    <li><a href="{{ route('services.index') }}">Diagnostic Imaging</a></li>
                </ul>
            </div>

            {{-- Column 4: Contact & donate --}}
            <div class="footer-col" data-reveal>
                <strong class="footer-col-heading">Contact us</strong>
                <ul class="footer-links footer-contact-list">
                    <li><a href="mailto:{{ $contact['email'] ?? '' }}">{{ $contact['email'] ?? '' }}</a></li>
                    <li><a href="tel:{{ preg_replace('/\s+/', '', $contact['phone'] ?? '') }}">{{ $contact['phone'] ?? '' }}</a></li>
                    <li>{{ $contact['address'] ?? '' }}</li>
                    <li>{{ $contact['city'] ?? '' }}</li>
                </ul>
                <a class="footer-donate-btn" href="{{ route('contact.create') }}">Support our mission &rarr;</a>
            </div>

        </div>

        {{-- Bottom bar --}}
        <div class="footer-bottom">
            <p class="footer-legal">
                &copy; {{ date('Y') }} MediGuide Rwanda &middot; Registered NGO &middot;
                All patient navigation services are provided free of charge.
            </p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Use</a>
                <a href="#">Annual Report</a>
            </div>
        </div>
    </div>
</footer>
