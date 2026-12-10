@php
    $user = auth()->user();
    $cartCount = app(\App\Services\CartService::class)->count();
    $currentRoute = request()->route()?->getName();
    $isCatalogPage = in_array($currentRoute, ['home', 'products.show'], true);
    $isOrdersPage = in_array($currentRoute, ['orders.index', 'orders.show'], true);
@endphp

<div class="relative z-[41] bg-gradient-to-r from-ink via-[#191438] to-[#2a1748] text-white">
    <div class="mx-auto flex min-h-9 w-full max-w-[1240px] items-center gap-2.5 px-4 text-[0.74rem] sm:px-6">
        <span class="hidden rounded-full bg-gradient-to-br from-accent to-[#ff9a5a] px-2.5 py-0.5 text-[0.62rem] font-extrabold uppercase tracking-[0.08em] sm:inline">Promo</span>
        <span>Gratis ongkir untuk belanja minimal Rp 300.000</span>
        <span class="ml-auto hidden text-[0.7rem] text-white/55 lg:inline">Pembayaran aman &middot; Diverifikasi admin</span>
    </div>
</div>

<header class="sticky top-0 z-40 border-b border-line/80 bg-white/80 shadow-[0_18px_40px_-36px_rgba(13,18,32,0.5)] backdrop-blur-xl">
    <div class="relative mx-auto flex min-h-[72px] w-full max-w-[1240px] items-center gap-3 px-4 sm:px-6 lg:min-h-[78px] lg:gap-5">
        <a class="inline-flex shrink-0 items-center gap-2.5 text-[1.16rem] font-extrabold tracking-[-0.035em]" href="{{ route('home') }}">
            <span class="grid size-10 shrink-0 place-items-center rounded-[14px] bg-gradient-to-br from-primary via-violet-500 to-accent text-white shadow-[0_14px_26px_-12px_rgba(91,75,255,0.7)]" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 8h12l1 12H5L6 8Z"></path>
                    <path d="M9 8V6a3 3 0 0 1 6 0v2"></path>
                </svg>
            </span>
            <span class="hidden sm:inline">Toko<span class="text-primary">Kita</span></span>
        </a>

        <button class="flex size-9 shrink-0 flex-col justify-center gap-1 rounded-xl border border-line bg-white/70 px-2.5 lg:hidden" type="button" data-nav-toggle aria-label="Buka menu">
            <span class="block h-0.5 rounded bg-ink"></span><span class="block h-0.5 rounded bg-ink"></span><span class="block h-0.5 rounded bg-ink"></span>
        </button>

        <nav class="absolute inset-x-0 top-full hidden flex-col items-stretch gap-0.5 border-b border-line bg-white px-6 pb-4 pt-3 shadow-xl lg:static lg:flex lg:flex-row lg:items-center lg:gap-1 lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none" data-nav>
            <a class="rounded-full px-3.5 py-2.5 text-sm font-semibold transition {{ $isCatalogPage ? 'bg-ink text-white' : 'text-slate-600 hover:bg-primary/5 hover:text-primary' }}" href="{{ route('home') }}">Katalog</a>
            @auth
                <a class="rounded-full px-3.5 py-2.5 text-sm font-semibold transition {{ $isOrdersPage ? 'bg-ink text-white' : 'text-slate-600 hover:bg-primary/5 hover:text-primary' }}" href="{{ route('orders.index') }}">Pesanan Saya</a>
            @endauth
            @if($user?->isAdmin())
                <a class="rounded-full px-3.5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-primary/5 hover:text-primary" href="{{ route('admin.dashboard') }}">Panel Admin</a>
            @endif
        </nav>

        <div class="ml-auto flex items-center gap-1.5 sm:gap-2">
            <a class="relative inline-flex items-center gap-2 rounded-full bg-ink px-3 py-2.5 text-sm font-semibold text-white shadow-[0_12px_22px_-14px_rgba(13,18,32,0.8)] transition hover:-translate-y-0.5 hover:bg-[#1a2135]" href="{{ route('cart.index') }}" aria-label="Keranjang belanja">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="20" r="1.4"></circle>
                    <circle cx="18" cy="20" r="1.4"></circle>
                    <path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 2-1.6L21 8H6"></path>
                </svg>
                <span class="hidden sm:inline">Keranjang</span>
                @if($cartCount > 0)
                    <span class="absolute -right-1.5 -top-1.5 grid h-[19px] min-w-[19px] place-items-center rounded-full border-2 border-ink bg-accent px-1 text-[0.65rem] font-bold">{{ $cartCount }}</span>
                @endif
            </a>

            @auth
                <span class="hidden items-center gap-2 text-sm text-slate-600 sm:inline-flex" title="{{ $user->email }}">
                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-primary-soft text-xs font-bold text-primary">{{ initials($user->name) }}</span>
                    <span class="hidden md:inline">{{ explode(' ', trim($user->name))[0] }}</span>
                </span>
                <form action="{{ route('logout') }}" method="post" class="m-0">
                    @csrf
                    <button class="inline-flex cursor-pointer items-center justify-center rounded-full border-0 bg-transparent px-3 py-2 text-sm font-bold text-muted transition hover:bg-primary/5 hover:text-primary" type="submit">Keluar</button>
                </form>
            @else
                <a class="hidden items-center justify-center rounded-full border-0 bg-transparent px-3 py-2 text-sm font-bold text-muted transition hover:bg-primary/5 hover:text-primary sm:inline-flex" href="{{ route('login') }}">Masuk</a>
                <a class="inline-flex items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-3.5 py-2 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</header>
