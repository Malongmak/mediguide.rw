@extends('layouts.app')

@section('title', 'Payment Confirmed — MediGuide Rwanda')

@section('content')
    <x-site-header :links="$navigation" />

    <main>
        <section class="section confirmed-section">
            <div class="container confirmed-container">

                {{-- Success card --}}
                <div class="confirmed-card" data-reveal="up">
                    <div class="confirmed-icon">✅</div>
                    <span class="label">Payment submitted</span>
                    <h1 class="confirmed-title">Thank you, {{ $payer['payer_name'] }}!</h1>
                    <p class="confirmed-sub">Your payment reference <strong>{{ $payer['reference'] }}</strong> has been received. Our healthcare navigators will verify your transaction and reach out within <strong>24 hours</strong> to activate your service.</p>

                    <div class="confirmed-pkg-row">
                        <span class="confirmed-pkg-icon">{{ $package['icon'] }}</span>
                        <div>
                            <p class="confirmed-pkg-label">Service selected</p>
                            <p class="confirmed-pkg-name">{{ $package['title'] }}</p>
                        </div>
                        <span class="confirmed-pkg-price">{{ $package['price_label'] }}</span>
                    </div>

                    <div class="confirmed-details">
                        <div class="confirmed-detail-row">
                            <span>Email</span>
                            <strong>{{ $payer['payer_email'] }}</strong>
                        </div>
                        <div class="confirmed-detail-row">
                            <span>Phone</span>
                            <strong>{{ $payer['payer_phone'] }}</strong>
                        </div>
                        <div class="confirmed-detail-row">
                            <span>Payment method</span>
                            <strong>{{ ucwords(str_replace('_', ' ', $payer['payment_method'])) }}</strong>
                        </div>
                        <div class="confirmed-detail-row">
                            <span>Transaction ref</span>
                            <strong class="confirmed-ref">{{ $payer['reference'] }}</strong>
                        </div>
                    </div>
                </div>

                {{-- What's next --}}
                <div class="confirmed-next" data-reveal="up" style="--stagger:1">
                    <h2>What happens next?</h2>
                    <ol class="confirmed-steps">
                        <li><strong>Verification (within 24 hrs)</strong> — Our team confirms your payment with the payment provider.</li>
                        <li><strong>Activation</strong> — Once verified, your service is activated and a MediGuide navigator is assigned to you.</li>
                        <li><strong>Contact</strong> — You'll receive a call or email at the details you provided to begin your healthcare journey.</li>
                    </ol>
                </div>

                {{-- Post-payment contact options --}}
                <div class="confirmed-actions" data-reveal="up" style="--stagger:2">
                    <h2>Need to speak with us now?</h2>
                    <p>If you have immediate questions, you can reach our team directly:</p>

                    <div class="confirmed-action-grid">
                        <a href="tel:{{ preg_replace('/\s/', '', $contact['phone']) }}" class="contact-option-card">
                            <span class="co-icon">📞</span>
                            <div>
                                <p class="co-label">Call a navigator</p>
                                <p class="co-value">{{ $contact['phone'] }}</p>
                            </div>
                        </a>
                        <a href="mailto:{{ $contact['email'] }}?subject=Payment+Confirmation+{{ urlencode($payer['reference']) }}" class="contact-option-card">
                            <span class="co-icon">📧</span>
                            <div>
                                <p class="co-label">Email us</p>
                                <p class="co-value">{{ $contact['email'] }}</p>
                            </div>
                        </a>
                        <a href="{{ route('contact.create') }}" class="contact-option-card">
                            <span class="co-icon">📋</span>
                            <div>
                                <p class="co-label">Submit an inquiry</p>
                                <p class="co-value">Use our contact form</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="confirmed-bottom" data-reveal="up" style="--stagger:3">
                    <a href="{{ route('home') }}" class="button button--outline">← Return to Home</a>
                    <a href="{{ route('payment.index') }}" class="button">View other services</a>
                </div>

            </div>
        </section>
    </main>

    <x-site-footer :navigation="$navigation" :contact="$contact" summary="{{ config('mediguide.mission') }}" />
@endsection
