<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Sipariş Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at top, rgba(245, 158, 11, 0.12), transparent 25%),
                        linear-gradient(180deg, #050816 0%, #090b16 100%);
        }
    </style>
</head>
<body class="min-h-screen text-white antialiased">
    <?php
        // Status pipeline with localized labels and colors.
        $statusMeta = [
            'pending'           => ['label' => 'Bekliyor',         'badge' => 'bg-yellow-500/15 text-yellow-300 border border-yellow-500/30'],
            'approved'          => ['label' => 'Onaylandı',        'badge' => 'bg-blue-500/15 text-blue-300 border border-blue-500/30'],
            'shipped'           => ['label' => 'Kargoya Verildi',  'badge' => 'bg-orange-500/15 text-orange-300 border border-orange-500/30'],
            'out_for_delivery'  => ['label' => 'Yola Çıktı',       'badge' => 'bg-purple-500/15 text-purple-300 border border-purple-500/30'],
            'delivered'         => ['label' => 'Teslim Edildi',    'badge' => 'bg-green-500/15 text-green-300 border border-green-500/30'],
        ];
        // Action button text + next status for each current status.
        $nextActions = [
            'pending'          => ['next' => 'approved',         'button' => 'Siparişi Onayla'],
            'approved'         => ['next' => 'shipped',          'button' => 'Kargoya Verildi'],
            'shipped'          => ['next' => 'out_for_delivery', 'button' => 'Yola Çıktı'],
            'out_for_delivery' => ['next' => 'delivered',        'button' => 'Teslim Edildi'],
        ];
    ?>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-8 rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-amber-300/80">Admin Paneli</p>
                    <h1 class="mt-3 text-4xl font-semibold text-slate-100">Sipariş Yönetimi</h1>
                    <p class="mt-2 text-slate-400">Tüm siparişleri takip edin ve durumlarını sıralı olarak ilerletin.</p>
                </div>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="inline-flex items-center gap-2 rounded-full border border-amber-500/20 bg-slate-900/50 px-5 py-3 text-sm font-semibold text-amber-200 transition hover:border-amber-400 hover:bg-slate-900/80">
                    <span class="text-lg">⬅️</span>
                    Geri Dön
                </a>
            </div>
        </header>

        <?php if(session('success')): ?>
            <div class="mb-6 rounded-3xl border border-green-500/30 bg-green-500/10 p-5 text-green-200 shadow-lg">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="mb-6 rounded-3xl border border-red-500/30 bg-red-500/10 p-5 text-red-200 shadow-lg">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-950/70 shadow-2xl shadow-slate-950/40">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-white/10 text-left text-sm text-slate-300">
                    <thead class="bg-slate-900/80 text-slate-400">
                        <tr>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Sipariş No</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Müşteri</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Tarih</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Tutar</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Mevcut Durum</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">İşlem</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 bg-slate-950/60">
                        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $current = $order->status ?? 'pending';
                                $meta = $statusMeta[$current] ?? ['label' => $current, 'badge' => 'bg-slate-500/15 text-slate-300 border border-slate-500/30'];
                            ?>
                            <tr class="hover:bg-slate-900/50">
                                <td class="px-6 py-4 font-semibold text-amber-300">#<?php echo e(str_pad($order->id, 5, '0', STR_PAD_LEFT)); ?></td>
                                <td class="px-6 py-4 text-slate-100">
                                    <div class="font-medium"><?php echo e($order->user->name ?? $order->customer_name); ?></div>
                                    <div class="text-xs text-slate-500"><?php echo e($order->user->email ?? $order->email); ?></div>
                                </td>
                                <td class="px-6 py-4 text-slate-400"><?php echo e($order->created_at?->format('d.m.Y H:i')); ?></td>
                                <td class="px-6 py-4 text-cyan-300 font-semibold"><?php echo e(number_format($order->total_price, 2, ',', '.')); ?> TL</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full <?php echo e($meta['badge']); ?> px-3 py-1 text-xs font-semibold">
                                        <?php echo e($meta['label']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if($current === 'delivered'): ?>
                                        <span class="inline-flex items-center gap-2 rounded-full bg-green-500/20 border border-green-500/40 px-4 py-2 text-sm font-semibold text-green-200">
                                            <span>✅</span>
                                            Tamamlandı
                                        </span>
                                    <?php elseif(isset($nextActions[$current])): ?>
                                        <form action="<?php echo e(route('admin.orders.update-status', $order)); ?>" method="POST">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="status" value="<?php echo e($nextActions[$current]['next']); ?>">
                                            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-amber-500 to-orange-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-amber-500/20 transition hover:from-amber-600 hover:to-orange-700 hover:shadow-amber-500/40">
                                                <?php echo e($nextActions[$current]['button']); ?>

                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                                    <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs text-slate-500">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-400">Henüz sipariş bulunmuyor.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            <?php echo e($orders->links()); ?>

        </div>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/admin/orders/index.blade.php ENDPATH**/ ?>