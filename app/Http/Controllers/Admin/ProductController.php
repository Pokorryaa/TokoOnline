<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $categoryFilter = (int) $request->query('kategori', 0);

        $products = Product::query()
            ->with('category')
            ->when($q !== '', fn ($query) => $query->where('name', 'like', '%' . $q . '%'))
            ->when($categoryFilter > 0, fn ($query) => $query->where('category_id', $categoryFilter))
            ->latest('id')
            ->get();

        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'q', 'categoryFilter'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.form', [
            'product' => null,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $image = null;

        if ($request->file('image')) {
            $image = store_public_upload($request->file('image'), 'products', 'produk');
        }

        Product::create([
            'category_id' => $data['category_id'] ?? null,
            'name' => $data['name'],
            'slug' => unique_slug(Product::class, $data['name']),
            'description' => $data['description'] ?? '',
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $image,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "' . $data['name'] . '" berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedData($request);
        $image = $product->image;

        if ($request->file('image')) {
            $newImage = store_public_upload($request->file('image'), 'products', 'produk');
            delete_public_upload($product->image);
            $image = $newImage;
        }

        $product->update([
            'category_id' => $data['category_id'] ?? null,
            'name' => $data['name'],
            'slug' => unique_slug(Product::class, $data['name'], $product->id),
            'description' => $data['description'] ?? '',
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $image,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "' . $product->name . '" berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        delete_public_upload($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "' . $name . '" dihapus. Riwayat pesanan lama tetap tersimpan.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Status tampil produk "' . $product->name . '" diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        if ((int) $request->input('category_id') === 0) {
            $request->merge(['category_id' => null]);
        }

        return $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'price' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'name.min' => 'Nama produk minimal 3 karakter.',
            'name.max' => 'Nama produk maksimal 150 karakter.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.integer' => 'Harga produk harus berupa angka.',
            'price.min' => 'Harga produk harus lebih dari 0.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka.',
            'stock.min' => 'Stok tidak boleh negatif.',
            'description.max' => 'Deskripsi maksimal 2000 karakter.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
