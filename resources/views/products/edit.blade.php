@extends('layouts.main')

@section('title', 'Modify Detail | Anya Store')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-5">
                <h2 class="fw-light text-uppercase" style="letter-spacing: 5px;">Curate</h2>
                <p class="text-muted">Modify the details of <strong>{{ $product->name }}</strong></p>
            </div>

            <div class="card border-0 shadow-sm rounded-0 p-4">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-4">
                        @if($product->image)
                        <div class="col-12 text-center mb-3">
                            <img src="{{ asset('storage/' . $product->image) }}" class="img-thumbnail rounded-0 border-0 shadow-sm" style="height: 150px;">
                            <p class="small text-muted mt-2">Current Cover Image</p>
                        </div>
                        @endif

                        <div class="col-md-6">
                            <label class="small text-uppercase fw-bold text-muted mb-2">Category</label>
                            <select name="category_id" class="form-select rounded-0 border-light bg-light">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="small text-uppercase fw-bold text-muted mb-2">Item Name</label>
                            <input type="text" name="name" value="{{ $product->name }}" class="form-control rounded-0 border-light bg-light" required>
                        </div>

                        <div class="col-12">
                            <label class="small text-uppercase fw-bold text-muted mb-2">Update Image (Leave blank to keep current)</label>
                            <input type="file" name="image" class="form-control rounded-0 border-light bg-light">
                        </div>

                        <div class="col-12">
                            <label class="small text-uppercase fw-bold text-muted mb-2">The Story</label>
                            <textarea name="description" class="form-control rounded-0 border-light bg-light" rows="4">{{ $product->description }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="small text-uppercase fw-bold text-muted mb-2">Price (IDR)</label>
                            <input type="number" name="price" value="{{ $product->price }}" class="form-control rounded-0 border-light bg-light" required>
                        </div>

                        <div class="col-md-6">
                            <label class="small text-uppercase fw-bold text-muted mb-2">Inventory Stock</label>
                            <input type="number" name="stock" value="{{ $product->stock }}" class="form-control rounded-0 border-light bg-light" required>
                        </div>

                        <div class="col-12 mt-5 d-flex justify-content-between">
                            <a href="{{ route('products.index') }}" class="btn btn-link text-dark text-decoration-none px-0">
                                <i class="bi bi-arrow-left"></i> Discard Changes
                            </a>
                            <button type="submit" class="btn btn-dark rounded-0 px-5 shadow">Update Piece</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 