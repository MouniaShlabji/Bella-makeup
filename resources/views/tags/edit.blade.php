@extends('layouts.site')

@section('content')
    <h1>Edit Tag</h1>

    <form method="POST" action="{{ route('tags.update', $tag) }}">
        @csrf
        @method('PUT')
        <p>
            <label>Title</label><br>
            <input type="text" name="title" value="{{ old('title', $tag->title) }}">
            @error('title') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Type</label><br>
            <select name="type">
                <option value="color" {{ old('type', $tag->type) === 'color' ? 'selected' : '' }}>Color</option>
                <option value="size" {{ old('type', $tag->type) === 'size' ? 'selected' : '' }}>Size</option>
                <option value="type">Product type</option>
            </select>
        </p>
        <p>
    <label>Color</label>
    <input type="color" name="color" value="{{ old('color', $tag->color ?? '#cf6c7a') }}">
</p>
        <p>
            <label>Description</label><br>
            <textarea name="description" rows="3">{{ old('description', $tag->description) }}</textarea>
        </p>
        <button type="submit">Update</button>
    </form>
@endsection