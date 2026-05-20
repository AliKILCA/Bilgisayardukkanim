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

                <form action="{{ route('checkout.process') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-slate-300">Ad Soyad</label>
                        <input
                            name="customer_name"
                            value="{{ old('customer_name') }}"
                            type="text"
                            placeholder="Adınızı girin"
                            class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-4 text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                        >
                        @error('customer_name')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300">E-posta</label>
                        <input
                            name="email"
                            value="{{ old('email') }}"
                            type="email"
                            placeholder="E-posta adresiniz"
                            class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-4 text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div
                        x-data="{ addressMode: '{{ old('address_id', $addresses->isNotEmpty() ? $addresses->first()->id : 'new') }}' }"
                    >
                        <label class="block text-sm font-semibold text-slate-300">Teslimat Adresi</label>

                        @if($addresses->isNotEmpty())
                            <div class="mt-3 space-y-3">
                                @foreach($addresses as $address)
                                    <label
                                        class="flex cursor-pointer items-start gap-4 rounded-3xl border border-white/10 bg-slate-900/70 p-5 transition hover:border-cyan-500/40"
                                        :class="addressMode === '{{ $address->id }}' ? 'border-cyan-400 ring-2 ring-cyan-500/30 bg-slate-900/90' : ''"
                                    >
                                        <input
                                            type="radio"
                                            name="address_id"
                                            value="{{ $address->id }}"
                                            x-model="addressMode"
                                            class="mt-1 h-5 w-5 shrink-0 cursor-pointer accent-cyan-500"
                                        >
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2">
                                                <span class="text-base font-bold text-white">{{ $address->type }}</span>
                                                @if($address->city)
                                                    <span class="rounded-full bg-cyan-500/15 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-cyan-300">{{ $address->city }}</span>
                                                @endif
                                            </div>
                                            <p class="mt-1 text-sm text-slate-300">{{ $address->full_address }}</p>
                                            @if($address->phone)
                                                <p class="mt-1 text-xs text-slate-500">Tel: {{ $address->phone }}</p>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach

                                {{-- New / different address option --}}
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
                        @endif

                        {{-- New address textarea: visible when guest, no saved addresses, or 'new' is selected --}}
                        <div
                            class="mt-3"
                            @if($addresses->isNotEmpty())
                                x-show="addressMode === 'new'"
                                x-cloak
                                x-transition
                            @endif
                        >
                            <textarea
                                name="new_address"
                                rows="5"
                                placeholder="Adresinizi girin"
                                class="w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-4 text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                            >{{ old('new_address') }}</textarea>
                        </div>

                        @error('new_address')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                        @error('address_id')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Payment: saved cards OR manual entry --}}
                    <div
                        x-data="{ paymentType: '{{ old('payment_method_id') ? 'saved' : ($paymentMethods->count() > 0 ? 'saved' : 'new') }}' }"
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

                        @if($paymentMethods->count() > 0)
                            <div class="space-y-3">
                                @foreach($paymentMethods as $card)
                                    <label
                                        class="flex cursor-pointer items-start gap-4 rounded-3xl border border-white/10 bg-slate-900/70 p-5 transition hover:border-cyan-500/40"
                                        :class="paymentType === 'saved' && $refs.pm{{ $card->id }}.checked ? 'border-cyan-400 ring-2 ring-cyan-500/30 bg-slate-900/90' : ''"
                                    >
                                        <input
                                            type="radio"
                                            name="payment_method_id"
                                            value="{{ $card->id }}"
                                            x-ref="pm{{ $card->id }}"
                                            @click="paymentType = 'saved'"
                                            {{ old('payment_method_id') == $card->id || (! old('payment_method_id') && $loop->first) ? 'checked' : '' }}
                                            class="mt-1 h-5 w-5 shrink-0 cursor-pointer accent-cyan-500"
                                        >
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2">
                                                <span class="text-base font-bold text-white">{{ $card->card_name }}</span>
                                                <span class="rounded-full bg-cyan-500/15 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-cyan-300">SKT {{ $card->expiry_date }}</span>
                                            </div>
                                            <p class="mt-1 font-mono text-sm tracking-widest text-slate-300">**** **** **** {{ substr($card->card_number, -4) }}</p>
                                        </div>
                                    </label>
                                @endforeach

                                {{-- Manual / new card option --}}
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

                            @error('payment_method_id')
                                <p class="mt-3 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        @endif

                        <div
                            class="@if($paymentMethods->count() > 0) mt-4 @endif space-y-4"
                            @if($paymentMethods->count() > 0)
                                x-show="paymentType === 'new'"
                                x-cloak
                                x-transition
                            @endif
                        >
                            <div>
                                <label class="block text-sm font-semibold text-slate-300">Kart Sahibi</label>
                                <input
                                    name="card_name"
                                    value="{{ old('card_name') }}"
                                    type="text"
                                    placeholder="Adınız Soyadınız"
                                    class="mt-2 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-3 text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                                >
                                @error('card_name')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-300">Kart Numarası</label>
                                <input
                                    name="card_number"
                                    value="{{ old('card_number') }}"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="cc-number"
                                    placeholder="4242 4242 4242 4242"
                                    maxlength="23"
                                    class="mt-2 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-3 font-mono tracking-wider text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                                >
                                @error('card_number')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-300">Son Kullanma (MM/YY)</label>
                                    <input
                                        name="expiry_date"
                                        value="{{ old('expiry_date') }}"
                                        type="text"
                                        inputmode="numeric"
                                        autocomplete="cc-exp"
                                        placeholder="12/27"
                                        maxlength="5"
                                        class="mt-2 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-3 font-mono text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                                    >
                                    @error('expiry_date')
                                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-300">CVC</label>
                                    <input
                                        name="cvc"
                                        value="{{ old('cvc') }}"
                                        type="text"
                                        inputmode="numeric"
                                        autocomplete="cc-csc"
                                        placeholder="123"
                                        maxlength="4"
                                        class="mt-2 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-3 font-mono text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                                    >
                                    @error('cvc')
                                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                    @enderror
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

                @if(empty($cart))
                    <div class="mt-8 rounded-3xl border border-dashed border-white/10 bg-slate-900/50 p-6 text-slate-400">
                        Sepetiniz boş.
                    </div>
                @else
                    <div class="mt-8 space-y-4">
                        @php $orderTotal = 0; @endphp
                        @foreach($cart as $item)
                            @php $subtotal = $item['price'] * $item['quantity']; $orderTotal += $subtotal; @endphp
                            <div class="rounded-3xl bg-slate-900/60 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-slate-100">{{ $item['name'] }}</p>
                                        <p class="mt-1 text-sm text-slate-400">Adet: {{ $item['quantity'] }}</p>
                                    </div>
                                    <p class="font-semibold text-cyan-300">{{ number_format($subtotal, 2, ',', '.') }} TL</p>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-6 rounded-3xl bg-slate-900/70 p-5">
                            <div class="flex items-center justify-between text-slate-300">
                                <span class="font-semibold">Toplam</span>
                                <span class="text-2xl font-bold text-cyan-300">{{ number_format($orderTotal, 2, ',', '.') }} TL</span>
                            </div>
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</body>
</html>
