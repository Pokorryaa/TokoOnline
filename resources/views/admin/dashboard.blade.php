@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="flex items-start gap-3 rounded-[20px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)] transition hover:-translate-y-0.5 hover:shadow-[0_24px_60px_-28px_rgba(13,18,32,0.28)]">
            <span class="grid size-[42px] shrink-0 place-items-center rounded-[14px] bg-teal-100 text-lg">💰</span>
            <div>
                <span class="text-[0.68rem] font-bold uppercase tracking-[0.07em] text-muted">Pendapatan</span>
                <strong class="block break-words text-[1.22rem] leading-snug tracking-tight">{{ rupiah($revenue) }}</strong>
                <small class="text-[0.7rem] text-muted">dari pesanan diproses, dikirim, selesai</small>
            </div>
        </div>

        <div class="flex items-start gap-3 rounded-[20px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)] transition hover:-translate-y-0.5 hover:shadow-[0_24px_60px_-28px_rgba(13,18,32,0.28)]">
            <span class="grid size-[42px] shrink-0 place-items-center rounded-[14px] bg-blue-100 text-lg">🧾</span>
            <div>
                <span class="text-[0.68rem] font-bold uppercase tracking-[0.07em] text-muted">Total pesanan</span>
                <strong class="block break-words text-[1.22rem] leading-snug tracking-tight">{{ $totalOrders }}</strong>
                <small class="text-[0.7rem] text-muted">{{ $pendingVerification }} menunggu verifikasi</small>
            </div>
        </div>

        <div class="flex items-start gap-3 rounded-[20px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)] transition hover:-translate-y-0.5 hover:shadow-[0_24px_60px_-28px_rgba(13,18,32,0.28)]">
            <span class="grid size-[42px] shrink-0 place-items-center rounded-[14px] bg-amber-100 text-lg">📦</span>
            <div>
                <span class="text-[0.68rem] font-bold uppercase tracking-[0.07em] text-muted">Produk aktif</span>
                <strong class="block break-words text-[1.22rem] leading-snug tracking-tight">{{ $totalProducts }}</strong>
                <small class="text-[0.7rem] text-muted">{{ $lowStockCount }} produk stok menipis</small>
            </div>
        </div>

        <div class="flex items-start gap-3 rounded-[20px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)] transition hover:-translate-y-0.5 hover:shadow-[0_24px_60px_-28px_rgba(13,18,32,0.28)]">
            <span class="grid size-[42px] shrink-0 place-items-center rounded-[14px] bg-violet-100 text-lg">👥</span>
            <div>
                <span class="text-[0.68rem] font-bold uppercase tracking-[0.07em] text-muted">Pelanggan</span>
                <strong class="block break-words text-[1.22rem] leading-snug tracking-tight">{{ $totalCustomers }}</strong>
                <small class="text-[0.7rem] text-muted">akun pelanggan terdaftar</small>
            </div>
        </div>
    </div>

    <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(280px,1fr)]">
        <section class="rounded-[22px] border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
            <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">🧾</span>
                    <div>
                        <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Pesanan terbaru</h2>
                        <p class="m-0 text-[0.8rem] text-muted">8 pesanan terakhir yang masuk.</p>
                    </div>
                </div>
                <a class="text-[0.85rem] font-semibold text-primary hover:underline" href="{{ route('admin.orders.index') }}">Lihat semua →</a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="rounded-xl border border-line bg-[#f8fafc] px-3.5 py-3 text-[0.8rem] text-slate-600">Belum ada pesanan.</div>
            @else
                <div class="overflow-x-auto rounded-2xl border border-line">
                    <table class="w-full min-w-[560px] border-collapse bg-white text-[0.84rem]">
                        <thead>
                            <tr>
                                <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">No. Pesanan</th>
                                <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Pelanggan</th>
                                <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Total</th>
                                <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Status</th>
                                <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr class="transition hover:bg-[#fcfdfe]">
                                    <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
                                        <strong class="font-bold">{{ $order->order_number }}</strong>
                                        <small class="block text-[0.7rem] font-normal text-muted">{{ tanggal($order->created_at) }}</small>
                                    </td>
                                    <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ $order->user?->name }}</td>
                                    <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ rupiah($order->total) }}</td>
                                    <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{!! status_badge($order->status) !!}</td>
                                    <td class="border-b border-[#f1f5f9] px-3.5 py-3 text-right align-middle">
                                        <a class="inline-flex items-center justify-center rounded-lg border border-line bg-white px-2.5 py-1.5 text-[0.76rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('admin.orders.show', $order) }}">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="flex flex-col gap-4">
            <section class="rounded-[22px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <div class="mb-3.5 flex items-start gap-3">
                    <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">⚠️</span>
                    <div>
                        <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Stok menipis</h2>
                        <p class="m-0 text-[0.8rem] text-muted">Produk dengan stok ≤ 5.</p>
                    </div>
                </div>

                @if($lowStockProducts->isEmpty())
                    <div class="rounded-xl border border-line bg-[#f8fafc] px-3.5 py-3 text-[0.8rem] text-slate-600">Semua stok produk aman.</div>
                @else
                    <ul class="m-0 flex list-none flex-col gap-2.5 p-0">
                        @foreach($lowStockProducts as $product)
                            <li class="flex items-center gap-2.5">
                                <img class="size-[38px] rounded-lg border border-line object-cover" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                <div class="min-w-0 flex-1">
                                    <strong class="block truncate text-[0.78rem] font-bold">{{ $product->name }}</strong>
                                    <small class="text-[0.7rem] text-muted">Sisa {{ $product->stock }} unit</small>
                                </div>
                                <a class="text-[0.78rem] font-semibold text-primary hover:underline" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="rounded-[22px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <div class="mb-3.5 flex items-start gap-3">
                    <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">📊</span>
                    <div>
                        <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Status pesanan</h2>
                        <p class="m-0 text-[0.8rem] text-muted">Distribusi seluruh pesanan.</p>
                    </div>
                </div>

                <ul class="m-0 flex list-none flex-col gap-2 p-0 text-[0.8rem]">
                    @foreach(config('shop.statuses') as $status => $label)
                        <li class="flex items-center gap-2">
                            <span class="size-[9px] shrink-0 rounded-full {{ status_dot_class($status) }}"></span>
                            <span>{{ $label }}</span>
                            <strong class="ml-auto font-bold">{{ $statusCounts[$status] ?? 0 }}</strong>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="rounded-[22px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <div class="mb-3.5 flex items-start gap-3">
                    <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">⚡</span>
                    <div>
                        <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Aksi cepat</h2>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a class="inline-flex items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-3.5 py-2 text-[0.82rem] font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" href="{{ route('admin.products.create') }}">+ Produk Baru</a>
                    <a class="inline-flex items-center justify-center rounded-full border border-line bg-white/80 px-3.5 py-2 text-[0.82rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('admin.orders.index', ['status' => 'menunggu_verifikasi']) }}">Verifikasi Pembayaran</a>
                    <a class="inline-flex items-center justify-center rounded-full border border-line bg-white/80 px-3.5 py-2 text-[0.82rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('admin.categories.index') }}">Kelola Kategori</a>
                </div>
            </section>
        </div>
    </div>
@endsection
