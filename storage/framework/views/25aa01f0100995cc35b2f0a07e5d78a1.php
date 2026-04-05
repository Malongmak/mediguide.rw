

<?php $__env->startSection('title', 'MediGuide Rwanda | Free Healthcare Navigation for Every Rwandan'); ?>

<?php $__env->startSection('content'); ?>
    <?php if (isset($component)) { $__componentOriginalfdc8967a87956c0a7185abbef03fae20 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfdc8967a87956c0a7185abbef03fae20 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-header','data' => ['links' => $navigation]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['links' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($navigation)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfdc8967a87956c0a7185abbef03fae20)): ?>
<?php $attributes = $__attributesOriginalfdc8967a87956c0a7185abbef03fae20; ?>
<?php unset($__attributesOriginalfdc8967a87956c0a7185abbef03fae20); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfdc8967a87956c0a7185abbef03fae20)): ?>
<?php $component = $__componentOriginalfdc8967a87956c0a7185abbef03fae20; ?>
<?php unset($__componentOriginalfdc8967a87956c0a7185abbef03fae20); ?>
<?php endif; ?>

    <main id="top">

        
        <section class="hero">
            <div class="container hero-grid">

                <div class="hero-copy" data-reveal>
                    <div class="hero-trust-badge">
                        <span class="dot"></span>
                        Non-profit &middot; Free patient navigation &middot; Rwanda
                    </div>

                    <h1>Find the right healthcare in <em>Rwanda &mdash; free, fast</em> &amp; guided</h1>

                    <p>
                        Confused about where to go next? MediGuide connects you to the right care, the right
                        facility, and the right specialist &mdash; completely free, every time.
                    </p>

                    
                    <div class="hero-search">
                        <select class="hero-search-select">
                            <option value="">Select Service</option>
                            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($service['title']); ?>"><?php echo e($service['title']); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <select class="hero-search-select">
                            <option value="">Select Facility</option>
                            <?php $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($facility['name']); ?>"><?php echo e($facility['name']); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <a href="<?php echo e(route('services.index')); ?>" class="hero-search-btn">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><circle cx="6" cy="6" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M9 9l2.5 2.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            Search
                        </a>
                    </div>
                    <p class="hero-search-hint">Free navigation &middot; No registration &middot; Reply within 24 hours</p>

                    <div class="hero-points">
                        <span>No registration required</span>
                        <span>Available in 3 languages</span>
                        <span>Reply within 24 hours</span>
                    </div>
                </div>

                <div class="hero-visual" data-reveal>
                    <div class="hero-image-wrap">
                        <img
                            src="/images/hero-medical.svg"
                            alt="MediGuide Rwanda — doctor guiding a patient to the right hospital care"
                            class="hero-medical-img"
                            width="520"
                            height="480"
                            loading="eager"
                        >
                        
                        <div class="hero-float-card hero-float-1">
                            <span class="hero-float-icon">🏥</span>
                            <div>
                                <strong>5,200+</strong>
                                <span>Patients guided</span>
                            </div>
                        </div>
                        <div class="hero-float-card hero-float-2">
                            <span class="hero-float-icon">✓</span>
                            <div>
                                <strong>100% Free</strong>
                                <span>Always, no exceptions</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        
        <section class="feature-strip">
            <div class="container">
                <div class="feature-strip-grid">
                    <div class="feature-strip-card" data-reveal>
                        <div class="feature-strip-icon">🧭</div>
                        <h3>Free Patient Navigation</h3>
                        <p>We guide you to the right hospital, clinic, or specialist — completely free, in Kinyarwanda, French, or English.</p>
                        <a href="<?php echo e(route('services.index')); ?>" class="feature-strip-link">Learn more &rarr;</a>
                    </div>
                    <div class="feature-strip-card" data-reveal>
                        <div class="feature-strip-icon">🔬</div>
                        <h3>Specialist Referrals</h3>
                        <p>Connect directly with accredited specialists across Rwanda. Our navigators know exactly where to send you for your condition.</p>
                        <a href="<?php echo e(route('facilities.index')); ?>" class="feature-strip-link">View facilities &rarr;</a>
                    </div>
                    <div class="feature-strip-card" data-reveal>
                        <div class="feature-strip-icon">📋</div>
                        <h3>Health Education</h3>
                        <p>Understand your diagnosis, treatment options, and next steps with clear, accessible health information in your language.</p>
                        <a href="<?php echo e(route('about')); ?>" class="feature-strip-link">About us &rarr;</a>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="section impact-section">
            <div class="container">
                <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['label' => 'Our impact','title' => 'Real change for patients across Rwanda.','description' => 'Every number represents a patient guided to the right care, a family that found the right specialist, or a community better served.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Our impact','title' => 'Real change for patients across Rwanda.','description' => 'Every number represents a patient guided to the right care, a family that found the right specialist, or a community better served.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
                <div class="impact-grid">
                    <?php $__currentLoopData = $impact; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="impact-item" data-reveal>
                            <div class="impact-number"><?php echo e($item['number']); ?></div>
                            <div class="impact-label"><?php echo e($item['label']); ?></div>
                            <div class="impact-sublabel"><?php echo e($item['sublabel']); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        
        <section class="section section-alt" id="services">
            <div class="container">
                <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['label' => 'Our services','title' => 'How we help you navigate care','description' => 'Free, structured care-navigation pathways for the most important healthcare decisions Rwandan families face.','actionLabel' => 'View all services','actionHref' => route('services.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Our services','title' => 'How we help you navigate care','description' => 'Free, structured care-navigation pathways for the most important healthcare decisions Rwandan families face.','action-label' => 'View all services','action-href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('services.index'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
                <div class="services-grid services-grid-wide">
                    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if (isset($component)) { $__componentOriginale804957ecdb153e8c822de5ed47a4ace = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale804957ecdb153e8c822de5ed47a4ace = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.service-card','data' => ['service' => $service,'index' => $loop->iteration]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('service-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['service' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($service),'index' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($loop->iteration)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale804957ecdb153e8c822de5ed47a4ace)): ?>
<?php $attributes = $__attributesOriginale804957ecdb153e8c822de5ed47a4ace; ?>
<?php unset($__attributesOriginale804957ecdb153e8c822de5ed47a4ace); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale804957ecdb153e8c822de5ed47a4ace)): ?>
<?php $component = $__componentOriginale804957ecdb153e8c822de5ed47a4ace; ?>
<?php unset($__componentOriginale804957ecdb153e8c822de5ed47a4ace); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        
        <section class="section">
            <div class="container">
                <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['label' => 'How it works','title' => 'Getting started is simple','description' => 'Three easy steps to connect you with the right care pathway — no account needed, no waiting list.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'How it works','title' => 'Getting started is simple','description' => 'Three easy steps to connect you with the right care pathway — no account needed, no waiting list.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
                <div class="how-it-works-grid">
                    <div class="how-step" data-reveal>
                        <div class="how-step-num">1</div>
                        <h3>Tell us your need</h3>
                        <p>Fill in our short guidance form, call us, or send an email. Describe your health concern in Kinyarwanda, French, or English.</p>
                    </div>
                    <div class="how-step" data-reveal>
                        <div class="how-step-num">2</div>
                        <h3>We build your pathway</h3>
                        <p>A trained health navigator reviews your request and identifies the best facility, specialist, or care programme for your situation.</p>
                    </div>
                    <div class="how-step" data-reveal>
                        <div class="how-step-num">3</div>
                        <h3>Get guided to care</h3>
                        <p>We respond within 24 hours with a clear, personalised care pathway — completely free, every time, with no strings attached.</p>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="section">
            <div class="container">
                <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['label' => 'How to reach us','title' => 'We are here when you need us','description' => 'Choose the channel that works best for you. Every enquiry is answered by a trained health navigator.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'How to reach us','title' => 'We are here when you need us','description' => 'Choose the channel that works best for you. Every enquiry is answered by a trained health navigator.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
                <div class="contact-methods-grid">
                    <div class="contact-method-card" data-reveal>
                        <span class="contact-method-icon">📧</span>
                        <h3>Email</h3>
                        <strong><?php echo e($contact['email']); ?></strong>
                        <p>Best for care guidance questions and document sharing.</p>
                    </div>
                    <div class="contact-method-card" data-reveal>
                        <span class="contact-method-icon">📞</span>
                        <h3>Phone</h3>
                        <strong><?php echo e($contact['phone']); ?></strong>
                        <p>When timing matters &mdash; speak directly with a navigator.</p>
                    </div>
                    <div class="contact-method-card" data-reveal>
                        <span class="contact-method-icon">📍</span>
                        <h3>Location</h3>
                        <strong><?php echo e($contact['address']); ?></strong>
                        <p>Walk-in welcome, no appointment needed.</p>
                    </div>
                    <div class="contact-method-card" data-reveal>
                        <span class="contact-method-icon">🕘</span>
                        <h3>Office hours</h3>
                        <strong>Mon &ndash; Fri, 8 am &ndash; 6 pm</strong>
                        <p>Enquiries received outside hours are answered next morning.</p>
                    </div>
                </div>

                
                <div class="map-strip-wrap" data-reveal>
                    <iframe
                        src="https://www.openstreetmap.org/export/embed.html?bbox=30.0519%2C-1.9541%2C30.0819%2C-1.9241&amp;layer=mapnik&amp;marker=-1.9391%2C30.0669"
                        title="MediGuide Rwanda office location"
                        loading="lazy"
                        allowfullscreen>
                    </iframe>
                    <div class="map-strip-badge">
                        <span class="map-strip-badge-dot"></span>
                        <div>
                            <strong><?php echo e($contact['address']); ?></strong>
                            <span><?php echo e($contact['city']); ?> &bull; Mon &ndash; Fri, 8 am &ndash; 6 pm</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        
        <section class="section section-alt" id="guidance-form">
            <div class="container">
                <div class="form-section-inner">

                    
                    <aside class="form-section-aside" data-reveal>
                        <span class="label">Free guidance request</span>
                        <h2>Tell us what you need &mdash; we will guide you from there.</h2>
                        <p>
                            No account, no payment, no waiting list. Fill in the form and a trained health
                            navigator will respond within 24 hours with a clear, personalised care pathway.
                        </p>
                        <ul class="form-aside-checklist">
                            <li>Completely free, always</li>
                            <li>No registration or account needed</li>
                            <li>Available in Kinyarwanda, French &amp; English</li>
                            <li>Response within 24 business hours</li>
                            <li>All information treated confidentially</li>
                        </ul>
                    </aside>

                    
                    <div class="form-card" data-reveal>
                        <div class="form-head">
                            <span class="label">Get free guidance</span>
                            <h2>Request care navigation</h2>
                            <p>Tell us a little about your health need and we will connect you to the right care pathway.</p>
                            <span class="form-no-account">✓ No account required</span>
                        </div>

                        <form method="POST" action="<?php echo e(route('contact.store')); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="form-grid">
                                <label>
                                    <span>Full name *</span>
                                    <input type="text" name="name" required placeholder="Your full name">
                                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </label>
                                <label>
                                    <span>Email address *</span>
                                    <input type="email" name="email" required placeholder="you@example.com">
                                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </label>
                                <label>
                                    <span>Phone number</span>
                                    <input type="tel" name="phone" placeholder="+250 7XX XXX XXX">
                                </label>
                                <label>
                                    <span>City / District</span>
                                    <input type="text" name="city" placeholder="e.g. Kigali">
                                </label>
                                <label>
                                    <span>Type of enquiry</span>
                                    <select name="inquiry_type">
                                        <option value="">Select…</option>
                                        <?php $__currentLoopData = $inquiryTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($type['value']); ?>"><?php echo e($type['label']); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </label>
                                <label>
                                    <span>Preferred contact method</span>
                                    <select name="preferred_contact">
                                        <option value="">Select…</option>
                                        <option value="email">Email</option>
                                        <option value="phone">Phone call</option>
                                        <option value="whatsapp">WhatsApp</option>
                                    </select>
                                </label>
                            </div>

                            <div class="form-block">
                                <span>How can we help? *</span>
                                <textarea name="message" required placeholder="Briefly describe your health concern or what guidance you need…"></textarea>
                                <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="button">Submit guidance request</button>
                                <p class="form-footer-note">🔒 Your information is confidential and never shared.</p>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </section>

        
        <?php
            $programIcons = ['🤱','🔬','💊','👶','🧠','🏥'];
        ?>
        <section class="section" id="programs">
            <div class="container">
                <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['label' => 'Specialized programs','title' => 'Care pathways designed for every need','description' => 'Each program delivers structured, expert-backed guidance for a specific health journey &mdash; completely free of charge.','actionLabel' => 'View all programs','actionHref' => route('services.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Specialized programs','title' => 'Care pathways designed for every need','description' => 'Each program delivers structured, expert-backed guidance for a specific health journey &mdash; completely free of charge.','action-label' => 'View all programs','action-href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('services.index'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
                <div class="programs-grid">
                    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="program-card" data-reveal>
                            <div class="program-icon"><?php echo e($programIcons[$i] ?? '🏥'); ?></div>
                            <div>
                                <h3><?php echo e($service['title']); ?></h3>
                                <p><?php echo e(Str::limit($service['description'], 90)); ?></p>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        
        <section class="section section-alt facilities-preview-section">
            <div class="container">
                <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['label' => 'Partner facilities','title' => 'Rwanda\'s leading healthcare facilities &mdash; in our network.','description' => 'We work with hospitals and specialist centres across Rwanda so you always have a trusted option nearby.','actionLabel' => 'View all facilities','actionHref' => route('facilities.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Partner facilities','title' => 'Rwanda\'s leading healthcare facilities &mdash; in our network.','description' => 'We work with hospitals and specialist centres across Rwanda so you always have a trusted option nearby.','action-label' => 'View all facilities','action-href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('facilities.index'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
                <div class="facilities-photo-strip">
                    <?php $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(!empty($facility['image'])): ?>
                            <a href="<?php echo e(route('facilities.index')); ?>" class="facility-photo-item" title="<?php echo e($facility['name']); ?>">
                                <img src="<?php echo e($facility['image']); ?>" alt="<?php echo e($facility['name']); ?>" loading="lazy">
                                <div class="facility-photo-overlay">
                                    <strong><?php echo e($facility['name']); ?></strong>
                                    <span><?php echo e($facility['city']); ?></span>
                                </div>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        
        <section class="section stories-section">
            <div class="container">
                <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['label' => 'Patient stories','title' => 'Hear from the people we have helped.','description' => 'Real voices from patients across Rwanda who found clarity and confidence through MediGuide.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Patient stories','title' => 'Hear from the people we have helped.','description' => 'Real voices from patients across Rwanda who found clarity and confidence through MediGuide.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
                <div class="stories-grid">
                    <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="story-card" data-reveal>
                            <p class="story-quote">&ldquo;<?php echo e($story['quote']); ?>&rdquo;</p>
                            <div class="story-footer">
                                <div class="story-avatar"><?php echo e($story['initials']); ?></div>
                                <div>
                                    <strong class="story-name"><?php echo e($story['name']); ?></strong>
                                    <span class="story-location"><?php echo e($story['location']); ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        
        <section class="partners-section">
            <div class="container">
                <div class="partners-header">
                    <span class="label">Our partners</span>
                    <p>Working alongside Rwanda's leading health and international organisations to improve patient access.</p>
                </div>
                <div class="partners-row">
                    <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="partner-item" title="<?php echo e($partner['name']); ?>"><?php echo e($partner['short']); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        
        <section class="cta" id="donate">
            <div class="container">
                <div class="cta-panel" data-reveal>
                    <div class="cta-copy">
                        <span class="label">Support our mission</span>
                        <h2>Help us guide more Rwandans to the care they deserve.</h2>
                        <p>
                            MediGuide runs entirely on donor support. Your contribution funds free navigation
                            services for patients who need it most &mdash; in rural communities, for chronic
                            conditions, and for families navigating complex care pathways.
                        </p>
                    </div>
                    <div class="cta-actions">
                        <a class="button" href="<?php echo e(route('contact.create')); ?>">Get in touch</a>
                        <a class="button-secondary" href="mailto:<?php echo e($contact['email']); ?>"><?php echo e($contact['email']); ?></a>
                    </div>
                </div>
            </div>
        </section>

        
        <section class="newsletter-section">
            <div class="container">
                <div class="newsletter-inner">
                    <div class="newsletter-copy" data-reveal>
                        <span class="label">Stay connected</span>
                        <h2>Subscribe for health updates &amp; navigation tips</h2>
                        <p>Join thousands of Rwandans receiving free health guidance, facility updates, and care navigation news directly to their inbox.</p>
                    </div>
                    <div class="newsletter-form-wrap" data-reveal>
                        <div class="newsletter-form">
                            <input type="email" class="newsletter-input" placeholder="Your email address&hellip;" aria-label="Email address">
                            <button type="button" class="newsletter-btn">Subscribe</button>
                        </div>
                        <div class="newsletter-badges">
                            <span class="newsletter-badge">✓ Free, no spam</span>
                            <span class="newsletter-badge">✓ Unsubscribe anytime</span>
                            <span class="newsletter-badge">✓ In 3 languages</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php if (isset($component)) { $__componentOriginal222c87a019257fb1d70ae0ff46ab02e1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal222c87a019257fb1d70ae0ff46ab02e1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.site-footer','data' => ['navigation' => $navigation,'contact' => $contact,'summary' => ''.e(config('mediguide.mission')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('site-footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['navigation' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($navigation),'contact' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($contact),'summary' => ''.e(config('mediguide.mission')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal222c87a019257fb1d70ae0ff46ab02e1)): ?>
<?php $attributes = $__attributesOriginal222c87a019257fb1d70ae0ff46ab02e1; ?>
<?php unset($__attributesOriginal222c87a019257fb1d70ae0ff46ab02e1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal222c87a019257fb1d70ae0ff46ab02e1)): ?>
<?php $component = $__componentOriginal222c87a019257fb1d70ae0ff46ab02e1; ?>
<?php unset($__componentOriginal222c87a019257fb1d70ae0ff46ab02e1); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Hp\OneDrive\Desktop\MEDIGUIDE_01\resources\views/home.blade.php ENDPATH**/ ?>