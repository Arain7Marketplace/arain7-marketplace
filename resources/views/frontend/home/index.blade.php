<!-- Popular Categories -->
<section class="categories-section mb-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Popular Categories</h2>
            <p class="text-muted">Shop from your favorite categories</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="card text-center p-3 shadow-sm">
                    <i class="fas fa-mobile-alt fa-3x text-primary mb-3"></i>
                    <h6>Mobile Phones</h6>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card text-center p-3 shadow-sm">
                    <i class="fas fa-laptop fa-3x text-success mb-3"></i>
                    <h6>Laptops</h6>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card text-center p-3 shadow-sm">
                    <i class="fas fa-tshirt fa-3x text-warning mb-3"></i>
                    <h6>Fashion</h6>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card text-center p-3 shadow-sm">
                    <i class="fas fa-home fa-3x text-danger mb-3"></i>
                    <h6>Home & Living</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="featured-products mb-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Featured Products</h2>
            <p class="text-muted">Check out our best products</p>
        </div>
        <div class="row g-4">
            @for($i=1; $i<=8; $i++)
            <div class="col-md-3 col-6">
                <div class="card h-100 shadow-sm">
                    <img src="https://via.placeholder.com/300x300/{{ rand(111111,999999) }}/ffffff?text=Product+{{ $i }}" class="card-img-top" alt="Product">
                    <div class="card-body">
                        <h6 class="card-title">Product {{ $i }}</h6>
                        <p class="text-muted mb-1"><small>Seller Name</small></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-primary mb-0">Rs. 1,{{ $i }}99</span>
                            <span class="badge bg-success">-20%</span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <button class="btn btn-primary w-100">
                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>

<!-- Features -->
<section class="features-section mb-5 bg-light py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6 text-center">
                <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                <h6>Fast Delivery</h6>
                <small class="text-muted">In 3-5 days</small>
            </div>
            <div class="col-md-3 col-6 text-center">
                <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                <h6>Secure Payment</h6>
                <small class="text-muted">100% Secure</small>
            </div>
            <div class="col-md-3 col-6 text-center">
                <i class="fas fa-undo-alt fa-3x text-warning mb-3"></i>
                <h6>Return Policy</h6>
                <small class="text-muted">7 days return</small>
            </div>
            <div class="col-md-3 col-6 text-center">
                <i class="fas fa-headset fa-3x text-danger mb-3"></i>
                <h6>24/7 Support</h6>
                <small class="text-muted">Always here to help</small>
            </div>
        </div>
    </div>
</section>