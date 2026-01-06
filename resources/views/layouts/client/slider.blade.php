<!-- Hero Slider -->
<section class="hero-slider">
    <div class="slider-container">
        <!-- Slide 1 -->
        <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1513104890138-7c749659a591?w=1920');">
            <div class="slide-overlay"></div>
            <div class="container">
                <div class="slide-content">
                    <div class="slide-label">Tối EGA FOOD</div>
                    <h1 class="slide-title">PIZZA ĐẾ DÀY<br>HẢO HẠNG</h1>
                    <p class="slide-description">Thưởng thức pizza Ý truyền thống với đế dày giòn tan, phô mai béo ngậy và nguyên liệu cao cấp.</p>
                    <a href="{{ route('client.menuFoodItem') }}" class="btn-order">
                        ĐẶT NGAY
                        <i class="fas fa-arrow-right"></i>
                    </a >
                    <div class="slide-badge">
                        <span class="slide-badge-percent">50%</span>
                        <span class="slide-badge-text">OFF</span>
                    </div>
                </div>
            </div>
            <div class="floating-element floating-1">🍕</div>
            <div class="floating-element floating-2">🍅</div>
            <div class="floating-element floating-3">🌿</div>
        </div>

        <!-- Slide 2 -->
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=1920');">
            <div class="slide-overlay"></div>
            <div class="container">
                <div class="slide-content">
                    <div class="slide-label">Món mới hấp dẫn</div>
                    <h1 class="slide-title">BURGER BÒ<br>THƯỢNG HẠNG</h1>
                    <p class="slide-description">100% thịt bò Úc nhập khẩu, rau củ tươi ngon, sốt đặc biệt độc quyền của chúng tôi.</p>
                    <a href="{{ route('client.menuFoodItem') }}" class="btn-order">
                        KHÁM PHÁ NGAY
                        <i class="fas fa-arrow-right"></i>
                    </a >
                    <div class="slide-badge">
                        <span class="slide-badge-percent">30%</span>
                        <span class="slide-badge-text">OFF</span>
                    </div>
                </div>
            </div>
            <div class="floating-element floating-1">🍔</div>
            <div class="floating-element floating-2">🥬</div>
            <div class="floating-element floating-3">🧀</div>
        </div>

        <!-- Slide 3 -->
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=1920');">
            <div class="slide-overlay"></div>
            <div class="container">
                <div class="slide-content">
                    <div class="slide-label">Combo tiết kiệm</div>
                    <h1 class="slide-title">PIZZA HAWAII<br>COMBO GIA ĐÌNH</h1>
                    <p class="slide-description">2 Pizza size L + 4 Nước ngọt + 1 Salad. Hoàn hảo cho bữa tiệc gia đình cuối tuần.</p>
                    <a href="{{ route('client.menuFoodItem') }}" class="btn-order">
                        ĐẶT COMBO NGAY
                        <i class="fas fa-arrow-right"></i>
                    </a >
                    <div class="slide-badge">
                        <span class="slide-badge-percent">40%</span>
                        <span class="slide-badge-text">OFF</span>
                    </div>
                </div>
            </div>
            <div class="floating-element floating-1">🍍</div>
            <div class="floating-element floating-2">🍕</div>
            <div class="floating-element floating-3">🥤</div>
        </div>
    </div>

    <!-- Slider Navigation -->
    <div class="slider-nav">
        <button class="slider-btn prev-btn">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="slider-btn next-btn">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>

    <!-- Slider Dots -->
    <div class="slider-dots">
        <span class="dot active" data-slide="0"></span>
        <span class="dot" data-slide="1"></span>
        <span class="dot" data-slide="2"></span>
    </div>
</section>
