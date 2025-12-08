@extends('layouts.layout_client')

@section('title', 'Trang chủ - FoodHub')

<link rel="stylesheet" href="{{ asset('assets/css/client/home.css') }}">

@section('content')

<!-- Hero Slider -->
@include('layouts.client.slider')

<!-- Categories Section -->
<section class="category-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Danh Mục Món Ăn</h2>
        </div>

        <div class="category-grid">

            @foreach ( $categories as $category )
            <!-- Category 1: Khuyến Mãi -->
            <a href="#" class="category-card">
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{$category->name}}" class="category-image">
                <div class="category-overlay">
                    <span class="category-name">{{$category->name}}</span>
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
                    @foreach ($products as $product)
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $product->name }}" class="product-image">

                            @if ($product->created_at->diffInDays(now()) <= 5)
                                <span class="product-badge badge-new">Mới</span>
                                @endif

                                @if ($product->is_featured)
                                <span class="product-badge badge-hot">Hot</span>
                                @endif
                        </div>

                        <div class="product-content">
                            <h3 class="product-name">{{ $product->name }}</h3>
                            <p class="product-description">{{ $product->description }}</p>

                            <div class="product-footer">
                                <div>
                                    <span class="product-price">{{ number_format($product->price, 0, ',', '.') }}<span class="currency">đ</span></span>
                                </div>

                                <form action="{{ route('client.cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="food_item_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn-add-cart">Thêm</button>
                                </form>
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
@endsection

<script src="{{ asset('assets/js/client/home.js') }}"></script>
