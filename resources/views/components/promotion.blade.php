@props([
    'promotions'
])
<div class="container">
    <div class="section-header">
        <h2 class="section-title">
            <i class="fas fa-fire"></i>
            Phiếu giảm giá
        </h2>
    </div>
    <div class="product-slider-wrapper" data-slider-count="{{ $promotions->count()}}" data-slider-width = "510">
        <button type="button" class="product-slider-nav prev" id="prevProduct">
            <i class="fas fa-chevron-left"></i>
        </button>
        <div class="product-slider">
            <div class="product-slider-track" id="productTrack">
                @foreach($promotions as $promotion)
                                <div class="promotion-card">
                                    <div class="promotion-left">
                                        {{$promotion->code}}
                                    </div>

                                    <div class="promotion-right">
                                        <div>
                                            <div class="promotion-desc">
                                                {{ $promotion->description }}
                                            </div>

                                            <div href="#" class="promotion-condition">
                                                <i class="fas fa-info-circle me-1"></i> Điều kiện
                                            </div>
                                        </div>

                                        <div class="promotion-footer">
                                            <div class="promotion-date-start">
                                                {{ $promotion->starts_at->format('d/m/Y') }}
                                            </div>
                                            <div class="promotion-date-end" hidden>
                                                {{ $promotion->ends_at->format('d/m/Y') }}
                                            </div>
                                            @if($promotion->type === 'fixed')
                                            <div class="promotion-value" hidden>
                                                {{ $promotion->value }}
                                            </div>
                                            @else 
                                            <div class="promotion-value-percent" hidden>
                                                {{ $promotion->value }}
                                            </div>
                                            @endif
                                            @if($promotion->active === false)
                                            <button type="button" class="btn-promotion-disabled">
                                                    Hết hạn
                                            </button>
                                            @else
                                            <button type="button" class="btn-promotion-active">
                                                    Sao chép
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                @endforeach
            </div>
        </div>

        <button type="button" class="product-slider-nav next" id="nextProduct">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</div>

<div class=" position-relative promo-popup-contain" hidden>
    <div class=" 
        popup-inf position-fixed mt-4 card card-body d-flex justify-content-between 
        align-items-center start-50 top-50 translate-middle blinking-border"
        style="">
        <div class="d-flex flex-column justify-content-center align-items-center" style="width:400px">
            <h3 class="promotion-code-inf"></h3>
            <p class="text-center promotion-desc-inf"></p>
           <div class="d-flex justify-content-between  row " style="width:100%;">
                <div class=" col-5">
                    <span  class="label">Từ:</span>
                    <span class="promotion-start-date"></span>
                </div>
                <div class=" col-5">
                    <span class=" label">Đến:</span>
                    <span class="mb-3 promotion-end-date"></span>
                </div>
           </div>
           <div class="d-flex justify-content-between row " style="width:100%;">
               <div class=" col-5">
                    <span class="label">Giảm:</span>
                    <span class="mb-3 promotion-val-inf fw-bold"></span>
               </div>
               {{-- <div class=" col-5">
                <span class="label">Số lượt còn lại:</span>
                 <span class="mb-3 promotion-count fw-bold">3</span>
               </div> --}}
           </div >
            <div class="d-flex justify-content-between pt-3 align-items-center row " style="width:100%;">
                <button type="button" class=" justify-content-center col-6  rounded-2 btn border border-neutral-50 promotion-popup-close"
                    style="width:40%; color:var(--text);">Đóng</button>
                <button type="button"
                 class=" justify-content-center col-6 border-1 rounded-2 btn promotion-popup-copy"
                    style="color:var(--text); width:40% ;border-color: var(--primary);">Sao chép</button>
            </div>
        </div>
    </div>
</div>
