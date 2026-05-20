<?php
    $adminColumn = 'is_admin'; // Update this to the correct column name if it's different
    if(auth()->check() && auth()->user()->{$adminColumn} == 1) {
        header("Location: " . route('admin.dashboard'));
        exit();
    }
?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Bilgisayar Dükkanım</title>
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
                <a href="/" class="inline-flex items-center transition hover:opacity-80">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Bilgisayar Dükkanım" class="h-12 w-auto">
                </a>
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
                        <a href="<?php echo e(route('dashboard')); ?>" class="block rounded-xl bg-cyan-500/10 px-4 py-3 text-sm font-semibold text-cyan-300">Hesap Özeti</a>
                        <a href="<?php echo e(route('user.orders')); ?>" class="block rounded-xl px-4 py-3 text-sm text-slate-300 hover:bg-slate-900/80">Siparişlerim</a>
                        <a href="<?php echo e(route('user.addresses.index')); ?>" class="block rounded-xl px-4 py-3 text-sm text-slate-300 hover:bg-slate-900/80">Adreslerim</a>
                        <a href="<?php echo e(route('user.payments')); ?>" class="block rounded-xl px-4 py-3 text-sm text-slate-300 hover:bg-slate-900/80">Ödeme Yöntemleri</a>
                    </nav>
                </aside>
                <section class="space-y-6">
                    <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                        <h1 class="text-2xl font-semibold text-white">Merhaba, <?php echo e(Auth::user()->name); ?></h1>
                        <p class="mt-2 text-sm text-slate-400">Hesap özetinizi ve son aktivitelerinizi buradan yönetebilirsiniz.</p>
                    </div>
                    <div class="grid gap-6 sm:grid-cols-3">
                        <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl text-center">
                            <p class="text-2xl font-bold text-cyan-300"><?php echo e($activeOrdersCount); ?></p>
                            <p class="text-sm text-slate-300">Aktif Siparişler</p>
                        </div>
                        <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl text-center">
                            <p class="text-2xl font-bold text-cyan-300"><?php echo e($cartItemsCount); ?></p>
                            <p class="text-sm text-slate-300">Sepetteki Ürünler</p>
                        </div>
                        <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl text-center">
                            <p class="text-2xl font-bold text-cyan-300"><?php echo e($addressesCount); ?></p>
                            <p class="text-sm text-slate-300">Kayıtlı Adresler</p>
                        </div>
                    </div>
                    <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                        <h2 class="text-lg font-semibold text-white mb-4">Son Siparişler</h2>
                        <table class="w-full text-sm text-slate-300">
                            <thead>
                                <tr class="border-b border-white/10">
                                    <th class="text-left py-2">Sipariş No</th>
                                    <th class="text-left py-2">Tarih</th>
                                    <th class="text-left py-2">Tutar</th>
                                    <th class="text-left py-2">Durum</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $statusBadges = [
                                        'pending'          => ['label' => 'Bekliyor',         'class' => 'bg-yellow-500/15 text-yellow-300 border border-yellow-500/30'],
                                        'approved'         => ['label' => 'Onaylandı',        'class' => 'bg-blue-500/15 text-blue-300 border border-blue-500/30'],
                                        'shipped'          => ['label' => 'Kargoya Verildi',  'class' => 'bg-orange-500/15 text-orange-300 border border-orange-500/30'],
                                        'out_for_delivery' => ['label' => 'Yola Çıktı',       'class' => 'bg-purple-500/15 text-purple-300 border border-purple-500/30'],
                                        'delivered'        => ['label' => 'Teslim Edildi',    'class' => 'bg-green-500/15 text-green-300 border border-green-500/30'],
                                    ];
                                ?>
                                <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
                                        $badge = $statusBadges[$order->status] ?? ['label' => $order->status, 'class' => 'bg-slate-500/15 text-slate-300 border border-slate-500/30'];
                                    ?>
                                    <tr class="border-b border-white/5">
                                        <td class="py-3">#<?php echo e($order->id); ?></td>
                                        <td class="py-3"><?php echo e($order->created_at->format('d M Y')); ?></td>
                                        <td class="py-3"><?php echo e(number_format($order->total_price, 2)); ?> TL</td>
                                        <td class="py-3">
                                            <span class="inline-flex items-center rounded-full <?php echo e($badge['class']); ?> px-3 py-1 text-xs font-semibold">
                                                <?php echo e($badge['label']); ?>

                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-gray-400 py-4">Henüz siparişiniz bulunmamaktadır.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                        <h2 class="text-lg font-semibold text-white mb-4">Hesap Detayları</h2>
                        <p class="text-sm text-slate-300 mb-4">Email: <?php echo e(Auth::user()->email); ?></p>
                        <a href="<?php echo e(route('profile.edit')); ?>" class="inline-flex items-center rounded-full bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400">Düzenle</a>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/dashboard.blade.php ENDPATH**/ ?>