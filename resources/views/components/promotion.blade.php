@props([
    'promotions'
])
<div class="container">
    
    <div class="product-slider-wrapper">
        <button class="product-slider-nav prev" id="prevProduct">
            <i class="fas fa-chevron-left"></i>
        </button>
        <div class="product-slider">
            <div class="product-slider-track" id="productTrack">
                @foreach($promotions as $promotion)
                                <div class="coupon-card">
                                    <div class="coupon-left">
                                        {{ $promotion->code }}
                                    </div>

                                    <div class="coupon-right">
                                        <div>
                                            <div class="coupon-desc">
                                                {{ $promotion->description }}
                                            </div>

                                            <a href="#" class="coupon-condition">
                                                <i class="fas fa-info-circle me-1"></i> Điều kiện
                                            </a>
                                        </div>

                                        <div class="coupon-footer">
                                            <div class="coupon-date">
                                                {{ $promotion->date }}
                                             </div>


                                        @if($promotion->active === false)
                                            <button class="btn-coupon-disabled">
                                                    Hết hạn
                                            </button>
                                         @else
                                            <button class="btn-coupon-active">
                                                    Lưu
                                                </button>
                                        @endif
                                        </div>
                                    </div>
                                </div>
                @endforeach
            </div>
        </div>

        <button class="product-slider-nav next" id="nextProduct">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</div>