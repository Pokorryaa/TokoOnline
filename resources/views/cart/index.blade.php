@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
    <div class="mx-auto w-full max-w-[1240px] px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-5">
            <div>
                <span class="inline-block rounded-full bg-primary-soft px-3 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.12em] text-primary">Keranjang</span>
                <h1 class="mb-1 mt-2 text-[1.85rem] font-extrabold tracking-tight">Keranjang belanja</h1>
                <p class="m-0 text-[0.86rem] text-muted">Periksa kembali produk dan jumlahnya sebelum checkout.</p>
            </div>
            <a class="inline-flex items-center justify-center rounded-full border border-line bg-white/80 px-4 py-2.5 text-sm font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('home') }}">← Lanjut belanja</a>
        </div>

        @if($items->isEmpty())
            <div class="my-5 rounded-[28px] border border-dashed border-line bg-white/80 px-6 py-14 text-center shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <span class="mb-2.5 block text-[2.4rem]">🛒</span>
                <h3 class="text-xl font-extrabold">Keranjangmu masih kosong</h3>
                <p class="mb-4 text-muted">Yuk pilih produk favoritmu terlebih dahulu.</p>
                <a class="inline-flex items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" href="{{ route('home') }}">Mulai Belanja</a>
            </div>
        @else
            <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
                <div class="overflow-hidden rounded-3xl border border-line/90 bg-white">
                    <div class="hidden grid-cols-[minmax(0,1fr)_110px_190px_120px_36px] gap-3.5 border-b border-line bg-[#fafafe] px-5 py-3.5 text-[0.72rem] font-bold uppercase tracking-[0.06em] text-muted md:grid">
                        <span>Produk</span>
                        <span>Harga</span>
                        <span>Jumlah</span>
                        <span>Subtotal</span>
                        <span></span>
                    </div>

                    @foreach($items as $item)
                        <div class="relative grid gap-3 border-b border-[#f0f1f6] p-4 md:grid-cols-[minmax(0,1fr)_110px_190px_120px_36px] md:items-center md:gap-3.5 md:px-5 md:py-4">
                            <div class="flex min-w-0 items-center gap-3 pr-9 md:pr-0">
                                <a href="{{ route('products.show', $item->product) }}">
                                    <img class="size-16 shrink-0 rounded-[14px] border border-line object-cover" src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">
                                </a>
                                <div>
                                    <a class="block text-[0.9rem] font-semibold leading-snug transition hover:text-primary" href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a>
                                    <small class="text-[0.73rem] text-muted">Stok tersedia: {{ $item->product->stock }}</small>
                                </div>
                            </div>

                            <div class="text-[0.88rem] text-slate-600">
                                {{ rupiah($item->product->price) }}
                            </div>

                            <div>
                                <form method="post" action="{{ route('cart.update', $item->product) }}" class="flex flex-col items-start gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <div class="inline-flex overflow-hidden rounded-full border border-line bg-white">
                                        <button class="h-[34px] w-[30px] cursor-pointer border-0 bg-[#f7f7fb] text-base text-slate-600 transition hover:bg-slate-100" type="button" data-qty-minus aria-label="Kurangi">−</button>
                                        <input class="h-[34px] w-[44px] border-0 text-center text-sm font-bold outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" type="number" name="qty" value="{{ $item->qty }}" min="1" max="{{ $item->product->stock }}" data-qty-input aria-label="Jumlah {{ $item->product->name }}">
                                        <button class="h-[34px] w-[30px] cursor-pointer border-0 bg-[#f7f7fb] text-base text-slate-600 transition hover:bg-slate-100" type="button" data-qty-plus aria-label="Tambah">+</button>
                                    </div>
                                    <button class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-line bg-white px-2.5 py-1.5 text-[0.76rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" type="submit">Perbarui</button>
                                </form>
                            </div>

                            <div class="text-sm md:text-[0.94rem]">
                                <strong class="font-bold">{{ rupiah($item->subtotal) }}</strong>
                            </div>

                            <form class="absolute right-3.5 top-3.5 md:static" method="post" action="{{ route('cart.remove', $item->product) }}">
                                @csrf
                                @method('DELETE')
                                <button class="size-8 cursor-pointer rounded-[10px] border border-line bg-white text-lg leading-none text-muted transition hover:border-red-200 hover:bg-red-50 hover:text-red-600" type="submit" title="Hapus produk" aria-label="Hapus {{ $item->product->name }}" data-confirm="Hapus produk ini dari keranjang?">×</button>
                            </form>
                        </div>
                    @endforeach

                    <div class="bg-[#fcfdfe] px-5 py-3.5">
                        <form method="post" action="{{ route('cart.clear') }}">
                            @csrf
                            @method('DELETE')
                            <button class="inline-flex cursor-pointer items-center justify-center rounded-full border-0 bg-transparent px-3 py-2 text-sm font-bold text-muted transition hover:bg-primary/5 hover:text-primary" type="submit" data-confirm="Kosongkan seluruh keranjang belanja?">Kosongkan keranjang</button>
                        </form>
                    </div>
                </div>

                <aside class="rounded-3xl border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)] lg:sticky lg:top-[92px]">
                    <h3 class="mb-3.5 text-[1.08rem] font-extrabold">Ringkasan belanja</h3>

                    <div class="flex justify-between gap-3.5 py-1.5 text-[0.87rem] text-slate-600">
                        <span>Subtotal ({{ $items->sum('qty') }} item)</span>
                        <strong class="font-bold text-ink">{{ rupiah($subtotal) }}</strong>
                    </div>
                    <div class="flex justify-between gap-3.5 py-1.5 text-[0.87rem] text-slate-600">
                        <span>Ongkos kirim</span>
                        <strong class="font-bold text-ink">{{ $shipping > 0 ? rupiah($shipping) : 'Gratis' }}</strong>
                    </div>

                    @if($freeShippingGap > 0)
                        <div class="my-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2.5 text-[0.77rem] text-amber-800">
                            Tambah <strong>{{ rupiah($freeShippingGap) }}</strong> lagi untuk gratis ongkir.
                            <div class="mt-1.5 h-[7px] overflow-hidden rounded-full bg-amber-200"><span class="block h-full rounded-full bg-amber-500" style="width: {{ min(100, (int) round($subtotal / (int) config('shop.free_shipping_min') * 100)) }}%"></span></div>
                        </div>
                    @elseif($subtotal > 0)
                        <div class="my-2 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2.5 text-[0.77rem] text-emerald-700">🎉 Selamat! Pesananmu sudah gratis ongkir.</div>
                    @endif

                    <div class="mt-2.5 flex items-center justify-between border-t border-line py-3.5 font-bold">
                        <span>Total</span>
                        <strong class="text-[1.28rem] text-primary">{{ rupiah($total) }}</strong>
                    </div>

                    <a class="mt-1.5 inline-flex w-full items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-5 py-3 text-base font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" href="{{ route('checkout.index') }}">Checkout</a>

                    <ul class="mt-3.5 flex list-none flex-col gap-1.5 border-t border-[#f1f5f9] pt-3.5 text-[0.74rem] text-muted">
                        <li class="before:mr-1.5 before:text-primary before:content-['•']">Pembayaran melalui transfer bank atau QRIS.</li>
                        <li class="before:mr-1.5 before:text-primary before:content-['•']">Konfirmasi pembayaran dilakukan setelah checkout.</li>
                        <li class="before:mr-1.5 before:text-primary before:content-['•']">Admin akan memverifikasi pembayaranmu.</li>
                    </ul>
                </aside>
            </div>
        @endif
    </div>
@endsection
