@php
    $adminUser = auth()->user();
    $section = request()->routeIs('admin.products.*')
        ? 'products'
        : (request()->routeIs('admin.categories.*')
            ? 'categories'
            : (request()->routeIs('admin.orders.*') ? 'orders' : 'dashboard'));
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') &middot; Admin {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f5fa] font-sans text-[15px] leading-relaxed text-ink antialiased">
<div class="flex min-h-screen">
    <aside data-admin-sidebar class="fixed inset-y-0 left-0 z-50 flex hidden w-[250px] flex-col overflow-y-auto border-r border-white/5 bg-gradient-to-b from-ink to-[#11162a] px-4 py-5 text-slate-300 lg:flex" aria-label="Menu admin">
        <a class="mb-2.5 inline-flex items-center gap-2.5 text-[1.05rem] font-extrabold tracking-tight text-white" href="{{ route('admin.dashboard') }}">
            <span class="grid size-10 shrink-0 place-items-center rounded-[14px] bg-gradient-to-br from-primary via-violet-500 to-accent text-white shadow-[0_14px_26px_-12px_rgba(91,75,255,0.7)]" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 8h12l1 12H5L6 8Z"></path>
                    <path d="M9 8V6a3 3 0 0 1 6 0v2"></path>
                </svg>
            </span>
            <span>Toko<span class="text-[#5eead4]">Kita</span></span>
        </a>
        <span class="mb-5 w-fit rounded-full border border-[#c7c2ff]/20 bg-[#c7c2ff]/10 px-2 py-1 text-[0.63rem] uppercase tracking-[0.1em] text-[#c7c2ff]">Panel Admin</span>

        <nav class="flex flex-col gap-1">
            <a class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $section === 'dashboard' ? 'bg-gradient-to-br from-primary to-[#7c5cff] text-white shadow-[0_14px_26px_-16px_rgba(91,75,255,0.9)]' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}" href="{{ route('admin.dashboard') }}">
                <span class="w-[18px] text-center text-[0.88rem]">▦</span> Dashboard
            </a>
            <a class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $section === 'products' ? 'bg-gradient-to-br from-primary to-[#7c5cff] text-white shadow-[0_14px_26px_-16px_rgba(91,75,255,0.9)]' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}" href="{{ route('admin.products.index') }}">
                <span class="w-[18px] text-center text-[0.88rem]">◫</span> Produk
            </a>
            <a class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $section === 'categories' ? 'bg-gradient-to-br from-primary to-[#7c5cff] text-white shadow-[0_14px_26px_-16px_rgba(91,75,255,0.9)]' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}" href="{{ route('admin.categories.index') }}">
                <span class="w-[18px] text-center text-[0.88rem]">▤</span> Kategori
            </a>
            <a class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $section === 'orders' ? 'bg-gradient-to-br from-primary to-[#7c5cff] text-white shadow-[0_14px_26px_-16px_rgba(91,75,255,0.9)]' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}" href="{{ route('admin.orders.index') }}">
                <span class="w-[18px] text-center text-[0.88rem]">▥</span> Pesanan
            </a>
        </nav>

        <div class="mt-auto flex flex-col gap-2 border-t border-white/10 pt-5 text-sm">
            <a class="text-left text-slate-400 transition hover:text-white" href="{{ route('home') }}">← Lihat Toko</a>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="cursor-pointer border-0 bg-none p-0 text-left text-sm text-slate-400 transition hover:text-white">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="min-w-0 flex-1 lg:ml-[250px]">
        <header class="sticky top-0 z-30 flex items-center gap-4 border-b border-line/80 bg-white/80 px-5 py-3.5 backdrop-blur-xl sm:px-7">
            <button class="flex size-9 shrink-0 flex-col justify-center gap-1 rounded-xl border border-line bg-white/70 px-2.5 lg:hidden" type="button" data-admin-toggle aria-label="Buka menu admin">
                <span class="block h-0.5 rounded bg-ink"></span><span class="block h-0.5 rounded bg-ink"></span><span class="block h-0.5 rounded bg-ink"></span>
            </button>
            <div class="flex-1">
                <span class="text-[0.66rem] font-bold uppercase tracking-[0.1em] text-muted">TokoKita Admin</span>
                <h1 class="m-0 text-[1.3rem] font-extrabold tracking-tight">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="grid size-9 place-items-center rounded-full bg-primary-soft text-xs font-bold text-primary">{{ initials($adminUser->name ?? 'Admin') }}</span>
                <div class="hidden sm:block">
                    <strong class="block text-sm leading-tight">{{ $adminUser->name ?? 'Admin' }}</strong>
                    <small class="text-[0.68rem] text-muted">Administrator</small>
                </div>
            </div>
        </header>

        <div class="max-w-[1400px] px-5 pb-12 pt-6 sm:px-7">
            @include('partials.admin-flash')
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
