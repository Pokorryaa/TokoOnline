@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="mx-auto w-full max-w-[1240px] px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-5">
            <div>
                <span class="inline-block rounded-full bg-primary-soft px-3 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.12em] text-primary">Checkout</span>
                <h1 class="mb-1 mt-2 text-[1.85rem] font-extrabold tracking-tight">Selesaikan pesanan</h1>
                <p class="m-0 text-[0.86rem] text-muted">Isi data pengiriman dan pilih metode pembayaran.</p>
            </div>
            <a class="inline-flex items-center justify-center rounded-full border border-line bg-white/80 px-4 py-2.5 text-sm font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('cart.index') }}">← Kembali ke keranjang</a>
        </div>

        @if($errors->any())
            <div class="mb-4 flex items-start gap-2.5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <span class="grid size-[22px] shrink-0 place-items-center rounded-full bg-black/5 text-[0.72rem] font-bold">!</span>
                <div>
                    <strong class="font-bold">Periksa kembali data berikut:</strong>
                    <ul class="mt-1.5 list-disc pl-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="post" action="{{ route('checkout.store') }}" class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
            @csrf

            <div class="flex flex-col gap-5">
                <section class="rounded-3xl border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                    <div class="mb-4 flex items-start gap-3">
                        <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">1</span>
                        <div>
                            <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Data pengiriman</h2>
                            <p class="m-0 text-[0.8rem] text-muted">Pastikan nama dan alamat sudah benar.</p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[0.8rem] font-semibold text-slate-700" for="recipient_name">Nama penerima <span class="text-red-600">*</span></label>
                            <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="text" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" maxlength="100" required>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-[0.8rem] font-semibold text-slate-700" for="phone">Nomor telepon <span class="text-red-600">*</span></label>
                            <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" maxlength="20" required>
                        </div>

                        <div class="flex flex-col gap-1.5 sm:col-span-2">
                            <label class="text-[0.8rem] font-semibold text-slate-700" for="address">Alamat lengkap <span class="text-red-600">*</span></label>
                            <textarea class="w-full resize-y rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" id="address" name="address" rows="4" maxlength="500" placeholder="Jalan, nomor rumah, kelurahan, kecamatan, kota, kode pos" required>{{ old('address', $user->address) }}</textarea>
                        </div>

                        <div class="flex flex-col gap-1.5 sm:col-span-2">
                            <label class="text-[0.8rem] font-semibold text-slate-700" for="notes">Catatan pesanan <span class="font-normal text-muted">(opsional)</span></label>
                            <textarea class="w-full resize-y rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" id="notes" name="notes" rows="3" maxlength="500" placeholder="Contoh: titip di pos keamanan, warna favorit, dll.">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </section>

                <section class="rounded-3xl border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                    <div class="mb-4 flex items-start gap-3">
                        <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">2</span>
                        <div>
                            <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Metode pembayaran</h2>
                            <p class="m-0 text-[0.8rem] text-muted">Pilih salah satu metode yang tersedia.</p>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-3">
                        @foreach(config('shop.payment_methods') as $value => $label)
                            <label class="relative cursor-pointer">
                                <input class="peer absolute opacity-0" type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'transfer_bca') === $value)>
                                <span class="flex h-full items-start gap-2.5 rounded-2xl border-[1.5px] border-line p-3.5 transition peer-checked:border-primary peer-checked:bg-primary-soft peer-checked:ring-4 peer-checked:ring-primary/10">
                                    <span class="text-[1.15rem]">{{ $value === 'qris' ? '▦' : '🏦' }}</span>
                                    <span>
                                        <strong class="block text-[0.86rem] font-bold">{{ $label }}</strong>
                                        <small class="mt-0.5 block text-[0.72rem] leading-snug text-muted">
                                            @if($value === 'qris')
                                                Bayar dengan e-wallet atau mobile banking.
                                            @else
                                                Transfer manual, lalu unggah bukti pembayaran.
                                            @endif
                                        </small>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </section>
            </div>

            <aside class="rounded-3xl border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)] lg:sticky lg:top-[92px]">
                <h3 class="mb-3.5 text-[1.08rem] font-extrabold">Ringkasan pesanan</h3>

                <div class="mb-1.5 flex max-h-[280px] flex-col gap-2.5 overflow-auto border-b border-[#f1f5f9] pb-3">
                    @foreach($items as $item)
                        <div class="grid grid-cols-[44px_minmax(0,1fr)_auto] items-center gap-2.5">
                            <img class="size-11 rounded-lg border border-line object-cover" src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">
                            <div>
                                <strong class="block text-[0.78rem] leading-tight">{{ $item->product->name }}</strong>
                                <small class="text-[0.7rem] text-muted">{{ $item->qty }} × {{ rupiah($item->product->price) }}</small>
                            </div>
                            <span class="text-[0.78rem] font-semibold">{{ rupiah($item->subtotal) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between gap-3.5 py-1.5 text-[0.87rem] text-slate-600">
                    <span>Subtotal</span>
                    <strong class="font-bold text-ink">{{ rupiah($subtotal) }}</strong>
                </div>
                <div class="flex justify-between gap-3.5 py-1.5 text-[0.87rem] text-slate-600">
                    <span>Ongkos kirim</span>
                    <strong class="font-bold text-ink">{{ $shipping > 0 ? rupiah($shipping) : 'Gratis' }}</strong>
                </div>
                <div class="mt-2.5 flex items-center justify-between border-t border-line py-3.5 font-bold">
                    <span>Total bayar</span>
                    <strong class="text-[1.28rem] text-primary">{{ rupiah($total) }}</strong>
                </div>

                <button class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-5 py-3 text-base font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" type="submit">Buat Pesanan</button>
                <p class="mt-2.5 text-center text-[0.7rem] text-muted">Dengan membuat pesanan, kamu akan diarahkan ke halaman konfirmasi pembayaran.</p>
            </aside>
        </form>
    </div>
@endsection
