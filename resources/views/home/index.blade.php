@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
    @php
        $filterUrl = function (array $overrides) use ($q, $categorySlug, $sort) {
            $params = array_filter(array_merge([
                'q' => $q,
                'kategori' => $categorySlug,
                'sort' => $sort,
            ], $overrides), fn ($value) => $value !== '' && $value !== null);

            return route('home', $params);
        };
    @endphp

    <section class="mx-auto w-full max-w-[1240px] px-4 sm:px-6">
        <div class="relative mt-7 grid gap-8 overflow-hidden rounded-[34px] border border-white/90 bg-gradient-to-br from-white via-[#f4f3ff] to-[#fff7f3] p-7 shadow-[0_46px_90px_-46px_rgba(13,18,32,0.32)] sm:p-10 lg:grid-cols-[1.22fr_0.78fr] lg:p-14">
            <div class="relative z-10 max-w-[700px]">
                <span class="inline-block rounded-full border border-primary/20 bg-primary/10 px-3 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.12em] text-primary">Kurasi produk harian</span>
                <h1 class="mb-4 mt-4 text-[clamp(2.2rem,4vw,3.25rem)] font-extrabold leading-[1.08] tracking-[-0.045em]">Belanja lebih <span class="bg-gradient-to-r from-primary via-violet-500 to-accent bg-clip-text text-transparent">mudah</span>,<br>tampil lebih <span class="bg-gradient-to-r from-primary via-violet-500 to-accent bg-clip-text text-transparent">percaya diri</span>.</h1>
                <p class="max-w-[545px] text-base leading-relaxed text-muted">Produk pilihan, pembayaran aman, dan status pesanan yang transparan. Semua kebutuhan harianmu dalam satu tempat.</p>

                <form class="mt-6 flex max-w-[540px] flex-wrap items-center gap-2 rounded-[22px] border border-white/90 bg-white p-2 shadow-[0_22px_44px_-28px_rgba(13,18,32,0.4)] sm:rounded-full sm:p-1.5 sm:pl-4" method="get" action="{{ route('home') }}">
                    <svg class="ml-1 shrink-0 text-primary" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <path d="m20 20-3.2-3.2"></path>
                    </svg>
                    <input class="min-w-0 flex-1 bg-transparent px-2 py-2.5 text-sm outline-none placeholder:text-slate-400" type="search" name="q" value="{{ $q }}" placeholder="Cari kopi, kaos, headphone..." aria-label="Cari produk">
                    @if($categorySlug !== '')
                        <input type="hidden" name="kategori" value="{{ $categorySlug }}">
                    @endif
                    @if($sort !== 'terbaru')
                        <input type="hidden" name="sort" value="{{ $sort }}">
                    @endif
                    <button class="w-full cursor-pointer rounded-full bg-gradient-to-br from-primary to-accent px-5 py-2.5 text-sm font-bold text-white shadow-[0_12px_22px_-12px_rgba(91,75,255,0.7)] transition hover:from-primary-dark hover:to-accent-dark sm:w-auto" type="submit">Cari produk</button>
                </form>

                <div class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-[0.78rem] text-muted">
                    <span><b class="font-extrabold text-primary">✓</b> Gratis ongkir min. Rp 300rb</span>
                    <span><b class="font-extrabold text-primary">✓</b> Pembayaran aman</span>
                    <span><b class="font-extrabold text-primary">✓</b> Status pesanan transparan</span>
                </div>
            </div>

            <div class="relative hidden min-h-[320px] place-items-center lg:grid" aria-hidden="true">
                <div class="pointer-events-none absolute -right-5 -top-7 size-[330px] rounded-full bg-primary/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-5 -left-2.5 size-[220px] rounded-full bg-accent/30 blur-3xl"></div>
                <div class="relative z-10 w-[min(345px,100%)] rotate-[-3deg] rounded-3xl border border-white/95 bg-white/90 p-[18px] shadow-[0_34px_70px_-34px_rgba(13,18,32,0.42)] backdrop-blur">
                    <div class="mb-3.5 flex items-center gap-2">
                        <span class="size-2 rounded-full bg-green-500"></span>
                        <span class="h-2 flex-1 rounded-full bg-slate-200"></span>
                        <span class="ml-auto rounded-full bg-emerald-50 px-2 py-1 text-[0.58rem] font-extrabold uppercase tracking-[0.08em] text-emerald-600">Live</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-2xl border border-line bg-[#f7f7fb] p-3">
                        <img class="size-[54px] shrink-0 rounded-[14px] border border-line bg-white object-contain p-1.5" src="{{ asset('assets/img/headphone.svg') }}" alt="">
                        <div class="min-w-0">
                            <strong class="block truncate text-[0.82rem]">Headphone Wireless</strong>
                            <small class="block truncate text-[0.68rem] text-muted">Pesanan #ORD-2026 &middot; Sedang dikirim</small>
                        </div>
                        <span class="ml-auto whitespace-nowrap text-[0.72rem] font-extrabold text-primary">Rp 350rb</span>
                    </div>
                    <div class="mb-3.5 mt-3.5 flex justify-between text-[0.66rem] font-bold text-slate-400">
                        <span class="text-primary">Pilih</span>
                        <span class="text-primary">Bayar</span>
                        <span class="text-accent">Kirim</span>
                        <span>Terima</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-dashed border-line pt-3 text-[0.78rem] text-muted">
                        <span>Total belanja</span>
                        <strong class="text-[1.05rem] font-extrabold text-ink">Rp 245.000</strong>
                    </div>
                </div>
                <div class="absolute right-0 top-2 z-20 flex animate-bounce flex-col items-start rounded-2xl border border-white/95 bg-white/90 px-3.5 py-2.5 shadow-[0_22px_44px_-24px_rgba(13,18,32,0.36)] backdrop-blur [animation-duration:5.5s]">
                    <strong class="text-[1.1rem] leading-none">4.9</strong>
                    <span class="text-[0.6rem] text-muted">Rating pelanggan</span>
                </div>
                <div class="absolute -left-1 bottom-0 z-20 flex items-center gap-2.5 rounded-2xl border border-white/95 bg-white/90 px-3.5 py-3 shadow-[0_22px_44px_-24px_rgba(13,18,32,0.36)] backdrop-blur [animation-delay:-2.7s] [animation-duration:5.5s]">
                    <span class="grid size-9 place-items-center rounded-xl bg-accent-soft text-base">🚚</span>
                    <div>
                        <strong class="block text-[0.72rem]">Gratis ongkir</strong>
                        <small class="text-[0.61rem] text-muted">Min. Rp 300rb</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-x-0 rounded-3xl border border-line/90 bg-white/80 px-4 py-2 shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)] backdrop-blur sm:grid-cols-2 sm:py-4 lg:grid-cols-4">
            <div class="flex items-center gap-3 border-t border-line px-1 py-3 first:border-t-0 sm:border-l sm:border-t-0 sm:border-line sm:px-4 sm:first:border-l-0">
                <span class="grid size-[42px] shrink-0 place-items-center rounded-[14px] bg-primary-soft text-lg">🚚</span>
                <div><strong class="block text-[0.79rem] tracking-tight">Pengiriman cepat</strong><small class="text-[0.69rem] text-muted">Diproses di hari yang sama</small></div>
            </div>
            <div class="flex items-center gap-3 border-t border-line px-1 py-3 sm:border-l sm:border-line sm:px-4">
                <span class="grid size-[42px] shrink-0 place-items-center rounded-[14px] bg-primary-soft text-lg">🔒</span>
                <div><strong class="block text-[0.79rem] tracking-tight">Pembayaran aman</strong><small class="text-[0.69rem] text-muted">Diverifikasi manual oleh admin</small></div>
            </div>
            <div class="flex items-center gap-3 border-t border-line px-1 py-3 sm:border-t-0 sm:px-4 lg:border-l lg:border-line">
                <span class="grid size-[42px] shrink-0 place-items-center rounded-[14px] bg-primary-soft text-lg">↩️</span>
                <div><strong class="block text-[0.79rem] tracking-tight">Mudah dibatalkan</strong><small class="text-[0.69rem] text-muted">Sebelum pesanan diproses</small></div>
            </div>
            <div class="flex items-center gap-3 border-t border-line px-1 py-3 sm:border-l sm:border-t-0 sm:border-line sm:px-4">
                <span class="grid size-[42px] shrink-0 place-items-center rounded-[14px] bg-primary-soft text-lg">💬</span>
                <div><strong class="block text-[0.79rem] tracking-tight">Bantuan responsif</strong><small class="text-[0.69rem] text-muted">Senin–Sabtu, 08.00–20.00</small></div>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-[1240px] px-4 py-10 sm:px-6 sm:py-12" id="katalog">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-5 sm:items-end">
            <div>
                <span class="inline-block rounded-full bg-primary-soft px-3 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.12em] text-primary">Katalog</span>
                <h2 class="mb-1 mt-2 text-[clamp(1.6rem,2.5vw,2.05rem)] font-extrabold tracking-tight">Produk pilihan</h2>
                <p class="m-0 text-[0.86rem] text-muted">{{ $products->count() }} produk ditemukan{{ $q !== '' ? ' untuk “' . $q . '”' : '' }}.</p>
            </div>
            <div class="flex flex-col items-start gap-2.5 sm:items-end">
                <div class="flex flex-wrap justify-start gap-1.5 sm:justify-end">
                    <a class="rounded-full border px-3.5 py-2 text-[0.78rem] font-semibold transition {{ $categorySlug === '' ? 'border-ink bg-ink text-white shadow-[0_12px_22px_-14px_rgba(13,18,32,0.7)]' : 'border-line/90 bg-white/80 text-slate-600 hover:border-primary/35 hover:text-primary' }}" href="{{ $filterUrl(['kategori' => '']) }}">Semua</a>
                    @foreach($categories as $category)
                        <a class="rounded-full border px-3.5 py-2 text-[0.78rem] font-semibold transition {{ $categorySlug === $category->slug ? 'border-ink bg-ink text-white shadow-[0_12px_22px_-14px_rgba(13,18,32,0.7)]' : 'border-line/90 bg-white/80 text-slate-600 hover:border-primary/35 hover:text-primary' }}" href="{{ $filterUrl(['kategori' => $category->slug]) }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                <form method="get" action="{{ route('home') }}" class="flex items-center gap-2 text-[0.79rem] text-muted">
                    @if($q !== '')
                        <input type="hidden" name="q" value="{{ $q }}">
                    @endif
                    @if($categorySlug !== '')
                        <input type="hidden" name="kategori" value="{{ $categorySlug }}">
                    @endif
                    <label for="sort">Urutkan</label>
                    <select class="rounded-full border border-line bg-white/85 px-3.5 py-2 text-[0.79rem] outline-none focus:border-primary focus:ring-4 focus:ring-primary/10" name="sort" id="sort" data-auto-submit>
                        <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                        <option value="termurah" @selected($sort === 'termurah')>Harga terendah</option>
                        <option value="termahal" @selected($sort === 'termahal')>Harga tertinggi</option>
                        <option value="nama" @selected($sort === 'nama')>Nama A-Z</option>
                    </select>
                </form>
            </div>
        </div>

        @if($products->isEmpty())
            <div class="my-5 rounded-[28px] border border-dashed border-line bg-white/80 px-6 py-14 text-center shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <span class="mb-2.5 block text-[2.4rem]">🔍</span>
                <h3 class="text-xl font-extrabold">Produk tidak ditemukan</h3>
                <p class="mb-4 text-muted">Coba kata kunci lain atau lihat seluruh katalog kami.</p>
                <a class="inline-flex items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" href="{{ route('home') }}">Lihat Semua Produk</a>
            </div>
        @else
            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </section>
@endsection
