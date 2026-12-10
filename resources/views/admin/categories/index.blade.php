@extends('layouts.admin')

@section('title', 'Kelola Kategori')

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

    <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.6fr)_minmax(280px,1fr)]">
        <section class="rounded-[22px] border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
            <div class="mb-4 flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">▤</span>
                    <div>
                        <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Daftar kategori</h2>
                        <p class="m-0 text-[0.8rem] text-muted">{{ $categories->count() }} kategori tersedia.</p>
                    </div>
                </div>
            </div>

            @if($categories->isEmpty())
                <div class="rounded-xl border border-line bg-[#f8fafc] px-3.5 py-3 text-[0.8rem] text-slate-600">Belum ada kategori. Tambahkan kategori pertama di samping.</div>
            @else
                <div class="overflow-x-auto rounded-2xl border border-line">
                    <table class="w-full min-w-[560px] border-collapse bg-white text-[0.84rem]">
                        <thead>
                            <tr>
                                <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Nama kategori</th>
                                <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Slug</th>
                                <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-left text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Produk</th>
                                <th class="whitespace-nowrap border-b border-line bg-[#fafafe] px-3.5 py-2.5 text-right text-[0.7rem] font-bold uppercase tracking-[0.05em] text-muted">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr class="transition hover:bg-[#fcfdfe]">
                                    <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
                                        <form method="post" action="{{ route('admin.categories.update', $category) }}" class="flex flex-col items-start gap-1.5 sm:flex-row sm:items-center">
                                            @csrf
                                            @method('PUT')
                                            <input class="min-w-[140px] rounded-lg border border-transparent bg-transparent px-2 py-1.5 text-[0.83rem] font-semibold outline-none transition hover:border-line hover:bg-[#f8fafc] focus:border-primary focus:bg-white focus:ring-4 focus:ring-primary/10" type="text" name="name" value="{{ $category->name }}" maxlength="60" required>
                                            <button class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-line bg-white px-2.5 py-1.5 text-[0.76rem] font-bold transition hover:border-slate-300 hover:bg-slate-50" type="submit">Simpan</button>
                                        </form>
                                    </td>
                                    <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle"><code class="rounded bg-slate-100 px-1.5 py-0.5 text-[0.78rem] text-slate-600">{{ $category->slug }}</code></td>
                                    <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">{{ $category->products_count }}</td>
                                    <td class="border-b border-[#f1f5f9] px-3.5 py-3 align-middle">
                                        <div class="flex flex-wrap items-center justify-end gap-1.5">
                                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="inline-flex cursor-pointer items-center justify-center rounded-full border border-red-200 bg-red-50 px-2.5 py-1.5 text-[0.76rem] font-bold text-red-600 transition hover:bg-red-100" type="submit" data-confirm="Hapus kategori ini?">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <aside class="rounded-[22px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
            <div class="mb-3.5 flex items-start gap-3">
                <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">+</span>
                <div>
                    <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Kategori baru</h2>
                    <p class="m-0 text-[0.8rem] text-muted">Kelompokkan produk agar mudah dicari.</p>
                </div>
            </div>

            <form method="post" action="{{ route('admin.categories.store') }}" class="flex flex-col gap-3">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label class="text-[0.8rem] font-semibold text-slate-700" for="name">Nama kategori</label>
                    <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="text" id="name" name="name" value="{{ old('name') }}" maxlength="60" placeholder="Contoh: Perlengkapan Rumah" required>
                </div>

                <button class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" type="submit">Tambah Kategori</button>
            </form>

            <div class="mt-3.5 rounded-xl border border-teal-100 bg-teal-50 px-3.5 py-3 text-[0.76rem] text-teal-800">
                Kategori yang masih memiliki produk tidak dapat dihapus. Pindahkan produknya terlebih dahulu.
            </div>
        </aside>
    </div>
@endsection
