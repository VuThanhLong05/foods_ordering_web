@extends('layouts.layout_client')

@section('title', $foodItem->name)

<link rel="stylesheet" href="{{ asset('assets/css/client/detailFoodItem.css') }}">

@section('content')
<div class="container my-4">
    <div class="card shadow mb-5">
        <div class="row g-0">
            <div class="col-md-5">
                <div class="p-3">
                    <div class="position-relative overflow-hidden rounded" style="height: 380px;">
                        @if($foodItem->image_path)
                        <img src="{{ asset('storage/' . $foodItem->image_path) }}"
                            alt="{{ $foodItem->name }}"
                            class="w-100 h-100"
                            style="object-fit: cover; object-position: center;">
                        @else
                        <div class="bg-light d-flex align-items-center justify-content-center h-100">
                            <i class="bi bi-image text-secondary" style="font-size: 4rem;"></i>
                        </div>
                        @endif

                        @if($foodItem->is_featured)
                        <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark px-2 py-1 shadow-sm">
                            <i class="bi bi-star-fill"></i> Nổi bật
                        </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Details Section -->
            <div class="col-md-7">
                <div class="card-body d-flex flex-column justify-content-between h-100 p-4">
                    <div>
                        <h1 class="h3 fw-bold mb-3">{{ $foodItem->name }}</h1>
                        <div class="w-100 gap-5 align-content-start d-flex">
                            @php
                                $rating = (!is_null($foodItem->rating) && !is_null($foodItem->rating)) ? App\utils\RatingUtil::avgRating($foodItem->rating,$foodItem->review_count) : 0;
                            @endphp
                            <x-five-star-rating :rating="$rating"/>
                            <div class="d-flex">
                                    <span class="label text-center product-sold-count align-content-end" style="font-size: medium;">Đã bán {{ is_null($foodItem->sold_count) ? '0' : numberToText($foodItem->sold_count) }}</span>
                                    <span class="label text-center product-sold-count align-content-end" style="font-size: medium;">Lượt đánh giá {{ is_null($foodItem->review_count) ? '0' : numberToText($foodItem->review_count) }}</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                            <span class="text-orange fw-bold fs-4">
                                {{ number_format($foodItem->price, 0, ',', '.') }}đ
                            </span>

                            @if($foodItem->pre_time)
                            <span class="badge bg-secondary d-flex align-items-center gap-1 px-2 py-1">
                                <i class="bi bi-clock"></i>
                                <small>{{ $foodItem->pre_time }} phút</small>
                            </span>
                            @endif
                        </div>

                        @if($foodItem->description)
                        <div class="mb-3">
                            <h6 class="fw-semibold mb-2">Mô tả</h6>
                            <p class="text-dark small mb-0 fst-italic">{{ $foodItem->description }}</p>
                        </div>
                        @endif

                        <div class="mb-3 d-flex align-items-center text-center">
                            <h6 class="fw-semibold mb-0">Danh mục:</h6>
                            <h6 class="ps-2 text-dark small mb-0">{{$foodItem->category->name ?? 'Chưa phân loại' }}</h6>
                        </div>

                        @if($foodItem->status == 1)
                        <div class="d-flex align-items-center text-success mb-3">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <small class="fw-semibold">Còn hàng</small>
                        </div>
                        @else
                        <div class="d-flex align-items-center text-danger mb-3">
                            <i class="bi bi-x-circle-fill me-2"></i>
                            <small class="fw-semibold">Tạm hết hàng</small>
                        </div>
                        @endif
                    </div>

                    <!-- Add to Cart Section -->
                    @if($foodItem->status == 1)
                    {{-- <form action="{{ route('client.cart.add') }}" method="POST">
                        @csrf --}}
                        <input type="hidden" name="food_item_id" value="{{ $foodItem->id }}">

                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Số lượng:</label>
                            <div class="input-group" style="max-width: 130px;">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="decreaseQuantity()">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="99"
                                    class="form-control form-control-sm text-center">
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="increaseQuantity()">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                        </div>

                        <button type="button" id="btn-add" class="btn btn-orange w-100 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-cart-plus"></i>
                            Thêm vào giỏ hàng
                        </button>
                    {{-- </form> --}}
                    @endif
                </div>
            </div>
        </div>
    </div>
    
        @include('partials.review-list')
    <!-- Related Products Section -->
    @if($relatedItems->count() > 0)
        <div class="mb-3">
            <h4 class="fw-bold mb-3 pb-2 border-bottom border-orange border-2 d-inline-block">
                Món ăn liên quan
            </h4>
        </div>

        <div class="row row-cols-2 row-cols-md-4 g-4 mb-4">
            @foreach($relatedItems as $item)
            <div class="col">
                <div class="card h-100 food-card border-0 shadow-sm">
                    <div class="position-relative overflow-hidden" style="height: 160px;">
                        <a href="{{ route('client.detailFoodItem', $item->slug) }}" class="text-decoration-none d-block h-100">
                            @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}"
                                alt="{{ $item->name }}"
                                class="food-card-img w-100 h-100"
                                style="object-fit: cover; object-position: center; border-radius: 8px;">
                            @else
                            <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                <i class="bi bi-image text-secondary" style="font-size: 2rem;"></i>
                            </div>
                            @endif
                        </a>
                    </div>

                    <div class="card-body d-flex flex-column p-2">
                        @if($item->is_featured)
                        <span class="badge bg-warning text-dark mb-1 align-self-start" style="font-size: 0.65rem;">
                            <i class="bi bi-star-fill"></i> Nổi bật
                        </span>
                        @else
                        <span  style="height: 18px;">
                        </span>
                        @endif
                        <a href="{{ route('client.detailFoodItem', $item->slug) }}" class="text-decoration-none">
                            <h6 class="card-title text-dark mb-2 food-title small">
                                {{ $item->name }}
                            </h6>
                            <div class="w-100 justify-content-between align-content-start d-flex">
                                @php
                                    $rating = (!is_null($item->rating) && !is_null($item->rating)) ? App\utils\RatingUtil::avgRating($item->rating,$item->review_count) : 0;
                                @endphp
                                <x-five-star-rating :rating="$rating"/>
                                <span class="label text-center product-sold-count align-content-end" style="font-size: small;">Đã bán {{is_null($item->sold_count) ? '0' : numberToText($item->sold_count)}}</span>
                            </div>
                        </a>
                        

                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-orange fw-bold">
                                {{ number_format($item->price, 0, ',', '.') }}đ
                            </span>
                            @if($item->pre_time)
                            <small class="text-muted d-flex align-items-center gap-1" style="font-size: 0.7rem;">
                                <i class="bi bi-clock"></i>
                                {{ $item->pre_time }}p
                            </small>
                            @endif
                        </div>

                        @if($item->status == 1)
                        {{-- <form action="{{ route('client.cart.add') }}" method="POST" class="mt-auto">
                            @csrf --}}
                            <input type="hidden" name="food_item_id" value="{{ $item->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="button" id="btn-add" class="btn btn-orange btn-sm w-100 d-flex align-items-center justify-content-center gap-1 add-to-cart-btn">
                                <i class="bi bi-cart-plus"></i>
                                <small>Thêm</small>
                            </button>
                        {{-- </form> --}}
                        @else
                        <button disabled class="btn btn-secondary btn-sm w-100 mt-auto">
                            <small>Hết hàng</small>
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $relatedItems->withQueryString()->links() }}
    </div>
    @endif
</div>

<script>
    function increaseQuantity() {
        const input = document.getElementById('quantity');
        const currentValue = parseInt(input.value);
        if (currentValue < 99) {
            input.value = currentValue + 1;
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('quantity');
        const currentValue = parseInt(input.value);
        if (currentValue > 1) {
            input.value = currentValue - 1;
        }
    }
</script>

@endsection
