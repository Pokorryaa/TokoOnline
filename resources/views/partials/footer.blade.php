<footer class="mt-16 rounded-t-[36px] bg-gradient-to-b from-ink to-[#0a0f1c] text-slate-300">
    <div class="mx-auto grid w-full max-w-[1240px] grid-cols-1 gap-8 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-[1.6fr_1fr_1fr_1.2fr] lg:py-14">
        <div>
            <a class="inline-flex items-center gap-2.5 text-[1.16rem] font-extrabold tracking-[-0.035em] text-white" href="{{ route('home') }}">
                <span class="grid size-10 shrink-0 place-items-center rounded-[14px] bg-gradient-to-br from-primary via-violet-500 to-accent text-white shadow-[0_14px_26px_-12px_rgba(91,75,255,0.7)]" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 8h12l1 12H5L6 8Z"></path>
                        <path d="M9 8V6a3 3 0 0 1 6 0v2"></path>
                    </svg>
                </span>
                <span>Toko<span class="text-[#5eead4]">Kita</span></span>
            </a>
            <p class="mt-3 max-w-[300px] text-[0.8rem] text-[#98a2b3]">Toko online sederhana untuk kebutuhan harian. Belanja mudah, pembayaran aman, pesanan dipantau sampai tiba.</p>
        </div>

        <div>
            <h4 class="mb-3 text-[0.84rem] font-extrabold text-white">Belanja</h4>
            <a class="block py-0.5 text-[0.78rem] text-[#94a3b8] transition hover:text-[#c7c2ff]" href="{{ route('home') }}">Katalog Produk</a>
            <a class="block py-0.5 text-[0.78rem] text-[#94a3b8] transition hover:text-[#c7c2ff]" href="{{ route('cart.index') }}">Keranjang</a>
            @auth
                <a class="block py-0.5 text-[0.78rem] text-[#94a3b8] transition hover:text-[#c7c2ff]" href="{{ route('orders.index') }}">Pesanan Saya</a>
            @else
                <a class="block py-0.5 text-[0.78rem] text-[#94a3b8] transition hover:text-[#c7c2ff]" href="{{ route('login') }}">Masuk</a>
            @endauth
        </div>

        <div>
            <h4 class="mb-3 text-[0.84rem] font-extrabold text-white">Bantuan</h4>
            <span class="block py-0.5 text-[0.78rem] text-[#94a3b8]">Cara Pemesanan</span>
            <span class="block py-0.5 text-[0.78rem] text-[#94a3b8]">Konfirmasi Pembayaran</span>
            <span class="block py-0.5 text-[0.78rem] text-[#94a3b8]">Status Pengiriman</span>
            <span class="block py-0.5 text-[0.78rem] text-[#94a3b8]">Senin &ndash; Sabtu, 08.00 &ndash; 20.00</span>
        </div>

        <div>
            <h4 class="mb-3 text-[0.84rem] font-extrabold text-white">Pembayaran</h4>
            <div class="mb-2 flex gap-1.5">
                <span class="rounded-full border border-white/10 bg-white/5 px-2 py-1 text-[0.66rem] font-bold text-slate-200">BCA</span>
                <span class="rounded-full border border-white/10 bg-white/5 px-2 py-1 text-[0.66rem] font-bold text-slate-200">BRI</span>
                <span class="rounded-full border border-white/10 bg-white/5 px-2 py-1 text-[0.66rem] font-bold text-slate-200">QRIS</span>
            </div>
            <p class="mt-1.5 text-[0.72rem] text-slate-500">Pembayaran diverifikasi manual oleh admin agar aman dan terkontrol.</p>
        </div>
    </div>

    <div class="mx-auto flex w-full max-w-[1240px] flex-col gap-1 border-t border-white/10 px-4 py-5 text-[0.74rem] text-slate-500 sm:flex-row sm:justify-between sm:px-6">
        <span>&copy; {{ date('Y') }} {{ config('app.name') }}. Semua hak dilindungi.</span>
        <span>Dibuat dengan Laravel untuk tugas pemrograman web.</span>
    </div>
</footer>
