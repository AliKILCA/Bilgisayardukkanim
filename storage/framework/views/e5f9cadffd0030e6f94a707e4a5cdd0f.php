<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kullanıcı Yönetimi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at top, rgba(168, 85, 247, 0.12), transparent 25%),
                        linear-gradient(180deg, #050816 0%, #090b16 100%);
        }
    </style>
</head>
<body class="min-h-screen text-white antialiased">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-8 rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-purple-300/80">Admin Paneli</p>
                    <h1 class="mt-3 text-4xl font-semibold text-slate-100">Kullanıcıları Yönet</h1>
                    <p class="mt-2 text-slate-400">Tüm kayıtlı kullanıcıları görüntüleyin ve detaylarını inceleyin.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="inline-flex items-center gap-2 rounded-full border border-purple-500/20 bg-slate-900/50 px-5 py-3 text-sm font-semibold text-purple-200 transition hover:border-purple-400 hover:bg-slate-900/80">
                        <span class="text-lg">⬅️</span>
                        Geri Dön
                    </a>
                </div>
            </div>
        </header>

        <div class="overflow-hidden rounded-3xl border border-white/10 bg-slate-950/70 shadow-2xl shadow-slate-950/40">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-white/10 text-left text-sm text-slate-300">
                    <thead class="bg-slate-900/80 text-slate-400">
                        <tr>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">ID</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Ad Soyad</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Email</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Rol</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Sipariş</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">Kayıt Tarihi</th>
                            <th class="px-6 py-4 uppercase tracking-[0.2em]">İşlem</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 bg-slate-950/60">
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-slate-900/50">
                                <td class="px-6 py-4 font-medium text-slate-200">#<?php echo e($user->id); ?></td>
                                <td class="px-6 py-4 text-slate-100"><?php echo e($user->name); ?></td>
                                <td class="px-6 py-4 text-slate-300"><?php echo e($user->email); ?></td>
                                <td class="px-6 py-4">
                                    <?php if($user->is_admin): ?>
                                        <span class="inline-flex items-center rounded-full bg-cyan-500/15 px-3 py-1 text-xs font-semibold text-cyan-300">Admin</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center rounded-full bg-slate-500/15 px-3 py-1 text-xs font-semibold text-slate-300">Kullanıcı</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-purple-300 font-semibold"><?php echo e($user->orders_count ?? 0); ?></td>
                                <td class="px-6 py-4 text-slate-400"><?php echo e($user->created_at?->format('d.m.Y H:i')); ?></td>
                                <td class="px-6 py-4">
                                    <a href="<?php echo e(route('admin.users.show', $user)); ?>" class="inline-flex items-center gap-2 rounded-full bg-purple-500/20 px-4 py-2 text-sm font-semibold text-purple-200 transition hover:bg-purple-500/30">
                                        <span class="text-base">👁️</span>
                                        Detayları Gör
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-slate-400">Henüz kayıtlı kullanıcı bulunmuyor.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            <?php echo e($users->links()); ?>

        </div>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/admin/users/index.blade.php ENDPATH**/ ?>