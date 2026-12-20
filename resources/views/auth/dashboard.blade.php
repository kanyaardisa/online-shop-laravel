@extends('layouts.main')

@section('title','Dashboard')

@section('content')
<div class="card mx-auto" style="max-width: 800px;">
    <div class="card-header">Dashboard</div>

    <div class="card-body">
        <h5>Welcome, {{ Auth::user()->name }}!</h5>
        <p>Anda sudah login ke sistem.</p>
    </div>
</div>
@endsection
