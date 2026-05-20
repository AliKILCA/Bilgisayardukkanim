<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alışveriş Sepeti</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.12), transparent 25%),
                        linear-gradient(180deg, #050816 0%, #090b16 100%);
        }
    </style>
</head>
<body class="min-h-screen text-white antialiased">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <!-- Navigation Header -->
        <nav class="mb-10 flex items-center justify-between rounded-3xl border border-white/10 bg-slate-950/60 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <a href="/" class="group flex items-center gap-2 text-slate-300 transition hover:text-cyan-300">
                <svg class="h-5 w-5 transition group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="font-medium">Alışverişe Dön</span>
            </a>
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-300/80">Alışveriş Sepeti</p>
        </nav>

        <?php if(session('success')): ?>
            <div class="mb-6 rounded-3xl border border-green-500/30 bg-green-500/10 p-4 text-green-300 shadow-lg">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error') || $errors->any()): ?>
            <div class="mb-6 rounded-3xl border border-red-500/30 bg-red-500/10 p-4 text-red-200 shadow-lg">
                <?php echo e(session('error') ?? $errors->first()); ?>

            </div>
        <?php endif; ?>

        <?php if(empty($cart)): ?>
            <div class="rounded-3xl border border-dashed border-slate-500/50 bg-slate-950/70 p-16 text-center">
                <svg class="mx-auto h-16 w-16 text-slate-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <h2 class="mt-4 text-2xl font-semibold text-slate-100">Sepetiniz Boş</h2>
                <p class="mt-2 text-slate-400">Alışveriş yapmaya başlamak için ürünleri keşfetmeye geri dönün.</p>
                <a href="/" class="mt-6 inline-block rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 px-8 py-3 font-semibold text-white transition hover:from-cyan-600 hover:to-cyan-700 shadow-xl shadow-cyan-500/20">
                    Ürünleri Keşfet
                </a>
            </div>
        <?php else: ?>
            <div class="grid gap-8 lg:grid-cols-3">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="rounded-3xl border border-white/10 bg-slate-950/70 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                        <div class="border-b border-white/10 p-6">
                            <h2 class="text-2xl font-bold text-slate-100">Sepet Öğeleri (<?php echo e(count($cart)); ?>)</h2>
                        </div>
                        <div class="divide-y divide-white/10">
                            <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="p-6 hover:bg-slate-900/30 transition">
                                    <div class="flex items-start justify-between gap-4 sm:items-center">
                                        <div class="flex flex-1 items-center gap-4">
                                            <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-slate-900/80 ring-1 ring-white/10">
                                                <?php if(!empty($item['image'])): ?>
                                                    <img src="<?php echo e(asset('storage/'.$item['image'])); ?>" alt="<?php echo e($item['name']); ?>" class="h-full w-full object-cover">
                                                <?php else: ?>
                                                    <span class="text-[10px] uppercase tracking-[0.2em] text-slate-500">Görsel Yok</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="text-lg font-semibold text-slate-100"><?php echo e($item['name']); ?></h3>
                                                <p class="mt-2 text-sm text-slate-400 font-mono">Slug: <?php echo e($item['slug']); ?></p>
                                                <p class="mt-3 text-2xl font-bold text-cyan-300"><?php echo e(number_format($item['price'], 2, ',', '.')); ?> TL</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-end gap-4 sm:items-center">
                                            <div class="rounded-2xl bg-slate-900/70 px-4 py-3 text-center">
                                                <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Miktar</p>
                                                <?php
                                                    $stock = $item['stock_amount'] ?? 0;
                                                    $atMaxStock = $item['quantity'] >= $stock;
                                                ?>
                                                <div class="mt-2 flex items-center justify-center gap-2">
                                                    
                                                    <form action="<?php echo e(route('cart.update', $item['id'])); ?>" method="POST">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="quantity" value="<?php echo e(max(1, $item['quantity'] - 1)); ?>">
                                                        <button type="submit"
                                                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-800 text-slate-200 ring-1 ring-white/10 transition hover:bg-slate-700 disabled:cursor-not-allowed disabled:opacity-40"
                                                            <?php if($item['quantity'] <= 1): echo 'disabled'; endif; ?>
                                                            aria-label="Azalt">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                                                <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h12.5a.75.75 0 010 1.5H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                    <span class="min-w-[2rem] text-center text-2xl font-bold text-white"><?php echo e($item['quantity']); ?></span>
                                                    
                                                    <form action="<?php echo e(route('cart.update', $item['id'])); ?>" method="POST">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <input type="hidden" name="quantity" value="<?php echo e($item['quantity'] + 1); ?>">
                                                        <button type="submit"
                                                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-cyan-500/20 text-cyan-200 ring-1 ring-cyan-400/30 transition hover:bg-cyan-500/30 disabled:cursor-not-allowed disabled:opacity-40"
                                                            <?php if($atMaxStock): echo 'disabled'; endif; ?>
                                                            aria-label="Artır">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                                                <path fill-rule="evenodd" d="M10 3a.75.75 0 01.75.75v5.5h5.5a.75.75 0 010 1.5h-5.5v5.5a.75.75 0 01-1.5 0v-5.5h-5.5a.75.75 0 010-1.5h5.5v-5.5A.75.75 0 0110 3z" clip-rule="evenodd" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                                <?php if($atMaxStock): ?>
                                                    <p class="mt-2 text-[10px] uppercase tracking-wider text-amber-400">Maks. stok (<?php echo e($stock); ?>)</p>
                                                <?php else: ?>
                                                    <p class="mt-2 text-[10px] uppercase tracking-wider text-slate-500">Stokta <?php echo e($stock); ?> adet</p>
                                                <?php endif; ?>
                                            </div>
                                            <form action="<?php echo e(route('cart.remove', $item['id'])); ?>" method="POST" class="w-full sm:w-auto">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="w-full rounded-full bg-red-500/20 px-6 py-2 font-semibold text-red-300 transition hover:bg-red-500/30 ring-1 ring-red-300/30">
                                                    Kaldır
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="mt-4 rounded-2xl bg-slate-900/50 px-4 py-2 text-right">
                                        <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Ara Toplam</p>
                                        <p class="mt-1 text-xl font-bold text-cyan-300"><?php echo e(number_format($item['price'] * $item['quantity'], 2, ',', '.')); ?> TL</p>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div>
                    <div class="rounded-3xl border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl sticky top-8">
                        <h3 class="text-xl font-bold text-slate-100">Sipariş Özeti</h3>

                        <div class="mt-6 space-y-3 border-t border-white/10 pt-6">
                            <div class="flex justify-between text-slate-300">
                                <span>Ürün Sayısı:</span>
                                <span class="font-semibold"><?php echo e(count($cart)); ?></span>
                            </div>
                            <div class="flex justify-between text-slate-300">
                                <span>Toplam Miktar:</span>
                                <span class="font-semibold"><?php echo e(array_sum(array_column($cart, 'quantity'))); ?></span>
                            </div>
                        </div>

                        <div class="mt-6 border-t border-white/10 pt-6">
                            <div class="flex justify-between">
                                <span class="text-lg text-slate-300">Toplam Fiyat:</span>
                                <span class="text-3xl font-bold text-cyan-300">
                                    <?php
                                        $total = 0;
                                        foreach ($cart as $item) {
                                            $total += $item['price'] * $item['quantity'];
                                        }
                                    ?>
                                    <?php echo e(number_format($total, 2, ',', '.')); ?> TL
                                </span>
                            </div>
                        </div>

                        <a href="<?php echo e(route('checkout.index')); ?>" class="mt-8 block rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-4 text-center font-semibold text-white transition hover:from-cyan-600 hover:to-cyan-700 shadow-xl shadow-cyan-500/20 hover:shadow-cyan-500/40">
                            Ödemeye Devam Et
                        </a>

                        <a href="/" class="mt-4 block rounded-full border-2 border-slate-500/50 px-6 py-3 text-center font-semibold text-slate-300 transition hover:border-cyan-400/50 hover:text-cyan-300 backdrop-blur-sm">
                            Alışverişe Devam Et
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/cart.blade.php ENDPATH**/ ?>