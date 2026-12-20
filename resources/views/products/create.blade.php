@extends('layouts.main')

@section('title', 'Add New Piece | Anya Store')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-5">
                <h2 class="fw-light text-uppercase" style="letter-spacing: 5px;">Inventory</h2>
                <p class="text-muted">Add a new exquisite piece to your collection</p>
            </div>

            <div class="card border-0 shadow-sm rounded-0 p-4">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small text-uppercase fw-bold text-muted mb-2">Category</label>
                            <select name="category_id" class="form-select rounded-0 border-light bg-light">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="small text-uppercase fw-bold text-muted mb-2">Item Name</label>
                            <input type="text" name="name" class="form-control rounded-0 border-light bg-light" placeholder="e.g. Silk Evening Dress" required>
                        </div>

                        <div class="col-12">
                            <label class="small text-uppercase fw-bold text-muted mb-2">Product Image</label>
                            <input type="file" name="image" class="form-control rounded-0 border-light bg-light">
                        </div>

                        <div class="col-12">
                            <label class="small text-uppercase fw-bold text-muted mb-2">The Story (Description)</label>
                            <textarea name="description" class="form-control rounded-0 border-light bg-light" rows="4" placeholder="Describe the fabric, fit, and feel..."></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="small text-uppercase fw-bold text-muted mb-2">Price (IDR)</label>
                            <input type="number" name="price" class="form-control rounded-0 border-light bg-light" placeholder="0" required>
                        </div>

                        <div class="col-md-6">
                            <label class="small text-uppercase fw-bold text-muted mb-2">Inventory Stock</label>
                            <input type="number" name="stock" class="form-control rounded-0 border-light bg-light" placeholder="0" required>
                        </div>

                        <div class="col-12 mt-5 d-flex justify-content-between">
                            <a href="{{ route('products.index') }}" class="btn btn-link text-dark text-decoration-none px-0">
                                <i class="bi bi-arrow-left"></i> Return to Gallery
                            </a>
                            <button type="submit" class="btn btn-dark rounded-0 px-5 shadow">Save Collection</button>
                        </div>
                    </div>
                </form> 
            </div> 
        </div> 
    </div>
</div>

<style>
    body { background-color: #fcfcfc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .form-control:focus, .form-select:focus { 
        border-color: #000; 
        box-shadow: none; 
        background-color: #fff;
    }
</style>
@endsection