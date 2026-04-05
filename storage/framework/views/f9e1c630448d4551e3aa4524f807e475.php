<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'label',
    'title',
    'description',
    'actionLabel' => null,
    'actionHref' => null,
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
    'actionLabel' => null,
    'actionHref' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php if($actionLabel && $actionHref): ?>
<div class="section-heading-flex">
    <div class="section-copy" data-reveal>
        <span class="label"><?php echo e($label); ?></span>
        <h2><?php echo e($title); ?></h2>
        <p><?php echo e($description); ?></p>
    </div>
    <a class="button-secondary" href="<?php echo e($actionHref); ?>"><?php echo e($actionLabel); ?></a>
</div>
<?php else: ?>
<div class="section-heading" data-reveal>
    <span class="label"><?php echo e($label); ?></span>
    <h2><?php echo e($title); ?></h2>
    <p><?php echo e($description); ?></p>
</div>
<?php endif; ?>
<?php /**PATH C:\Users\Hp\OneDrive\Desktop\MEDIGUIDE_01\resources\views/components/section-heading.blade.php ENDPATH**/ ?>