@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-lg-8">
        <div class="card p-4">
            <div class="card-body">
                <h3 class="fw-bold mb-4"><i class="bi bi-plus-circle me-2"></i>New Product</h3>

                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf

                    
                    <div class="mb-3">
                        <label for="product_name" class="form-label fw-bold">Product Name</label>
                        <input type="text" name="product_name" id="product_name"
                               class="form-control @error('product_name') is-invalid @enderror"
                               value="{{ old('product_name') }}" required placeholder="e.g., Wireless Headphones">
                        @error('product_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label fw-bold">Quantity</label>
                        <input type="number" name="quantity" id="quantity"
                               class="form-control @error('quantity') is-invalid @enderror"
                               value="{{ old('quantity') }}" min="0" required>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label fw-bold">Price</label>
                        <input type="number" name="price" id="price" step="0.01" min="0"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price') }}" required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label fw-bold">Product Image</label>
                        <input type="file" name="image" id="image"
                               class="form-control @error('image') is-invalid @enderror" required>
                        <div class="form-text">Accepted: jpeg, png, jpg, gif (max 2MB)</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-2"></i>Save Product
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection