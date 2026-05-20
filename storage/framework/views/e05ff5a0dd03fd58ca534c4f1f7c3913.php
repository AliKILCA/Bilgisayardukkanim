<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ödeme</title>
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
        <nav class="mb-10 flex flex-col gap-4 rounded-3xl border border-white/10 bg-slate-950/60 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl sm:flex-row sm:items-center sm:justify-between">
            <a href="/" class="group inline-flex items-center gap-2 text-slate-300 transition hover:text-cyan-300">
                <svg class="h-5 w-5 transition group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="font-medium">Galeriye Dön</span>
            </a>
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-cyan-300/80">Ödeme Sayfası</p>
                <h1 class="text-2xl font-semibold text-slate-100 sm:text-3xl">Siparişi Tamamla</h1>
            </div>
        </nav>

        <div class="grid gap-8 xl:grid-cols-3">
            <div class="xl:col-span-2 rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                <div class="mb-8">
                    <p class="text-lg font-semibold text-cyan-300">Güvenli ödeme akışı</p>
                    <p class="mt-2 text-slate-400">Bilgilerinizi girin, siparişinizi onaylayın ve high-end ürünlerinizin teslimatı için hazır olun.</p>
                </div>

                <form action="<?php echo e(route('checkout.process')); ?>" method="POST" class="space-y-6">
                    <?php echo csrf_field(); ?>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300">Ad Soyad</label>
                        <input
                            name="customer_name"
                            value="<?php echo e(old('customer_name')); ?>"
                            type="text"
                            placeholder="Adınızı girin"
                            class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-4 text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                        >
                        <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-400"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300">E-posta</label>
                        <input
                            name="email"
                            value="<?php echo e(old('email')); ?>"
                            type="email"
                            placeholder="E-posta adresiniz"
                            class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-4 text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                        >
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-400"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div
                        x-data="{ addressMode: '<?php echo e(old('address_id', $addresses->isNotEmpty() ? $addresses->first()->id : 'new')); ?>' }"
                    >
                        <label class="block text-sm font-semibold text-slate-300">Teslimat Adresi</label>

                        <?php if($addresses->isNotEmpty()): ?>
                            <div class="mt-3 space-y-3">
                                <?php $__currentLoopData = $addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label
                                        class="flex cursor-pointer items-start gap-4 rounded-3xl border border-white/10 bg-slate-900/70 p-5 transition hover:border-cyan-500/40"
                                        :class="addressMode === '<?php echo e($address->id); ?>' ? 'border-cyan-400 ring-2 ring-cyan-500/30 bg-slate-900/90' : ''"
                                    >
                                        <input
                                            type="radio"
                                            name="address_id"
                                            value="<?php echo e($address->id); ?>"
                                            x-model="addressMode"
                                            class="mt-1 h-5 w-5 shrink-0 cursor-pointer accent-cyan-500"
                                        >
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2">
                                                <span class="text-base font-bold text-white"><?php echo e($address->type); ?></span>
                                                <?php if($address->city): ?>
                                                    <span class="rounded-full bg-cyan-500/15 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-cyan-300"><?php echo e($address->city); ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="mt-1 text-sm text-slate-300"><?php echo e($address->full_address); ?></p>
                                            <?php if($address->phone): ?>
                                                <p class="mt-1 text-xs text-slate-500">Tel: <?php echo e($address->phone); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                
                                <label
                                    class="flex cursor-pointer items-center gap-4 rounded-3xl border border-dashed border-white/15 bg-slate-900/40 p-5 transition hover:border-cyan-500/40"
                                    :class="addressMode === 'new' ? 'border-cyan-400 ring-2 ring-cyan-500/30 bg-slate-900/80' : ''"
                                >
                                    <input
                                        type="radio"
                                        name="address_id"
                                        value="new"
                                        x-model="addressMode"
                                        class="h-5 w-5 shrink-0 cursor-pointer accent-cyan-500"
                                    >
                                    <div class="flex-1">
                                        <p class="text-base font-bold text-white">Farklı / Yeni Adres Gir</p>
                                        <p class="text-xs text-slate-400">Bu sipariş için farklı bir adres kullanmak istiyorum.</p>
                                    </div>
                                </label>
                            </div>
                        <?php endif; ?>

                        
                        <div
                            class="mt-3"
                            <?php if($addresses->isNotEmpty()): ?>
                                x-show="addressMode === 'new'"
                                x-cloak
                                x-transition
                            <?php endif; ?>
                        >
                            <textarea
                                name="new_address"
                                rows="5"
                                placeholder="Adresinizi girin"
                                class="w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-4 text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                            ><?php echo e(old('new_address')); ?></textarea>
                        </div>

                        <?php $__errorArgs = ['new_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-400"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php $__errorArgs = ['address_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="mt-2 text-sm text-red-400"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div
                        x-data="{ paymentType: '<?php echo e(old('payment_method_id') ? 'saved' : ($paymentMethods->count() > 0 ? 'saved' : 'new')); ?>' }"
                        class="rounded-3xl border border-cyan-500/15 bg-gradient-to-br from-slate-900/90 to-slate-950/90 p-6 shadow-xl shadow-cyan-500/5"
                    >
                        <div class="mb-5 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-cyan-300">
                                    <rect x="2.5" y="6" width="19" height="13" rx="2.5" />
                                    <path d="M2.5 10h19" />
                                </svg>
                                <span class="text-base font-semibold text-slate-100">Kart Bilgileri</span>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-[0.25em] text-cyan-300/80">Test Mode</span>
                        </div>

                        <?php if($paymentMethods->count() > 0): ?>
                            <div class="space-y-3">
                                <?php $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label
                                        class="flex cursor-pointer items-start gap-4 rounded-3xl border border-white/10 bg-slate-900/70 p-5 transition hover:border-cyan-500/40"
                                        :class="paymentType === 'saved' && $refs.pm<?php echo e($card->id); ?>.checked ? 'border-cyan-400 ring-2 ring-cyan-500/30 bg-slate-900/90' : ''"
                                    >
                                        <input
                                            type="radio"
                                            name="payment_method_id"
                                            value="<?php echo e($card->id); ?>"
                                            x-ref="pm<?php echo e($card->id); ?>"
                                            @click="paymentType = 'saved'"
                                            <?php echo e(old('payment_method_id') == $card->id || (! old('payment_method_id') && $loop->first) ? 'checked' : ''); ?>

                                            class="mt-1 h-5 w-5 shrink-0 cursor-pointer accent-cyan-500"
                                        >
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2">
                                                <span class="text-base font-bold text-white"><?php echo e($card->card_name); ?></span>
                                                <span class="rounded-full bg-cyan-500/15 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-cyan-300">SKT <?php echo e($card->expiry_date); ?></span>
                                            </div>
                                            <p class="mt-1 font-mono text-sm tracking-widest text-slate-300">**** **** **** <?php echo e(substr($card->card_number, -4)); ?></p>
                                        </div>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                
                                <label
                                    class="flex cursor-pointer items-center gap-4 rounded-3xl border border-dashed border-white/15 bg-slate-900/40 p-5 transition hover:border-cyan-500/40"
                                    :class="paymentType === 'new' ? 'border-cyan-400 ring-2 ring-cyan-500/30 bg-slate-900/80' : ''"
                                >
                                    <input
                                        type="radio"
                                        name="payment_method_id"
                                        value=""
                                        @click="paymentType = 'new'"
                                        :checked="paymentType === 'new'"
                                        class="h-5 w-5 shrink-0 cursor-pointer accent-cyan-500"
                                    >
                                    <div class="flex-1">
                                        <p class="text-base font-bold text-white">Farklı / Yeni Kart Gir</p>
                                        <p class="text-xs text-slate-400">Bu sipariş için farklı bir kart kullanmak istiyorum.</p>
                                    </div>
                                </label>
                            </div>

                            <?php $__errorArgs = ['payment_method_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-3 text-sm text-red-400"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php endif; ?>

                        <div
                            class="<?php if($paymentMethods->count() > 0): ?> mt-4 <?php endif; ?> space-y-4"
                            <?php if($paymentMethods->count() > 0): ?>
                                x-show="paymentType === 'new'"
                                x-cloak
                                x-transition
                            <?php endif; ?>
                        >
                            <div>
                                <label class="block text-sm font-semibold text-slate-300">Kart Sahibi</label>
                                <input
                                    name="card_name"
                                    value="<?php echo e(old('card_name')); ?>"
                                    type="text"
                                    placeholder="Adınız Soyadınız"
                                    class="mt-2 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-3 text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                                >
                                <?php $__errorArgs = ['card_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="mt-2 text-sm text-red-400"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-300">Kart Numarası</label>
                                <input
                                    name="card_number"
                                    value="<?php echo e(old('card_number')); ?>"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="cc-number"
                                    placeholder="4242 4242 4242 4242"
                                    maxlength="23"
                                    class="mt-2 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-3 font-mono tracking-wider text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                                >
                                <?php $__errorArgs = ['card_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <p class="mt-2 text-sm text-red-400"><?php echo e($message); ?></p>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-300">Son Kullanma (MM/YY)</label>
                                    <input
                                        name="expiry_date"
                                        value="<?php echo e(old('expiry_date')); ?>"
                                        type="text"
                                        inputmode="numeric"
                                        autocomplete="cc-exp"
                                        placeholder="12/27"
                                        maxlength="5"
                                        class="mt-2 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-3 font-mono text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                                    >
                                    <?php $__errorArgs = ['expiry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-400"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-300">CVC</label>
                                    <input
                                        name="cvc"
                                        value="<?php echo e(old('cvc')); ?>"
                                        type="text"
                                        inputmode="numeric"
                                        autocomplete="cc-csc"
                                        placeholder="123"
                                        maxlength="4"
                                        class="mt-2 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-3 font-mono text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                                    >
                                    <?php $__errorArgs = ['cvc'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <p class="mt-2 text-sm text-red-400"><?php echo e($message); ?></p>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>

                            <p class="text-xs text-slate-500">Bu sayfa test/demo amaçlıdır. Kart bilgileri saklanmaz veya gerçek bir tahsilata yönlendirilmez.</p>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 px-8 py-4 text-lg font-semibold text-white shadow-xl shadow-cyan-500/20 transition hover:from-cyan-600 hover:to-cyan-700"
                    >
                        Siparişi Tamamla
                    </button>
                </form>
            </div>

            <aside class="rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                <h2 class="text-2xl font-bold text-slate-100">Sipariş Özeti</h2>
                <p class="mt-2 text-slate-400">Sepetinizdeki ürünler ve toplam tutar burada görüntülenir.</p>

                <?php if(empty($cart)): ?>
                    <div class="mt-8 rounded-3xl border border-dashed border-white/10 bg-slate-900/50 p-6 text-slate-400">
                        Sepetiniz boş.
                    </div>
                <?php else: ?>
                    <div class="mt-8 space-y-4">
                        <?php $orderTotal = 0; ?>
                        <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $subtotal = $item['price'] * $item['quantity']; $orderTotal += $subtotal; ?>
                            <div class="rounded-3xl bg-slate-900/60 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-slate-100"><?php echo e($item['name']); ?></p>
                                        <p class="mt-1 text-sm text-slate-400">Adet: <?php echo e($item['quantity']); ?></p>
                                    </div>
                                    <p class="font-semibold text-cyan-300"><?php echo e(number_format($subtotal, 2, ',', '.')); ?> TL</p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <div class="mt-6 rounded-3xl bg-slate-900/70 p-5">
                            <div class="flex items-center justify-between text-slate-300">
                                <span class="font-semibold">Toplam</span>
                                <span class="text-2xl font-bold text-cyan-300"><?php echo e(number_format($orderTotal, 2, ',', '.')); ?> TL</span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/checkout.blade.php ENDPATH**/ ?>