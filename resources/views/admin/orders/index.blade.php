@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
    <div class="mb-4 flex flex-wrap gap-2">
        <a class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-2 text-[0.8rem] font-semibold transition {{ $statusFilter === '' ? 'border-ink bg-ink text-white' : 'border-line/90 bg-white/80 text-slate-600 hover:border-primary/35 hover:text-primary' }}" href="{{ route('admin.orders.index') }}">
            Semua <span class="rounded-full px-2 py-0.5 text-[0.7rem] {{ $statusFilter === '' ? 'bg-white/20' : 'bg-slate-100' }}">{{ $totalOrders }}</span>
        </a>
        @foreach(config('shop.statuses') as $status => $label)
            <a class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-2 text-[0.8rem] font-semibold transition {{ $statusFilter === $status ? 'border-ink bg-ink text-white' : 'border-line/90 bg-white/80 text-slate-600 hover:border-primary/35 hover:text-primary' }}" href="{{ route('admin.orders.index', ['status' => $status]) }}">
                {{ $label }} <span class="rounded-full px-2 py-0.5 text-[0.7rem] {{ $statusFilter === $status ? 'bg-white/20' : 'bg-slate-100' }}">{{ $statusCounts[$status] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3.5">
        <form method="get" action="{{ route('admin.orders.index') }}" class="flex flex-1 flex-wrap items-center gap-2">
            @if($statusFilter !== '')
                <input type="hidden" name="status" value="{{ $statusFilter }}">
            @endif
            <div class="relative flex max-w-[360px] flex-1 items-center">
                <svg class="absolute left-[11px] text-muted" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-3.2-3.2"></path>
                </svg>
                <input class="w-full rounded-lg border border-line bg-white py-2.5 pl-9 pr-3 text-[0.83rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="search" name="q" value="{{ $q }}" placeholder="Cari nomor pesanan, nama, atau email...">
            </div>
            <button class="inline-flex cursor-pointer items-center justify-center rounded-full border border-line bg-white/80 px-3.5 py-2 text-[0.82rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" type="submit">Cari</button>
            @if($q !== '')
                <a class="inline-flex items-center justify-center rounded-full border-0 bg-transparent px-3 py-2 text-sm font-bold text-muted transition hover:bg-primary/5 hover:text-primary" href="{{ route('admin.orders.index', $statusFilter !== '' ? ['status' => $statusFilter] : []) }}">Reset</a>
            @endif
        </form>
    </div>

    <section class="rounded-[22px] border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
        <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
            <div class="flex items-start gap-3">
                <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">▥</span>
                <div>
                    <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Daftar pesanan</h2>
                    <p class="m-0 text-[0.8rem] text-muted">{{ $orders->count() }} pesanan ditampilkan.</p>
                </div>
            </div>
        </div>

        @if($orders->isEmpty())
            <div class="my-5 rounded-[28px] border border-dashed border-line bg-white/80 px-5 py-9 text-center">
                <span class="mb-2.5 block text-[2.4rem]">🧾</span>
                <h3 class="text-xl font-extrabold">Tidak ada pesanan</h3>
                <p class="mb-4 text-muted">Belum ada pesanan yang sesuai dengan filter.</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-2xl border border-line">
                <table class="w-full min-w-[560px] border-collapse bg-white text-[0.84rem]">
                    <thead>
                        <tr>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">No. Pesanan</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Pelanggan</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Item</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Total</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Pembayaran</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Status</th>
                            <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-right text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr class="transition hover:bg-[#fcfdfe]">
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
                                    <strong class="font-bold">{{ $order->order_number }}</strong>
                                    <small class="block text-[0.7rem] font-normal text-muted">{{ tanggal($order->created_at) }}</small>
                                </td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
                                    {{ $order->recipient_name }}
                                    <small class="block text-[0.7rem] text-muted">{{ $order->user?->email }}</small>
                                </td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ $order->items_count }}</td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle"><strong class="font-bold">{{ rupiah($order->total) }}</strong></td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ payment_method_label($order->payment_method) }}</td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{!! status_badge($order->status) !!}</td>
                                <td class="border-b border-[#f1f5f9] px-3.5 py-3 text-right align-middle">
                                    <a class="inline-flex items-center justify-center rounded-lg border border-line bg-white px-2.5 py-1.5 text-[0.76rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('admin.orders.show', $order) }}">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
