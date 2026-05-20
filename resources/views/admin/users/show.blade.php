<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - {{ $user->name }} Detayları</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: radial-gradient(circle at top, rgba(168, 85, 247, 0.12), transparent 25%),
                        linear-gradient(180deg, #050816 0%, #090b16 100%);
        }
    </style>
</head>
<body class="min-h-screen text-white antialiased">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-8 rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.4em] text-purple-300/80">Kullanıcı Detayı</p>
                    <h1 class="mt-3 text-4xl font-semibold text-slate-100">{{ $user->name }}</h1>
                    <p class="mt-2 text-slate-400">Kullanıcı profili, adresleri ve sipariş geçmişi.</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-3 text-sm font-semibold text-white shadow-xl shadow-purple-500/20 transition hover:from-purple-600 hover:to-purple-700">
                    <span class="text-lg">⬅️</span>
                    Geri Dön
                </a>
            </div>
        </header>

        {{-- Section 1: User Info --}}
        <section class="mb-8 rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <div class="flex items-center gap-3 mb-6">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-500/10 text-purple-300">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-6 w-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-semibold text-white">Kullanıcı Bilgileri</h2>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Ad Soyad</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ $user->name }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Email</p>
                    <p class="mt-2 text-lg font-semibold text-white break-all">{{ $user->email }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Kullanıcı ID</p>
                    <p class="mt-2 text-lg font-semibold text-white">#{{ $user->id }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Rol</p>
                    <p class="mt-2">
                        @if($user->is_admin)
                            <span class="inline-flex items-center rounded-full bg-cyan-500/15 px-3 py-1 text-sm font-semibold text-cyan-300">Yönetici</span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-slate-500/15 px-3 py-1 text-sm font-semibold text-slate-300">Standart Kullanıcı</span>
                        @endif
                    </p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Kayıt Tarihi</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ $user->created_at?->format('d.m.Y H:i') }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-500">Email Doğrulandı</p>
                    <p class="mt-2 text-lg font-semibold {{ $user->email_verified_at ? 'text-green-300' : 'text-amber-300' }}">
                        {{ $user->email_verified_at ? 'Evet ('.$user->email_verified_at->format('d.m.Y').')' : 'Hayır' }}
                    </p>
                </div>
            </div>

            {{-- Addresses --}}
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
                    <span class="text-purple-300">📍</span>
                    Adresler ve İletişim ({{ $user->addresses->count() }})
                </h3>
                @forelse($user->addresses as $address)
                    <div class="mb-3 rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <span class="inline-flex items-center rounded-full bg-purple-500/15 px-3 py-1 text-xs font-semibold text-purple-200 uppercase tracking-wider">
                                    {{ $address->type ?? 'Adres' }}
                                </span>
                                <p class="mt-3 text-slate-100">{{ $address->full_address }}</p>
                                <div class="mt-2 flex flex-wrap gap-4 text-sm text-slate-400">
                                    @if($address->city)
                                        <span><span class="text-slate-500">Şehir:</span> {{ $address->city }}</span>
                                    @endif
                                    @if($address->phone)
                                        <span><span class="text-slate-500">Telefon:</span> {{ $address->phone }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-white/10 bg-slate-900/40 p-6 text-center text-slate-400">
                        Bu kullanıcının kayıtlı adresi yok.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Section 2: Order History --}}
        <section class="rounded-3xl border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
            <div class="flex items-center gap-3 mb-6">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-500/10 text-amber-300">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-6 w-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-semibold text-white">Sipariş Geçmişi ({{ $user->orders->count() }})</h2>
            </div>

            <div class="overflow-hidden rounded-2xl border border-white/10">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-white/10 text-left text-sm text-slate-300">
                        <thead class="bg-slate-900/80 text-slate-400">
                            <tr>
                                <th class="px-6 py-4 uppercase tracking-[0.2em]">Sipariş No</th>
                                <th class="px-6 py-4 uppercase tracking-[0.2em]">Tarih</th>
                                <th class="px-6 py-4 uppercase tracking-[0.2em]">Tutar</th>
                                <th class="px-6 py-4 uppercase tracking-[0.2em]">Durum</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10 bg-slate-950/40">
                            @forelse($user->orders as $order)
                                @php
                                    $statusStyles = [
                                        'Hazırlanıyor'      => 'bg-amber-500/15 text-amber-300',
                                        'Kargoya Verildi'   => 'bg-blue-500/15 text-blue-300',
                                        'Teslim Edildi'     => 'bg-green-500/15 text-green-300',
                                        'İptal Edildi'      => 'bg-red-500/15 text-red-300',
                                    ];
                                    $statusClass = $statusStyles[$order->status] ?? 'bg-slate-500/15 text-slate-300';
                                @endphp
                                <tr class="hover:bg-slate-900/40">
                                    <td class="px-6 py-4 font-semibold text-purple-300">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td class="px-6 py-4 text-slate-400">{{ $order->created_at?->format('d.m.Y H:i') }}</td>
                                    <td class="px-6 py-4 text-cyan-300 font-semibold">{{ number_format($order->total_price, 2, ',', '.') }} TL</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center rounded-full {{ $statusClass }} px-3 py-1 text-xs font-semibold">
                                            {{ $order->status ?? 'Bilinmiyor' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-slate-400">Bu kullanıcının siparişi bulunmuyor.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
