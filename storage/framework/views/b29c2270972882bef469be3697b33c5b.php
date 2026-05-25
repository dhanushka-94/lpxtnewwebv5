<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'badge' => '',
    'title' => '',
    'highlight' => '',
    'description' => '',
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
    'badge' => '',
    'title' => '',
    'highlight' => '',
    'description' => '',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<section class="page-hero">
    <div class="page-hero__bg" aria-hidden="true"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 relative z-10">
        <div class="max-w-3xl mx-auto text-center">
            <?php if($badge): ?>
                <div class="page-hero__badge">
                    <?php if(isset($icon)): ?>
                        <span class="page-hero__badge-icon"><?php echo e($icon); ?></span>
                    <?php endif; ?>
                    <?php echo e($badge); ?>

                </div>
            <?php endif; ?>
            <h1 class="page-hero__title">
                <?php echo e($title); ?>

                <?php if($highlight): ?>
                    <span class="page-hero__highlight"><?php echo e($highlight); ?></span>
                <?php endif; ?>
            </h1>
            <?php if($description): ?>
                <p class="page-hero__desc"><?php echo e($description); ?></p>
            <?php endif; ?>
            <?php if(isset($actions)): ?>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <?php echo e($actions); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php /**PATH C:\Users\Dhanushka\Desktop\Laptop Expert\LPXTWEBv3\resources\views/components/page-hero.blade.php ENDPATH**/ ?>