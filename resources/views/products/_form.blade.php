<div class="admin-form-field">
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" @if($errors->has('category_id')) aria-invalid="true" @endif>
        <option value="">Choose a category</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                {{ $category->title }}
            </option>
        @endforeach
    </select>
    @error('category_id') <span class="admin-form-error">{{ $message }}</span> @enderror
</div>

<div class="admin-form-field">
    <label for="title">Product name</label>
    <input id="title" type="text" name="title" value="{{ old('title', $product->title ?? '') }}" @if($errors->has('title')) aria-invalid="true" @endif>
    @error('title') <span class="admin-form-error">{{ $message }}</span> @enderror
</div>

<div class="admin-form-field">
    <label for="short_description">Short description</label>
    <textarea id="short_description" name="short_description" rows="3">{{ old('short_description', $product->short_description ?? '') }}</textarea>
    @error('short_description') <span class="admin-form-error">{{ $message }}</span> @enderror
</div>

<div class="admin-form-field">
    <label for="slug">URL slug</label>
    <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}" @if($errors->has('slug')) aria-invalid="true" @endif>
    @error('slug') <span class="admin-form-error">{{ $message }}</span> @enderror
</div>

<div class="admin-form-field admin-form-field--full">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="6">{{ old('description', $product->description ?? '') }}</textarea>
    <span class="admin-form-hint">You can use HTML formatting in this description.</span>
    @error('description') <span class="admin-form-error">{{ $message }}</span> @enderror
</div>

<div class="admin-form-field">
    <label for="price">Price (USD)</label>
    <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '') }}" @if($errors->has('price')) aria-invalid="true" @endif>
    @error('price') <span class="admin-form-error">{{ $message }}</span> @enderror
</div>

<div class="admin-form-field">
    <label class="admin-form-check" for="is_feature">
        <input id="is_feature" type="checkbox" name="is_feature" value="1" @checked(old('is_feature', $product->is_feature ?? false))>
        Feature this product
    </label>
</div>

<div class="admin-form-field">
    <label for="main_image">Main image</label>
    @if(isset($product) && $product->main_image)
        <img class="admin-form-image-preview" src="{{ asset('storage/' . $product->main_image) }}" alt="Current image for {{ $product->title }}">
    @endif
    <input id="main_image" type="file" name="main_image" accept="image/*" @if($errors->has('main_image')) aria-invalid="true" @endif>
    @error('main_image') <span class="admin-form-error">{{ $message }}</span> @enderror
</div>

<div class="admin-form-field">
    <label for="images">Additional images</label>
    @if(isset($product))
        <div class="admin-form-tags">
            @foreach(($product->images ?? collect()) as $image)
                <img class="admin-form-image-preview" src="{{ asset('storage/' . $image->image) }}" alt="Additional image for {{ $product->title }}">
            @endforeach
        </div>
    @endif
    <input id="images" type="file" name="images[]" accept="image/*" multiple>
    <span class="admin-form-hint">Select one or more images.</span>
    @foreach($errors->get('images.*') as $imageErrors)
        @foreach($imageErrors as $message)
            <span class="admin-form-error">{{ $message }}</span>
        @endforeach
    @endforeach
</div>

<fieldset class="admin-form-field admin-form-field--full admin-form-fieldset">
    <legend>Product tags</legend>
    @php
        $selected = old('tags', isset($product) ? $product->tags->pluck('id')->all() : []);
    @endphp
    <div class="admin-form-tags">
        @foreach($tags as $tag)
            <label>
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selected))>
                {{ $tag->title }} <span>({{ $tag->type }})</span>
            </label>
        @endforeach
    </div>
    @foreach($errors->get('tags.*') as $tagErrors)
        @foreach($tagErrors as $message)
            <span class="admin-form-error">{{ $message }}</span>
        @endforeach
    @endforeach
</fieldset>

<div class="admin-form-field admin-form-field--full">
    <label class="admin-form-check" for="has_color">
        <input id="has_color" type="checkbox" name="has_color" value="1" @checked(old('has_color', $product->color ?? false))>
        This product has a color
    </label>
    <label for="color">Product color</label>
    <input id="color" type="color" name="color" value="{{ old('color', $product->color ?? '#cf6c7a') }}">
    @error('color') <span class="admin-form-error">{{ $message }}</span> @enderror
</div>
