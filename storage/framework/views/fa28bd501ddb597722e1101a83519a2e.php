<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Ürünü Düzenle</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at top, rgba(34, 211, 238, 0.16), transparent 25%),
                        linear-gradient(180deg, #050816 0%, #090b16 100%);
        }
    </style>
</head>
<body class="min-h-screen text-white antialiased">
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <header class="mb-8 rounded-3xl border border-white/10 bg-slate-950/75 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-cyan-300/80">Ürün Düzenle</p>
                    <h1 class="mt-3 text-4xl font-semibold text-slate-100">Ürünü Düzenle</h1>
                    <p class="mt-2 text-slate-400">Mevcut ürünü düzenleyin.</p>
                </div>
                <!-- DÜZELTİLDİ: arrow-long-left yerine mevcut arrow-left kullanıldı -->
                <a href="<?php echo e(route('admin.products.index')); ?>" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-3 text-sm font-semibold text-white shadow-xl shadow-cyan-500/20 transition hover:from-cyan-600 hover:to-cyan-700">
                    <span class="text-lg">⬅️</span>
                    Geri Dön
                </a>
            </div>
        </header>

        <?php if($errors->any()): ?>
            <div class="mb-6 rounded-3xl border border-red-500/20 bg-red-500/10 p-5 text-red-200 shadow-lg">
                <p class="font-semibold">Lütfen aşağıdaki alanları kontrol edin:</p>
                <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-red-100">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.products.update', $product)); ?>" method="POST" enctype="multipart/form-data" class="space-y-8 rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="grid gap-6 md:grid-cols-2">
                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg">🏷️</span>
                        <span class="font-semibold">Ürün Adı</span>
                    </div>
                    <input type="text" name="name" value="<?php echo e(old('name', $product->name)); ?>" placeholder="Örn. MacBook Air M2" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>

                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg">🔗</span>
                        <span class="font-semibold">URL Slug</span>
                    </div>
                    <input type="text" name="slug" value="<?php echo e(old('slug', $product->slug)); ?>" placeholder="macbook-air-m2-2024" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg font-bold text-cyan-300">₺</span>
                        <span class="font-semibold">Fiyat (TL)</span>
                    </div>
                    <input type="number" step="0.01" name="price" value="<?php echo e(old('price', $product->price)); ?>" placeholder="14999" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>

                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg">📦</span>
                        <span class="font-semibold">Stok Adedi</span>
                    </div>
                    <input type="number" name="stock_amount" value="<?php echo e(old('stock_amount', $product->stock_amount)); ?>" placeholder="12" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg">🗂️</span>
                        <span class="font-semibold">Kategori</span>
                    </div>
                    <?php $currentCategory = old('category', $product->category); ?>
                    <select name="category" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20">
                        <option value="" disabled <?php echo e($currentCategory ? '' : 'selected'); ?>>Kategori seçin</option>
                        <?php $__currentLoopData = ['GPU', 'CPU', 'RAM', 'MacBook', 'Diğer']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $catOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($catOption); ?>" <?php echo e($currentCategory === $catOption ? 'selected' : ''); ?>><?php echo e($catOption); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>

                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg">✅</span>
                        <span class="font-semibold">Durum</span>
                    </div>
                    <select name="condition" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20">
                        <option value="" disabled>Durum seçin</option>
                        <option value="Yeni" <?php echo e(old('condition', $product->condition) === 'Yeni' ? 'selected' : ''); ?>>Yeni</option>
                        <option value="Az Kullanılmış" <?php echo e(old('condition', $product->condition) === 'Az Kullanılmış' ? 'selected' : ''); ?>>Az Kullanılmış</option>
                        <option value="Yenilenmiş" <?php echo e(old('condition', $product->condition) === 'Yenilenmiş' ? 'selected' : ''); ?>>Yenilenmiş</option>
                        <option value="Açılmamış" <?php echo e(old('condition', $product->condition) === 'Açılmamış' ? 'selected' : ''); ?>>Açılmamış</option>
                    </select>
                </label>
            </div>

            <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                <div class="flex items-center gap-2 text-slate-300">
                    <span class="text-lg">📄</span>
                    <span class="font-semibold">Ürün Açıklaması</span>
                </div>
                <textarea name="description" rows="6" placeholder="Ürünün teknik özelliklerini detaylıca yazın..." class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20"><?php echo e(old('description', $product->description)); ?></textarea>
            </label>

            <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                <div class="flex items-center gap-2 text-slate-300">
                    <span class="text-lg">🖼️</span>
                    <span class="font-semibold">Ürün Görseli</span>
                    <span class="ml-auto text-xs font-normal text-slate-500">JPG / PNG / WEBP · Maks. 2MB</span>
                </div>
                <?php if($product->image): ?>
                    <div class="mt-3 flex items-center gap-4 rounded-2xl border border-white/10 bg-slate-950/80 p-3">
                        <img src="<?php echo e(asset('storage/'.$product->image)); ?>" alt="<?php echo e($product->name); ?>" class="h-20 w-20 rounded-xl object-cover ring-1 ring-cyan-500/20">
                        <div class="text-xs">
                            <p class="font-semibold text-slate-200">Mevcut görsel</p>
                            <p class="mt-1 text-slate-500">Yeni görsel yüklerseniz bu otomatik olarak silinir.</p>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center">
                        <input type="checkbox" id="remove_image" name="remove_image" value="1" class="w-4 h-4 text-red-600 bg-gray-700 border-gray-600 rounded focus:ring-red-500 focus:ring-2">
                        <label for="remove_image" class="ml-2 text-sm text-red-400 hover:text-red-300 cursor-pointer">Mevcut görseli sil</label>
                    </div>
                <?php endif; ?>
                <?php if(!empty($product->images)): ?>
                    <div class="mt-3">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Mevcut Galeri (<?php echo e(count($product->images)); ?>)</p>
                        <div class="mt-3 flex flex-wrap gap-4">
                            <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imgPath): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex flex-col items-center">
                                    <img src="<?php echo e(asset('storage/'.$imgPath)); ?>" alt="Görsel" class="h-20 w-20 rounded-xl object-cover ring-1 ring-cyan-500/20">
                                    <label class="mt-2 inline-flex cursor-pointer items-center text-xs text-red-400 hover:text-red-300">
                                        <input type="checkbox" name="remove_images[]" value="<?php echo e($imgPath); ?>" class="mr-1 h-3 w-3 rounded border-gray-700 bg-gray-800 text-red-600 focus:ring-red-500">
                                        Bu Resmi Sil
                                    </label>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <p class="mt-3 text-xs text-slate-500">İşaretlenen görseller kaydederken kalıcı olarak silinir. Yeni dosya seçerseniz mevcut görsellerin üzerine eklenir.</p>
                    </div>
                <?php endif; ?>
                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="mt-3 block w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-sm text-slate-300 outline-none transition file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-cyan-500/15 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-cyan-300 hover:file:bg-cyan-500/25 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                <p class="mt-2 text-xs text-slate-500">Birden fazla görsel seçmek için Ctrl/Cmd ile tıklayın.</p>
            </label>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-cyan-500 to-sky-500 px-8 py-4 text-sm font-semibold text-white shadow-xl shadow-cyan-500/30 transition hover:from-cyan-600 hover:to-sky-600">
                    <span class="text-lg">🔄</span>
                    Güncelle
                </button>
            </div>
        </form>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/admin/products/edit.blade.php ENDPATH**/ ?>