<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function shop(Request $request)
    {
        $query = Product::with(['category', 'tags'])->latest();
        $activeFilters = $this->applyFilters($query, $request);

        return view('site.products', [
            'products' => $query->get(),
            'filters' => Tag::where('type', 'type')->orderBy('title')->get(),
            'activeTag' => $activeFilters['tag'] ?? null,
            'activeMinPrice' => $activeFilters['min_price'] ?? null,
            'activeMaxPrice' => $activeFilters['max_price'] ?? null,
        ]);
    }

    public function category(Request $request, Category $category)
    {
        $query = $category->products()->with('tags')->latest();
        $activeFilters = $this->applyFilters($query, $request);

        $filters = Tag::where('type', 'type')
            ->whereHas('products', fn ($q) => $q->where('category_id', $category->id))
            ->orderBy('title')->get();

        return view('site.category', [
            'category' => $category,
            'products' => $query->get(),
            'filters' => $filters,
            'activeTag' => $activeFilters['tag'] ?? null,
            'activeMinPrice' => $activeFilters['min_price'] ?? null,
            'activeMaxPrice' => $activeFilters['max_price'] ?? null,
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['category', 'tags', 'images']);

        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('products.detail', compact('product', 'relatedProducts'));
    }

    /**
     * @return array{tag?: string, min_price?: numeric-string, max_price?: numeric-string}
     */
    private function applyFilters(Builder|Relation $query, Request $request): array
    {
        $filters = $request->validate([
            'tag' => ['nullable', 'string'],
            'min_price' => [
                'nullable',
                'numeric',
                'min:0',
                ...($request->filled('max_price') ? ['lte:max_price'] : []),
            ],
            'max_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        if (! empty($filters['tag'])) {
            $query->whereHas('tags', fn ($tagQuery) => $tagQuery->where('slug', $filters['tag']));
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        return $filters;
    }
}
