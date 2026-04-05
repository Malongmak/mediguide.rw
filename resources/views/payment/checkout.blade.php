@extends('layouts.app')

@section('title', $package['title'] . ' — Checkout | MediGuide Rwanda')

@section('content')
    <x-site-header :links="$navigation" />

    <main>
        <section class="section checkout-section">
            <div class="container checkout-layout">

                {{-- ── Order summary (left) ─────────────────────── --}}
                <aside class="checkout-summary" data-reveal="left">
                    <div class="checkout-summary-inner">
                        <p class="checkout-back"><a href="{{ route('payment.index') }}">← Back to packages</a></p>
                        <div class="checkout-pkg-icon">{{ $package['icon'] }}</div>
                        <span class="label">Selected package</span>
                        <h2>{{ $package['title'] }}</h2>
                        <p class="checkout-pkg-desc">{{ $package['description'] }}</p>

                        <div class="checkout-price-row">
                            <span>Amount due</span>
                            <strong class="checkout-price">{{ $package['price_label'] }}</strong>
                        </div>

                        <ul class="checkout-features">
                            @foreach ($package['features'] as $feature)
                                <li><span class="checkout-check">✓</span> {{ $feature }}</li>
                            @endforeach
                        </ul>

                        <div class="checkout-trust">
                            <span>🔒 Secure transaction</span>
                            <span>⏱ 24hr response</span>
                            <span>📧 Confirmation by email</span>
                        </div>
                    </div>
                </aside>

                {{-- ── Payment form (right) ──────────────────────── --}}
                <div class="checkout-form-wrap" data-reveal="right">
                    <h2 class="checkout-form-title">Complete your payment</h2>
                    <p class="checkout-form-sub">Choose your payment method, fill in your contact details, then submit your transaction reference. Our team will verify and activate your service within 24 hours.</p>

                    <form
                        action="{{ route('payment.confirm', $package['slug']) }}"
                        method="POST"
                        class="checkout-form"
                        id="checkout-form"
                    >
                        @csrf

                        {{-- Errors --}}
                        @if ($errors->any())
                            <div class="checkout-errors">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        {{-- 1. Payment method --}}
                        <fieldset class="checkout-fieldset">
                            <legend>1. Select payment method</legend>
                            <div class="checkout-method-tabs">
                                @foreach ($paymentMethods as $key => $method)
                                    <label class="checkout-method-tab {{ $loop->first ? 'checked' : '' }}" data-method="{{ $key }}">
                                        <input type="radio" name="payment_method" value="{{ $key }}" {{ $loop->first ? 'checked' : '' }}>
                                        <span class="checkout-method-icon">{{ $method['icon'] ?? '💳' }}</span>
                                        <span class="checkout-method-label">{{ $method['label'] ?? $key }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        {{-- 2. Payment details per method --}}
                        @foreach ($paymentMethods as $key => $method)
                            <div class="checkout-payment-detail {{ $loop->first ? 'active' : '' }}" data-detail="{{ $key }}">
                                <div class="checkout-bank-card">
                                    @if (isset($method['number']))
                                        <div class="checkout-bank-row">
                                            <span>Send to number</span>
                                            <strong>{{ $method['number'] }}</strong>
                                        </div>
                                        <div class="checkout-bank-row">
                                            <span>Account name</span>
                                            <strong>{{ $method['name'] ?? '' }}</strong>
                                        </div>
                                    @elseif (isset($method['account']))
                                        <div class="checkout-bank-row">
                                            <span>Bank</span>
                                            <strong>{{ $method['bank'] ?? '' }}</strong>
                                        </div>
                                        <div class="checkout-bank-row">
                                            <span>Account number</span>
                                            <strong>{{ $method['account'] }}</strong>
                                        </div>
                                        <div class="checkout-bank-row">
                                            <span>Account name</span>
                                            <strong>{{ $method['account_name'] ?? '' }}</strong>
                                        </div>
                                        @if (isset($method['swift']))
                                            <div class="checkout-bank-row">
                                                <span>SWIFT code</span>
                                                <strong>{{ $method['swift'] }}</strong>
                                            </div>
                                        @endif
                                    @endif
                                    <p class="checkout-bank-instruction">{{ $method['instructions'] ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach

                        {{-- 3. Contact details --}}
                        <fieldset class="checkout-fieldset">
                            <legend>2. Your contact details</legend>
                            <div class="form-grid">
                                <div class="form-field">
                                    <label for="payer_name">Full name <span class="required">*</span></label>
                                    <input type="text" id="payer_name" name="payer_name" required placeholder="Your full name" value="{{ old('payer_name') }}" class="form-input">
                                </div>
                                <div class="form-field">
                                    <label for="payer_email">Email address <span class="required">*</span></label>
                                    <input type="email" id="payer_email" name="payer_email" required placeholder="your@email.com" value="{{ old('payer_email') }}" class="form-input">
                                </div>
                                <div class="form-field">
                                    <label for="payer_phone">Phone number <span class="required">*</span></label>
                                    <input type="tel" id="payer_phone" name="payer_phone" required placeholder="+250 7XX XXX XXX" value="{{ old('payer_phone') }}" class="form-input">
                                </div>
                                <div class="form-field">
                                    <label for="reference">Transaction reference / ID <span class="required">*</span></label>
                                    <input type="text" id="reference" name="reference" required placeholder="e.g. TXN123456 or MoMo message code" value="{{ old('reference') }}" class="form-input">
                                    <span class="form-hint">Enter the confirmation code from your payment transaction.</span>
                                </div>
                            </div>
                        </fieldset>

                        <button type="submit" class="checkout-submit button">
                            <span>Submit &amp; Confirm Payment</span>
                            <span class="checkout-submit-arrow">→</span>
                        </button>

                        <p class="checkout-disclaimer">By submitting this form you agree that MediGuide Rwanda will verify your payment and contact you within 24 hours to activate your service. Payments are non-refundable once the service is delivered.</p>
                    </form>
                </div>

            </div>
        </section>
    </main>

    <x-site-footer :navigation="$navigation" :contact="$contact" summary="{{ config('mediguide.mission') }}" />

    @push('scripts')
    <script>
    (function () {
        const tabs    = document.querySelectorAll('.checkout-method-tab');
        const details = document.querySelectorAll('.checkout-payment-detail');

        tabs.forEach((tab) => {
            tab.querySelector('input').addEventListener('change', function () {
                const key = tab.dataset.method;
                tabs.forEach((t) => t.classList.remove('checked'));
                tab.classList.add('checked');
                details.forEach((d) => {
                    d.classList.toggle('active', d.dataset.detail === key);
                });
            });
        });
    })();
    </script>
    @endpush
@endsection
