@extends('layouts.layout_client')

@section('title', 'Trang chủ - FoodHub')



@section('content')
    <!-- Hero Slider -->
    @include('layouts.client.slider')
    <link rel="stylesheet" href="{{ asset('assets/css/client/home.css') }}">
    <!-- Categories Section -->
    <section class="category-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Danh Mục Món Ăn</h2>
            </div>

            <div class="category-grid">
                @foreach($categories as $category)
                    <a href="{{ route('client.menuFoodItem', ['category_id' => array($category->id)]) }}" class="category-card">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}"
                                class="category-image">
                        @else
                            <div class="category-image bg-light d-flex align-items-center justify-content-center">
                                <i class="bi bi-image text-secondary" style="font-size: 3rem;"></i>
                            </div>
                        @endif

                        <div class="category-overlay">
                            <span class="category-name">{{ $category->name }}</span>
                            <span class="category-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="pagination-wrapper">
                {{ $categories->links() }}
            </div>
        </div>
    </section>
    <section>
       <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-drumstick-bite"></i>
                    Phiếu giảm giá
                </h2>
            </div>
            <x-promotion :promotions="$promotions" />
       </div>

    </section>
    <!-- Featured Products Section -->
    <section class="featured-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-drumstick-bite"></i>
                    Sản phẩm nổi bật
                </h2>
            </div>

            <div class="product-slider-wrapper">
                <button class="product-slider-nav prev" id="prevProduct">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <div class="product-slider">
                    <div class="product-slider-track" id="productTrack">
                        @foreach($products as $product)
                            <div class="product-card">
                                <a href="{{ route('client.detailFoodItem', $product->slug) }}" class="text-decoration-none">
                                    <div class="product-image-wrapper">
                                        @if($product->image_path)
                                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}"
                                                class="product-image">
                                        @else
                                            <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                                <i class="bi bi-image text-secondary" style="font-size: 3rem;"></i>
                                            </div>
                                        @endif

                                        @if($product->created_at->diffInDays(now()) <= 5)
                                            <span class="product-badge badge-new">Mới</span>
                                        @endif

                                        @if($product->is_featured)
                                            <span class="product-badge badge-hot">Hot</span>
                                        @endif
                                    </div>
                                </a>

                                <div class="product-content">
                                    <a href="{{ route('client.detailFoodItem', $product->slug) }}" class="text-decoration-none">
                                        <h3 class="product-name">{{ $product->name }}</h3>
                                    </a>
                                    <p class="product-description">{{ $product->description }}</p>

                                    <div class="product-footer">
                                        <div>
                                            <span class="product-price">{{ number_format($product->price, 0, ',', '.') }}<span
                                                    class="currency">đ</span></span>
                                        </div>

                                        @if($product->status == 1)
                                            <input type="hidden" name="food_item_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="button" class="btn-add-cart" id="btn-add">
                                                <i class="bi bi-cart-plus"></i>
                                                Thêm
                                            </button>
                                        @else
                                            <button disabled class="btn-add-cart btn-disabled">
                                                Hết hàng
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
    </section>
    <section class=" position-relative">
        <x-promotion-inf></x-promotion-inf>
    </section>
@endsection