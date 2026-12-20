@extends('layouts.main')

@section('title', 'Anya Store | Premium Apparel')

@section('content')
<div class="position-relative overflow-hidden bg-white mb-5" style="height: 75vh;">
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-md-6 py-5">
                <h6 class="text-uppercase tracking-widest text-muted mb-3" style="letter-spacing: 4px; font-size: 0.7rem;">New Arrivals 2026</h6>
                <h1 class="display-1 fw-light mb-4" style="font-family: 'Playfair Display', serif; line-height: 1.1;">Elegance in <br><strong>Simplicity</strong></h1>
                <p class="lead text-muted mb-5 w-75" style="font-size: 0.9rem; line-height: 1.8;">Discover our curated collection of contemporary essentials designed for the modern individual.</p>
                <a href="#collection" class="btn btn-dark px-5 py-3 rounded-0 text-uppercase fw-bold shadow-sm" style="font-size: 0.7rem; letter-spacing: 2px;">Shop Collection</a>
            </div>
            <div class="col-md-6 d-none d-md-block h-100 p-0">
                <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=800&q=80" 
                     alt="Fashion Hero" class="w-100 h-100" style="object-fit: cover; border-radius: 300px 0 0 0;">
            </div>
        </div>
    </div>
</div>

<div class="container mb-5" id="collection">
    <div class="text-center mb-5 mt-5">
        <h2 class="fw-light text-uppercase mb-2" style="letter-spacing: 6px; font-family: 'Playfair Display', serif;">
            {{ request('category') ? request('category') : 'Our Catalog' }}
        </h2>
        @if(request('category'))
            <a href="{{ route('products.index') }}" class="text-muted small text-decoration-none border-bottom border-muted pb-1 text-uppercase tracking-widest" style="font-size: 0.6rem;">Show All Collections</a>
        @endif
    </div>

    <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-3">
        <div class="text-muted small text-uppercase" style="letter-spacing: 1px; font-size: 0.65rem;">
            Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} pieces
        </div>
        
        @if(auth()->check() && auth()->user()->is_admin)
            <a href="{{ route('products.create') }}" class="btn btn-outline-dark btn-sm rounded-0 px-3 text-uppercase fw-bold" style="font-size: 0.6rem; letter-spacing: 1px;">
                <i class="bi bi-plus-lg me-1"></i> Add New Piece
            </a>
        @endif
    </div>

    <div class="row g-4 g-lg-5">
        @forelse($products as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 border-0 rounded-0 product-card bg-transparent">
                <div class="position-relative overflow-hidden bg-light" style="aspect-ratio: 3/4;">
                    <span class="position-absolute top-0 start-0 m-3 badge bg-white text-dark fw-bold rounded-0 px-2 py-1 shadow-sm" style="z-index: 2; font-size: 0.6rem; letter-spacing: 1px;">
                        {{ strtoupper($product->category->name) }}
                    </span>
                    
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-100 h-100 transition-transform" style="object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/600x800?text=Anya+Store" class="w-100 h-100" style="object-fit: cover;">
                    @endif

                    @if(auth()->check() && auth()->user()->is_admin)
                        <div class="product-overlay d-flex align-items-center justify-content-center">
                            <div class="d-flex gap-2">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-light btn-sm rounded-0 px-3 shadow-sm" style="font-size: 0.7rem;">EDIT</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Archive this item?')" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-dark btn-sm rounded-0 px-3 shadow-sm" style="font-size: 0.7rem;">REMOVE</button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="card-body px-0 pt-3 text-center">
                    <h6 class="text-uppercase fw-semibold mb-2" style="font-size: 0.75rem; letter-spacing: 2px;">{{ $product->name }}</h6>
                    <p class="text-muted mb-3" style="font-size: 0.8rem;">IDR {{ number_format($product->price, 0, ',', '.') }}</p>
                    
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-dark btn-sm w-100 rounded-0 py-2 text-uppercase tracking-widest" style="font-size: 0.6rem; font-weight: 600;">
                            Add to Bag
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted italic small tracking-widest">No pieces available in this category yet.</p>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5 pt-4">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>
@endsection