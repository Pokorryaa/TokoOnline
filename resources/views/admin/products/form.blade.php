@extends('layouts.admin')

@section('title', $product ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
        <p class="m-0 text-muted">{{ $product ? 'Perbarui informasi produk yang sudah ada.' : 'Lengkapi informasi produk baru untuk katalog.' }}</p>
        <a class="inline-flex items-center justify-center rounded-full border border-line bg-white/80 px-4 py-2.5 text-sm font-bold transition hover:border-slate-300 hover:bg-slate-50" href="{{ route('admin.products.index') }}">← Kembali</a>
    </div>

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

    <form method="post" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="grid items-start gap-5 xl:grid-cols-[minmax(0,1fr)_300px]">
        @csrf
        @if($product)
            @method('PUT')
        @endif

        <div class="min-w-0">
            <section class="rounded-[22px] border border-line/90 bg-white p-[22px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <div class="mb-4 flex items-start gap-3">
                    <span class="grid size-[34px] shrink-0 place-items-center rounded-xl bg-primary-soft text-sm font-bold text-primary">◫</span>
                    <div>
                        <h2 class="mb-0.5 text-[1.08rem] font-extrabold">Informasi produk</h2>
                        <p class="m-0 text-[0.8rem] text-muted">Nama, kategori, harga, dan deskripsi.</p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="flex flex-col gap-1.5 sm:col-span-2">
                        <label class="text-[0.8rem] font-semibold text-slate-700" for="name">Nama produk <span class="text-red-600">*</span></label>
                        <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="text" id="name" name="name" value="{{ old('name', $product?->name) }}" maxlength="150" placeholder="Contoh: Kopi Arabika Gayo 250g" required>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[0.8rem] font-semibold text-slate-700" for="category_id">Kategori</label>
                        <select class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" id="category_id" name="category_id">
                            <option value="0">Tanpa kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id', $product?->category_id ?? 0) === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[0.8rem] font-semibold text-slate-700" for="price">Harga (Rp) <span class="text-red-600">*</span></label>
                        <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="number" id="price" name="price" value="{{ old('price', $product?->price) }}" min="1" step="500" placeholder="85000" required>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[0.8rem] font-semibold text-slate-700" for="stock">Stok <span class="text-red-600">*</span></label>
                        <input class="w-full rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" type="number" id="stock" name="stock" value="{{ old('stock', $product?->stock ?? 0) }}" min="0" step="1" required>
                    </div>

                    <div class="flex flex-col gap-1.5 sm:col-span-2">
                        <label class="text-[0.8rem] font-semibold text-slate-700" for="description">Deskripsi produk</label>
                        <textarea class="w-full resize-y rounded-[14px] border border-line bg-white px-3.5 py-3 text-[0.88rem] outline-none transition focus:border-primary focus:ring-4 focus:ring-primary/10" id="description" name="description" rows="6" maxlength="2000" placeholder="Jelaskan bahan, ukuran, keunggulan, dan informasi lain yang membantu pembeli.">{{ old('description', $product?->description) }}</textarea>
                    </div>
                </div>
            </section>
        </div>

        <aside class="flex flex-col gap-4">
            <section class="rounded-[22px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <h3 class="mb-3 text-base font-extrabold">Foto produk</h3>

                <div class="mb-3.5 grid aspect-[4/3] place-items-center overflow-hidden rounded-2xl border border-dashed border-slate-300 bg-[#f8f8fc]">
                    @if($product)
                        <img class="size-full object-cover" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    @else
                        <span class="text-[0.76rem] text-muted">Belum ada foto</span>
                    @endif
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[0.8rem] font-semibold text-slate-700" for="image">Pilih gambar</label>
                    <input class="w-full rounded-[14px] border border-line bg-[#f8f8fc] px-2.5 py-2 text-[0.8rem] outline-none transition file:mr-3 file:rounded-lg file:border-0 file:bg-primary-soft file:px-3 file:py-2 file:font-semibold file:text-primary focus:border-primary focus:ring-4 focus:ring-primary/10" type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-[0.73rem] text-muted">JPG, PNG, atau WEBP. Maksimal 2 MB. Rasio ideal 4:3.</small>
                </div>
            </section>

            <section class="rounded-[22px] border border-line/90 bg-white p-[18px] shadow-[0_12px_30px_-18px_rgba(13,18,32,0.2)]">
                <h3 class="mb-3 text-base font-extrabold">Status produk</h3>
                <label class="flex cursor-pointer items-start gap-2.5 text-[0.8rem]">
                    <input class="mt-0.5 size-[18px] accent-primary" type="checkbox" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true))>
                    <span>
                        <strong class="block text-[0.83rem] font-bold">Tampilkan di katalog</strong>
                        <small class="block text-[0.72rem] leading-snug text-muted">Produk yang disembunyikan tidak bisa dibeli pelanggan.</small>
                    </span>
                </label>
            </section>

            <div class="flex flex-col gap-2">
                <button class="inline-flex w-full cursor-pointer items-center justify-center rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-4 py-2.5 text-sm font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" type="submit">{{ $product ? 'Simpan Perubahan' : 'Tambah Produk' }}</button>
                <a class="inline-flex w-full items-center justify-center rounded-full border-0 bg-transparent px-4 py-2.5 text-sm font-bold text-muted transition hover:bg-primary/5 hover:text-primary" href="{{ route('admin.products.index') }}">Batal</a>
            </div>
        </aside>
    </form>
@endsection
