<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['links' => []]));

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

foreach (array_filter((['links' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>
<?php $cfg = config('mediguide.contact'); ?>

<header class="site-header" data-header>

    
    <div class="announce-bar">
        <div class="container announce-inner">
            <div class="announce-contacts">
                <a href="mailto:<?php echo e($cfg['email']); ?>" class="announce-contact-item">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" aria-hidden="true"><rect x="1" y="2.5" width="11" height="8" rx="1.5" stroke="currentColor" stroke-width="1.4"/><path d="M1 4l5.5 3.5L12 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    <?php echo e($cfg['email']); ?>

                </a>
                <span class="announce-sep">|</span>
                <a href="tel:<?php echo e(preg_replace('/\s+/', '', $cfg['phone'])); ?>" class="announce-contact-item">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" aria-hidden="true"><path d="M2 2.5c0-.28.22-.5.5-.5h2l1 2.5-1.2.9a7 7 0 003.8 3.8l.9-1.2L11.5 9v2a.5.5 0 01-.5.5A9.5 9.5 0 012 2.5z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <?php echo e($cfg['phone']); ?>

                </a>
                <span class="announce-sep">|</span>
                <span class="announce-contact-item">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" aria-hidden="true"><path d="M6.5 1.5a4 4 0 014 4c0 2.8-4 7-4 7s-4-4.2-4-7a4 4 0 014-4z" stroke="currentColor" stroke-width="1.4"/><circle cx="6.5" cy="5.5" r="1.2" stroke="currentColor" stroke-width="1.3"/></svg>
                    <?php echo e($cfg['address']); ?>, <?php echo e($cfg['city']); ?>

                </span>
            </div>
            <div class="announce-right">
                <span class="announce-dot"></span>
                <span>Free navigation &mdash; Mon &ndash; Fri, 8 am &ndash; 6 pm</span>
            </div>
        </div>
    </div>

    
    <div class="nav-bar">
        <div class="container">
            <nav class="nav" aria-label="Primary navigation">

                
                <a class="brand" href="<?php echo e(route('home')); ?>">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 2v16M2 10h16" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="brand-copy">
                        <strong>MediGuide</strong>
                        <span>Rwanda &middot; Free Patient Navigation</span>
                    </span>
                </a>

                
                <div class="nav-links" role="list">
                    <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route($link['route'])); ?>"
                           role="listitem"
                           class="<?php echo \Illuminate\Support\Arr::toCssClasses(['nav-link', 'is-active' => request()->routeIs($link['route'])]); ?>">
                            <?php echo e($link['label']); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div class="nav-actions">
                    <a class="nav-btn-guidance" href="<?php echo e(route('contact.create')); ?>">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><circle cx="7" cy="7" r="5.5" stroke="currentColor" stroke-width="1.5"/><path d="M7 4.5v3l1.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        Get guidance
                    </a>
                    <a class="nav-btn-donate" href="<?php echo e(route('contact.create')); ?>">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M7 11.5S1.5 8 1.5 4.5a2.5 2.5 0 0 1 5-0c.2-.1.3-.2.5-.2s.3.1.5.2a2.5 2.5 0 0 1 5 0C12.5 8 7 11.5 7 11.5Z" fill="currentColor" opacity=".9"/></svg>
                        Donate
                    </a>
                    <button class="menu-button" type="button" data-menu-button aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                        <span class="burger-line"></span>
                        <span class="burger-line"></span>
                        <span class="burger-line"></span>
                    </button>
                </div>
            </nav>
        </div>
    </div>

    
    <div class="mobile-panel" id="mobile-menu" data-menu-panel data-open="false">
        <div class="container">
            <div class="mobile-links">
                <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route($link['route'])); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['mobile-link', 'is-active' => request()->routeIs($link['route'])]); ?>">
                        <?php echo e($link['label']); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="mobile-actions">
                <a class="button" href="<?php echo e(route('contact.create')); ?>">Get free guidance</a>
                <a class="button-donate" href="<?php echo e(route('contact.create')); ?>">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M7 11.5S1.5 8 1.5 4.5a2.5 2.5 0 0 1 5-0c.2-.1.3-.2.5-.2s.3.1.5.2a2.5 2.5 0 0 1 5 0C12.5 8 7 11.5 7 11.5Z" fill="currentColor" opacity=".9"/></svg>
                    Donate &amp; support
                </a>
            </div>
        </div>
    </div>

</header>
<?php /**PATH C:\Users\Hp\OneDrive\Desktop\MEDIGUIDE_01\resources\views/components/site-header.blade.php ENDPATH**/ ?>