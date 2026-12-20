<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ANYA STORE | Haute Couture')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root { --dark-color: #1a1a1a; --light-muted: #888; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; color: #1a1a1a; }
        
        .navbar { 
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #f0f0f0;
            padding: 1rem 0;
        }
        .navbar-brand { 
            font-family: 'Playfair Display', serif; 
            letter-spacing: 4px; 
            font-size: 1.5rem;
        }
        .nav-link {
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 2px;
            font-weight: 600;
            color: #1a1a1a !important;
            margin: 0 10px;
        }
        .nav-link:hover { color: #888 !important; }

        .nav-admin {
            background-color: #000;
            color: #fff !important;
            padding: 5px 15px !important;
            margin-left: 10px;
        }

        .dropdown-menu {
            border-radius: 0;
            border: 1px solid #eee;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-top: 15px !important;
        }
        .dropdown-item {
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1px;
            padding: 10px 20px;
        }

        /* Category Scroll Area */
        .category-scroll-area {
            max-height: 280px;
            overflow-y: auto;
        }

        /* Pagination Styling Fix */
        .pagination { gap: 10px; }
        .pagination .page-link {
            border: none;
            color: #1a1a1a;
            background: transparent;
            font-size: 0.9rem;
        }
        .pagination .page-item.active .page-link {
            background-color: transparent;
            border-bottom: 2px solid #1a1a1a;
            color: #1a1a1a;
            font-weight: bold;
            border-radius: 0;
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-thumb { background: #1a1a1a; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">ANYA STORE</a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="bi bi-list fs-1"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">Collection</a>
                </li>

                @if(auth()->check() && auth()->user()->is_admin)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle nav-admin" href="#" role="button" data-bs-toggle="dropdown">Admin Panel</a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('products.create') }}">Add New Piece</a></li>
                            <li><a class="dropdown-item" href="{{ route('categories.index') }}">Manage Categories</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout Admin</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Categories</a>
                        <ul class="dropdown-menu shadow-lg border-0">
                            <li class="px-3 py-2 border-bottom">
                                <input type="text" id="catSearch" class="form-control form-control-sm border-0 bg-light" 
                                       placeholder="Search..." onkeyup="filterCategories()" style="font-size: 0.7rem;">
                            </li>
                            <div class="category-scroll-area" id="catList">
                                @php $navCategories = \App\Models\Category::all(); @endphp
                                @foreach($navCategories as $cat)
                                    <li class="cat-link-wrapper">
                                        <a class="dropdown-item small text-uppercase cat-item-text" href="{{ route('products.index', ['category' => $cat->name]) }}">{{ $cat->name }}</a>
                                    </li>
                                @endforeach
                            </div>
                        </ul>
                    </li>
                @endif

                <li class="nav-item ms-lg-3">
                    <form action="{{ route('products.index') }}" method="GET" class="d-flex border-bottom border-dark">
                        <input type="text" name="search" class="form-control form-control-sm border-0 bg-transparent rounded-0 p-0" placeholder="SEARCH..." value="{{ request('search') }}" style="font-size: 0.7rem; width: 100px; box-shadow: none;">
                        <button class="btn btn-sm p-0 ms-1" type="submit"><i class="bi bi-search"></i></button>
                    </form>
                </li>

                <li class="nav-item ms-lg-4">
                    <a class="nav-link position-relative px-0" href="{{ route('cart.index') }}">
                        <i class="bi bi-bag fs-5"></i>
                        @php $cartCount = count((array) session('cart')); @endphp
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark" style="font-size: 0.5rem; padding: 0.35em 0.65em;">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="py-5 border-top mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h4 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">ANYA STORE</h4>
                <p class="text-muted small w-75">Defining modern elegance through curated collections.</p>
            </div>
            <div class="col-md-3">
                <h6 class="text-uppercase mb-4 small fw-bold">Client Service</h6>
                <ul class="list-unstyled text-muted small">
                    <li><a href="{{ route('pages.contact') }}" class="text-decoration-none text-muted">Contact Us</a></li>
                    <li><a href="{{ route('pages.shipping') }}" class="text-decoration-none text-muted">Shipping & Returns</a></li>
                    <li><a href="{{ route('pages.care') }}" class="text-decoration-none text-muted">Care Guide</a></li>
                </ul>
            </div>
        </div>
        <div class="text-center mt-5 pt-4 border-top text-muted small">
            &copy; {{ date('Y') }} ANYA STORE.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterCategories() {
    let input = document.getElementById('catSearch').value.toLowerCase();
    let items = document.getElementsByClassName('cat-link-wrapper');
    for (let i = 0; i < items.length; i++) {
        let text = items[i].getElementsByClassName('cat-item-text')[0].innerText.toLowerCase();
        items[i].style.display = text.includes(input) ? "" : "none";
    }
}
</script>
</body>

{{-- Alert --}}
@if(session('success'))
    <div class="container-fluid position-fixed top-0 start-0 w-100" style="z-index: 9999; margin-top: 80px;">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="alert alert-dark text-center rounded-0 border-0 shadow-lg animate__animated animate__fadeInDown" role="alert" id="success-alert">
                    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                </div>
            </div>
        </div>
    </div>

    <script>
        // Alert akan hilang otomatis setelah 3 detik
        setTimeout(function() {
            let alert = document.getElementById('success-alert');
            if(alert) {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = "0";
                setTimeout(() => alert.remove(), 500);
            }
        }, 3000);
    </script>
@endif

</html>