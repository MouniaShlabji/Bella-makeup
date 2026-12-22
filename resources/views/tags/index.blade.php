@extends('layouts.site')

@section('content')
    <div class="admin-heading">
        <div>
            <span class="admin-eyebrow">Product details</span>
            <h1>Tags</h1>
            <p>Manage the labels and attributes used across your products.</p>
        </div>
        <a class="admin-action" href="{{ route('tags.create') }}">Add tag</a>
    </div>

    @if(session('success'))
        <p class="admin-alert" role="status">{{ session('success') }}</p>
    @endif

    <div class="admin-table-wrap">
        <table>
            <thead>
                <tr><th>#</th><th>Title</th><th>Slug</th><th>Type</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($tags->whereIn('type', ['type', 'size']) as $tag)
                    <tr>
                        <td>{{ $tag->id }}</td>
                        <td class="admin-item-title">{{ $tag->title }}</td>
                        <td>{{ $tag->slug }}</td>
                        <td><span class="admin-badge">{{ $tag->type }}</span></td>
                        <td class="admin-actions">
                            <a href="{{ route('tags.edit', $tag) }}">Edit</a>
                            <form action="{{ route('tags.destroy', $tag) }}" method="POST"
                                  onsubmit="return confirm('Delete this tag?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="admin-empty" colspan="5">No tags yet. Add a tag to describe your products.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection