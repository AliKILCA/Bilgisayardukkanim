<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo e(config('app.name', 'Bilgisayar Dükkanım')); ?></title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body {
                background: radial-gradient(circle at top, rgba(56, 189, 248, 0.12), transparent 24%),
                            linear-gradient(180deg, #050816 0%, #090b16 100%);
            }
        </style>
    </head>
    <body class="min-h-screen text-white antialiased">
        <div class="min-h-screen bg-[radial-gradient(circle_at_top,rgba(56,189,248,0.08),transparent_24%),linear-gradient(180deg,#050816_0%,#090b16_100%)]">
            <header class="sticky top-0 z-30 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl shadow-black/20">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-5 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                    <a href="/" class="inline-flex items-center transition hover:opacity-80"><img src="<?php echo e(asset('images/logo.png')); ?>" alt="Bilgisayar Dükkanım Logo" class="h-12 w-auto"></a>
                    <form method="GET" action="<?php echo e(url('/')); ?>" class="w-full lg:max-w-2xl">
                        <?php if(request('category')): ?> <input type="hidden" name="category" value="<?php echo e(request('category')); ?>"> <?php endif; ?>
                        <?php if(request('min_price')): ?> <input type="hidden" name="min_price" value="<?php echo e(request('min_price')); ?>"> <?php endif; ?>
                        <?php if(request('max_price')): ?> <input type="hidden" name="max_price" value="<?php echo e(request('max_price')); ?>"> <?php endif; ?>
                        <?php if(request('brand')): ?> <input type="hidden" name="brand" value="<?php echo e(request('brand')); ?>"> <?php endif; ?>
                        <?php if(request('condition')): ?> <input type="hidden" name="condition" value="<?php echo e(request('condition')); ?>"> <?php endif; ?>
                        <div class="relative flex items-center rounded-full border border-cyan-500/10 bg-slate-900/70 px-4 py-3 shadow-[0_20px_60px_-40px_rgba(14,165,233,0.65)] focus-within:border-cyan-400/60">
                            <span class="text-cyan-300">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="M21 21l-4.35-4.35" />
                                </svg>
                            </span>
                            <input id="search" name="search" type="search" value="<?php echo e(request('search')); ?>" placeholder="Ürün, kategori veya marka ara..." class="ml-3 w-full bg-transparent text-sm text-white placeholder:text-slate-500 outline-none ring-0 focus:ring-0" />
                            <button type="submit" class="ml-3 inline-flex items-center gap-2 rounded-full bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="M21 21l-4.35-4.35" />
                                </svg>
                                Ara
                            </button>
                        </div>
                    </form>
                    <?php $cartCount = collect(session('cart', []))->sum('quantity'); ?>
                    <div class="flex items-center justify-end gap-3">
                        <div class="flex items-center justify-end gap-3">
                            <?php if(auth()->guard()->guest()): ?>
                                <a href="<?php echo e(route('login')); ?>" class="inline-flex h-12 items-center justify-center rounded-full bg-cyan-500 px-5 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:bg-cyan-400">
                                    Giriş Yap
                                </a>
                                <?php if(Route::has('register')): ?>
                                    <a href="<?php echo e(route('register')); ?>" class="inline-flex h-12 items-center justify-center rounded-full border border-cyan-500/20 bg-slate-950/80 px-5 text-sm font-semibold text-cyan-200 transition hover:border-cyan-400 hover:bg-slate-900/80">
                                        Kayıt Ol
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if(Auth::user()->is_admin): ?>
                                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="inline-flex h-12 items-center justify-center rounded-full border border-cyan-500/30 bg-slate-900/80 px-5 text-sm font-semibold text-cyan-400 transition hover:bg-slate-800">
                                        Admin Paneli
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex h-12 max-w-[14rem] items-center gap-2 justify-center rounded-full bg-cyan-500 px-5 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:bg-cyan-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 shrink-0">
                                            <path d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                        </svg>
                                        <span class="truncate"><?php echo e(Auth::user()->name); ?></span>
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <a href="<?php echo e(route('cart.index')); ?>" class="relative inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-cyan-500/20 bg-slate-950/80 text-cyan-200 transition hover:border-cyan-400 hover:bg-slate-900/80" aria-label="Sepetim">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                                <circle cx="9" cy="21" r="1" />
                                <circle cx="20" cy="21" r="1" />
                                <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6" />
                            </svg>
                            <?php if($cartCount > 0): ?>
                                <span class="absolute -top-1 -right-1 inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-slate-950">
                                    <?php echo e($cartCount > 99 ? '99+' : $cartCount); ?>

                                </span>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>
                <div class="border-t border-white/10 bg-slate-900/80 backdrop-blur-xl">
                    <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-center gap-2 px-4 py-3 sm:gap-4 sm:px-6 lg:px-8">
                        <?php $__currentLoopData = ['TÜMÜ','DONANIM','CPU','GPU','RAM','MACBOOK','DİĞER']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(request()->fullUrlWithQuery(['category' => $category])); ?>" class="rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-[0.26em] text-slate-300 transition hover:bg-cyan-500/10 hover:text-cyan-200">
                                <?php echo e($category); ?>

                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </header>
            <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-[280px_minmax(0,1fr)]">
                    <aside class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                        <form method="GET" action="<?php echo e(url()->current()); ?>">
                            <input type="hidden" name="category" value="<?php echo e(request('category')); ?>">
                            <div class="flex items-center justify-between text-xs uppercase tracking-[0.3em] text-cyan-300">
                                <span>Filtreler</span>
                                <span class="text-slate-500">Aktif</span>
                            </div>
                            <div class="mt-6 space-y-5">
                                <div class="rounded-3xl border border-white/10 bg-slate-900/80 p-5">
                                    <p class="text-sm font-semibold text-slate-100">Fiyat</p>
                                    <div class="mt-3 flex items-center gap-2">
                                        <input type="number" name="min_price" placeholder="En Az TL" value="<?php echo e(request('min_price')); ?>" min="0" class="w-1/2 rounded-xl border border-cyan-500/30 bg-slate-900 px-3 py-2 text-sm text-white placeholder:text-slate-500 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 outline-none">
                                        <span class="text-slate-500">-</span>
                                        <input type="number" name="max_price" placeholder="En Çok TL" value="<?php echo e(request('max_price')); ?>" min="0" class="w-1/2 rounded-xl border border-cyan-500/30 bg-slate-900 px-3 py-2 text-sm text-white placeholder:text-slate-500 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 outline-none">
                                    </div>
                                </div>
                                <div class="rounded-3xl border border-white/10 bg-slate-900/80 p-5">
                                    <p class="text-sm font-semibold text-slate-100">Marka</p>
                                    <select name="brand" class="mt-3 w-full rounded-xl border border-cyan-500/30 bg-slate-900 px-4 py-2 text-sm text-white focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 outline-none">
                                        <option value="">Tüm Markalar</option>
                                        <?php $__currentLoopData = $allBrands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brandOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($brandOption); ?>" <?php echo e(request('brand') === $brandOption ? 'selected' : ''); ?>><?php echo e($brandOption); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="rounded-3xl border border-white/10 bg-slate-900/80 p-5">
                                    <p class="text-sm font-semibold text-slate-100">Stok Durumu</p>
                                    <select name="condition" onchange="this.form.submit()" class="mt-3 w-full rounded-xl border border-cyan-500/30 bg-slate-900 px-4 py-2 text-sm text-white focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 outline-none">
                                        <option value="">Durum Seçin</option>
                                        <option value="Yeni" <?php echo e(request('condition') == 'Yeni' ? 'selected' : ''); ?>>Yeni</option>
                                        <option value="Az Kullanılmış" <?php echo e(request('condition') == 'Az Kullanılmış' ? 'selected' : ''); ?>>Az Kullanılmış</option>
                                        <option value="Yenilenmiş" <?php echo e(request('condition') == 'Yenilenmiş' ? 'selected' : ''); ?>>Yenilenmiş</option>
                                        <option value="Açılmamış" <?php echo e(request('condition') == 'Açılmamış' ? 'selected' : ''); ?>>Açılmamış</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="mt-6 w-full rounded-2xl bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-3 text-sm font-semibold text-white shadow-xl shadow-cyan-500/20 transition duration-300 hover:from-cyan-600 hover:to-cyan-700 hover:shadow-cyan-500/40">
                                Filtrele
                            </button>
                        </form>
                    </aside>
                    <section class="space-y-6">
                        <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                <div>
                                    <p class="text-sm uppercase tracking-[0.3em] text-cyan-300"><?php echo e(request('category', 'TÜMÜ')); ?> Kategorisindeki Ürünler</p>
                                    <h1 class="mt-3 text-3xl font-semibold text-white">Premium donanım ürünleriyle yüksek performansa geçin.</h1>
                                </div>
                                <p class="text-sm text-slate-400"><?php echo e($products->total()); ?> ürün bulundu.</p>
                            </div>
                        </div>
                        <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <article class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-5 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                                    <div class="mb-4 flex h-40 items-center justify-center overflow-hidden rounded-3xl bg-slate-900/80 text-slate-400">
                                        <?php
                                            $cardImage = (!empty($product->images) && count($product->images) > 0)
                                                ? $product->images[0]
                                                : $product->image;
                                        ?>
                                        <?php if($cardImage): ?>
                                            <img src="<?php echo e(asset('storage/'.$cardImage)); ?>" alt="<?php echo e($product->name); ?>" class="h-full w-full object-cover">
                                        <?php else: ?>
                                            <span class="text-sm uppercase tracking-[0.3em] text-slate-500">Ürün Görseli</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="space-y-3">
                                        <p class="text-xs uppercase tracking-[0.3em] text-cyan-300"><?php echo e($product->category); ?></p>
                                        <h2 class="text-xl font-semibold text-white"><?php echo e($product->name); ?></h2>
                                        <p class="text-sm text-slate-400 line-clamp-3"><?php echo e(\Illuminate\Support\Str::limit($product->description, 100)); ?></p>
                                        <div class="flex items-center justify-between gap-3 pt-3">
                                            <span class="text-lg font-semibold text-cyan-300"><?php echo e(number_format($product->price, 2, ',', '.')); ?> TL</span>
                                            <a href="<?php echo e(route('products.show', $product)); ?>" class="inline-flex items-center rounded-full bg-cyan-500 px-4 py-2 text-xs font-semibold text-slate-950 transition hover:bg-cyan-400">
                                                İncele
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="col-span-full rounded-[2rem] border border-white/10 bg-slate-950/70 p-10 text-center text-slate-300 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                                    <p class="text-lg font-semibold text-white">Henüz ürün bulunamadı.</p>
                                    <p class="mt-3 text-sm text-slate-400">Lütfen diğer kategorilere göz atın veya filtrelerinizi değiştirin.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="mt-6">
                            <?php echo e($products->links()); ?>

                        </div>
                    </section>
                </div>
            </main>
        </div>
    </body>
</html>
<?php /**PATH /var/www/html/resources/views/welcome.blade.php ENDPATH**/ ?>