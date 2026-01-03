@extends('layouts.layout_client')

@section('title', 'Thực đơn - FoodHub')

<link rel="stylesheet" href="{{ asset('assets/css/client/menu.css') }}">

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="filter-sidebar">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">
                                <i class="bi bi-funnel me-2"></i>Bộ lọc
                            </h5>
                            <form action="{{ route('client.menuFoodItem') }}" method="GET" id="filterForm">
                                <input type="hidden" name="query" value="{{ request('query') }}">

                                <div class="filter-section mb-4 d-flex flex-column">
                                    <h6 class="fw-semibold mb-3">Danh mục</h6>

                                    @foreach($categoriesAll as $category)
                                        @php
                                            $checkedCategories = '';
                                            if (request('query')) {
                                                foreach ($categoriesFiltered as $cate) {
                                                    if ($cate->id == $category->id) {
                                                        $checkedCategories = 'checked';
                                                        break;
                                                    }
                                                }
                                            } else {
                                                if (!is_null(request('category_id'))) {
                                                    foreach (request('category_id') as $catId) {
                                                        if ($catId == $category->id) {
                                                            $checkedCategories = 'checked';
                                                            break;
                                                        }
                                                    }
                                                }
                                            }
                                        @endphp
                                        <div>
                                            <input type="checkbox" name="category_id[]" value="{{ $category->id}}" {{ $checkedCategories }}>
                                            <label class="form-check-label ms-2" for="category_{{ $category->id }}">
                                                {{ $category->name }} ({{ $category->food_items->count() }}) </label>
                                        </div>
                                    @endforeach
                                </div>

                                <hr>
                                <div class="filter-section mb-4">
                                    <h6 class="fw-semibold mb-3">Khoảng giá</h6>
                                    <div class="mb-3">
                                        <label class="form-label small text-muted">Giá tối thiểu</label>
                                        <input type="number" name="min_price" class="form-control form-control-sm"
                                            placeholder="0đ" value="{{ request('min_price') }}" min="0">
                                        @error('min_price')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small text-muted">Giá tối đa</label>
                                        <input type="number" name="max_price" class="form-control form-control-sm"
                                            placeholder="0đ" value="{{ request('max_price') }}" min="0">
                                        @error('max_price')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-sm btn-orange">
                                        <i class="bi bi-search me-2"></i>Áp dụng
                                    </button>
                                    <a href="{{ route('client.menuFoodItem') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Xóa bộ lọc
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-9 col-md-8">
                @if(request('query'))
                    <h1 class="w-bold mb-4 category-title">Kết quả tìm kiếm: {{ request('query') }}</h1>
                @endif

                @foreach($categoriesFiltered as $category)
                    @if($category->food_items->count() > 0)
                        <section id="{{ Str::slug($category->name) }}" class="mb-5">
                            <h2 class="fw-bold mb-4 category-title">{{ strtoupper($category->name) }}</h2>
                            <div class="row g-4">
                                @foreach($category->food_items as $item)
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="card product-card h-100 border-0 shadow-sm">
                                            <a href="{{ route('client.detailFoodItem', $item->slug) }}" class="text-decoration-none">
                                                <div class="product-image overflow-hidden position-relative">
                                                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}"
                                                        class="card-img-top">
                                                    @if($item->is_featured)
                                                        <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark"
                                                            style="font-size: 0.7rem;">
                                                            <i class="bi bi-star-fill"></i> Nổi bật
                                                        </span>
                                                    @endif
                                                </div>
                                            </a>

                                            <div class="card-body d-flex flex-column p-3">
                                                <a href="{{ route('client.detailFoodItem', $item->slug) }}"
                                                    class="text-decoration-none">
                                                    <h5 class="card-title product-name fw-semibold text-dark">{{ $item->name }}</h5>
                                                    <div class="w-100 justify-content-between align-content-start d-flex">
                                                        @php
                                                            $rating = (!is_null($item->rating) && !is_null($item->rating)) ? App\utils\RatingUtil::avgRating($item->rating,$item->review_count) : 0;
                                                        @endphp
                                                        <x-five-star-rating :rating="$rating"/>
                                                        <span class="label text-center product-sold-count align-content-end" style="font-size: small;">Đã bán {{ is_null($item->sold_count) ? '0' : numberToText($item->sold_count) }}</span>
                                                    </div>
                                                </a>
                                                <div class="mb-2">
                                                    <span class="current-price text-orange fw-bold fs-5">
                                                        {{ number_format($item->price, 0, ',', '.') }}đ
                                                    </span>
                                                    @if($item->original_price && $item->original_price > $item->price)
                                                        <span class="original-price text-muted text-decoration-line-through ms-2 small">
                                                            {{ number_format($item->original_price, 0, ',', '.') }}đ
                                                        </span>
                                                    @endif
                                                </div>

                                                @if($item->description)
                                                    <p class="card-text product-description text-muted small flex-grow-1 mb-3">
                                                        {{ $item->description }}
                                                    </p>
                                                @endif

                                                @if($item->status == 1)
                                                        <input type="hidden" name="food_item_id" value="{{ $item->id }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <button type="button" class="btn btn-orange w-100 btn-add-cart" id="btn-add">
                                                            <i class="bi bi-cart-plus me-1"></i>
                                                            Thêm vào giỏ
                                                        </button>
                                                @else
                                                    <button disabled class="btn btn-secondary w-100">
                                                        Hết hàng
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach

                <!-- No Results -->
                @if($categoriesFiltered->every(fn($cat) => $cat->food_items->count() === 0))
                    <div class="text-center py-5">
                        <i class="bi bi-search display-1 text-muted"></i>
                        <h5 class="mt-3 text-muted">Không tìm thấy sản phẩm</h5>
                        <p class="text-secondary">Thử điều chỉnh bộ lọc để xem nhiều sản phẩm hơn</p>
                        <a href="{{ route('client.menuFoodItem') }}" class="btn btn-orange">Xem tất cả</a>
                    </div>
                @endif

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-5">
                    {{ $categoriesFiltered->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
{{-- @push('scripts')
<script src="{{ asset('assets/js/client/menu/menu.js') }}"></script>
@endpush --}}