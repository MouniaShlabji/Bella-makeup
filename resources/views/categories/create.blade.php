@extends('layouts.site')
@section('content')
    <h1>Add Category</h1>
    <form method="POST" action="{{ route('categories.store') }}" enctype="multipart/form-data">
        @csrf

        <p>
            <label>Title</label><br>
            <input type="text" name="title" value="{{ old('title') }}">
            @error('title') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Description</label><br>
            <textarea name="description" rows="3">{{ old('description') }}</textarea>
        </p>
        <p>
            <label>Image</label><br>
            <input type="file" name="image">
            @error('image') <span style="color:red">{{ $message }}</span> @enderror
        </p>
        <button type="submit">Save</button>
    </form>
@endsection