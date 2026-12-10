@php($categoryName = $product->category?->name ?? 'Umum')
<article class="group flex flex-col overflow-hidden rounded-3xl border border-line/90 bg-white shadow-sm transition duration-200 hover:-translate-y-1.5 hover:border-primary/20 hover:shadow-[0_34px_60px_-32px_rgba(13,18,32,0.32)]">
    <a class="relative block aspect-[4/3] overflow-hidden bg-gradient-to-br from-[#f3f2ff] to-[#fff5f1]" href="{{ route('products.show', $product) }}">
        <img class="size-full object-cover p-2 transition duration-300 group-hover:scale-105" src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @if($product->stock <= 0)
            <span class="absolute left-2.5 top-2.5 rounded-full border border-white/90 bg-white/85 px-2.5 py-1 text-[0.65rem] font-bold text-red-700 backdrop-blur">Stok habis</span>
        @elseif($product->stock <= 5)
            <span class="absolute left-2.5 top-2.5 rounded-full border border-white/90 bg-white/85 px-2.5 py-1 text-[0.65rem] font-bold text-amber-700 backdrop-blur">Sisa {{ $product->stock }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col gap-1.5 p-3.5 sm:p-4">
        <span class="inline-flex w-fit rounded-full bg-primary-soft px-2 py-1 text-[0.6rem] font-bold uppercase tracking-[0.07em] text-primary">{{ $categoryName }}</span>
        <h3 class="text-[0.98rem] font-bold leading-tight tracking-tight sm:text-[1.02rem]"><a class="transition hover:text-primary" href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        <p class="flex-1 text-[0.78rem] leading-relaxed text-muted">{{ excerpt($product->description, 80) }}</p>
        <div class="mt-3 flex flex-col items-stretch gap-2 border-t border-dashed border-line pt-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <strong class="block text-base font-extrabold tracking-tight sm:text-[1.08rem]">{{ rupiah($product->price) }}</strong>
                <small class="block text-[0.68rem] text-muted">Stok {{ $product->stock }}</small>
            </div>
            @if($product->stock > 0)
                <form method="post" action="{{ route('cart.add') }}" class="m-0">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="qty" value="1">
                    <button class="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-full bg-gradient-to-br from-primary via-[#7c5cff] to-accent px-3.5 py-2 text-[0.82rem] font-bold text-white shadow-[0_16px_28px_-16px_rgba(91,75,255,0.85)] transition hover:-translate-y-0.5" type="submit">+ Keranjang</button>
                </form>
            @else
                <button class="inline-flex w-full cursor-not-allowed items-center justify-center rounded-full bg-slate-200 px-3.5 py-2 text-[0.82rem] font-bold text-slate-400" type="button" disabled>Habis</button>
            @endif
        </div>
    </div>
</article>
