

<?php $__env->startSection('title', $product->name . ' - LAPTOP EXPERT | Laptops, Accessories & Services in Sri Lanka'); ?>
<?php $__env->startSection('description', $product->details ? Str::limit(strip_tags($product->details), 160) : $product->name . ' - Available at Laptop Expert. Brand new and used laptops, laptop accessories, and professional repair services in Sri Lanka.'); ?>
<?php $__env->startSection('keywords', $product->name . ', ' . ($product->category ? $product->category->name : '') . ', laptop, laptops Sri Lanka, laptop accessories, laptop parts, Laptop Expert, Sri Lanka, ' . ($product->code ? $product->code : '')); ?>
<?php $__env->startSection('og_title', $product->name . ' - LKR ' . number_format($product->final_price, 2) . ' at LAPTOP EXPERT'); ?>
<?php $__env->startSection('og_description', $product->details ? Str::limit(strip_tags($product->details), 200) : 'Premium ' . $product->name . ' available at Laptop Expert. Expert laptop sales, repair services, and accessories in Sri Lanka.'); ?>
<?php $__env->startSection('og_image', $product->main_image); ?>
<?php $__env->startSection('og_type', 'product'); ?>

<?php $__env->startSection('content'); ?>
<!-- Product Details - Modern Redesign -->
<section class="py-8 sm:py-12 bg-gradient-to-b from-white via-gray-50 to-gray-50 relative overflow-hidden">
    <!-- Background Decorative Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute w-96 h-96 rounded-full bg-blue-500/5 blur-3xl -top-48 -left-48"></div>
        <div class="absolute w-96 h-96 rounded-full bg-blue-600/5 blur-3xl -bottom-48 -right-48"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb Navigation -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-600">
                <li><a href="<?php echo e(route('home')); ?>" class="hover:text-blue-400 transition-colors">Home</a></li>
                <li><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></li>
                <li><a href="<?php echo e(route('products.index')); ?>" class="hover:text-blue-400 transition-colors">Products</a></li>
                <li><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></li>
                <li><a href="<?php echo e(route('categories.show', $product->category->slug ?: $product->category->id)); ?>" class="hover:text-blue-400 transition-colors"><?php echo e($product->category->name); ?></a></li>
                <li><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></li>
                <li class="text-gray-500"><?php echo e(Str::limit($product->name, 30)); ?></li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
            <!-- Product Images Gallery - Enhanced -->
            <div class="relative">
                <!-- Main Image Display -->
                <div class="relative bg-gradient-to-br from-white to-gray-50 rounded-2xl border-2 border-blue-500/20 p-4 sm:p-6 mb-6 shadow-2xl shadow-blue-500/5 group hover:border-blue-500/40 transition-all duration-300">
                    <div class="relative bg-white/5 backdrop-blur-sm rounded-xl overflow-hidden p-4 sm:p-8">
                    <img id="mainImage" 
                         src="<?php echo e($product->images[0] ?? 'https://via.placeholder.com/600x400?text=No+Image'); ?>" 
                         alt="<?php echo e($product->name); ?>" 
                             class="w-full h-auto max-h-[500px] sm:max-h-[600px] object-contain transition-transform duration-300 group-hover:scale-105">
                    </div>
                    
                    <!-- Sale Badge Overlay -->
                    <?php if($product->is_on_sale): ?>
                        <div class="absolute top-6 left-6 z-10">
                            <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white font-bold px-4 py-2 rounded-xl shadow-lg animate-pulse">
                                <span class="text-sm">🔥 HOT DEAL</span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Thumbnail Gallery -->
                <?php if(count($product->images) > 1): ?>
                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                        <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button onclick="changeMainImage('<?php echo e($image); ?>', this)" 
                                    class="relative p-2 bg-gradient-to-br from-gray-100 to-gray-50/50 rounded-xl border-2 <?php echo e($index === 0 ? 'border-blue-500 ring-2 ring-blue-500/50' : 'border-gray-300/50 hover:border-blue-500/50'); ?> transition-all duration-300 hover:scale-105 group overflow-hidden">
                                <div class="aspect-square bg-white/5 rounded-lg p-2 overflow-hidden">
                                <img src="<?php echo e($image); ?>" 
                                     alt="<?php echo e($product->name); ?> - Image <?php echo e($index + 1); ?>"
                                     loading="lazy"
                                         class="w-full h-full object-contain rounded group-hover:opacity-80 transition-opacity">
                            </div>
                                <?php if($index === 0): ?>
                                    <div class="absolute inset-0 bg-blue-500/10 rounded-xl"></div>
                                <?php endif; ?>
                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Product Information - Modern Layout -->
            <div class="space-y-6">
                <!-- Category & Badges -->
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center px-4 py-2 bg-blue-500/10 border border-blue-500/30 rounded-lg text-blue-400 text-sm font-medium">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                        <?php echo e($product->category->name); ?>

                    </span>
                    <?php if($product->is_on_sale): ?>
                        <span class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-500/20 to-pink-500/20 border border-red-500/40 rounded-lg text-red-400 text-sm font-bold">
                            💰 Save LKR <?php echo e(number_format($product->price - $product->promo_price, 2)); ?>

                        </span>
                    <?php endif; ?>
                    </div>

                <!-- Product Title -->
                <div>
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 mb-4 leading-tight">
                        <?php echo e($product->name); ?>

                    </h1>
                    
                    <!-- Product Code -->
                    <?php if($product->code): ?>
                        <div class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300/50 rounded-lg">
                                <svg class="w-4 h-4 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            <span class="text-sm text-gray-600 mr-2">Code:</span>
                            <span class="text-sm font-mono text-gray-800 font-semibold"><?php echo e($product->code); ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Stock Status - Enhanced -->
                <div class="flex items-center gap-3">
                <?php if($product->status && in_array($product->status->status_name, ['Coming Soon', 'Pre Order'])): ?>
                        <div class="flex items-center gap-2 px-4 py-2 bg-blue-500/10 border border-blue-500/30 rounded-lg">
                            <span class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></span>
                            <span class="text-blue-400 font-semibold"><?php echo e($product->status->status_name); ?></span>
                    </div>
                <?php elseif($product->stock_quantity > 0): ?>
                        <div class="flex items-center gap-2 px-4 py-2 bg-green-500/10 border border-green-500/30 rounded-lg">
                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                            <span class="text-green-400 font-semibold">In Stock</span>
                    </div>
                <?php else: ?>
                        <div class="flex items-center gap-2 px-4 py-2 bg-red-500/10 border border-red-500/30 rounded-lg">
                        <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                            <span class="text-red-400 font-semibold">Out of Stock</span>
                    </div>
                <?php endif; ?>

                    <?php if($product->status): ?>
                        <?php echo $__env->make('components.product-status-badge', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endif; ?>
                </div>

                <!-- Price Display - Premium Design -->
                <div class="bg-gradient-to-br from-white via-gray-50 to-white border-2 border-blue-500/30 rounded-2xl p-4 sm:p-6 shadow-xl shadow-blue-500/10">
                    <?php if($product->is_on_sale): ?>
                        <div class="mb-4">
                            <div class="flex flex-col sm:flex-row sm:items-baseline gap-3 mb-3">
                                <span class="text-2xl sm:text-3xl font-bold text-blue-400">LKR <?php echo e(number_format($product->promo_price, 2)); ?></span>
                                <span class="text-base sm:text-lg text-gray-500 line-through">LKR <?php echo e(number_format($product->price, 2)); ?></span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center px-3 py-1 bg-green-500/20 border border-green-500/40 rounded-lg text-green-400 text-sm font-semibold">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Save LKR <?php echo e(number_format($product->price - $product->promo_price, 2)); ?>

                                </span>
                                <span class="inline-flex items-center px-3 py-1 bg-red-500/20 border border-red-500/40 rounded-lg text-red-400 text-sm font-semibold">
                                    <?php echo e(round((($product->price - $product->promo_price) / $product->price) * 100)); ?>% OFF
                                </span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div>
                            <?php if($product->price > 0): ?>
                                <span class="text-2xl sm:text-3xl font-bold text-blue-400">LKR <?php echo e(number_format($product->price, 2)); ?></span>
                            <?php else: ?>
                                <span class="text-xl sm:text-2xl font-bold text-blue-400">Contact for Price</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php echo $__env->make('components.payment-badges', ['variant' => 'detail'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <!-- Add to Cart Section - Enhanced -->
                <?php if($product->can_add_to_cart): ?>
                    <div class="bg-gradient-to-br from-white to-gray-50 border-2 border-blue-500/30 rounded-2xl p-4 sm:p-6 shadow-xl">
                            <?php if($product->is_on_sale): ?>
                            <div class="mb-4 p-2.5 sm:p-3 bg-gradient-to-r from-red-500/10 to-pink-500/10 border border-red-500/30 rounded-lg">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-red-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    <span class="text-red-400 font-semibold text-xs sm:text-sm">⚡ Limited Time Offer - Act Fast!</span>
                        </div>
                    </div>
                <?php endif; ?>

                        <div class="space-y-4">
                            <!-- Quantity Selector -->
                            <div class="flex items-center gap-3 sm:gap-4">
                                <label class="text-gray-600 font-medium text-sm sm:text-base">Quantity:</label>
                                <div class="flex items-center border-2 border-gray-300/50 rounded-xl overflow-hidden bg-gray-100">
                                    <button type="button" 
                                            class="px-3 sm:px-4 py-2 sm:py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all" 
                                            onclick="decreaseQuantity()">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                        </svg>
                                    </button>
                                    <input type="number" 
                                           id="quantity" 
                                           value="1" 
                                           min="1" 
                                           max="99" 
                                           class="w-16 sm:w-20 py-2 sm:py-3 text-sm sm:text-base text-center bg-transparent text-gray-900 font-semibold border-x-2 border-gray-300 focus:outline-none focus:border-blue-500">
                                    <button type="button" 
                                            class="px-3 sm:px-4 py-2 sm:py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all" 
                                            onclick="increaseQuantity()">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex flex-col sm:flex-row gap-3">
                                <div class="flex-1">
                                <?php if (isset($component)) { $__componentOriginal0ebc6ef07b571ddf6bdd9d88111343c0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0ebc6ef07b571ddf6bdd9d88111343c0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.add-to-cart-button','data' => ['productId' => $product->id,'handler' => 'addToCart','productName' => $product->name,'sale' => $product->is_on_sale,'label' => $product->is_on_sale ? 'Add to Cart — Sale' : 'Add to Cart','size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('add-to-cart-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->id),'handler' => 'addToCart','product-name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->name),'sale' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->is_on_sale),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product->is_on_sale ? 'Add to Cart — Sale' : 'Add to Cart'),'size' => 'lg']); ?>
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
                                <button class="px-4 sm:px-6 py-3 sm:py-4 bg-white border-2 border-gray-300 hover:border-blue-500/50 text-gray-700 rounded-xl transition-all duration-300 hover:bg-blue-50" 
                                        onclick="addToWishlist(<?php echo e($product->id); ?>)">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <?php if($product->status && in_array($product->status->status_name, ['Coming Soon', 'Pre Order'])): ?>
                        <div class="bg-gradient-to-r from-blue-500/10 to-purple-500/10 border-2 border-blue-500/30 rounded-2xl p-6 text-center">
                            <div class="text-blue-400 text-lg sm:text-xl font-bold mb-3"><?php echo e($product->status->status_name); ?></div>
                            <p class="text-gray-700 mb-4 text-sm"><?php echo e($product->cart_restriction_reason); ?></p>
                            <p class="text-gray-500 text-xs">This product is currently not available for purchase.</p>
                        </div>
                    <?php else: ?>
                        <div class="bg-red-500/10 border-2 border-red-500/30 rounded-2xl p-6 text-center">
                            <div class="text-red-400 text-lg sm:text-xl font-bold mb-3"><?php echo e($product->cart_restriction_reason ?: 'Unavailable'); ?></div>
                            <p class="text-gray-700 text-sm">This product is currently unavailable.</p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Quick Info Cards -->
                <div class="grid grid-cols-2 gap-4">
                    <?php if($product->warranty): ?>
                        <div class="bg-gradient-to-br from-gray-50 to-white border border-blue-500/20 rounded-xl p-4">
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                <span class="text-sm text-gray-600">Warranty</span>
                            </div>
                            <span class="text-gray-900 font-semibold"><?php echo e($product->warranty); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if($product->model): ?>
                        <div class="bg-gradient-to-br from-gray-50 to-white border border-blue-500/20 rounded-xl p-4">
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span class="text-sm text-gray-600">Model</span>
                            </div>
                            <span class="text-gray-900 font-semibold"><?php echo e($product->model); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Details & Specifications - Full Width Section -->
<section class="py-12 bg-gradient-to-b from-white to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Product Description -->
                <?php if($product->description): ?>
                    <div class="bg-gradient-to-br from-white to-gray-50 border-2 border-blue-500/20 rounded-2xl p-4 sm:p-6 shadow-xl">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            </div>
                            <span>Description</span>
                        </h2>
                        <p class="text-gray-700 leading-relaxed text-sm sm:text-base"><?php echo e($product->description); ?></p>
                    </div>
                <?php endif; ?>

                <!-- Product Attributes -->
                <?php if($product->grouped_attributes && count($product->grouped_attributes) > 0): ?>
                    <div class="bg-gradient-to-br from-white to-gray-50 border-2 border-blue-500/20 rounded-2xl p-4 sm:p-6 shadow-xl">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            </div>
                            <span>Product Attributes</span>
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php $__currentLoopData = $product->grouped_attributes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attributeName => $attributeValues): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-gray-100 border border-gray-300/50 rounded-xl p-4 hover:border-blue-500/50 transition-colors">
                                    <span class="text-xs font-bold text-blue-400 mb-3 block uppercase tracking-wider"><?php echo e($attributeName); ?></span>
                                    <div class="flex flex-wrap gap-2">
                                        <?php $__currentLoopData = $attributeValues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="inline-block bg-gray-50/70 text-gray-700 text-sm font-medium px-3 py-1.5 rounded-lg border border-gray-300/50">
                                                <?php echo e($value); ?>

                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Product Details & Specifications -->
                <?php if($product->product_details && trim(strip_tags($product->product_details))): ?>
                    <?php
                        $htmlContent = $product->product_details;
                        $htmlContent = str_replace(['<p>', '<div>'], '', $htmlContent);
                        $htmlContent = str_replace(['</p>', '</div>'], "\n", $htmlContent);
                        $htmlContent = str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlContent);
                        $htmlContent = str_replace('<ul>', "\n", $htmlContent);
                        $htmlContent = str_replace('</ul>', "\n", $htmlContent);
                        $htmlContent = str_replace('<li>', "• ", $htmlContent);
                        $htmlContent = str_replace('</li>', "\n", $htmlContent);
                        $cleanContent = strip_tags($htmlContent);
                        $cleanContent = html_entity_decode($cleanContent);
                        $cleanContent = preg_replace('/\n\s*\n/', "\n\n", $cleanContent);
                        $cleanContent = preg_replace('/\n{3,}/', "\n\n", $cleanContent);
                        $cleanContent = trim($cleanContent);
                        $lines = explode("\n", $cleanContent);
                        $lines = array_filter(array_map('trim', $lines));
                    ?>
                    
                    <div class="bg-gradient-to-br from-white to-gray-50 border-2 border-blue-500/20 rounded-2xl p-4 sm:p-6 shadow-xl">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            </div>
                            <span>Product Details & Specifications</span>
                        </h2>
                        
                        <div class="space-y-3">
                            <?php $__currentLoopData = $lines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(!empty($line)): ?>
                                    <?php if(preg_match('/^\d+\.\s/', $line) || Str::startsWith($line, '•')): ?>
                                        <div class="flex items-start py-3 px-4 bg-gray-100 rounded-xl border border-gray-300/50 hover:border-blue-500/50 transition-colors">
                                            <span class="text-gray-700 leading-relaxed"><?php echo e($line); ?></span>
                                        </div>
                                    <?php elseif(strpos($line, ':') !== false && strlen($line) < 100): ?>
                                        <?php
                                            $parts = explode(':', $line, 2);
                                            $key = trim($parts[0]);
                                            $value = isset($parts[1]) ? trim($parts[1]) : '';
                                        ?>
                                        <?php if(!empty($value)): ?>
                                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center py-3 px-4 bg-gray-100 rounded-xl border border-gray-300/50 hover:border-blue-500/50 transition-colors">
                                                <span class="text-gray-600 font-medium mb-1 sm:mb-0"><?php echo e($key); ?>:</span>
                                                <span class="text-gray-900 font-semibold sm:text-right"><?php echo e($value); ?></span>
                                            </div>
                                        <?php else: ?>
                                            <div class="py-3 px-4 bg-blue-500/10 rounded-xl border border-blue-500/30">
                                                <div class="text-blue-400 font-bold text-center"><?php echo e($key); ?></div>
                                            </div>
                                        <?php endif; ?>
                                    <?php elseif(preg_match('/^[A-Z\s]+$/', $line) && strlen($line) < 50): ?>
                                        <div class="py-3 px-4 bg-blue-500/10 rounded-xl border border-blue-500/30">
                                            <div class="text-blue-400 font-bold text-center"><?php echo e($line); ?></div>
                                        </div>
                                    <?php else: ?>
                                        <div class="py-3 px-4 bg-white/50 rounded-xl border border-gray-300/30">
                                            <span class="text-gray-700 leading-relaxed"><?php echo e($line); ?></span>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Fallback when no product details are available -->
                    <?php if($product->warranty || $product->model): ?>
                        <div class="bg-gradient-to-br from-white to-gray-50 border-2 border-blue-500/20 rounded-2xl p-4 sm:p-6 shadow-xl">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                                <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                                </div>
                                <span>Product Information</span>
                            </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <?php if($product->warranty): ?>
                                    <div class="flex justify-between items-center py-4 px-5 bg-gray-100 rounded-xl border border-gray-300/50">
                                    <span class="text-gray-600 font-medium">Warranty:</span>
                                    <span class="text-gray-900 font-semibold"><?php echo e($product->warranty); ?></span>
                                </div>
                            <?php endif; ?>
                            <?php if($product->model): ?>
                                    <div class="flex justify-between items-center py-4 px-5 bg-gray-100 rounded-xl border border-gray-300/50">
                                    <span class="text-gray-600 font-medium">Model:</span>
                                    <span class="text-gray-900 font-semibold"><?php echo e($product->model); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Sidebar - Additional Info -->
            <div class="space-y-6">
                <!-- Contact Card -->
                <div class="bg-gradient-to-br from-blue-500/10 to-blue-600/10 border-2 border-blue-500/30 rounded-2xl p-4 sm:p-6 shadow-xl">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Need Help?
                    </h3>
                    <p class="text-gray-700 mb-4 text-sm">Have questions about this product? Our expert team is here to help!</p>
                    <a href="/contact-us" class="block w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-2.5 sm:py-3 px-4 rounded-xl text-center transition-all duration-300 transform hover:scale-105 text-sm sm:text-base">
                        Contact Us
                    </a>
                </div>

                <!-- Shipping Info -->
                <div class="bg-gradient-to-br from-white to-gray-50 border-2 border-blue-500/20 rounded-2xl p-4 sm:p-6 shadow-xl">
                    <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a2 2 0 012-2h14a2 2 0 012 2v16l-7-3.5L5 20V4z"/>
                        </svg>
                        Shipping & Returns
                    </h3>
                    <ul class="space-y-3 text-gray-700 text-sm">
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-blue-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span>Island-wide delivery available</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-blue-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span>Secure payment options</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-blue-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span>Warranty included</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if($relatedProducts->count() > 0): ?>
    <section class="py-12 bg-gradient-to-b from-white to-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 mb-2">Related Products</h2>
                <p class="text-gray-600 text-sm sm:text-base">You might also be interested in these products</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="group bg-gradient-to-br from-white to-gray-50 border-2 border-gray-200/50 rounded-2xl overflow-hidden hover:border-blue-500/50 transition-all duration-300 hover:shadow-2xl hover:shadow-blue-500/10 hover:-translate-y-2">
                        <!-- Product Image -->
                        <div class="relative bg-white/5 p-6">
                            <a href="<?php echo e(route('products.show', ['category' => $relatedProduct->category->slug ?: $relatedProduct->category->id, 'product' => $relatedProduct->slug])); ?>">
                                <div class="aspect-square">
                                    <img src="<?php echo e($relatedProduct->main_image ?? 'https://via.placeholder.com/400x400?text=No+Image'); ?>" 
                                         alt="<?php echo e($relatedProduct->name); ?>" 
                                         loading="lazy"
                                         class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-300">
                                </div>
                            </a>
                            
                            <?php if($relatedProduct->is_on_sale): ?>
                                <div class="absolute top-4 right-4">
                                    <span class="bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">SALE</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-5">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 mb-3 line-clamp-2 min-h-[2.5rem]">
                                <a href="<?php echo e(route('products.show', ['category' => $relatedProduct->category->slug ?: $relatedProduct->category->id, 'product' => $relatedProduct->slug])); ?>" 
                                   class="hover:text-blue-400 transition-colors">
                                    <?php echo e($relatedProduct->name); ?>

                                </a>
                            </h3>
                            
                            <!-- Price -->
                            <div class="mb-3">
                                <?php if($relatedProduct->is_on_sale): ?>
                                    <div class="space-y-1">
                                        <span class="text-xs text-gray-500 line-through block">LKR <?php echo e(number_format($relatedProduct->price, 0)); ?></span>
                                        <span class="text-base font-bold text-blue-400">LKR <?php echo e(number_format($relatedProduct->promo_price, 0)); ?></span>
                                    </div>
                                <?php else: ?>
                                    <?php if($relatedProduct->price > 0): ?>
                                        <span class="text-base font-bold text-gray-900">LKR <?php echo e(number_format($relatedProduct->price, 0)); ?></span>
                                    <?php else: ?>
                                        <span class="text-sm font-bold text-blue-400">Contact for Price</span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Stock Status -->
                            <div class="flex items-center justify-between mb-4">
                                <?php if($relatedProduct->status && in_array($relatedProduct->status->status_name, ['Coming Soon', 'Pre Order'])): ?>
                                    <span class="text-xs text-blue-400 flex items-center">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-1"></span>
                                        <?php echo e($relatedProduct->status->status_name); ?>

                                    </span>
                                <?php elseif($relatedProduct->stock_quantity > 0): ?>
                                    <span class="text-xs text-green-400 flex items-center">
                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                                        In Stock
                                    </span>
                                <?php else: ?>
                                    <span class="text-xs text-red-400 flex items-center">
                                        <span class="w-2 h-2 bg-red-500 rounded-full mr-1"></span>
                                        Out of Stock
                                    </span>
                                <?php endif; ?>
                            </div>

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
                            
                            <!-- Add to Cart Button -->
                            <?php if (isset($component)) { $__componentOriginal0ebc6ef07b571ddf6bdd9d88111343c0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0ebc6ef07b571ddf6bdd9d88111343c0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.add-to-cart-button','data' => ['productId' => $relatedProduct->id,'handler' => 'addToCart','disabled' => !$relatedProduct->can_add_to_cart,'reason' => $relatedProduct->cart_restriction_reason ?: 'Unavailable','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('add-to-cart-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($relatedProduct->id),'handler' => 'addToCart','disabled' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(!$relatedProduct->can_add_to_cart),'reason' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($relatedProduct->cart_restriction_reason ?: 'Unavailable'),'size' => 'sm']); ?>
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
        </div>
    </section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function changeMainImage(src, thumbnail) {
        document.getElementById('mainImage').src = src;
        
        // Update thumbnail borders
        document.querySelectorAll('button[onclick*="changeMainImage"]').forEach(btn => {
            btn.classList.remove('border-blue-500', 'ring-2', 'ring-blue-500/50');
            btn.classList.add('border-gray-300/50');
        });
        thumbnail.classList.remove('border-gray-300/50');
        thumbnail.classList.add('border-blue-500', 'ring-2', 'ring-blue-500/50');
    }
    
    function increaseQuantity() {
        const quantityInput = document.getElementById('quantity');
        const max = parseInt(quantityInput.getAttribute('max'));
        const current = parseInt(quantityInput.value);
        
        if (current < max) {
            quantityInput.value = current + 1;
        }
    }
    
    function decreaseQuantity() {
        const quantityInput = document.getElementById('quantity');
        const current = parseInt(quantityInput.value);
        
        if (current > 1) {
            quantityInput.value = current - 1;
        }
    }
    
    function addToCart(productId) {
        const quantity = document.getElementById('quantity')?.value || 1;
        const button = event?.target?.closest('[data-add-to-cart], .btn-add-to-cart, button') || event?.target;
        if (window.setAddToCartButtonState) window.setAddToCartButtonState(button, 'loading');

        fetch('/cart/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: parseInt(quantity)
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                if (window.setAddToCartButtonState) window.setAddToCartButtonState(button, 'success');
                if (data.cart_total !== undefined) localStorage.setItem('cartTotal', data.cart_total);
                const productName = document.querySelector('h1')?.textContent?.trim() || 'Product';
                try {
                    window.animateCartAddition(data.cart_total, productName);
                } catch (animError) {
                    showNotification('Product added to cart successfully!', 'success');
                }
            } else {
                if (window.setAddToCartButtonState) window.setAddToCartButtonState(button, 'idle');
                showNotification(data.message || 'Failed to add product to cart', 'error');
            }
        })
        .catch(error => {
            if (window.setAddToCartButtonState) window.setAddToCartButtonState(button, 'idle');
            console.error('Cart Error Details:', error);
            showNotification('Something went wrong. Please try again.', 'error');
        });
    }

        function showNotification(message, type) {
            const notification = document.createElement('div');
        notification.className = `fixed top-24 right-4 z-[99999] p-4 rounded-xl shadow-2xl transition-all transform translate-x-full ${
            type === 'success' ? 'bg-gradient-to-r from-green-600 to-green-700 text-white' : 'bg-gradient-to-r from-red-600 to-red-700 text-white'
            }`;
            notification.style.zIndex = '99999';
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
                notification.classList.add('translate-x-0');
            }, 10);
            
            setTimeout(() => {
                notification.classList.add('opacity-0', 'translate-x-full');
                setTimeout(() => {
                    if (notification.parentNode) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }
    
    function addToWishlist(productId) {
        alert('Wishlist functionality will be implemented in the next phase!');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dhanushka\Desktop\Laptop Expert\LPXTWEBv3\resources\views/products/show.blade.php ENDPATH**/ ?>