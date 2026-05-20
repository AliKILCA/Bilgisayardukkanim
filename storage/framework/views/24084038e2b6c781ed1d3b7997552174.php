<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ödeme Yöntemleri - Bilgisayar Dükkanım</title>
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
                <div class="w-full lg:max-w-2xl">
                    <div class="relative flex items-center rounded-full border border-cyan-500/10 bg-slate-900/70 px-4 py-3 shadow-[0_20px_60px_-40px_rgba(14,165,233,0.65)] focus-within:border-cyan-400/60">
                        <span class="text-cyan-300">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                                <circle cx="11" cy="11" r="7" />
                                <path d="M21 21l-4.35-4.35" />
                            </svg>
                        </span>
                        <input id="search" type="search" placeholder="Ürün, kategori veya marka ara..." class="ml-3 w-full bg-transparent text-sm text-white placeholder:text-slate-500 outline-none ring-0 focus:ring-0" />
                        <button type="submit" class="ml-3 inline-flex items-center gap-2 rounded-full bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                <circle cx="11" cy="11" r="7" />
                                <path d="M21 21l-4.35-4.35" />
                            </svg>
                            Ara
                        </button>
                    </div>
                </div>
                <?php if(Route::has('login')): ?>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-slate-300"><?php echo e(Auth::user()->name); ?></span>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="inline-flex items-center justify-center rounded-full border border-red-500/20 bg-slate-900/50 px-4 py-2 text-xs font-semibold text-red-400 transition hover:bg-red-500/10 hover:border-red-500/50">
                                Çıkış Yap
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
            <div class="border-t border-white/10 bg-slate-900/80 backdrop-blur-xl">
                <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-center gap-2 px-4 py-3 sm:gap-4 sm:px-6 lg:px-8">
                    <?php $__currentLoopData = ['TÜMÜ','DONANIM','CPU','GPU','RAM','MACBOOK','DİĞER']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('products.category', ['category' => $item])); ?>" class="rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-[0.26em] text-slate-300 transition hover:bg-cyan-500/10 hover:text-cyan-200">
                            <?php echo e($item); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </header>
        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[280px_minmax(0,1fr)]">
                <aside class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                    <p class="text-sm uppercase tracking-[0.3em] text-cyan-300 mb-6">HESABIM</p>
                    <nav class="space-y-2">
                        <a href="<?php echo e(route('dashboard')); ?>" class="block rounded-xl px-4 py-3 text-sm text-slate-300 hover:bg-slate-900/80">Hesap Özeti</a>
                        <a href="<?php echo e(route('user.orders')); ?>" class="block rounded-xl px-4 py-3 text-sm text-slate-300 hover:bg-slate-900/80">Siparişlerim</a>
                        <a href="<?php echo e(route('user.addresses.index')); ?>" class="block rounded-xl px-4 py-3 text-sm text-slate-300 hover:bg-slate-900/80">Adreslerim</a>
                        <a href="<?php echo e(route('user.payments')); ?>" class="block rounded-xl bg-cyan-500/10 px-4 py-3 text-sm font-semibold text-cyan-300">Ödeme Yöntemleri</a>
                    </nav>
                </aside>
                <section class="space-y-6">
                    <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                        <h1 class="text-2xl font-semibold text-white">Ödeme Yöntemleri</h1>
                        <p class="mt-2 text-sm text-slate-400">Kayıtlı kartlarınızı buradan yönetin. Sipariş sırasında hızlıca seçebilirsiniz.</p>
                    </div>

                    <?php if(session('success')): ?>
                    <div class="rounded-[2rem] border border-green-500/30 bg-green-500/10 p-5 text-green-200 shadow-lg">
                        <?php echo e(session('success')); ?>

                    </div>
                    <?php endif; ?>

                    <?php $__empty_1 = true; $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $masked = '**** **** **** ' . substr($card->card_number, -4);
                        ?>
                        <div class="rounded-[2rem] border border-white/10 bg-gradient-to-br from-slate-900/90 to-slate-950/90 p-6 shadow-2xl shadow-cyan-500/5 backdrop-blur-xl">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-cyan-300">
                                            <rect x="2.5" y="6" width="19" height="13" rx="2.5" />
                                            <path d="M2.5 10h19" />
                                        </svg>
                                        <span class="text-xs uppercase tracking-[0.3em] text-cyan-300/80">Kayıtlı Kart</span>
                                    </div>
                                    <p class="mt-4 font-mono text-xl tracking-widest text-slate-100"><?php echo e($masked); ?></p>
                                    <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-1 text-xs text-slate-400">
                                        <span class="uppercase tracking-[0.2em] text-slate-300"><?php echo e($card->card_name); ?></span>
                                        <span>SKT: <?php echo e($card->expiry_date); ?></span>
                                    </div>
                                </div>
                                <form method="POST" action="<?php echo e(route('user.payments.destroy', $card->id)); ?>" class="inline" onsubmit="return confirm('Bu kartı silmek istediğinize emin misiniz?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="rounded-full bg-red-500/10 px-4 py-2 text-sm font-semibold text-red-400 transition hover:bg-red-500/20">Sil</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl text-center">
                            <p class="text-slate-400">Henüz kayıtlı kartınız bulunmamaktadır.</p>
                        </div>
                    <?php endif; ?>

                    <div class="flex justify-center">
                        <a href="<?php echo e(route('user.payments.create')); ?>" class="rounded-full bg-cyan-500 px-6 py-3 text-sm font-bold text-slate-950 transition hover:bg-cyan-400">+ Yeni Kart Ekle</a>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/user/payments.blade.php ENDPATH**/ ?>