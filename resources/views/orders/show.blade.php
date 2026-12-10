@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
    <div class="mx-auto w-full max-w-[1240px] px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-5">
            <div>
                <span class="inline-block rounded-full bg-primary-soft px-3 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.12em] text-primary">Detail Pesanan</span>
                <h1 class="mb-1 mt-2 text-[1.85rem] font-extrabold tracking-tight">{{ $order->order_number }}</h1>
                <p class="m-0 text-[0.86rem] text-muted">Dibuat {{ tanggal($order->created_at) }} &middot; {{ payment_method_label($order->payment_method) }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                {!! status_badge($order->status) !!}
                <a class="inline-flex items-center justify-center rounded-full border border-line bg-white/80 px-4 py-2.5 text-sm font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('orders.index') }}">← Semua pesanan</a>
            </div>
        </div>

        @if($order->status === 'dibatalkan')
            <div class="mb-4 flex items-start gap-2.5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <span class="grid size-[22px] shrink-0 place-items-center rounded-full bg-black/5 text-[0.72rem] font-bold">!</span>
                <span>Pesanan ini telah dibatalkan. Stok produk sudah dikembalikan ke katalog.</span>
            </div>
        @else
            <div class="mb-5 flex gap-2 overflow-x-auto rounded-3xl border border-line/90 bg-white/80 px-4 py-4">
                @foreach($steps as $key => $label)
                    @php
                        $index = array_search($key, $stepKeys, true);
                        $stepClass = 'text-slate-400';
                        $dotClass = 'bg-slate-100 text-slate-400';

                        if ($currentStep !== false) {
                            if ($index < $currentStep) {
                                $stepClass = 'text-primary';
                                $dotClass = 'bg-primary-soft text-primary';
                            } elseif ($index === $currentStep) {
                                $stepClass = 'text-ink';
                                $dotClass = 'bg-gradient-to-br from-primary to-accent text-white ring-4 ring-primary-soft';
                            }
                        }
                    @endphp
                    <div class="flex min-w-[92px] flex-1 flex-col items-start gap-1.5 text-[0.72rem] font-semibold sm:min-w-[120px] sm:flex-row sm:items-center sm:gap-2 sm:text-[0.78rem] {{ $stepClass }}">
                        <span class="grid size-[26px] shrink-0 place-items-center rounded-full text-[0.72rem] {{ $dotClass }}">{{ ($currentStep !== false && $index < $currentStep) ? '✓' : $index + 1 }}</span>
                        <span>{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
            <div class="min-w-0">
                <section class="mb-5 rounded-3xl border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                    <div class="mb-4 flex items-start gap-3">
                        <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">📦</span>
                        <div>
                            <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Produk pesanan</h2>
                            <p class="m-0 text-[0.8rem] text-muted">{{ $order->items->count() }} jenis produk</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-2xl border border-line">
                        <table class="w-full min-w-[560px] border-collapse bg-white text-[0.84rem]">
                            <thead>
                                <tr>
                                    <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Produk</th>
                                    <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Harga</th>
                                    <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Qty</th>
                                    <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr class="transition hover:bg-[#fcfdfe]">
                                        <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle last:border-b-0">
                                            <div class="flex min-w-[180px] items-center gap-2.5">
                                                <img class="size-[42px] shrink-0 rounded-lg border border-line object-cover" src="{{ $item->product?->image_url ?? asset('assets/img/placeholder.svg') }}" alt="{{ $item->product_name }}">
                                                <span class="font-semibold">{{ $item->product_name }}</span>
                                            </div>
                                        </td>
                                        <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ rupiah($item->price) }}</td>
                                        <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ $item->qty }}</td>
                                        <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle"><strong class="font-bold">{{ rupiah($item->subtotal) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="ml-auto mt-4 flex max-w-[320px] flex-col gap-1.5 text-[0.87rem] text-slate-600">
                        <div class="flex justify-between gap-3.5"><span>Subtotal</span><strong class="font-bold text-ink">{{ rupiah($order->subtotal) }}</strong></div>
                        <div class="flex justify-between gap-3.5"><span>Ongkos kirim</span><strong class="font-bold text-ink">{{ $order->shipping_cost > 0 ? rupiah($order->shipping_cost) : 'Gratis' }}</strong></div>
                        <div class="mt-0.5 flex justify-between gap-3.5 border-t border-line pt-2 font-bold text-ink"><span>Total</span><strong class="text-[1.12rem] text-primary">{{ rupiah($order->total) }}</strong></div>
                    </div>
                </section>

                @if($order->status === 'menunggu_pembayaran')
                    <section class="mb-5 rounded-3xl border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                        <div class="mb-4 flex items-start gap-3">
                            <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">💳</span>
                            <div>
                                <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Instruksi pembayaran</h2>
                                <p class="m-0 text-[0.8rem] text-muted">Selesaikan pembayaran sebesar <strong class="text-ink">{{ rupiah($order->total) }}</strong>.</p>
                            </div>
                        </div>

                        <div class="mb-4 rounded-xl border border-line bg-[#f8fafc] p-4">
                            <h4 class="mb-2 text-[0.9rem] font-extrabold">{{ $instructions['title'] }}</h4>
                            <ul class="mb-2 flex list-disc flex-col gap-1 pl-4 text-[0.84rem] text-slate-600">
                                @foreach($instructions['lines'] as $line)
                                    <li>{{ $line }}</li>
                                @endforeach
                            </ul>
                            @if($instructions['note'] !== '')
                                <p class="m-0 text-[0.74rem] text-muted">{{ $instructions['note'] }}</p>
                            @endif
                        </div>

                        @if($latestPayment && $latestPayment->status === 'ditolak')
                            <div class="mb-4 flex items-start gap-2.5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                                <span class="grid size-[22px] shrink-0 place-items-center rounded-full bg-black/5 text-[0.72rem] font-bold">!</span>
                                <div>
                                    <strong class="font-bold">Konfirmasi pembayaran sebelumnya ditolak.</strong>
                                    @if($latestPayment->admin_note)
                                        <p class="mt-1">Catatan admin: {{ $latestPayment->admin_note }}</p>
                                    @endif
                                    <p class="mt-1">Silakan periksa kembali bukti pembayaran lalu konfirmasi ulang.</p>
                                </div>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="mb-4 flex items-start gap-2.5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                                <span class="grid size-[22px] shrink-0 place-items-center rounded-full bg-black/5 text-[0.72rem] font-bold">!</span>
                                <div>
                                    <ul class="list-disc pl-4">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <form method="post" action="{{ route('orders.payment', $order) }}" enctype="multipart/form-data" class="border-t border-line pt-4">
                            @csrf

                            <h3 class="text-base font-extrabold">Konfirmasi pembayaran</h3>
                            <p class="mb-3.5 text-[0.73rem] text-muted">Isi data pembayaran yang sudah kamu lakukan. Admin akan memverifikasi.</p>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[0.8rem] font-semibold text-slate-700" for="amount">Nominal transfer <span class="text-red-600">*</span></label>
                                    <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="number" id="amount" name="amount" min="{{ $order->total }}" value="{{ old('amount', $order->total) }}" required>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[0.8rem] font-semibold text-slate-700" for="sender_name">Nama pemilik rekening / pengirim <span class="text-red-600">*</span></label>
                                    <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="text" id="sender_name" name="sender_name" value="{{ old('sender_name', auth()->user()->name) }}" maxlength="100" required>
                                </div>

                                <div class="flex flex-col gap-1.5 sm:col-span-2">
                                    <label class="text-[0.8rem] font-semibold text-slate-700" for="proof">Bukti pembayaran <span class="font-normal text-muted">(JPG/PNG/WEBP, maks. 2 MB)</span></label>
                                    <input class="w-full rounded-[14px] border border-line bg-[#f8f8fc] px-2.5 py-2 text-[0.8rem] outline-none transition file:mr-3 file:rounded-lg file:border-0 file:bg-primary-soft file:px-3 file:py-2 file:font-semibold file:text-primary focus:border-primary focus:ring-4 focus:ring-primary/10" type="file" id="proof" name="proof" accept=".jpg,.jpeg,.png,.webp">
                                </div>

                                <div class="flex flex-col gap-1.5 sm:col-span-2">
                                    <label class="text-[0.8rem] font-semibold text-slate-700" for="payment_note">Catatan pembayaran <span class="font-normal text-muted">(opsional)</span></label>
                                    <textarea class="w-full resize-y rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" id="payment_note" name="payment_note" rows="2" maxlength="500" placeholder="Contoh: transfer dari BCA a.n. Budi, pukul 10.30.">{{ old('payment_note') }}</textarea>
                                </div>
                            </div>

                            <button class="mt-4 inline-flex cursor-pointer items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" type="submit">Kirim Konfirmasi Pembayaran</button>
                        </form>
                    </section>
                @elseif($order->status === 'menunggu_verifikasi')
                    <section class="mb-5 rounded-3xl border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                        <div class="mb-4 flex items-start gap-3">
                            <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">⏳</span>
                            <div>
                                <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Pembayaran sedang diverifikasi</h2>
                                <p class="m-0 text-[0.8rem] text-muted">Admin akan memeriksa pembayaranmu. Status akan diperbarui di halaman ini.</p>
                            </div>
                        </div>
                        <div class="rounded-xl border border-line bg-[#f8fafc] px-3.5 py-3 text-[0.8rem] text-slate-600">
                            Pembayaran dikonfirmasi pada {{ tanggal($latestPayment?->created_at) }}. Tidak perlu melakukan pembayaran ulang.
                        </div>
                    </section>
                @endif

                <section class="mb-5 rounded-3xl border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                    <div class="mb-4 flex items-start gap-3">
                        <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">🧾</span>
                        <div>
                            <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Riwayat pembayaran</h2>
                            <p class="m-0 text-[0.8rem] text-muted">Semua konfirmasi pembayaran untuk pesanan ini.</p>
                        </div>
                    </div>

                    @if($order->payments->isEmpty())
                        <div class="rounded-xl border border-line bg-[#f8fafc] px-3.5 py-3 text-[0.8rem] text-slate-600">Belum ada konfirmasi pembayaran.</div>
                    @else
                        <div class="overflow-x-auto rounded-2xl border border-line">
                            <table class="w-full min-w-[560px] border-collapse bg-white text-[0.84rem]">
                                <thead>
                                    <tr>
                                        <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Tanggal</th>
                                        <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Metode</th>
                                        <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Nominal</th>
                                        <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Status</th>
                                        <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Bukti</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->payments as $payment)
                                        <tr class="transition hover:bg-[#fcfdfe]">
                                            <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ tanggal($payment->created_at) }}</td>
                                            <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ payment_method_label($order->payment_method) }}</td>
                                            <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ rupiah($payment->amount) }}</td>
                                            <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle"><span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-1 text-[0.71rem] font-bold {{ payment_status_class($payment->status) }}">{{ payment_status_label($payment->status) }}</span></td>
                                            <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
                                                @if($payment->proof_url)
                                                    <a class="text-[0.85rem] font-semibold text-primary hover:underline" href="{{ $payment->proof_url }}" target="_blank" rel="noopener">Lihat bukti</a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @if($payment->admin_note)
                                            <tr>
                                                <td colspan="5" class="bg-amber-50 px-3.5 py-2.5 text-[0.76rem] text-amber-800">Catatan admin: {{ $payment->admin_note }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <section class="rounded-3xl border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                    <div class="mb-4 flex items-start gap-3">
                        <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">🕘</span>
                        <div>
                            <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Riwayat status</h2>
                            <p class="m-0 text-[0.8rem] text-muted">Perjalanan pesananmu dari dibuat sampai selesai.</p>
                        </div>
                    </div>

                    <ul class="m-0 list-none p-0">
                        @foreach($order->histories as $history)
                            <li class="relative ml-1.5 border-l-2 border-line pb-5 pl-6 before:absolute before:-left-[7px] before:top-1 before:size-3 before:rounded-full before:bg-gradient-to-br before:from-primary before:to-accent before:ring-4 before:ring-primary-soft last:border-l-transparent last:pb-0">
                                <strong class="block text-[0.86rem] font-bold">{{ status_label($history->status) }}</strong>
                                <span class="text-[0.72rem] text-muted">{{ tanggal($history->created_at) }}</span>
                                @if($history->note)
                                    <p class="mb-0 mt-1 text-[0.79rem] text-slate-600">{{ $history->note }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            </div>

            <aside class="flex flex-col gap-4 lg:sticky lg:top-[92px]">
                <section class="rounded-3xl border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                    <h3 class="mb-3.5 text-[1.08rem] font-extrabold">Ringkasan</h3>
                    <div class="flex justify-between gap-3.5 py-1.5 text-[0.87rem] text-slate-600">
                        <span>Total pesanan</span>
                        <strong class="font-bold text-ink">{{ rupiah($order->total) }}</strong>
                    </div>
                    <div class="flex items-center justify-between gap-3.5 py-1.5 text-[0.87rem] text-slate-600">
                        <span>Status</span>
                        {!! status_badge($order->status) !!}
                    </div>
                    <div class="flex justify-between gap-3.5 py-1.5 text-[0.87rem] text-slate-600">
                        <span>Metode</span>
                        <strong class="text-right font-bold text-ink">{{ payment_method_label($order->payment_method) }}</strong>
                    </div>

                    @if($order->status === 'menunggu_pembayaran')
                        <form method="post" action="{{ route('orders.cancel', $order) }}" class="mt-3.5">
                            @csrf
                            <button class="inline-flex w-full cursor-pointer items-center justify-center rounded-full border-0 bg-transparent px-3.5 py-2 text-[0.82rem] font-bold text-muted transition hover:bg-primary/5 hover:text-primary" type="submit" data-confirm="Batalkan pesanan ini? Stok produk akan dikembalikan.">Batalkan pesanan</button>
                        </form>
                    @endif
                </section>

                <section class="rounded-3xl border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                    <h3 class="mb-3 text-base font-extrabold">Alamat pengiriman</h3>
                    <p class="m-0 text-[0.84rem] leading-relaxed text-slate-600">
                        <strong class="text-ink">{{ $order->recipient_name }}</strong><br>
                        {{ $order->phone }}<br>
                        {!! nl2br(e($order->address)) !!}
                    </p>
                    @if($order->notes)
                        <div class="mt-3 rounded-xl border border-line bg-[#f8fafc] px-3.5 py-3 text-[0.8rem] text-slate-600">Catatan: {{ $order->notes }}</div>
                    @endif
                </section>

                <section class="rounded-3xl border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                    <h3 class="mb-3 text-base font-extrabold">Butuh bantuan?</h3>
                    <p class="mb-2 text-muted">Hubungi admin dengan menyertakan nomor pesanan <strong class="text-ink">{{ $order->order_number }}</strong>.</p>
                    <p class="m-0 text-muted">Senin &ndash; Sabtu, 08.00 &ndash; 20.00 WIB.</p>
                </section>
            </aside>
        </div>
    </div>
@endsection
