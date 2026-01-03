<div class=" card p-4 mb-5 shadow" >
    <h4 class="mb-4 pt-3 mb-5" style="color: var(--primary);">Đánh giá sản phẩm</h4>
    <div class=" p-4 row g-md-4 g-sm-5 " style="background-color: #fffbf8;color: var(--primary);">
        <div class=" col-md-2 col-sm-2 mt-0  d-flex flex-column  text-center ">
            <div class="d-flex gap-1 justify-content-center align-content-center">
                @php
                    $rating = (!is_null($foodItem->rating) && !is_null($foodItem->review_count)) ? App\utils\RatingUtil::avgRating($foodItem->rating,$foodItem->review_count) : 0;
                @endphp
                <h1 class="">{{ $rating  }}</h1>
                <h1 class="align-content-end">/5</h1>
            </div>
            <div class="d-flex mt-1 align-self-center">
                <x-five-star-rating :rating="$rating" />
            </div>
        </div>
        <div
            class="col-md-10 col-sm-10 row flex-wrap row-gap-md-2 column-gap-md-2"
            x-data="{
                active: Number(new URLSearchParams(window.location.search).get('rating')) || 0,
                filter(val) {
                    this.active = this.active === val ? 0 : val;
                    const url = new URL(window.location.href);
                    url.searchParams.set('rating', this.active);
                    url.searchParams.set('page', 1);
                    window.loadReviews(url.toString());
                }
            }"
        >
            <button
                class="star-btn col-md-2 rounded-1 text-nowrap"
                @click="filter(0)"
                :class="{ 'star-btn-active': active === 0 }"
            >
                Tất Cả
            </button>
            <template x-for="item in [
                { value: 5, label: '5 Sao (2)' },
                { value: 4, label: '4 Sao (1)' },
                { value: 3, label: '3 Sao (0)' },
                { value: 2, label: '2 Sao (0)' },
                { value: 1, label: '1 Sao (0)' },
                { value: 6, label: 'Có Bình Luận (1)' },
            ]" :key="item.value">
                <button
                    class="star-btn col-md-2 rounded-1 text-nowrap"
                    @click="filter(item.value)"
                    :class="{ 'star-btn-active': active === item.value }"
                    x-text="item.label"
                ></button>
            </template>

        </div>
    </div>
    <div class="mx-4 " id="review-content" data-food-id="{{ $foodItem->id }}"
        x-data = "{
            reviews :  @js(\App\Http\Resources\ReviewResource::collection($reviews)->resolve()),
            foodItem_id : {{ $foodItem->id }}
        }"
    >
            <template x-for="review in reviews" :key="review.id">
                <div class="mt-5 d-flex gap-4 py-6  ">
                    <div class="d-flex flex-column align-items-start w-100">
                        <div class="d-flex justify-content-between align-content-center " style="color: var(--text);">
                            <div class="align-content-center me-2  ">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#718096"
                                    class="bi bi-person-circle" viewBox="0 0 16 16">
                                    <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                                    <path fill-rule="evenodd"
                                        d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1" />
                                </svg>
                            </div>
                            <span x-text = "review.customer.name ?? 'Khách Vãng Lai'" ></span>
                            <span class="">⋮</span>
                        </div>
                        <div class="d-flex flex-column ms-4">
                            <div class=" my-1">
                                <div class="d-flex justify-content-start  gap-2"style="width:fit-content;height:fit-content;" x-data ="{rating : review.rating}" >
                                    
                                        <template x-for="i in 5" :key="i">
                                            <svg viewBox="0 0 30 30" width="16" height="16">
                                                <defs>
                                                    <linearGradient :id="`grad-${i}`">
                                                        <stop 
                                                            :offset="Math.min(Math.max(rating - (i - 1), 0), 1) * 100 + '%'"
                                                            stop-color="var(--bs-warning, gold)"
                                                        />
                                                        <stop 
                                                            :offset="Math.min(Math.max(rating - (i - 1), 0), 1) * 100 + '%'"
                                                            stop-color="#dee2e6"
                                                        />
                                                    </linearGradient>
                                                </defs>

                                                <path
                                                    :fill="rating >= i 
                                                        ? 'var(--bs-warning, gold)' 
                                                        : rating > i - 1 
                                                            ? `url(#grad-${i})` 
                                                            : '#dee2e6'"
                                                    d="M23.226809 28.390899l-1.543364-9.5505903 6.600997-6.8291523-9.116272-1.4059447-4.01304-8.63019038-4.013041 8.63019038-9.116271 1.4059447 6.600997 6.8291523-1.543364 9.5505903 8.071679-4.5038874 8.071679 4.5038874z"
                                                />
                                            </svg>
                                        </template>
                                    
                                </div>
                            </div>
                            <span class="mb-1 small">
                                <span style="color: var(--text-light)">Chất lượng món ăn:</span>
                                <span x-text ="review.quality"></span>
                            </span>
                            <span class="mb-1 small">
                                <span style="color: var(--text-light)">Chất lượng phục vụ:</span>
                                <span x-text ="review.services"></span>
                            </span>
                            <span class=" mb-2 small">
                                <span x-text = "review.updated_at"></span>
                                <span> | Danh mục: </span>
                                <span x-text = "review.category_name"></span>
              
                            </span>
                        </div>
                    </div>
                </div>
            </template>
        <div class="d-flex justify-content-center mt-5 review-paginator-wrapper">
            {{ $reviews->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>

   
</div>

<script>
    window.loadReviews = async function (url) {
        try {
            const content = document.getElementById('review-content');
            content.style.opacity = '0.5';

            const res = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (res.ok) {
                const result = await res.json();
                const reviewsData = Alpine.$data(content);
                reviewsData.reviews = result.data;
                
                content.style.opacity = '1';
                window.history.pushState({}, '', url);
            }
        } catch (error) {
            console.error("Lỗi load review:", error);
            document.getElementById('review-content').style.opacity = '1';
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        document.addEventListener('click', function (e) {
            const paginatorLink = e.target.closest('.review-paginator-wrapper a');
            if (paginatorLink) {
                e.preventDefault();
                window.loadReviews(paginatorLink.href);
            }
        });
        const foodId = document.getElementById('review-content').dataset.foodId;

        window.Echo.channel('reviewFood.' + foodId)
            .listen('.review.posted', (e) => {
                console.log('Nhận review mới:', e.review);
                const reviewElement = document.getElementById('review-content');
                
                if (reviewElement) {
                    Alpine.$data(reviewElement).reviews.unshift(e.review);
                }
            });
        });

</script>