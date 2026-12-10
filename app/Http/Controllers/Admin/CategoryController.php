<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:60', 'unique:categories,name'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.min' => 'Nama kategori minimal 3 karakter.',
            'name.max' => 'Nama kategori maksimal 60 karakter.',
            'name.unique' => 'Kategori dengan nama tersebut sudah ada.',
        ]);

        Category::create([
            'name' => $data['name'],
            'slug' => unique_slug(Category::class, $data['name']),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori "' . $data['name'] . '" ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:60',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.min' => 'Nama kategori minimal 3 karakter.',
            'name.max' => 'Nama kategori maksimal 60 karakter.',
            'name.unique' => 'Kategori dengan nama tersebut sudah ada.',
        ]);

        $category->update([
            'name' => $data['name'],
            'slug' => unique_slug(Category::class, $data['name'], $category->id),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori masih dipakai oleh produk. Pindahkan produk ke kategori lain terlebih dahulu.');
        }

        $name = $category->name;
        $category->delete();

        return back()->with('success', 'Kategori "' . $name . '" dihapus.');
    }
}
