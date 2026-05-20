<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipariş Alındı - Bilgisayar Dükkanım</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at top, rgba(34, 211, 238, 0.16), transparent 25%),
                        linear-gradient(180deg, #050816 0%, #090b16 100%);
        }
    </style>
</head>
<body class="min-h-screen text-white antialiased">
    <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="rounded-[2rem] border border-cyan-500/20 bg-slate-950/70 p-10 shadow-2xl shadow-cyan-500/10 backdrop-blur-xl">
            <div class="flex flex-col items-center text-center">
                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-emerald-400/30 to-cyan-500/30 ring-1 ring-emerald-400/40 shadow-lg shadow-emerald-500/20">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="h-10 w-10 text-emerald-300">
                        <path d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <p class="mt-6 text-sm uppercase tracking-[0.4em] text-cyan-300/80">Ödeme Başarılı</p>
                <h1 class="mt-3 text-4xl font-semibold text-slate-100">Siparişiniz Alındı!</h1>
                <p class="mt-3 max-w-lg text-slate-400">
                    <?php if(session('success')): ?>
                        <?php echo e(session('success')); ?>

                    <?php else: ?>
                        Siparişiniz başarıyla oluşturuldu ve hazırlanmaya başlandı. Kısa süre içinde e-postanıza onay iletisi gönderilecek.
                    <?php endif; ?>
                </p>

                <div class="mt-8 inline-flex items-center gap-3 rounded-full border border-cyan-500/20 bg-slate-900/70 px-6 py-3 text-sm text-slate-300">
                    <span class="text-cyan-300">Sipariş Numarası</span>
                    <span class="font-mono text-lg font-bold text-white">#<?php echo e(str_pad($order->id, 6, '0', STR_PAD_LEFT)); ?></span>
                </div>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2">
                <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                    <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Teslimat Adresi</p>
                    <p class="mt-2 text-sm text-slate-200"><?php echo e($order->shipping_address); ?></p>
                </div>
                <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                    <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Toplam Tutar</p>
                    <p class="mt-2 text-2xl font-bold text-cyan-300"><?php echo e(number_format($order->total_price, 2, ',', '.')); ?> TL</p>
                </div>
            </div>

            <div class="mt-6 rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-500 mb-4">Sipariş İçeriği</p>
                <div class="divide-y divide-white/5">
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <div class="flex-1 min-w-0">
                                <p class="truncate font-semibold text-slate-100"><?php echo e($item->product->name ?? 'Ürün'); ?></p>
                                <p class="mt-1 text-xs text-slate-500">Adet: <?php echo e($item->quantity); ?> × <?php echo e(number_format($item->unit_price, 2, ',', '.')); ?> TL</p>
                            </div>
                            <p class="shrink-0 font-semibold text-cyan-300"><?php echo e(number_format($item->unit_price * $item->quantity, 2, ',', '.')); ?> TL</p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-3 sm:flex-row sm:justify-center">
                <a href="<?php echo e(route('user.orders')); ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-3 text-sm font-semibold text-white shadow-xl shadow-cyan-500/20 transition hover:from-cyan-600 hover:to-cyan-700">
                    Siparişlerimi Görüntüle
                </a>
                <a href="/" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/15 bg-slate-900/50 px-6 py-3 text-sm font-semibold text-slate-200 transition hover:border-cyan-400/40 hover:bg-slate-900/80">
                    Alışverişe Devam Et
                </a>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/checkout/success.blade.php ENDPATH**/ ?>