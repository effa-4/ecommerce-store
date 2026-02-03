 @extends('admin.layouts.admin')

@section('title', 'Products')
@section('page-title', 'Products')

@section('page-actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        Add New Product
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            @if($products->count() > 0)
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>
                                    @if($product->hasMedia('product-images'))
                                        <img src="{{ $product->getFirstMediaUrl('product-images') }}"
                                             style="width: 50px; height: 50px; object-fit: cover;"
                                             class="rounded">
                                    @else
                                        <div class="bg-light rounded" style="width: 50px; height: 50px;"></div>
                                    @endif
                                </td>
                                <td>{{ $product->name }}</td>
                                <td>
                                    @if($product->category)
                                        <span class="badge bg-info">{{ $product->category->name }}</span>
                                    @endif
                                </td>
                                <td>${{ number_format($product->price, 2) }}</td>
                                <td>
                                    @if($product->stock > 0)
                                        <span class="badge bg-success">{{ $product->stock }}</span>
                                    @else
                                        <span class="badge bg-danger">0</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @else
                <p class="text-muted">No products yet.</p>
            @endif
        </div>
    </div>
@endsection
