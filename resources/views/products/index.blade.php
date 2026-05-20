<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Galerisi</title>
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
        <header class="mb-10 rounded-3xl border border-white/10 bg-slate-950/60 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-cyan-300/80">High-End Donanım & MacBook</p>
                    <h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-100 sm:text-5xl">Premium E-Ticaret Ürün Galerisi</h1>
                    <p class="mt-4 max-w-2xl text-slate-300">RTX grafik kartları, Ryzen ve Intel işlemciler, hızlı RAM kitleri ve MacBook modelleriyle özel bilgisayar donanımı dünyasına hoş geldiniz.</p>
                </div>
                <div class="rounded-3xl bg-gradient-to-br from-cyan-500/20 to-slate-700/30 p-6 text-center ring-1 ring-cyan-300/10 backdrop-blur-xl">
                    <p class="text-sm uppercase tracking-[0.35em] text-cyan-200/90">Toplam Ürün</p>
                    <p class="mt-3 text-5xl font-semibold text-white">{{ $products->count() }}</p>
                </div>
            </div>
        </header>

        <section class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold text-slate-100">Ürünler</h2>
                <p class="mt-2 text-sm text-slate-400">Yüksek performanslı bilgisayar bileşenleri ve MacBook modelleri, stok durumlarına göre listeleniyor.</p>
            </div>
            <div class="rounded-full border border-white/10 bg-slate-900/70 px-4 py-2 text-sm text-slate-300">
                Kategoriler: GPU, CPU, RAM, MacBook ve daha fazlası
            </div>
        </section>

        @if ($products->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-500/50 bg-slate-950/70 p-12 text-center text-slate-400">
                Henüz ürün bulunamadı. Daha sonra tekrar kontrol edin.
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($products as $product)
                    <article class="transform rounded-[2rem] border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-slate-950/30 transition duration-300 hover:-translate-y-1 hover:border-cyan-400/30 hover:bg-slate-900/95">
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-full bg-cyan-500/15 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-cyan-200">{{ $product->category }}</span>
                            <span class="rounded-full bg-white/5 px-3 py-1 text-xs font-medium text-slate-300">{{ $product->condition }}</span>
                        </div>
                        <h3 class="mt-6 text-2xl font-semibold text-slate-100">{{ $product->name }}</h3>
                        <p class="mt-4 text-sm leading-6 text-slate-400">{{ $product->description }}</p>

                        <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Fiyat</p>
                                <p class="mt-2 text-3xl font-semibold text-cyan-300">{{ number_format($product->price, 2, ',', '.') }} TL</p>
                            </div>
                            <div class="rounded-3xl bg-slate-950/70 px-4 py-3 text-sm text-slate-300">
                                <p class="font-semibold text-slate-100">Stok: {{ $product->stock_amount }}</p>
                            </div>
                        </div>

                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            <span class="rounded-3xl bg-white/5 px-4 py-3 text-sm text-slate-300">Slug: {{ $product->slug }}</span>
                            <span class="rounded-3xl bg-white/5 px-4 py-3 text-sm text-slate-300">Durum: {{ $product->condition }}</span>
                        </div>

                        <a href="{{ route('products.show', $product->slug) }}" class="mt-6 block rounded-2xl bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-3 text-center font-semibold text-white transition duration-300 hover:from-cyan-600 hover:to-cyan-700 shadow-xl shadow-cyan-500/20 hover:shadow-cyan-500/40">
                            Detayları İncele
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
