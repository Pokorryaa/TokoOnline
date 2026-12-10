@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
    @if($errors->any())
        <div class="mb-4 flex items-start gap-2.5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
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

    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
        <p class="m-0 text-muted">Dibuat {{ tanggal($order->created_at) }} &middot; {{ payment_method_label($order->payment_method) }}</p>
        <div class="flex flex-wrap items-center gap-2.5">
            {!! status_badge($order->status) !!}
            <a class="inline-flex items-center justify-center rounded-full border border-line bg-white/80 px-4 py-2.5 text-sm font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('admin.orders.index') }}">← Semua pesanan</a>
        </div>
    </div>

    <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
        <div class="min-w-0">
            <section class="mb-5 rounded-[22px] border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">🧾</span>
                        <div>
                            <h2 class="mb-0.5 text-[1.08rem] font-extrabold">{{ $order->order_number }}</h2>
                            <p class="m-0 text-[0.8rem] text-muted">Pesanan dari {{ $order->user?->name }} ({{ $order->user?->email }}).</p>
                        </div>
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
                                    <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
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

            <section class="mb-5 rounded-[22px] border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <div class="mb-4 flex items-start gap-3">
                    <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">💳</span>
                    <div>
                        <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Verifikasi pembayaran</h2>
                        <p class="m-0 text-[0.8rem] text-muted">Periksa bukti dan nominal sebelum menerima pembayaran.</p>
                    </div>
                </div>

                @if($order->payments->isEmpty())
                    <div class="rounded-xl border border-line bg-[#f8fafc] px-3.5 py-3 text-[0.8rem] text-slate-600">Pelanggan belum mengirimkan konfirmasi pembayaran.</div>
                @else
                    <div class="flex flex-col gap-3.5">
                        @foreach($order->payments as $payment)
                            <article class="overflow-hidden rounded-2xl border border-line">
                                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line bg-[#f8fafc] px-4 py-3.5">
                                    <div>
                                        <strong class="block text-base font-extrabold">{{ rupiah($payment->amount) }}</strong>
                                        <span class="text-[0.72rem] text-muted">{{ tanggal($payment->created_at) }} &middot; {{ payment_method_label($order->payment_method) }}</span>
                                    </div>
                                    <span class="inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-1 text-[0.71rem] font-bold {{ payment_status_class($payment->status) }}">{{ payment_status_label($payment->status) }}</span>
                                </div>

                                <div class="grid gap-3 px-4 py-3.5 sm:grid-cols-2">
                                    <div>
                                        <span class="block text-[0.68rem] font-bold uppercase tracking-[0.06em] text-muted">Nama pengirim</span>
                                        <strong class="text-[0.8rem] font-semibold">{{ $payment->sender_name ?? '-' }}</strong>
                                    </div>
                                    <div>
                                        <span class="block text-[0.68rem] font-bold uppercase tracking-[0.06em] text-muted">Catatan pelanggan</span>
                                        <strong class="text-[0.8rem] font-semibold">{{ $payment->note ?? '-' }}</strong>
                                    </div>
                                    @if($payment->admin_note)
                                        <div>
                                            <span class="block text-[0.68rem] font-bold uppercase tracking-[0.06em] text-muted">Catatan admin</span>
                                            <strong class="text-[0.8rem] font-semibold">{{ $payment->admin_note }}</strong>
                                        </div>
                                    @endif
                                    <div>
                                        <span class="block text-[0.68rem] font-bold uppercase tracking-[0.06em] text-muted">Bukti</span>
                                        @if($payment->proof_url)
                                            <a class="inline-flex items-center gap-2 text-[0.78rem] font-semibold text-primary hover:underline" href="{{ $payment->proof_url }}" target="_blank" rel="noopener">
                                                <img class="size-[46px] rounded-lg border border-line object-cover" src="{{ $payment->proof_url }}" alt="Bukti pembayaran">
                                                <span>Buka bukti</span>
                                            </a>
                                        @else
                                            <strong class="text-[0.8rem] font-semibold text-muted">Tidak ada file bukti</strong>
                                        @endif
                                    </div>
                                </div>

                                @if($payment->status === 'menunggu_verifikasi' && $order->status === 'menunggu_verifikasi')
                                    <form method="post" action="{{ route('admin.orders.verify', $order) }}" class="flex flex-col gap-2.5 border-t border-line bg-[#fcfdfe] px-4 py-3.5">
                                        @csrf
                                        <input type="hidden" name="payment_id" value="{{ $payment->id }}">

                                        <div class="flex flex-col gap-1.5">
                                            <label class="text-[0.8rem] font-semibold text-slate-700" for="admin_note_{{ $payment->id }}">Catatan admin <span class="font-normal text-muted">(wajib jika menolak)</span></label>
                                            <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="text" id="admin_note_{{ $payment->id }}" name="admin_note" maxlength="255" placeholder="Contoh: Nominal sesuai, pembayaran valid.">
                                        </div>

                                        <div class="flex flex-wrap gap-2">
                                            <button class="inline-flex cursor-pointer items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" type="submit" name="decision" value="accept">✓ Terima Pembayaran</button>
                                            <button class="inline-flex cursor-pointer items-center justify-center rounded-full border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-bold text-red-600 transition hover:bg-red-100" type="submit" name="decision" value="reject" data-confirm="Tolak pembayaran ini? Pelanggan harus konfirmasi ulang.">Tolak</button>
                                        </div>
                                    </form>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="rounded-[22px] border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <div class="mb-4 flex items-start gap-3">
                    <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">🕘</span>
                    <div>
                        <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Riwayat status</h2>
                        <p class="m-0 text-[0.8rem] text-muted">Catatan perjalanan pesanan.</p>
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

        <aside class="flex flex-col gap-4 xl:sticky xl:top-[92px]">
            <section class="rounded-[22px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <h3 class="mb-3 text-base font-extrabold">Ubah status pesanan</h3>

                @if(empty($nextStatuses))
                    <div class="rounded-xl border border-line bg-[#f8fafc] px-3.5 py-3 text-[0.8rem] text-slate-600">
                        {{ $order->status === 'dibatalkan' ? 'Pesanan sudah dibatalkan dan tidak dapat diubah lagi.' : 'Pesanan sudah selesai. Tidak ada status berikutnya.' }}
                    </div>
                @else
                    <form method="post" action="{{ route('admin.orders.status', $order) }}" class="flex flex-col gap-3">
                        @csrf

                        <div class="flex flex-col gap-1.5">
                            <label class="text-[0.8rem] font-semibold text-slate-700" for="status">Status berikutnya</label>
                            <select class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" id="status" name="status" required>
                                @foreach($nextStatuses as $status)
                                    <option value="{{ $status }}">{{ status_label($status) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-[0.8rem] font-semibold text-slate-700" for="status_note">Catatan <span class="font-normal text-muted">(opsional)</span></label>
                            <textarea class="w-full resize-y rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" id="status_note" name="status_note" rows="2" maxlength="255" placeholder="Contoh: No. resi JP1234567890."></textarea>
                        </div>

                        <button class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" type="submit" data-confirm="Perbarui status pesanan ini?">Perbarui Status</button>
                    </form>
                @endif
            </section>

            <section class="rounded-[22px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <h3 class="mb-3 text-base font-extrabold">Pelanggan</h3>
                <p class="m-0 text-[0.84rem] leading-relaxed text-slate-600">
                    <strong class="text-ink">{{ $order->recipient_name }}</strong><br>
                    {{ $order->phone }}<br>
                    {{ $order->user?->email }}
                </p>
            </section>

            <section class="rounded-[22px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <h3 class="mb-3 text-base font-extrabold">Alamat pengiriman</h3>
                <p class="m-0 text-[0.84rem] leading-relaxed text-slate-600">{!! nl2br(e($order->address)) !!}</p>
                @if($order->notes)
                    <div class="mt-3 rounded-xl border border-line bg-[#f8fafc] px-3.5 py-3 text-[0.8rem] text-slate-600">Catatan pesanan: {{ $order->notes }}</div>
                @endif
            </section>

            <section class="rounded-[22px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <h3 class="mb-3 text-base font-extrabold">Ringkasan</h3>
                <div class="flex justify-between gap-3.5 py-1.5 text-[0.87rem] text-slate-600">
                    <span>Total</span>
                    <strong class="font-bold text-ink">{{ rupiah($order->total) }}</strong>
                </div>
                <div class="flex items-center justify-between gap-3.5 py-1.5 text-[0.87rem] text-slate-600">
                    <span>Status</span>
                    {!! status_badge($order->status) !!}
                </div>
                <div class="flex justify-between gap-3.5 py-1.5 text-[0.87rem] text-slate-600">
                    <span>Metode</span>
                    <strong class="font-bold text-ink">{{ payment_method_label($order->payment_method) }}</strong>
                </div>
            </section>
        </aside>
    </div>
@endsection
