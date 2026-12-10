@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3.5">
        <form method="get" action="{{ route('admin.products.index') }}" class="flex flex-1 flex-wrap items-center gap-2">
            <div class="relative flex max-w-[360px] flex-1 items-center">
                <svg class="absolute left-[11px] text-muted" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-3.2-3.2"></path>
                </svg>
                <input class="w-full rounded-lg border border-line bg-white py-2.5 pl-9 pr-3 text-[0.83rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="search" name="q" value="{{ $q }}" placeholder="Cari nama produk...">
            </div>

            <select class="rounded-lg border border-line bg-white px-3 py-2.5 text-[0.83rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" name="kategori">
                <option value="0">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryFilter === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button class="inline-flex cursor-pointer items-center justify-center rounded-full border border-line bg-white/80 px-3.5 py-2 text-[0.82rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" type="submit">Filter</button>
            @if($q !== '' || $categoryFilter > 0)
                <a class="inline-flex items-center justify-center rounded-full border-0 bg-transparent px-3 py-2 text-sm font-bold text-muted transition hover:bg-primary/5 hover:text-primary" href="{{ route('admin.products.index') }}">Reset</a>
            @endif
        </form>

        <a class="inline-flex items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>
    </div>

    <section class="rounded-[22px] border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
        <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
            <div class="flex items-start gap-3">
                <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">◫</span>
                <div>
                    <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Daftar produk</h2>
                    <p class="m-0 text-[0.8rem] text-muted">{{ $products->count() }} produk ditampilkan.</p>
                </div>
            </div>
        </div>

        @if($products->isEmpty())
            <div class="my-5 rounded-[28px] border border-dashed border-line bg-white/80 px-5 py-9 text-center">
                <span class="mb-2.5 block text-[2.4rem]">📦</span>
                <h3 class="text-xl font-extrabold">Belum ada produk</h3>
                <p class="mb-4 text-muted">Tambahkan produk pertamamu untuk mulai berjualan.</p>
                <a class="inline-flex items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>
            </div>
        @else
            <div class="overflow-x-auto rounded-2xl border border-line">
                <table class="w-full min-w-[560px] border-collapse bg-white text-[0.84rem]">
                    <thead>
                        <tr>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Produk</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Kategori</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Harga</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Stok</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Status</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-right text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr class="transition hover:bg-[#fcfdfe]">
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
                                    <div class="flex min-w-[180px] items-center gap-2.5">
                                        <img class="size-[42px] shrink-0 rounded-lg border border-line object-cover" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                        <div>
                                            <strong class="font-bold">{{ $product->name }}</strong>
                                            <small class="block text-[0.7rem] font-normal text-muted">{{ $product->slug }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ $product->category?->name ?? '-' }}</td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ rupiah($product->price) }}</td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
                                    <span class="{{ $product->stock <= 5 ? 'font-bold text-red-600' : '' }}">{{ $product->stock }}</span>
                                </td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
                                    @if($product->is_active)
                                        <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-[0.71rem] font-bold text-green-700">Tampil</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-1 text-[0.71rem] font-bold text-red-700">Disembunyikan</span>
                                    @endif
                                </td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <a class="inline-flex items-center justify-center rounded-lg border border-line bg-white px-2.5 py-1.5 text-[0.76rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('admin.products.edit', $product) }}">Edit</a>

                                        <form method="post" action="{{ route('admin.products.toggle', $product) }}" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button class="inline-flex cursor-pointer items-center justify-center rounded-lg border-0 bg-transparent px-2.5 py-1.5 text-[0.76rem] font-bold text-muted transition hover:bg-primary/5 hover:text-primary" type="submit">
                                                {{ $product->is_active ? 'Sembunyikan' : 'Tampilkan' }}
                                            </button>
                                        </form>

                                        <form method="post" action="{{ route('admin.products.destroy', $product) }}" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button class="inline-flex cursor-pointer items-center justify-center rounded-full border border-red-200 bg-red-50 px-2.5 py-1.5 text-[0.76rem] font-bold text-red-600 transition hover:bg-red-100" type="submit" data-confirm="Hapus produk ini? Tindakan ini tidak dapat dibatalkan.">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
