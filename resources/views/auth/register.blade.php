@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
    <div class="mx-auto w-full max-w-[1240px] px-4 py-10 sm:px-6">
        <div class="mx-auto grid max-w-[1040px] overflow-hidden rounded-[32px] border border-white/90 bg-white shadow-[0_24px_60px_-28px_rgba(13,18,32,0.28)] lg:grid-cols-2">
            <div class="bg-gradient-to-br from-ink via-[#221a5c] to-[#4b3bdb] p-7 text-white sm:p-10 lg:p-12">
                <span class="inline-block rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.12em] text-[#5eead4]">Buat akun baru</span>
                <h1 class="mb-3 mt-2 text-[1.95rem] font-extrabold leading-tight tracking-tight sm:text-[2.1rem]">Satu akun untuk semua pesananmu.</h1>
                <p class="text-[0.9rem] text-slate-300">Daftar gratis dan nikmati kemudahan berbelanja di TokoKita.</p>

                <ul class="my-6 hidden list-none flex-col gap-2.5 p-0 text-[0.86rem] text-slate-200 lg:flex">
                    <li><span class="mr-2 inline-grid size-5 place-items-center rounded-full bg-[#5eead4]/20 text-[0.7rem] text-[#5eead4]">✓</span> Checkout lebih cepat</li>
                    <li><span class="mr-2 inline-grid size-5 place-items-center rounded-full bg-[#5eead4]/20 text-[0.7rem] text-[#5eead4]">✓</span> Riwayat pembayaran rapi</li>
                    <li><span class="mr-2 inline-grid size-5 place-items-center rounded-full bg-[#5eead4]/20 text-[0.7rem] text-[#5eead4]">✓</span> Pantau status pesanan kapan saja</li>
                </ul>
            </div>

            <div class="p-6 sm:p-9 lg:p-12">
                <h2 class="text-[1.45rem] font-extrabold sm:text-[1.55rem]">Daftar akun pelanggan</h2>
                <p class="mb-5 text-[0.84rem] text-muted">Sudah punya akun? <a class="font-semibold text-primary hover:underline" href="{{ route('login') }}">Masuk di sini</a>.</p>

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

                <form method="post" action="{{ route('register.store') }}" class="flex flex-col gap-3.5">
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[0.8rem] font-semibold text-slate-700" for="name">Nama lengkap</label>
                        <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="text" id="name" name="name" value="{{ old('name') }}" maxlength="100" placeholder="Contoh: Siti Aminah" autocomplete="name" required autofocus>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[0.8rem] font-semibold text-slate-700" for="email">Email</label>
                        <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[0.8rem] font-semibold text-slate-700" for="phone">Nomor telepon <span class="font-normal text-muted">(opsional)</span></label>
                        <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" maxlength="20" autocomplete="tel">
                    </div>

                    <div class="grid gap-3.5 sm:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[0.8rem] font-semibold text-slate-700" for="password">Password</label>
                            <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="password" id="password" name="password" placeholder="Min. 6 karakter" autocomplete="new-password" required>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-[0.8rem] font-semibold text-slate-700" for="password_confirmation">Ulangi password</label>
                            <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" required>
                        </div>
                    </div>

                    <button class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-5 py-3 text-base font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" type="submit">Daftar Sekarang</button>
                </form>
            </div>
        </div>
    </div>
@endsection
