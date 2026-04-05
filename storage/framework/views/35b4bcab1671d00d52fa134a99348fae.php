<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label',
    'title',
    'description',
    'primaryLabel' => null,
    'primaryHref' => null,
    'secondaryLabel' => null,
    'secondaryHref' => null,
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
    'label',
    'title',
    'description',
    'primaryLabel' => null,
    'primaryHref' => null,
    'secondaryLabel' => null,
    'secondaryHref' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<section class="page-hero">
    <div class="container page-hero-grid">
        <div class="page-hero-copy" data-reveal>
            <span class="eyebrow"><?php echo e($label); ?></span>
            <h1><?php echo e($title); ?></h1>
            <p><?php echo e($description); ?></p>

            <?php if(($primaryLabel && $primaryHref) || ($secondaryLabel && $secondaryHref)): ?>
                <div class="hero-actions">
                    <?php if($primaryLabel && $primaryHref): ?>
                        <a class="button" href="<?php echo e($primaryHref); ?>"><?php echo e($primaryLabel); ?></a>
                    <?php endif; ?>

                    <?php if($secondaryLabel && $secondaryHref): ?>
                        <a class="button-secondary" href="<?php echo e($secondaryHref); ?>"><?php echo e($secondaryLabel); ?></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="page-hero-panel" data-reveal>
            <?php echo e($slot); ?>

        </div>
    </div>
</section>
<?php /**PATH C:\Users\Hp\OneDrive\Desktop\MEDIGUIDE_01\resources\views/components/page-hero.blade.php ENDPATH**/ ?>