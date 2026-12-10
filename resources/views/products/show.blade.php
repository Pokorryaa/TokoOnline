@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="mx-auto w-full max-w-[1240px] px-4 sm:px-6">
        <nav class="my-6 flex flex-wrap items-center gap-2 text-[0.78rem] text-muted" aria-label="Breadcrumb">
            <a class="transition hover:text-primary" href="{{ route('home') }}">Katalog</a>
            <span>/</span>
            @if($product->category)
                <a class="transition hover:text-primary" href="{{ route('home', ['kategori' => $product->category->slug]) }}">{{ $product->category->name }}</a>
                <span>/</span>
            @endif
            <strong class="font-semibold text-ink">{{ $product->name }}</strong>
        </nav>

        <div class="grid items-start gap-6 lg:grid-cols-[1.05fr_1fr] lg:gap-9">
            <div class="aspect-[4/3] overflow-hidden rounded-[28px] border border-line/90 bg-gradient-to-br from-[#f3f2ff] to-[#fff5f1] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <img class="size-full object-cover p-3" src="{{ $product->image_url }}" alt="{{ $product->name }}">
            </div>

            <div class="pt-2">
                <span class="inline-flex w-fit rounded-full bg-primary-soft px-2 py-1 text-[0.6rem] font-bold uppercase tracking-[0.07em] text-primary">{{ $product->category?->name ?? 'Umum' }}</span>
                <h1 class="mb-3.5 mt-1.5 text-[clamp(1.6rem,3vw,2.2rem)] font-extrabold tracking-tight">{{ $product->name }}</h1>

                <div class="mb-4 flex flex-wrap items-center gap-3.5">
                    <strong class="bg-gradient-to-r from-primary to-accent bg-clip-text text-[1.85rem] font-extrabold text-transparent">{{ rupiah($product->price) }}</strong>
                    @if($product->stock > 0)
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[0.72rem] font-bold text-emerald-700">Stok tersedia: {{ $product->stock }}</span>
                    @else
                        <span class="rounded-full bg-red-100 px-2.5 py-1 text-[0.72rem] font-bold text-red-700">Stok habis</span>
                    @endif
                </div>

                <p class="text-[0.94rem] leading-[1.75] text-slate-600">{!! nl2br(e($product->description)) !!}</p>

                <div class="my-5 flex flex-col gap-1.5 rounded-2xl border border-line bg-white/70 p-4 text-[0.82rem] text-slate-600">
                    <span>🚚 Gratis ongkir untuk pembelian min. Rp 300.000</span>
                    <span>🔒 Pembayaran diverifikasi admin</span>
                    <span>📦 Pesanan dapat dipantau sampai selesai</span>
                </div>

                @if($product->stock > 0)
                    <form method="post" action="{{ route('cart.add') }}" class="mt-5 flex flex-wrap items-center gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="inline-flex overflow-hidden rounded-full border border-line bg-white" aria-label="Jumlah">
                            <button class="h-[42px] w-[38px] cursor-pointer border-0 bg-[#f7f7fb] text-lg text-slate-600 transition hover:bg-slate-100" type="button" data-qty-minus aria-label="Kurangi jumlah">−</button>
                            <input class="h-[42px] w-[52px] border-0 text-center font-bold outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" type="number" name="qty" value="1" min="1" max="{{ $product->stock }}" data-qty-input aria-label="Jumlah produk">
                            <button class="h-[42px] w-[38px] cursor-pointer border-0 bg-[#f7f7fb] text-lg text-slate-600 transition hover:bg-slate-100" type="button" data-qty-plus aria-label="Tambah jumlah">+</button>
                        </div>

                        <button class="inline-flex cursor-pointer items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-5 py-3 text-base font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" type="submit">Tambah ke Keranjang</button>
                    </form>
                @else
                    <button class="mt-5 inline-flex cursor-not-allowed items-center justify-center rounded-full bg-slate-200 px-5 py-3 text-base font-bold text-slate-400" type="button" disabled>Stok Habis</button>
                @endif

                <div class="mt-5 flex gap-2 text-[0.8rem] text-muted">
                    <span>Butuh bantuan?</span>
                    <a class="font-semibold text-primary hover:underline" href="{{ route('cart.index') }}">Lihat keranjang</a>
                </div>
            </div>
        </div>

        @if($relatedProducts->isNotEmpty())
            <section class="py-10 sm:py-12">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-5">
                    <div>
                        <span class="inline-block rounded-full bg-primary-soft px-3 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.12em] text-primary">Rekomendasi</span>
                        <h2 class="mb-1 mt-2 text-[clamp(1.6rem,2.5vw,2.05rem)] font-extrabold tracking-tight">Produk serupa</h2>
                    </div>
                    @if($product->category)
                        <a class="text-[0.85rem] font-semibold text-primary hover:underline" href="{{ route('home', ['kategori' => $product->category->slug]) }}">Lihat semua →</a>
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                    @foreach($relatedProducts as $related)
                        <article class="group flex flex-col overflow-hidden rounded-3xl border border-line/90 bg-white shadow-sm transition duration-200 hover:-translate-y-1.5 hover:border-primary/20 hover:shadow-[0_34px_60px_-32px_rgba(13,18,32,0.32)]">
                            <a class="relative block aspect-[4/3] overflow-hidden bg-gradient-to-br from-[#f3f2ff] to-[#fff5f1]" href="{{ route('products.show', $related) }}">
                                <img class="size-full object-cover p-2 transition duration-300 group-hover:scale-105" src="{{ $related->image_url }}" alt="{{ $related->name }}" loading="lazy">
                            </a>
                            <div class="flex flex-1 flex-col gap-1.5 p-3.5 sm:p-4">
                                <h3 class="text-[0.98rem] font-bold leading-tight tracking-tight"><a class="transition hover:text-primary" href="{{ route('products.show', $related) }}">{{ $related->name }}</a></h3>
                                <div class="mt-3 flex items-center justify-between gap-2 border-t border-dashed border-line pt-3">
                                    <strong class="text-base font-extrabold tracking-tight sm:text-[1.08rem]">{{ rupiah($related->price) }}</strong>
                                    <a class="inline-flex items-center justify-center rounded-full border border-line bg-white/80 px-3.5 py-2 text-[0.82rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('products.show', $related) }}">Lihat</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
