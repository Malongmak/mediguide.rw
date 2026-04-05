<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['service', 'index']));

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

foreach (array_filter((['service', 'index']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<article class="service-card" data-reveal data-category="<?php echo e($service['slug'] ?? 'all'); ?>">
    <div class="service-icon"><?php echo e(str_pad((string) $index, 2, '0', STR_PAD_LEFT)); ?></div>
    <h3><?php echo e($service['title']); ?></h3>
    <p><?php echo e($service['description']); ?></p>
    <span class="service-availability"><?php echo e($service['availability']); ?></span>
    <div class="tag-list">
        <?php $__currentLoopData = $service['highlights']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $highlight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="tag"><?php echo e($highlight); ?></span>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="service-card-cta">
        <span>Get guidance</span>
        <span class="service-cta-arrow">&#8594;</span>
    </div>
</article>
<?php /**PATH C:\Users\Hp\OneDrive\Desktop\MEDIGUIDE_01\resources\views/components/service-card.blade.php ENDPATH**/ ?>