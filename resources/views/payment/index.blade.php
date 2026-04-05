@extends('layouts.app')

@section('title', 'Service Pricing | MediGuide Rwanda')

@section('content')
    <x-site-header :links="$navigation" />

    <main>

        {{-- ── PAGE HERO ──────────────────────────────────────────── --}}
        <section class="page-hero payment-hero">
            <div class="container page-hero-grid">
                <div class="page-hero-copy" data-reveal>
                    <span class="label">Services &amp; Payments</span>
                    <h1>Expert healthcare guidance — clear &amp; transparent pricing</h1>
                    <p>Select the service package that best fits your needs. Payment is required before service access. All packages are processed by trained MediGuide health navigators.</p>
                    <div class="hero-actions">
                        <a href="{{ route('contact.create') }}" class="button-ghost">Have a question? Contact us</a>
                    </div>
                </div>
                <div class="payment-hero-aside" data-reveal>
                    <div class="payment-trust-card">
                        <div class="payment-trust-icon">🔒</div>
                        <strong>Secure &amp; Confidential</strong>
                        <p>All transactions are handled securely. Your health information is never shared without consent.</p>
                        <ul class="payment-trust-list">
                            <li>✓ Bank-level security</li>
                            <li>✓ GDPR-aware data handling</li>
                            <li>✓ Response within 24 hours</li>
                            <li>✓ Trained health navigators</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        {{-- ── WARNING NOTICE ─────────────────────────────────────── --}}
        <div class="container">
            <div class="payment-notice" data-reveal>
                <span class="payment-notice-icon">ℹ️</span>
                <div>
                    <strong>Payment required before service access</strong>
                    <p>Some MediGuide services require a one-time payment. Basic facility information and navigation guidance remain free. Choose a package below to access expert guidance, appointment booking, or international coordination.</p>
                </div>
            </div>
        </div>

        {{-- ── PRICING CARDS ──────────────────────────────────────── --}}
        <section class="section">
            <div class="container">
                <x-section-heading
                    label="Choose your package"
                    title="Service packages for every need"
                    description="Rwanda-based patients pay in RWF via Mobile Money or bank transfer. International patients pay in USD or EUR."
                />
                <div class="pricing-grid">
                    @foreach ($packages as $pkg)
                        <div class="pricing-card {{ $pkg['badge'] === 'Most popular' ? 'pricing-card--featured' : '' }}" data-reveal>
                            @if ($pkg['badge'])
                                <div class="pricing-badge">{{ $pkg['badge'] }}</div>
                            @endif
                            <div class="pricing-card-header">
                                <span class="pricing-icon">{{ $pkg['icon'] }}</span>
                                <span class="pricing-region-tag">{{ $pkg['label'] }}</span>
                            </div>
                            <h3 class="pricing-title">{{ $pkg['title'] }}</h3>
                            <div class="pricing-price">
                                <span class="pricing-amount">{{ $pkg['price_label'] }}</span>
                                <span class="pricing-per">one-time</span>
                            </div>
                            <p class="pricing-description">{{ $pkg['description'] }}</p>
                            <ul class="pricing-features">
                                @foreach ($pkg['features'] as $feature)
                                    <li>
                                        <span class="pricing-check">✓</span>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('payment.show', $pkg['slug']) }}" class="pricing-cta {{ $pkg['badge'] === 'Most popular' ? 'pricing-cta--primary' : 'pricing-cta--secondary' }}">
                                {{ $pkg['cta'] }}
                                <span class="pricing-cta-arrow">→</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ── PAYMENT METHODS INFO ───────────────────────────────── --}}
        <section class="section section-alt">
            <div class="container">
                <x-section-heading
                    label="Payment methods"
                    title="Flexible ways to pay"
                    description="We support Mobile Money, bank transfer in RWF, and international wire transfers in USD or EUR."
                />
                <div class="payment-methods-overview">
                    <div class="pmov-group" data-reveal>
                        <div class="pmov-group-heading">
                            <span class="pmov-flag">🇷🇼</span>
                            <strong>Rwanda (Local)</strong>
                        </div>
                        <div class="pmov-methods">
                            <div class="pmov-method">
                                <span class="pmov-icon">📱</span>
                                <div>
                                    <strong>Mobile Money</strong>
                                    <span>MTN MoMo or Airtel Money</span>
                                </div>
                            </div>
                            <div class="pmov-method">
                                <span class="pmov-icon">🏦</span>
                                <div>
                                    <strong>Bank Transfer (RWF)</strong>
                                    <span>Bank of Kigali — RWF account</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pmov-divider" aria-hidden="true"></div>
                    <div class="pmov-group" data-reveal>
                        <div class="pmov-group-heading">
                            <span class="pmov-flag">🌍</span>
                            <strong>International</strong>
                        </div>
                        <div class="pmov-methods">
                            <div class="pmov-method">
                                <span class="pmov-icon">💵</span>
                                <div>
                                    <strong>Wire Transfer (USD)</strong>
                                    <span>SWIFT code available at checkout</span>
                                </div>
                            </div>
                            <div class="pmov-method">
                                <span class="pmov-icon">💶</span>
                                <div>
                                    <strong>Wire Transfer (EUR)</strong>
                                    <span>SWIFT code available at checkout</span>
                                </div>
                            </div>
                            <div class="pmov-method">
                                <span class="pmov-icon">💳</span>
                                <div>
                                    <strong>International Gateway</strong>
                                    <span>Visa, Mastercard, PayPal</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <x-site-footer :navigation="$navigation" :contact="$contact" summary="{{ config('mediguide.mission') }}" />
@endsection
