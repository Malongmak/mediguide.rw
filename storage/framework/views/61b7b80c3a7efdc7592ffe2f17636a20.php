<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'MediGuide Rwanda | Free Healthcare Navigation'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'MediGuide Rwanda is a non-profit organisation providing free healthcare navigation to patients across Rwanda. Find the right care, at the right time.'); ?>">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    
    <meta property="og:title"       content="<?php echo $__env->yieldContent('title', 'MediGuide Rwanda | Free Healthcare Navigation'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('description', 'Free healthcare navigation for every Rwandan. No fees, no barriers — just clarity and confidence.'); ?>">
    <meta property="og:type"        content="website">
    <meta property="og:locale"      content="en_RW">

    
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="<?php echo $__env->yieldContent('title', 'MediGuide Rwanda'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('description', 'Free healthcare navigation for every Rwandan.'); ?>">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <div class="shell">
        <?php if(session('status')): ?>
            <div class="flash-shell">
                <div class="container">
                    <div class="flash-message flash-success"><?php echo e(session('status')); ?></div>
                </div>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>
</body>
</html>
<?php /**PATH C:\Users\Hp\OneDrive\Desktop\MEDIGUIDE_01\resources\views/layouts/app.blade.php ENDPATH**/ ?>