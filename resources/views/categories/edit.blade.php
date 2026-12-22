@extends('layouts.site')

@section('content')
    <h1>Edit Category</h1>

    <form method="POST" action="{{ route('categories.update', $category) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p>
            <label>Title</label><br>
            <input type="text" name="title" value="{{ old('title', $category->title) }}">
            @error('title') <span style="color:red">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Description</label><br>
            <textarea name="description" rows="3">{{ old('description', $category->description) }}</textarea>
        </p>

        <p>
            <label>Image</label><br>
            @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" width="80"><br>
            @endif
            <input type="file" name="image">
        </p>

        <button type="submit">Update</button>
    </form>
@endsection