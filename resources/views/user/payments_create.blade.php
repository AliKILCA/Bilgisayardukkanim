<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yeni Kart Ekle - Bilgisayar Dükkanım</title>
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
                <a href="/" class="inline-flex items-center transition hover:opacity-80"><img src="{{ asset('images/logo.png') }}" alt="Bilgisayar Dükkanım Logo" class="h-12 w-auto"></a>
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
                @if (Route::has('login'))
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-slate-300">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center rounded-full border border-red-500/20 bg-slate-900/50 px-4 py-2 text-xs font-semibold text-red-400 transition hover:bg-red-500/10 hover:border-red-500/50">
                                Çıkış Yap
                            </button>
                        </form>
                    </div>
                @endif
            </div>
            <div class="border-t border-white/10 bg-slate-900/80 backdrop-blur-xl">
                <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-center gap-2 px-4 py-3 sm:gap-4 sm:px-6 lg:px-8">
                    @foreach(['TÜMÜ','DONANIM','CPU','GPU','RAM','MACBOOK','DİĞER'] as $item)
                        <a href="{{ route('products.category', ['category' => $item]) }}" class="rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-[0.26em] text-slate-300 transition hover:bg-cyan-500/10 hover:text-cyan-200">
                            {{ $item }}
                        </a>
                    @endforeach
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[280px_minmax(0,1fr)]">
                <aside class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                    <p class="text-sm uppercase tracking-[0.3em] text-cyan-300 mb-6">HESABIM</p>
                    <nav class="space-y-2">
                        <a href="{{ route('dashboard') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-300 hover:bg-slate-900/80">Hesap Özeti</a>
                        <a href="{{ route('user.orders') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-300 hover:bg-slate-900/80">Siparişlerim</a>
                        <a href="{{ route('user.addresses.index') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-300 hover:bg-slate-900/80">Adreslerim</a>
                        <a href="{{ route('user.payments') }}" class="block rounded-xl bg-cyan-500/10 px-4 py-3 text-sm font-semibold text-cyan-300">Ödeme Yöntemleri</a>
                    </nav>
                </aside>

                <section class="space-y-6">
                    <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs uppercase tracking-[0.3em] text-cyan-300/80">Ödeme</p>
                                <h1 class="mt-2 text-2xl font-semibold text-white">Yeni Kart Ekle</h1>
                                <p class="mt-2 text-sm text-slate-400">Kart bilgilerinizi girin. Bu sayfa demo amaçlıdır; gerçek bir tahsilat yapılmaz.</p>
                            </div>
                            <a href="{{ route('user.payments') }}" class="hidden shrink-0 rounded-full border border-white/15 bg-slate-900/50 px-4 py-2 text-xs font-semibold text-slate-200 transition hover:border-cyan-400/40 hover:bg-slate-900/80 sm:inline-flex">← Geri</a>
                        </div>
                    </div>

                    <div class="rounded-[2rem] border border-cyan-500/15 bg-gradient-to-br from-slate-900/90 to-slate-950/90 p-8 shadow-2xl shadow-cyan-500/5 backdrop-blur-xl">
                        <form method="POST" action="{{ route('user.payments.store') }}" class="space-y-5">
                            @csrf

                            <div>
                                <label class="block text-sm font-semibold text-slate-300">Kart Üzerindeki İsim</label>
                                <input
                                    name="card_name"
                                    type="text"
                                    value="{{ old('card_name') }}"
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
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="cc-number"
                                    maxlength="23"
                                    value="{{ old('card_number') }}"
                                    placeholder="4242 4242 4242 4242"
                                    class="mt-2 w-full rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-3 font-mono tracking-wider text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                                >
                                @error('card_number')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-300">Son Kullanma Tarihi (SKT)</label>
                                <input
                                    name="expiry_date"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="cc-exp"
                                    maxlength="5"
                                    value="{{ old('expiry_date') }}"
                                    placeholder="MM/YY"
                                    class="mt-2 w-full max-w-[200px] rounded-3xl border border-white/10 bg-slate-900/90 px-5 py-3 font-mono text-white outline-none ring-1 ring-transparent transition focus:border-cyan-400 focus:ring-cyan-400/30"
                                >
                                @error('expiry_date')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <p class="text-xs text-slate-500">Bilgileriniz hesabınıza kayıtlı kart olarak eklenecektir. Bu demo sürümde gerçek bir bankacılık işlemi yapılmaz.</p>

                            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ route('user.payments') }}" class="inline-flex items-center justify-center rounded-full border border-white/15 bg-slate-900/50 px-6 py-3 text-sm font-semibold text-slate-200 transition hover:border-cyan-400/40 hover:bg-slate-900/80">İptal</a>
                                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-cyan-500 px-6 py-3 text-sm font-bold text-slate-950 transition hover:bg-cyan-400">Kartı Kaydet</button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
