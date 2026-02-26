<!-- ٹاپ بار -->
<small>
    <i class="fas fa-phone-alt me-2"></i> 0800-12345
    <i class="fas fa-envelope ms-3 me-2"></i> info@arain7.com
</small>

<!-- مینو -->
<a class="navbar-brand fw-bold fs-3" href="{{ url('/') }}">
    <i class="fas fa-store text-primary me-2"></i>Arain Market
</a>

<ul class="navbar-nav mx-auto">
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/') }}">Home</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('products.index') }}">Products</a>
    </li>
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            Categories
        </a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Electronics</a></li>
            <li><a class="dropdown-item" href="#">Fashion</a></li>
            <li><a class="dropdown-item" href="#">Home & Kitchen</a></li>
            <li><a class="dropdown-item" href="#">Sports</a></li>
        </ul>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('sellers.index') }}">Sellers</a>
    </li>
</ul>

<!-- سرچ بار -->
<input class="form-control" type="search" name="q" placeholder="Search products..." aria-label="Search">

<!-- لاگ ان/رجسٹر -->
<a href="{{ route('login') }}" class="text-white me-3">Login</a>
<a href="{{ route('register') }}" class="text-white">Register</a>