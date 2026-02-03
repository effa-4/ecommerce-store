@extends('admin.layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('page-actions')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        Add New Category
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            @if($categories->count() > 0)
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Products</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td>{{ $category->name }}</td>
                                <td>
                                    @if($category->products_count > 0)
                                        <a href="{{ route('admin.products.index', ['category' => $category->id]) }}"
                                            class="badge bg-primary text-decoration-none"
                                            style="font-size: 0.875rem; padding: 0.35rem 0.65rem;">
                                            {{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}
                                        </a>
                                    @else
                                        <span class="badge bg-secondary" style="font-size: 0.875rem; padding: 0.35rem 0.65rem;">
                                            No products
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                        class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                {{ $category->products_count > 0 ? 'disabled' : ''}}>
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>
            @else
                <p class="text-muted">No categories yet</p>
            @endif
        </div>
    </div>
@endsection


