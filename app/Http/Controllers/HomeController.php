<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('kategori', ''));
        $sort = (string) $request->query('sort', 'terbaru');

        if (! in_array($sort, ['terbaru', 'termurah', 'termahal', 'nama'], true)) {
            $sort = 'terbaru';
        }

        $query = Product::query()
            ->with('category')
            ->where('is_active', true);

        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder->where('name', 'like', '%' . $q . '%')
                    ->orWhere('description', 'like', '%' . $q . '%');
            });
        }

        if ($categorySlug !== '') {
            $query->whereHas('category', fn ($builder) => $builder->where('slug', $categorySlug));
        }

        $query->orderBy(match ($sort) {
            'termurah' => 'price',
            'termahal' => 'price',
            'nama' => 'name',
            default => 'id',
        }, in_array($sort, ['termurah', 'nama'], true) ? 'asc' : 'desc');

        $products = $query->get();
        $categories = Category::query()->orderBy('name')->get();

        return view('home.index', compact('products', 'categories', 'q', 'categorySlug', 'sort'));
    }
}
