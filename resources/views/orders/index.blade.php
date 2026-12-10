@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
    <div class="mx-auto w-full max-w-[1240px] px-4 py-10 sm:px-6">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-5">
            <div>
                <span class="inline-block rounded-full bg-primary-soft px-3 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.12em] text-primary">Akun Saya</span>
                <h1 class="mb-1 mt-2 text-[1.85rem] font-extrabold tracking-tight">Pesanan saya</h1>
                <p class="m-0 text-[0.86rem] text-muted">Pantau status pesanan dan konfirmasi pembayaran di sini.</p>
            </div>
            <a class="inline-flex items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" href="{{ route('home') }}">Belanja lagi</a>
        </div>

        <div class="mb-5 flex flex-wrap gap-2">
            <a class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-2 text-[0.8rem] font-semibold transition {{ $statusFilter === '' ? 'border-ink bg-ink text-white' : 'border-line/90 bg-white/80 text-slate-600 hover:border-primary/35 hover:text-primary' }}" href="{{ route('orders.index') }}">
                Semua <span class="rounded-full px-2 py-0.5 text-[0.7rem] {{ $statusFilter === '' ? 'bg-white/20' : 'bg-slate-100' }}">{{ $totalOrders }}</span>
            </a>
            @foreach(config('shop.statuses') as $status => $label)
                @if(($statusCounts[$status] ?? 0) > 0)
                    <a class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-2 text-[0.8rem] font-semibold transition {{ $statusFilter === $status ? 'border-ink bg-ink text-white' : 'border-line/90 bg-white/80 text-slate-600 hover:border-primary/35 hover:text-primary' }}" href="{{ route('orders.index', ['status' => $status]) }}">
                        {{ $label }} <span class="rounded-full px-2 py-0.5 text-[0.7rem] {{ $statusFilter === $status ? 'bg-white/20' : 'bg-slate-100' }}">{{ $statusCounts[$status] }}</span>
                    </a>
                @endif
            @endforeach
        </div>

        @if($orders->isEmpty())
            <div class="my-5 rounded-[28px] border border-dashed border-line bg-white/80 px-6 py-14 text-center shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <span class="mb-2.5 block text-[2.4rem]">🧾</span>
                <h3 class="text-xl font-extrabold">Belum ada pesanan</h3>
                <p class="mb-4 text-muted">Pesanan yang kamu buat akan muncul di halaman ini.</p>
                <a class="inline-flex items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" href="{{ route('home') }}">Mulai Belanja</a>
            </div>
        @else
            <div class="flex flex-col gap-4">
                @foreach($orders as $order)
                    <article class="overflow-hidden rounded-3xl border border-line/90 bg-white">
                        <div class="flex items-center justify-between gap-3 border-b border-line bg-[#fafafe] px-5 py-3.5">
                            <div>
                                <strong class="block text-[0.88rem] font-bold">{{ $order->order_number }}</strong>
                                <span class="text-[0.74rem] text-muted">{{ tanggal($order->created_at) }}</span>
                            </div>
                            {!! status_badge($order->status) !!}
                        </div>

                        <div class="flex flex-col items-start justify-between gap-4 px-5 py-4 sm:flex-row sm:items-center">
                            <div class="flex items-center gap-3">
                                <span class="grid size-11 place-items-center rounded-[14px] bg-primary-soft text-lg">📦</span>
                                <div>
                                    <strong class="block text-[0.88rem] font-bold">{{ $order->items->first()?->product_name ?? 'Pesanan' }}</strong>
                                    <small class="text-[0.74rem] text-muted">{{ $order->items_count }} jenis produk</small>
                                </div>
                            </div>
                            <div class="text-left sm:text-right">
                                <span class="block text-[0.7rem] text-muted">Total</span>
                                <strong class="text-[1.02rem] font-extrabold">{{ rupiah($order->total) }}</strong>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-t border-[#f1f5f9] px-5 py-3">
                            <span class="text-[0.76rem] text-muted">{{ payment_method_label($order->payment_method) }}</span>
                            <div>
                                @if($order->status === 'menunggu_pembayaran')
                                    <a class="inline-flex items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-3.5 py-2 text-[0.82rem] font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" href="{{ route('orders.show', $order) }}">Bayar &amp; Konfirmasi</a>
                                @else
                                    <a class="inline-flex items-center justify-center rounded-full border border-line bg-white/80 px-3.5 py-2 text-[0.82rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('orders.show', $order) }}">Lihat Detail</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
