@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-lg-8">
        <div class="card text-center p-5">
            <div class="card-body">
                <div class="mb-4">
                    <div class="avatar-circle mx-auto" style="width:80px; height:80px; background:linear-gradient(135deg, #4f46e5, #7c3aed); border-radius:50%; display:flex; align-items:center; justify-content:center;">
                        <i class="bi bi-person-fill fs-1 text-white"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h2>
                <p class="text-muted mb-4">You are logged in. Let’s start managing your products.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4">
                    <i class="bi bi-box-seam me-2"></i>Browse Products
                </a>
            </div>
        </div>
    </div>
</div>
@endsection