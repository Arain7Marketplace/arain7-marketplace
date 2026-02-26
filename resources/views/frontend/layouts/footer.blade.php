<footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="mb-4"><i class="fas fa-store text-primary me-2"></i>آرائیں مارکیٹ</h5>
                <p class="text-muted">پاکستان کا سب سے بڑا آن لائن مارکیٹ پلیس۔ لاکھوں پروڈکٹس، بہترین قیمتیں اور تیز ترین ڈلیوری۔</p>
                <div class="social-links">
                    <a href="#" class="btn btn-outline-light btn-sm me-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm me-2"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm me-2"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm me-2"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            
            <div class="col-md-2 mb-4">
                <h6 class="mb-4">معلومات</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('about') }}" class="text-muted text-decoration-none">ہمارے بارے میں</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-muted text-decoration-none">رابطہ کریں</a></li>
                    <li class="mb-2"><a href="{{ route('privacy') }}" class="text-muted text-decoration-none">پرائیویسی پالیسی</a></li>
                    <li class="mb-2"><a href="{{ route('terms') }}" class="text-muted text-decoration-none">شرائط و ضوابط</a></li>
                </ul>
            </div>
            
            <div class="col-md-4 mb-4">
                <h6 class="mb-4">نیوز لیٹر</h6>
                 <p class="text-muted">تازہ ترین ڈیلز اور آفرز کے لیے سبسکرائب کریں۔</p>
                 <div class="input-group">
                 <input type="email" class="form-control" placeholder="آپ کا ای میل">
                 <button class="btn btn-primary" type="button">سبسکرائب</button>
         </div>
            
            <div class="col-md-4 mb-4">
                <h6 class="mb-4">نیوز لیٹر</h6>
                <p class="text-muted">تازہ ترین ڈیلز اور آفرز کے لیے سبسکرائب کریں۔</p>
                <form action="{{ route('newsletter.subscribe') }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="آپ کا ای میل" required>
                        <button class="btn btn-primary" type="submit">سبسکرائب</button>
                    </div>
                </form>
                <div class="mt-4">
                    <img src="{{ asset('assets/images/payment-methods.png') }}" alt="Payment Methods" class="img-fluid" style="max-height: 40px;">
                </div>
            </div>
        </div>
        
        <hr class="my-4 bg-secondary">
        
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <small class="text-muted">&copy; {{ date('Y') }} آرائیں مارکیٹ۔ جملہ حقوق محفوظ ہیں۔</small>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small class="text-muted">Powered by <a href="#" class="text-primary text-decoration-none">Arain7</a></small>
            </div>
        </div>
    </div>
</footer>
