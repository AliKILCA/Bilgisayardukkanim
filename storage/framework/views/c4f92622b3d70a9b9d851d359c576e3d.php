<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Ürün Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.12), transparent 25%),
                        linear-gradient(180deg, #050816 0%, #090b16 100%);
        }
    </style>
</head>
<body class="min-h-screen text-white antialiased">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-8 rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-cyan-300/80">Admin Paneli</p>
                    <h1 class="mt-3 text-4xl font-semibold text-slate-100">Ürünleri Yönet</h1>
                    <p class="mt-2 text-slate-400">Tüm ürünleri görüntüleyin, stok ve fiyat bilgilerinin üzerinde hızlıca işlem yapın.</p>
                </div>
                <div class="flex items-center gap-4">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="inline-flex items-center gap-2 rounded-full border border-purple-500/20 bg-slate-900/50 px-5 py-3 text-sm font-semibold text-purple-200 transition hover:border-purple-400 hover:bg-slate-900/80">
                        <span class="text-lg">⬅️</span>
                        Geri Dön
                    </a>
                    <a href="<?php echo e(route('admin.products.create')); ?>" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-3 text-sm font-semibold text-white shadow-xl shadow-cyan-500/20 transition hover:from-cyan-600 hover:to-cyan-700">
                        Yeni Ürün Ekle
                    </a>
                </div>
            </div>
        </header>

        <?php if(session('success')): ?>
            <div class="mb-6 rounded-3xl border border-green-500/30 bg-green-500/10 p-5 text-green-200 shadow-lg">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-950/70 shadow-2xl shadow-slate-950/40">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-white/10 text-left text-sm text-slate-300">
                    <thead class="bg-slate-900/80 text-slate-400">
                        <tr>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">ID</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Ürün Adı</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Kategori</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Fiyat</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Stok</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">İşlem</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 bg-slate-950/60">
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-slate-900/50">
                                <td class="px-6 py-4 font-medium text-slate-200"><?php echo e($product->id); ?></td>
                                <td class="px-6 py-4 text-slate-100"><?php echo e($product->name); ?></td>
                                <td class="px-6 py-4 text-slate-300"><?php echo e($product->category); ?></td>
                                <td class="px-6 py-4 text-cyan-300"><?php echo e(number_format($product->price, 2, ',', '.')); ?> TL</td>
                                <td class="px-6 py-4 text-slate-300"><?php echo e($product->stock_amount); ?></td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="inline-flex items-center gap-2 rounded-full bg-blue-500/20 px-4 py-2 text-sm font-semibold text-blue-200 transition hover:bg-blue-500/30">
                                            <span class="text-lg">✏️</span>
                                            Düzenle
                                        </a>
                                        <form action="<?php echo e(route('admin.products.destroy', $product)); ?>" method="POST" onsubmit="return confirm('Bu ürünü silmek istediğinizden emin misiniz?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="rounded-full bg-red-500/20 px-4 py-2 text-sm font-semibold text-red-200 transition hover:bg-red-500/30">
                                                Sil
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/admin/products/index.blade.php ENDPATH**/ ?>