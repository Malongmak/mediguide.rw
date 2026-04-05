<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'navigation' => [],
    'contact'    => [],
    'summary'    => 'MediGuide Rwanda provides free healthcare navigation to patients across Rwanda — connecting people to the right care, at the right time.',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'navigation' => [],
    'contact'    => [],
    'summary'    => 'MediGuide Rwanda provides free healthcare navigation to patients across Rwanda — connecting people to the right care, at the right time.',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-grid">

            
            <div class="footer-brand-col" data-reveal>
                <a class="footer-brand" href="<?php echo e(route('home')); ?>">
                    <span class="brand-mark">M+</span>
                    <strong>MediGuide Rwanda</strong>
                </a>
                <p class="footer-summary"><?php echo e($summary); ?></p>
                <span class="footer-nonprofit-tag">Registered Non-Profit Organisation</span>
                <div class="footer-social">
                    <a href="#" class="social-link" aria-label="Facebook">f</a>
                    <a href="#" class="social-link" aria-label="X / Twitter">&#120143;</a>
                    <a href="#" class="social-link" aria-label="LinkedIn">in</a>
                    <a href="#" class="social-link" aria-label="YouTube">&#9654;</a>
                </div>
            </div>

            
            <div class="footer-col" data-reveal>
                <strong class="footer-col-heading">Explore</strong>
                <ul class="footer-links">
                    <?php $__currentLoopData = $navigation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="<?php echo e(route($link['route'])); ?>"><?php echo e($link['label']); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            
            <div class="footer-col" data-reveal>
                <strong class="footer-col-heading">Programs</strong>
                <ul class="footer-links">
                    <li><a href="<?php echo e(route('services.index')); ?>">Maternity Navigation</a></li>
                    <li><a href="<?php echo e(route('services.index')); ?>">Chronic Care</a></li>
                    <li><a href="<?php echo e(route('services.index')); ?>">Pediatric Access</a></li>
                    <li><a href="<?php echo e(route('services.index')); ?>">Mental Health</a></li>
                    <li><a href="<?php echo e(route('services.index')); ?>">Specialist Referral</a></li>
                    <li><a href="<?php echo e(route('services.index')); ?>">Diagnostic Imaging</a></li>
                </ul>
            </div>

            
            <div class="footer-col" data-reveal>
                <strong class="footer-col-heading">Contact us</strong>
                <ul class="footer-links footer-contact-list">
                    <li><a href="mailto:<?php echo e($contact['email'] ?? ''); ?>"><?php echo e($contact['email'] ?? ''); ?></a></li>
                    <li><a href="tel:<?php echo e(preg_replace('/\s+/', '', $contact['phone'] ?? '')); ?>"><?php echo e($contact['phone'] ?? ''); ?></a></li>
                    <li><?php echo e($contact['address'] ?? ''); ?></li>
                    <li><?php echo e($contact['city'] ?? ''); ?></li>
                </ul>
                <a class="footer-donate-btn" href="<?php echo e(route('contact.create')); ?>">Support our mission &rarr;</a>
            </div>

        </div>

        
        <div class="footer-bottom">
            <p class="footer-legal">
                &copy; <?php echo e(date('Y')); ?> MediGuide Rwanda &middot; Registered NGO &middot;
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
<?php /**PATH C:\Users\Hp\OneDrive\Desktop\MEDIGUIDE_01\resources\views/components/site-footer.blade.php ENDPATH**/ ?>