@extends('layouts.main')

@section('title', 'Your Shopping Bag')

@section('content')
<div class="container py-5">
    <h2 class="fw-light mb-5 text-uppercase" style="letter-spacing: 3px;">Shopping Bag</h2>
    
    @if(session('cart') && count(session('cart')) > 0)
        <div class="row g-5">
            <div class="col-lg-8">
                <div class="table-responsive">
                    <table class="table align-middle border-bottom">
                        <thead class="text-uppercase small fw-bold text-muted">
                            <tr>
                                <th style="min-width: 200px;">Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach(session('cart') as $id => $details)
                                @php $total += $details['price'] * $details['quantity']; @endphp
                                <tr>
                                    <td class="py-4">
                                        <div class="d-flex align-items-center">
                                            @if(isset($details['image']))
                                                <img src="{{ asset('storage/' . $details['image']) }}" width="70" height="90" class="me-3 shadow-sm" style="object-fit: cover;">
                                            @endif
                                            <span class="fw-semibold small text-uppercase">{{ $details['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="small">Rp {{ number_format($details['price'], 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <input type="number" name="quantity" value="{{ $details['quantity'] }}" 
                                                   class="form-control form-control-sm text-center rounded-0 border-dark" 
                                                   style="width: 60px;" min="1" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="small fw-bold">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm p-0 text-muted" onclick="return confirm('Remove item?')">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-link text-dark text-decoration-none small p-0 mt-3 text-uppercase fw-bold">
                    <i class="bi bi-arrow-left me-2"></i> Continue Shopping
                </a>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 bg-light rounded-0 p-4">
                    <h5 class="text-uppercase small fw-bold mb-4" style="letter-spacing: 2px;">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-3 small text-muted">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small text-muted">
                        <span>Shipping</span>
                        <span class="text-uppercase italic" style="font-size: 0.7rem;">Calculated at checkout</span>
                    </div>
                    <hr class="my-4">
                    <div class="d-flex justify-content-between mb-5">
                        <span class="fw-bold text-uppercase small">Total</span>
                        <span class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    {{-- WHATSAPP CHECKOUT LOGIC --}}
                    @php
                        $phoneNumber = '6281939197550'; 
                        
                        $message = "Halo ANYA STORE, saya ingin memesan produk berikut:\n\n";
                        foreach(session('cart') as $details) {
                            $message .= "• " . $details['name'] . " (x" . $details['quantity'] . ") - Rp " . number_format($details['price'] * $details['quantity'], 0, ',', '.') . "\n";
                        }
                        $message .= "\n*Total: Rp " . number_format($total, 0, ',', '.') . "*\n\nMohon informasi selanjutnya untuk pengiriman. Terima kasih.";
                        
                        $waUrl = "https://wa.me/" . $phoneNumber . "?text=" . urlencode($message);
                    @endphp

                    <a href="{{ $waUrl }}" target="_blank" class="btn btn-dark w-100 rounded-0 py-3 text-uppercase fw-bold shadow-sm" style="font-size: 0.8rem; letter-spacing: 2px;">
                        Proceed to Checkout (WA)
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5 border">
            <i class="bi bi-bag-x display-1 text-muted mb-4 d-block"></i>
            <p class="text-muted text-uppercase small tracking-widest">Your bag is currently empty.</p>
            <a href="{{ route('products.index') }}" class="btn btn-dark rounded-0 px-5 mt-3 text-uppercase fw-bold small">Explore Collection</a>
        </div>
    @endif
</div>
@endsection