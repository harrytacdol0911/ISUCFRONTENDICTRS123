@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Products Management</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Add Product
    </a>
</div>

<div class="card p-4 mb-4">
    <form method="GET" action="{{ route('products.index') }}" id="filter-form">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="search" class="form-label fw-bold small">Search</label>
                <input type="text" name="search" id="search" class="form-control"
                       placeholder="Product name..." value="{{ $params['search'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label for="min_price" class="form-label fw-bold small">Min Price</label>
                <input type="number" name="min_price" id="min_price" class="form-control"
                       step="0.01" min="0" value="{{ $params['min_price'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label for="max_price" class="form-label fw-bold small">Max Price</label>
                <input type="number" name="max_price" id="max_price" class="form-control"
                       step="0.01" min="0" value="{{ $params['max_price'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label for="min_quantity" class="form-label fw-bold small">Min Quantity</label>
                <input type="number" name="min_quantity" id="min_quantity" class="form-control"
                       min="0" value="{{ $params['min_quantity'] ?? '' }}">
            </div>
            <div class="col-md-2">
                <label for="sort" class="form-label fw-bold small">Sort By</label>
                <select name="sort" id="sort" class="form-select">
                    <option value="">Default</option>
                    <option value="product_name" {{ ($params['sort'] ?? '') == 'product_name' ? 'selected' : '' }}>Name</option>
                    <option value="price" {{ ($params['sort'] ?? '') == 'price' ? 'selected' : '' }}>Price</option>
                    <option value="quantity" {{ ($params['sort'] ?? '') == 'quantity' ? 'selected' : '' }}>Quantity</option>
                </select>
            </div>
            <div class="col-md-1">
                <label for="order" class="form-label fw-bold small">Order</label>
                <select name="order" id="order" class="form-select">
                    <option value="asc" {{ ($params['order'] ?? 'asc') == 'asc' ? 'selected' : '' }}>ASC</option>
                    <option value="desc" {{ ($params['order'] ?? 'asc') == 'desc' ? 'selected' : '' }}>DESC</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100"><i class="bi bi-funnel me-1"></i>Apply</button>
            </div>
        </div>
    </form>
</div>

@if(isset($errorMessage))
    <div class="alert alert-danger">{{ $errorMessage }}</div>
@endif

@if(count($products) > 0)
    <div class="row">
        @foreach($products as $product)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card product-card h-100">
                    <img src="{{ $product->image ? Storage::url($product->image) : 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=300&fit=crop' }}"
                         class="card-img-top product-img" alt="{{ $product->product_name }}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->product_name }}</h5>
                        <div class="mb-3">
                            <span class="badge bg-primary-subtle text-primary fw-semibold me-2">${{ number_format($product->price, 2) }}</span>
                            <span class="badge bg-success-subtle text-success fw-semibold">{{ $product->quantity }} in stock</span>
                        </div>

                        @if(auth()->check() && auth()->id() === $product->user_id)
                            <div class="mt-auto d-flex gap-2">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning flex-grow-1">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                      onsubmit="return confirm('Delete this product?')" class="flex-grow-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5">
        <div class="card p-5">
            <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
            <h5>No products found</h5>
            <p class="text-muted">Try adjusting your filters or <a href="{{ route('products.create') }}">add a new product</a>.</p>
        </div>
    </div>
@endif

@if(!empty($pagination) && $pagination['last_page'] > 1)
    <nav class="d-flex justify-content-center mt-4">
        <ul class="pagination">
            <li class="page-item {{ $pagination['current_page'] == 1 ? 'disabled' : '' }}">
                <a class="page-link" href="?page={{ $pagination['current_page'] - 1 }}&{{ http_build_query(request()->except('page')) }}"><i class="bi bi-chevron-left"></i></a>
            </li>
            @for ($i = 1; $i <= $pagination['last_page']; $i++)
                <li class="page-item {{ $i == $pagination['current_page'] ? 'active' : '' }}">
                    <a class="page-link" href="?page={{ $i }}&{{ http_build_query(request()->except('page')) }}">{{ $i }}</a>
                </li>
            @endfor
            <li class="page-item {{ $pagination['current_page'] == $pagination['last_page'] ? 'disabled' : '' }}">
                <a class="page-link" href="?page={{ $pagination['current_page'] + 1 }}&{{ http_build_query(request()->except('page')) }}"><i class="bi bi-chevron-right"></i></a>
            </li>
        </ul>
    </nav>
@endif
@endsection