@extends('admin.layouts.app')

@section('title', 'Collections')
@section('content')
    <div class="card">
        <div class="page-head">
            <h3 class="page-title">Curated Collections & Categories ({{ $categories->total() }})</h3>
            <div class="toolbar">
                <form method="GET" class="toolbar">
                    <input type="text" class="search-input" name="q" value="{{ request('q') }}" placeholder="Search collections...">
                    <button class="btn btn-secondary">Search</button>
                </form>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Add Collection</a>
            </div>
        </div>

        @if($categories->isEmpty())
            <p class="muted">No collections found.</p>
        @else
        <div class="table-wrap">
        <table>
            <thead><tr><th>Cover Picture</th><th>Collection Name</th><th>Outfits</th><th>Display Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($categories as $category)
                @php
                    $imgUrl = $category->image_url ?: ($category->image ? asset('storage/'.$category->image) : asset('storage/categories/' . Str::slug($category->name) . '.jpg'));
                @endphp
                <tr>
                    <td>
                        @if($imgUrl)
                            <img class="img-thumb" src="{{ $imgUrl }}" alt="{{ $category->name }}" style="width:50px; height:68px; object-fit:cover; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.1);">
                        @else
                            <span class="muted" style="font-size:24px;">✨</span>
                        @endif
                    </td>
                    <td>
                        <strong style="color: #181513; font-size:14px;">{{ $category->name }}</strong>
                        @if($category->description)
                            <div class="muted" style="font-size:11px; margin-top:2px;">{{ Str::limit($category->description, 50) }}</div>
                        @endif
                    </td>
                    <td><span class="badge badge-gold">{{ $category->products_count }} {{ Str::plural('outfit', $category->products_count) }}</span></td>
                    <td>@if($category->status === 'active')<span class="badge badge-success">Active in Store</span>@else<span class="badge badge-danger">Hidden</span>@endif</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-secondary btn-sm">Change Picture & Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Delete this collection?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div class="pagination">{{ $categories->links() }}</div>
        @endif
    </div>
@endsection
