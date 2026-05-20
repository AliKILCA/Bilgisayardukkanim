<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Yeni Ürün Ekle</title>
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
                    <p class="text-sm uppercase tracking-[0.4em] text-cyan-300/80">Ürün Ekle</p>
                    <h1 class="mt-3 text-4xl font-semibold text-slate-100">Yeni MacBook & Donanım Ürünü</h1>
                    <p class="mt-2 text-slate-400">Koleksiyonunuza premium bir ürün ekleyin.</p>
                </div>
                <!-- DÜZELTİLDİ: arrow-long-left yerine mevcut arrow-left kullanıldı -->
                <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 px-6 py-3 text-sm font-semibold text-white shadow-xl shadow-cyan-500/20 transition hover:from-cyan-600 hover:to-cyan-700">
                    <span class="text-lg">⬅️</span>
                    Geri Dön
                </a>
            </div>
        </header>

        @if ($errors->any())
            <div class="mb-6 rounded-3xl border border-red-500/20 bg-red-500/10 p-5 text-red-200 shadow-lg">
                <p class="font-semibold">Lütfen aşağıdaki alanları kontrol edin:</p>
                <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-red-100">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8 rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            @csrf

            <div class="grid gap-6 md:grid-cols-2">
                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg">🏷️</span>
                        <span class="font-semibold">Ürün Adı</span>
                    </div>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Örn. MacBook Air M2" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>

                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg">🔗</span>
                        <span class="font-semibold">URL Slug</span>
                    </div>
                    <input type="text" name="slug" value="{{ old('slug') }}" placeholder="macbook-air-m2-2024" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg font-bold text-cyan-300">₺</span>
                        <span class="font-semibold">Fiyat (TL)</span>
                    </div>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" placeholder="14999" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>

                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg">📦</span>
                        <span class="font-semibold">Stok Adedi</span>
                    </div>
                    <input type="number" name="stock_amount" value="{{ old('stock_amount') }}" placeholder="12" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                </label>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg">🗂️</span>
                        <span class="font-semibold">Kategori</span>
                    </div>
                    <select name="category" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20">
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Kategori seçin</option>
                        @foreach (['GPU', 'CPU', 'RAM', 'MacBook', 'Diğer'] as $catOption)
                            <option value="{{ $catOption }}" {{ old('category') === $catOption ? 'selected' : '' }}>{{ $catOption }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                    <div class="flex items-center gap-2 text-slate-300">
                        <span class="text-lg">✅</span>
                        <span class="font-semibold">Durum</span>
                    </div>
                    <select name="condition" class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20">
                        <option value="" disabled selected>Durum seçin</option>
                        <option value="Yeni" {{ old('condition') === 'Yeni' ? 'selected' : '' }}>Yeni</option>
                        <option value="Az Kullanılmış" {{ old('condition') === 'Az Kullanılmış' ? 'selected' : '' }}>Az Kullanılmış</option>
                        <option value="Yenilenmiş" {{ old('condition') === 'Yenilenmiş' ? 'selected' : '' }}>Yenilenmiş</option>
                        <option value="Açılmamış" {{ old('condition') === 'Açılmamış' ? 'selected' : '' }}>Açılmamış</option>
                    </select>
                </label>
            </div>

            <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                <div class="flex items-center gap-2 text-slate-300">
                    <span class="text-lg">📄</span>
                    <span class="font-semibold">Ürün Açıklaması</span>
                </div>
                <textarea name="description" rows="6" placeholder="Ürünün teknik özelliklerini detaylıca yazın..." class="mt-3 w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20">{{ old('description') }}</textarea>
            </label>

            <label class="group block rounded-3xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-cyan-400/50 hover:bg-slate-900/90">
                <div class="flex items-center gap-2 text-slate-300">
                    <span class="text-lg">🖼️</span>
                    <span class="font-semibold">Ürün Görseli</span>
                    <span class="ml-auto text-xs font-normal text-slate-500">JPG / PNG / WEBP · Maks. 2MB</span>
                </div>
                <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="mt-3 block w-full rounded-3xl border border-white/10 bg-slate-950/90 px-4 py-3 text-sm text-slate-300 outline-none transition file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-cyan-500/15 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-cyan-300 hover:file:bg-cyan-500/25 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20" />
                <p class="mt-2 text-xs text-slate-500">Birden fazla görsel seçmek için Ctrl/Cmd ile tıklayın.</p>
            </label>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-cyan-500 to-sky-500 px-8 py-4 text-sm font-semibold text-white shadow-xl shadow-cyan-500/30 transition hover:from-cyan-600 hover:to-sky-600">
                    <span class="text-lg">💾</span>
                    Kaydet
                </button>
            </div>
        </form>
    </div>
</body>
</html>
