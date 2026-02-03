@extends('admin.layouts.admin')

@section('title', ' Create Category')
@section('page-title', 'Create Category')

@section('page-actions')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        Back to Categories
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Create Product</button>
        </form>
        </div>
    </div>
@endsection
