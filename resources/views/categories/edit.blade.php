@extends('layouts.main')

@section('title','Edit Kategori')

@section('content')
<div class="card">
    <div class="card-header">Edit Kategori</div>

    <div class="card-body">
        <form method="POST" action="{{ route('categories.update',$category->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="name" value="{{ $category->name }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control">{{ $category->description }}</textarea>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
