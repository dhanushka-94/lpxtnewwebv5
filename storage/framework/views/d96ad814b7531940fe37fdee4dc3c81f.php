

<?php $__env->startSection('title', 'Laptop Promotions & Deals - Brand New & Used Laptops Discounts | LAPTOP EXPERT'); ?>
<?php $__env->startSection('description', 'Discover amazing deals and promotions on brand new and used laptops, laptop accessories, and repair services at Laptop Expert. Limited time offers on laptops in Sri Lanka!'); ?>
<?php $__env->startSection('keywords', 'laptop promotions, laptop deals, laptop discounts, laptop sales, brand new laptop deals, used laptop deals, laptop accessories deals, Laptop Expert, Sri Lanka'); ?>

<?php $__env->startPush('head'); ?>
    <!-- Open Graph Tags -->
    <meta property="og:title" content="Laptop Promotions & Deals - Brand New & Used Laptops | LAPTOP EXPERT">
    <meta property="og:description" content="Discover amazing deals and promotions on brand new and used laptops, laptop accessories, and repair services at Laptop Expert in Sri Lanka.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:image" content="<?php echo e(asset('images/promotions-banner.jpg')); ?>">
    
    <!-- Twitter Card Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Laptop Promotions & Deals - Brand New & Used Laptops | LAPTOP EXPERT">
    <meta name="twitter:description" content="Discover amazing deals and promotions on brand new and used laptops, laptop accessories, and repair services at Laptop Expert in Sri Lanka.">
    <meta name="twitter:image" content="<?php echo e(asset('images/promotions-banner.jpg')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="info-page min-h-screen">
    <?php if (isset($component)) { $__componentOriginala9d931d4f11b4d2850df99e991db1dca = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala9d931d4f11b4d2850df99e991db1dca = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-hero','data' => ['badge' => 'Limited time offers','title' => 'Promotions &','highlight' => 'Deals','description' => 'Save on brand new and used laptops, accessories, and more.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['badge' => 'Limited time offers','title' => 'Promotions &','highlight' => 'Deals','description' => 'Save on brand new and used laptops, accessories, and more.']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <span class="promo-hero-badge">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                <?php echo e($products->total()); ?> products on sale
            </span>
         <?php $__env->endSlot(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $attributes = $__attributesOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__attributesOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala9d931d4f11b4d2850df99e991db1dca)): ?>
<?php $component = $__componentOriginala9d931d4f11b4d2850df99e991db1dca; ?>
<?php unset($__componentOriginala9d931d4f11b4d2850df99e991db1dca); ?>
<?php endif; ?>

    <section class="py-8 -mt-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">
                
                <!-- Left Sidebar - Category Filter -->
                <div class="lg:w-64 flex-shrink-0">
                    <div class="bg-white rounded-xl border border-gray-200/30 p-6 sticky top-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"/>
                            </svg>
                            Categories
                        </h3>
                        
                        <div class="space-y-2">
                            <a href="<?php echo e(route('promotions.index')); ?>" 
                               class="flex items-center px-3 py-2 rounded-lg text-sm font-medium transition-all <?php echo e(!request('category') ? 'bg-blue-500 text-white' : 'text-gray-700 hover:bg-blue-500/10 hover:text-blue-500'); ?>">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                All Deals
                                <?php if(!request('category')): ?>
                                    <span class="ml-auto text-xs bg-white/50 px-2 py-0.5 rounded-full"><?php echo e($products->total()); ?></span>
                                <?php endif; ?>
                            </a>
                            
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('promotions.index', ['category' => $category->slug ?: $category->id])); ?>" 
                                   class="flex items-center px-3 py-2 rounded-lg text-sm font-medium transition-all group <?php echo e(request('category') == ($category->slug ?: $category->id) ? 'bg-blue-500 text-white' : 'text-gray-700 hover:bg-blue-500/10 hover:text-blue-500'); ?>">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    <span class="truncate"><?php echo e($category->name); ?></span>
                                    <?php if(request('category') == ($category->slug ?: $category->id)): ?>
                                        <span class="ml-auto text-xs bg-white/50 px-2 py-0.5 rounded-full"><?php echo e($products->total()); ?></span>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <!-- Mobile Category Count -->
                        <div class="block md:hidden mt-4 pt-4 border-t border-gray-300">
                            <span class="inline-flex items-center px-3 py-1.5 bg-blue-500/10 border border-blue-500/20 rounded-lg text-blue-500 text-xs font-medium">
                                <?php echo e($products->total()); ?> Products on Sale
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Products Grid -->
                <div class="flex-1">
                    <?php if($products->count() > 0): ?>
                        <!-- Products Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 mb-12">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="promo-product-card group flex flex-col">
                        <a href="<?php echo e(route('products.show', ['category' => $product->category->slug ?: $product->category->id, 'product' => $product->slug])); ?>" 
                           class="flex flex-col flex-1">
                            
                            <!-- Product Image -->
                            <div class="relative overflow-hidden bg-white aspect-square">
                                <img 
                                    src="<?php echo e($product->main_image); ?>" 
                                    alt="<?php echo e($product->name); ?>" 
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    loading="lazy"
                                >
                                
                                <!-- Sale Badge -->
                                <div class="absolute top-3 left-3">
                                    <div class="bg-gradient-to-r from-[#ef4444] to-[#dc2626] text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-lg">
                                        SALE
                                    </div>
                                </div>

                                <!-- Stock Status -->
                                <div class="absolute top-3 right-3">
                                    <div class="bg-green-500/90 text-white text-xs font-medium px-2 py-1 rounded-lg backdrop-blur-sm">
                                        In Stock
                                    </div>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-4">
                                <div class="mb-2">
                                    <span class="text-xs text-blue-500 font-medium"><?php echo e($product->category->name); ?></span>
                                </div>
                                
                                <h3 class="text-sm font-semibold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-500 transition-colors">
                                    <?php echo e($product->name); ?>

                                </h3>

                                <!-- Pricing -->
                                <div class="mb-4">
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-lg font-bold text-blue-500">
                                            LKR <?php echo e(number_format($product->promo_price, 2)); ?>

                                        </span>
                                        <span class="text-sm text-gray-500 line-through">
                                            LKR <?php echo e(number_format($product->price, 2)); ?>

                                        </span>
                                    </div>
                                    <div class="text-xs text-green-400 font-medium">
                                        Save LKR <?php echo e(number_format($product->price - $product->promo_price, 2)); ?>

                                    </div>
                                </div>

                                <!-- Product Status Badge -->
                                <?php if($product->status): ?>
                                    <div class="mb-3">
                                        <?php echo $__env->make('components.product-status-badge', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (isset($component)) { $__componentOriginal31d6d13efe5b9ad368e01b11e808b16d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal31d6d13efe5b9ad368e01b11e808b16d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.payment-badges','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('payment-badges'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal31d6d13efe5b9ad368e01b11e808b16d)): ?>
<?php $attributes = $__attributesOriginal31d6d13efe5b9ad368e01b11e808b16d; ?>
<?php unset($__attributesOriginal31d6d13efe5b9ad368e01b11e808b16d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal31d6d13efe5b9ad368e01b11e808b16d)): ?>
<?php $component = $__componentOriginal31d6d13efe5b9ad368e01b11e808b16d; ?>
<?php unset($__componentOriginal31d6d13efe5b9ad368e01b11e808b16d); ?>
<?php endif; ?>

                            </div>
                        </a>
                                <div class="p-4 pt-0">
                                    <?php if (isset($component)) { $__componentOriginal0ebc6ef07b571ddf6bdd9d88111343c0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0ebc6ef07b571ddf6bdd9d88111343c0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.add-to-cart-button','data' => ['productId' => $product->id,'handler' => 'addToCartFromPromo','productName' => $product->name,'disabled' => !$product->can_add_to_cart,'reason' => $product->cart_restriction_reason ?: 'Unavailable','sale' => true,'size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('add-to-cart-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->id),'handler' => 'addToCartFromPromo','product-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->name),'disabled' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(!$product->can_add_to_cart),'reason' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->cart_restriction_reason ?: 'Unavailable'),'sale' => true,'size' => 'sm']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0ebc6ef07b571ddf6bdd9d88111343c0)): ?>
<?php $attributes = $__attributesOriginal0ebc6ef07b571ddf6bdd9d88111343c0; ?>
<?php unset($__attributesOriginal0ebc6ef07b571ddf6bdd9d88111343c0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0ebc6ef07b571ddf6bdd9d88111343c0)): ?>
<?php $component = $__componentOriginal0ebc6ef07b571ddf6bdd9d88111343c0; ?>
<?php unset($__componentOriginal0ebc6ef07b571ddf6bdd9d88111343c0); ?>
<?php endif; ?>
                                </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                        <!-- Pagination -->
                        <div class="flex justify-center">
                            <?php echo e($products->appends(request()->query())->links('custom.pagination')); ?>

                        </div>
                    <?php else: ?>
                        <!-- No Products -->
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">No Active Promotions</h3>
                            <p class="text-gray-600 mb-6">There are currently no promotional products available in this category. Check back soon for amazing deals!</p>
                            <a href="<?php echo e(route('products.index')); ?>" 
                               class="inline-flex items-center px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg transition-all">
                                Browse All Products
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Notification Container -->
<div id="notification-container" class="fixed top-20 right-4 z-[9999]"></div>

<script>
// Enhanced Add to Cart from Promotions Page with Animations
function addToCartFromPromo(productId, productName = 'Promotional Item') {
    const button = event?.target?.closest('[data-add-to-cart], .btn-add-to-cart, button') || event?.target;
    if (window.setAddToCartButtonState) window.setAddToCartButtonState(button, 'loading');

    fetch('<?php echo e(route("cart.add")); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (window.setAddToCartButtonState) window.setAddToCartButtonState(button, 'success');
            window.animateCartAddition(data.cart_total, productName);
        } else {
            if (window.setAddToCartButtonState) window.setAddToCartButtonState(button, 'idle');
            showNotification(data.message || 'Failed to add product to cart', 'error');
        }
    })
    .catch(error => {
        if (window.setAddToCartButtonState) window.setAddToCartButtonState(button, 'idle');
        showNotification('An error occurred. Please try again.', 'error');
    });
}

// Show notification function
function showNotification(message, type = 'success') {
    const container = document.getElementById('notification-container');
    const notification = document.createElement('div');
    
    notification.className = `p-4 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full opacity-0 mb-4 ${
        type === 'success' 
            ? 'bg-green-500 text-white' 
            : 'bg-red-500 text-white'
    }`;
    
    notification.innerHTML = `
        <div class="flex items-center gap-3">
            <div class="flex-shrink-0">
                ${type === 'success' 
                    ? '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>'
                    : '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>'
                }
            </div>
            <div class="flex-1 text-sm font-medium">${message}</div>
        </div>
    `;
    
    container.appendChild(notification);
    
    // Trigger animation
    setTimeout(() => {
        notification.classList.remove('translate-x-full', 'opacity-0');
    }, 100);
    
    // Remove notification after 3 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => {
            container.removeChild(notification);
        }, 300);
    }, 3000);
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dhanushka\Desktop\Laptop Expert\LPXTWEBv3\resources\views/products/promotions.blade.php ENDPATH**/ ?>