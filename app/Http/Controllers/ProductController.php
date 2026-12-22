<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
   public function index()
{
    $products = Product::with(['category', 'tags'])->latest()->get();
    return view('products.index', compact('products'));
}
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        $product = new Product();
        return view('products.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'       => ['required', 'exists:categories,id'],
            'title'             => ['required', 'string', 'max:255'],
            'slug'              => ['nullable', 'string', 'max:255', 'unique:products,slug'],
            'short_description' => ['nullable', 'string'],
            'description'       => ['nullable', 'string'],
            'price'             => ['required', 'numeric', 'min:0'],
            'main_image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'images'            => ['nullable', 'array'],
            'images.*'          => ['image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'tags'              => ['nullable', 'array'],
            'tags.*'            => ['exists:tags,id'],
            'color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'is_feature' => ['nullable', 'boolean'],
           
        ]);

        $data = collect($validated)->except(['images', 'tags'])->all();
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
       $data['color'] = $request->boolean('has_color') ? $request->color : null;
      

       if ($request->hasFile('main_image')) {
    $data['main_image'] = $request->file('main_image')->store('products', 'public');
}
$data['slug'] = (Str::slug($data['title']) ?: 'product')
    . '-' . Str::lower(Str::random(6));
        $product = Product::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $product->images()->create([
                    'image' => $file->store('products', 'public'),
                ]);
            }
        }

        $product->tags()->sync($request->tags ?? []);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('products.edit', compact('product', 'categories', 'tags'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id'       => ['required', 'exists:categories,id'],
            'title'             => ['required', 'string', 'max:255'],
            'slug'              => ['nullable', 'string', 'max:255',
                                    Rule::unique('products', 'slug')->ignore($product->id)],
            'short_description' => ['nullable', 'string'],
            'description'       => ['nullable', 'string'],
            'price'             => ['required', 'numeric', 'min:0'],
            'main_image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'images'            => ['nullable', 'array'],
            'images.*'          => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tags'              => ['nullable', 'array'],
            'tags.*'            => ['exists:tags,id'],
            'color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'is_feature' => ['nullable', 'boolean'],
           
        ]);

        $data = collect($validated)->except(['images', 'tags'])->all();
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
       $data['color'] = $request->boolean('has_color') ? $request->color : null;

        if ($request->hasFile('main_image')) {
            if ($product->main_image) {
                Storage::disk('public')->delete($product->main_image);
            }
            $data['main_image'] = $request->file('main_image')->store('products', 'public');
        }

        $product->update($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $product->images()->create([
                    'image' => $file->store('products', 'public'),
                ]);
            }
        }

        $product->tags()->sync($request->tags ?? []);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->main_image) {
            Storage::disk('public')->delete($product->main_image);
        }
        foreach ($product->images ?? [] as $img) {
            Storage::disk('public')->delete($img->image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}