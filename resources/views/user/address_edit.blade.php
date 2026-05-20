<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adres Düzenle - Bilgisayar Dükkanım</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.12), transparent 24%),
                        linear-gradient(180deg, #050816 0%, #090b16 100%);
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen text-white antialiased">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,rgba(56,189,248,0.08),transparent_24%),linear-gradient(180deg,#050816_0%,#090b16_100%)]">
        <header class="sticky top-0 z-30 border-b border-white/10 bg-slate-950/90 backdrop-blur-xl shadow-black/20">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-5 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <a href="/" class="inline-flex items-center transition hover:opacity-80"><img src="{{ asset('images/logo.png') }}" alt="Bilgisayar Dükkanım Logo" class="h-12 w-auto"></a>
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
                        <a href="{{ route('user.addresses.index') }}" class="block rounded-xl bg-cyan-500/10 px-4 py-3 text-sm font-semibold text-cyan-300">Adreslerim</a>
                        <a href="{{ route('user.payments') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-300 hover:bg-slate-900/80">Ödeme Yöntemleri</a>
                    </nav>
                </aside>

                <section class="space-y-6">
                    <div class="flex items-center justify-between gap-4">
                        <a href="{{ route('user.addresses.index') }}" class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-slate-900/50 px-4 py-2 text-sm font-semibold text-slate-300 transition hover:bg-slate-900/70">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                                <path d="M15 18l-6-6 6-6" />
                            </svg>
                            Geri Dön
                        </a>
                    </div>

                    <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
                        <h1 class="text-2xl font-semibold text-white">Adresi Düzenle</h1>
                        <p class="mt-2 text-sm text-slate-400">Mevcut teslimat adresinizi güncelleyin.</p>
                    </div>

                    @if ($errors->any())
                        <div class="rounded-[2rem] border border-red-500/30 bg-red-500/10 p-5 text-red-200 shadow-lg">
                            <p class="font-semibold">Lütfen aşağıdaki alanları kontrol edin:</p>
                            <ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-red-100">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('user.addresses.update', $address->id) }}" class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur-xl space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="type" class="text-sm font-semibold text-slate-300">Adres Türü</label>
                            @php $currentType = old('type', $address->type); @endphp
                            <select id="type" name="type" class="mt-1 w-full rounded-xl border border-cyan-500/30 bg-slate-900 px-4 py-3 text-sm text-white outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                                <option value="Ev Adresi" {{ $currentType === 'Ev Adresi' ? 'selected' : '' }}>Ev Adresi</option>
                                <option value="İş Adresi" {{ $currentType === 'İş Adresi' ? 'selected' : '' }}>İş Adresi</option>
                                <option value="Diğer" {{ $currentType === 'Diğer' ? 'selected' : '' }}>Diğer</option>
                            </select>
                        </div>

                        <div>
                            <label for="city" class="text-sm font-semibold text-slate-300">Şehir</label>
                            @php $currentCity = old('city', $address->city); @endphp
                            <div x-data="{
                                open: false,
                                search: @js($currentCity),
                                selectedCity: @js($currentCity),
                                cities: ['Adana', 'Adıyaman', 'Afyonkarahisar', 'Ağrı', 'Amasya', 'Ankara', 'Antalya', 'Artvin', 'Aydın', 'Balıkesir', 'Bilecik', 'Bingöl', 'Bitlis', 'Bolu', 'Burdur', 'Bursa', 'Çanakkale', 'Çankırı', 'Çorum', 'Denizli', 'Diyarbakır', 'Edirne', 'Elazığ', 'Erzincan', 'Erzurum', 'Eskişehir', 'Gaziantep', 'Giresun', 'Gümüşhane', 'Hakkari', 'Hatay', 'Isparta', 'Mersin', 'İstanbul', 'İzmir', 'Kars', 'Kastamonu', 'Kayseri', 'Kırklareli', 'Kırşehir', 'Kocaeli', 'Konya', 'Kütahya', 'Malatya', 'Manisa', 'Kahramanmaraş', 'Mardin', 'Muğla', 'Muş', 'Nevşehir', 'Niğde', 'Ordu', 'Rize', 'Sakarya', 'Samsun', 'Siirt', 'Sinop', 'Sivas', 'Tekirdağ', 'Tokat', 'Trabzon', 'Tunceli', 'Şanlıurfa', 'Uşak', 'Van', 'Yozgat', 'Zonguldak', 'Aksaray', 'Bayburt', 'Karaman', 'Kırıkkale', 'Batman', 'Şırnak', 'Bartın', 'Ardahan', 'Iğdır', 'Yalova', 'Karabük', 'Kilis', 'Osmaniye', 'Düzce'],
                                get filteredCities() {
                                    if (this.search === '' || this.search === this.selectedCity) return this.cities;
                                    return this.cities.filter(city => city.toLocaleLowerCase('tr-TR').includes(this.search.toLocaleLowerCase('tr-TR')));
                                }
                            }" class="relative w-full">
                                <input type="hidden" name="city" x-model="selectedCity" required>

                                <input
                                    type="text"
                                    x-model="search"
                                    @focus="open = true"
                                    @click.away="open = false; if(!cities.includes(search)) search = selectedCity"
                                    placeholder="Şehir ara veya seçin..."
                                    class="mt-1 w-full rounded-xl border border-cyan-500/30 bg-slate-900 px-4 py-3 text-sm text-white outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                                    autocomplete="off"
                                >

                                <ul
                                    x-show="open"
                                    x-cloak
                                    x-transition
                                    class="absolute z-[100] mt-1 max-h-60 w-full overflow-y-auto rounded-xl border border-cyan-500/30 bg-slate-900 py-1 shadow-2xl"
                                >
                                    <template x-for="city in filteredCities" :key="city">
                                        <li
                                            @click="selectedCity = city; search = city; open = false;"
                                            class="cursor-pointer px-4 py-2 text-sm text-slate-300 transition hover:bg-cyan-500/20 hover:text-white"
                                            x-text="city"
                                        ></li>
                                    </template>
                                    <li x-show="filteredCities.length === 0" class="px-4 py-2 text-sm text-slate-500">
                                        Sonuç bulunamadı...
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="text-sm font-semibold text-slate-300">Telefon</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone', $address->phone) }}" class="mt-1 w-full rounded-xl border border-cyan-500/30 bg-slate-900 px-4 py-3 text-sm text-white outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400" required />
                        </div>

                        <div>
                            <label for="full_address" class="text-sm font-semibold text-slate-300">Tam Adres</label>
                            <textarea id="full_address" name="full_address" rows="4" class="mt-1 w-full rounded-xl border border-cyan-500/30 bg-slate-900 px-4 py-3 text-sm text-white outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400" required>{{ old('full_address', $address->full_address) }}</textarea>
                        </div>

                        <div class="flex justify-end gap-4">
                            <a href="{{ route('user.addresses.index') }}" class="rounded-full border border-white/20 bg-slate-900/50 px-6 py-2 text-sm font-semibold text-slate-300 transition hover:bg-slate-900/70">İptal</a>
                            <button type="submit" class="rounded-full bg-cyan-500 px-6 py-2 text-sm font-bold text-slate-950 transition hover:bg-cyan-400">Güncelle</button>
                        </div>
                    </form>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
