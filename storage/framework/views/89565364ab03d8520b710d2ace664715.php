<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($product->name); ?> - Ürün Detayı</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] { display: none !important; }
        body {
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.12), transparent 25%),
                        linear-gradient(180deg, #050816 0%, #090b16 100%);
        }
    </style>
</head>
<body class="min-h-screen text-white antialiased">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <!-- Navigation Header -->
        <nav class="mb-12 flex items-center justify-between rounded-3xl border border-white/10 bg-slate-950/60 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <a href="/" class="group flex items-center gap-2 text-slate-300 transition hover:text-cyan-300">
                <svg class="h-5 w-5 transition group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="font-medium">Galeriye Dön</span>
            </a>
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-300/80">Ürün Detayları</p>
        </nav>

        <!-- Main Product Section -->
        <div class="grid gap-12 lg:grid-cols-2">
            <!-- Product Image/Carousel Area -->
            <div class="flex items-center justify-center">
                <?php
                    $carouselImages = !empty($product->images) ? $product->images : ($product->image ? [$product->image] : []);
                ?>
                <div class="w-full max-w-md">
                    <div
                        x-data="{ activeSlide: 0, slides: <?php echo e(json_encode($carouselImages)); ?>, isModalOpen: false }"
                        @keydown.escape.window="isModalOpen = false"
                        class="relative rounded-3xl border border-cyan-400/20 bg-gradient-to-br from-cyan-500/10 to-slate-900/50 p-6 ring-1 ring-cyan-300/10 backdrop-blur-xl"
                    >
                        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-950">
                            <template x-if="slides.length > 0">
                                <img
                                    :src="'/storage/' + slides[activeSlide]"
                                    alt="<?php echo e($product->name); ?>"
                                    @click="isModalOpen = true"
                                    class="aspect-square w-full rounded-2xl object-cover cursor-pointer hover:opacity-90 transition"
                                >
                            </template>

                            <template x-if="slides.length === 0">
                                <div class="flex aspect-square w-full items-center justify-center">
                                    <div class="text-center">
                                        <div class="mb-4 inline-block rounded-full bg-cyan-500/20 p-6 ring-1 ring-cyan-300/30">
                                            <svg class="h-16 w-16 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 3v2m6-2v2m-6 14v2m6-2v2M5 9a2 2 0 100-4 2 2 0 000 4zm0 6a2 2 0 100-4 2 2 0 000 4zm6-6a2 2 0 100-4 2 2 0 000 4zm0 6a2 2 0 100-4 2 2 0 000 4zm6-6a2 2 0 100-4 2 2 0 000 4zm0 6a2 2 0 100-4 2 2 0 000 4z"></path>
                                            </svg>
                                        </div>
                                        <p class="text-sm uppercase tracking-[0.2em] text-slate-400"><?php echo e($product->category); ?></p>
                                    </div>
                                </div>
                            </template>

                            <button
                                type="button"
                                x-show="slides.length > 1"
                                @click="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1"
                                class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-black/50 p-2 text-white shadow-lg transition hover:bg-black/80"
                                aria-label="Önceki görsel"
                            >
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>

                            <button
                                type="button"
                                x-show="slides.length > 1"
                                @click="activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1"
                                class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-black/50 p-2 text-white shadow-lg transition hover:bg-black/80"
                                aria-label="Sonraki görsel"
                            >
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>

                        <div
                            x-show="slides.length > 0"
                            class="mt-4 text-center font-mono text-sm text-cyan-300"
                            x-text="(activeSlide + 1) + ' / ' + slides.length"
                        ></div>

                        <!-- Lightbox / Modal -->
                        <template x-teleport="body">
                            <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/95 backdrop-blur-md w-full h-full" x-transition.opacity>

                                <button type="button" @click="isModalOpen = false" class="absolute top-6 right-6 text-gray-400 hover:text-white bg-gray-900/50 hover:bg-red-500 rounded-full p-2 transition-all z-[10000]">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>

                                <img :src="'/storage/' + slides[activeSlide]" class="max-w-[90vw] max-h-[90vh] object-contain rounded-lg shadow-[0_0_50px_rgba(8,145,178,0.4)]" @click.away="isModalOpen = false">

                                <button type="button" x-show="slides.length > 1" @click.stop="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1" class="absolute left-6 top-1/2 -translate-y-1/2 bg-gray-900/80 text-white p-4 rounded-full hover:bg-cyan-600 transition-all border border-gray-700 hover:border-cyan-500 z-[10000]">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </button>

                                <button type="button" x-show="slides.length > 1" @click.stop="activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1" class="absolute right-6 top-1/2 -translate-y-1/2 bg-gray-900/80 text-white p-4 rounded-full hover:bg-cyan-600 transition-all border border-gray-700 hover:border-cyan-500 z-[10000]">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </button>

                                <div x-show="slides.length > 0" class="absolute bottom-8 text-cyan-400 font-mono text-xl tracking-widest bg-gray-900/90 px-6 py-2 rounded-full border border-gray-700 shadow-[0_0_15px_rgba(8,145,178,0.3)] z-[10000]">
                                    <span x-text="activeSlide + 1"></span> / <span x-text="slides.length"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="flex flex-col justify-between">
                <!-- Category & Condition Badges -->
                <div>
                    <div class="flex flex-wrap gap-3">
                        <span class="rounded-full bg-cyan-500/20 px-4 py-2 text-sm font-semibold uppercase tracking-[0.24em] text-cyan-300 ring-1 ring-cyan-300/30"><?php echo e($product->category); ?></span>
                        <span class="rounded-full bg-amber-500/20 px-4 py-2 text-sm font-semibold uppercase tracking-[0.24em] text-amber-300 ring-1 ring-amber-300/30"><?php echo e($product->condition); ?></span>
                    </div>

                    <!-- Product Name -->
                    <h1 class="mt-8 text-5xl font-bold tracking-tight text-slate-100 lg:text-6xl"><?php echo e($product->name); ?></h1>

                    <!-- Description -->
                    <p class="mt-6 text-lg leading-8 text-slate-300"><?php echo e($product->description); ?></p>

                    <!-- Divider -->
                    <div class="mt-8 h-px bg-gradient-to-r from-cyan-500/0 via-cyan-500/30 to-cyan-500/0"></div>

                    <!-- Price Section -->
                    <div class="mt-8">
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Fiyat</p>
                        <p class="mt-4 text-5xl font-bold text-cyan-300"><?php echo e(number_format($product->price, 2, ',', '.')); ?> TL</p>
                    </div>

                    <!-- Stock Amount -->
                    <div class="mt-8">
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Stok Durumu</p>
                        <div class="mt-4 flex items-center gap-3">
                            <div class="relative h-3 w-full rounded-full bg-slate-800 ring-1 ring-white/10">
                                <?php
                                    $stockPercentage = min(($product->stock_amount / 10) * 100, 100);
                                ?>
                                <div class="h-full rounded-full bg-gradient-to-r from-cyan-500 to-cyan-400" style="width: <?php echo e($stockPercentage); ?>%"></div>
                            </div>
                            <span class="text-2xl font-bold text-slate-100"><?php echo e($product->stock_amount); ?></span>
                        </div>
                    </div>

                    <!-- Product Details Grid -->
                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-4 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Kategori</p>
                            <p class="mt-2 text-lg font-semibold text-slate-100"><?php echo e($product->category); ?></p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-4 backdrop-blur-sm">
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Durum</p>
                            <p class="mt-2 text-lg font-semibold text-slate-100"><?php echo e($product->condition); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-12 flex flex-col gap-4 sm:flex-row">
                    <div class="flex-1">
                        <?php if($product->stock_amount > 0): ?>
                            <?php if(auth()->guard()->check()): ?>
                                <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 px-8 py-4 font-semibold text-white shadow-2xl shadow-cyan-500/30 transition hover:shadow-3xl hover:shadow-cyan-500/50 active:scale-95">
                                        <span class="flex items-center justify-center gap-2">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Sepete Ekle
                                        </span>
                                    </button>
                                </form>
                            <?php endif; ?>
                            <?php if(auth()->guard()->guest()): ?>
                                <a href="<?php echo e(route('register')); ?>" class="block w-full rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 px-8 py-4 text-center font-semibold text-white shadow-2xl shadow-cyan-500/30 transition hover:shadow-3xl hover:shadow-cyan-500/50 active:scale-95">
                                    <span class="flex items-center justify-center gap-2">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        Sepete Ekle
                                    </span>
                                </a>
                                <p class="mt-2 text-center text-xs text-slate-400">Sepete eklemek için giriş yapın veya kayıt olun.</p>
                            <?php endif; ?>
                        <?php else: ?>
                            <button type="button" disabled class="w-full rounded-full bg-gray-600 px-8 py-4 font-semibold text-gray-300 opacity-50 cursor-not-allowed">
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Sepete Ekle
                                </span>
                            </button>
                            <p class="text-red-500 text-sm mt-2 font-medium text-center">Stokta yok</p>
                        <?php endif; ?>
                    </div>
                    <a href="/" class="rounded-full border-2 border-slate-500/50 px-8 py-4 font-semibold text-slate-300 transition hover:border-cyan-400/50 hover:text-cyan-300 backdrop-blur-sm text-center">
                        Başka Ürün Göz At
                    </a>
                </div>
            </div>
        </div>

        <!-- Additional Info Section -->
        <div class="mt-20 rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <h2 class="text-2xl font-bold text-slate-100">Ürün Bilgileri</h2>
            <div class="mt-6 grid gap-6 sm:grid-cols-3">
                <div>
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">URL Slug</p>
                    <p class="mt-2 rounded-2xl bg-slate-900/50 px-4 py-2 font-mono text-sm text-slate-300 ring-1 ring-white/5"><?php echo e($product->slug); ?></p>
                </div>
                <div>
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Ürün ID</p>
                    <p class="mt-2 rounded-2xl bg-slate-900/50 px-4 py-2 font-mono text-sm text-slate-300 ring-1 ring-white/5">#<?php echo e($product->id); ?></p>
                </div>
                <div>
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Son Güncelleme</p>
                    <p class="mt-2 rounded-2xl bg-slate-900/50 px-4 py-2 font-mono text-sm text-slate-300 ring-1 ring-white/5"><?php echo e($product->updated_at->format('d.m.Y')); ?></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/products/show.blade.php ENDPATH**/ ?>