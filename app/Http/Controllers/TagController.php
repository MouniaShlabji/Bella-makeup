<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::latest()->get();
        return view('tags.index', compact('tags'));
    }

    public function create()
    {
        return view('tags.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255', 'unique:tags,slug'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'in:size,color,type'],
'color' => ['nullable', 'string', 'max:20'],

        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
        if ($validated['type'] !== 'color') {
    $validated['color'] = null;
}

        Tag::create($validated);

        return redirect()->route('tags.index')->with('success', 'Tag created successfully.');
    }

    public function edit(Tag $tag)
    {
        return view('tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'slug'        => ['nullable', 'string', 'max:255',
                              Rule::unique('tags', 'slug')->ignore($tag->id)],
            'description' => ['nullable', 'string'],
           'type' => ['required', 'in:size,color,type'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $validated['slug'] = $validated['slug'] ?? Str::slug($validated['title']);
if ($validated['type'] !== 'color') {
    $validated['color'] = null;
}
        $tag->update($validated);

        return redirect()->route('tags.index')->with('success', 'Tag updated successfully.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect()->route('tags.index')->with('success', 'Tag deleted successfully.');
    }
}