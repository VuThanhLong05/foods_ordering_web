<div class=" card p-4 mb-5 shadow">
    <h4 class="mb-4 pt-3 mb-5" style="color: var(--primary);">Đánh giá sản phẩm</h4>
    <div class=" p-4 row g-md-4 g-sm-5 " style="background-color: #fffbf8;color: var(--primary);">
        <div class=" col-md-2 col-sm-2 mt-0  d-flex flex-column  text-center ">
            <div class="d-flex gap-1 justify-content-center align-content-center">
                @php
                    $rating = (!is_null($foodItem->rating) && !is_null($foodItem->review_count)) ? App\utils\RatingUtil::avgRating($foodItem->rating, $foodItem->review_count) : 0;
                @endphp
                <h1 class="">{{ $rating  }}</h1>
                <h1 class="align-content-end">/5</h1>
            </div>
            <div class="d-flex mt-1 align-self-center">
                <x-five-star-rating :rating="$rating" />
            </div>
        </div>
        <div class="col-md-10 col-sm-10 row flex-wrap row-gap-md-2 column-gap-md-2" x-data="{
                active: Number(new URLSearchParams(window.location.search).get('rating')) || 0,
                filter(val) {
                    this.active = this.active === val ? 0 : val;
                    const url = new URL(window.location.href);
                    url.searchParams.set('rating', this.active);
                    url.searchParams.set('page', 1);
                    window.loadReviews(url.toString());
                }
            }">
            <button class="star-btn col-md-2 rounded-1 text-nowrap" @click="filter(0)"
                :class="{ 'star-btn-active': active === 0 }">
                Tất Cả
            </button>
            <template x-for="item in [
                { value: 5, label: '5 Sao' },
                { value: 4, label: '4 Sao' },
                { value: 3, label: '3 Sao' },
                { value: 2, label: '2 Sao' },
                { value: 1, label: '1 Sao' },
                { value: 6, label: 'Có Bình Luận' },
            ]" :key="item.value">
                <button class="star-btn col-md-2 rounded-1 text-nowrap" @click="filter(item.value)"
                    :class="{ 'star-btn-active': active === item.value }" x-text="item.label"></button>
            </template>

        </div>
    </div>
    <div class="mx-4 " style="overflow-y: auto; height: 700px;" id="review-content" data-food-id="{{ $foodItem->id }}"
        x-data="{
            reviews :  @js(\App\Http\Resources\ReviewResource::collection($reviews)->resolve()),
            foodItem_id : {{ $foodItem->id }}
            
        }">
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
                        <span x-text="review.customer.name ?? 'Khách Vãng Lai'"></span>
                        <span class="">⋮</span>
                    </div>
                    <div class="d-flex flex-column ms-4">
                        <div class=" my-1">
                            <div class="d-flex justify-content-start  gap-2"
                                style="width:fit-content;height:fit-content;" x-data="{rating : review.rating}">

                                <template x-for="i in 5" :key="i">
                                    <svg viewBox="0 0 30 30" width="16" height="16">
                                        <defs>
                                            <linearGradient :id="`grad-${i}`">
                                                <stop :offset="Math.min(Math.max(rating - (i - 1), 0), 1) * 100 + '%'"
                                                    stop-color="var(--bs-warning, gold)" />
                                                <stop :offset="Math.min(Math.max(rating - (i - 1), 0), 1) * 100 + '%'"
                                                    stop-color="#dee2e6" />
                                            </linearGradient>
                                        </defs>

                                        <path :fill="rating >= i 
                                                        ? 'var(--bs-warning, gold)' 
                                                        : rating > i - 1 ? `url(#grad-${i})` : '#dee2e6'"
                                            d="M23.226809 28.390899l-1.543364-9.5505903 6.600997-6.8291523-9.116272-1.4059447-4.01304-8.63019038-4.013041 8.63019038-9.116271 1.4059447 6.600997 6.8291523-1.543364 9.5505903 8.071679-4.5038874 8.071679 4.5038874z" />
                                    </svg>
                                </template>

                            </div>
                        </div>
                        <span class="mb-1 small">
                            <span style="color: var(--text-light)">Chất lượng món ăn:</span>
                            <span x-text="review.quality"></span>
                        </span>
                        <span class="mb-1 small">
                            <span style="color: var(--text-light)">Chất lượng phục vụ:</span>
                            <span x-text="review.services"></span>
                        </span>
                        <span class=" mb-2 small">
                            <span x-text="review.updated_at"></span>
                            <span style="color: var(--text-light)"> | Danh mục: </span>
                            <span x-text="review.category_name"></span>
                        </span>
                        <span 
                            
                            class="d-flex gap-3"
                            data-post-click-location="vote"> 
                            <span style="color: var(--text-light)">Hữu ích?</span>
                            <button 
                                aria-pressed="false"
                                class="border-0"
                                style="background-color:transparent;" upvote="">
                                    <span  class="flex mx-xs text-16"
                                        > 
                                        <svg  
                                            :class="review.is_liked ? 'fill-primary' : ''"
                                            @click="toggleLike(review)"
                                            height="16" viewBox="0 0 20 20" width="16"
                                        >
                                            <path
                                                d="M10 19a3.966 3.966 0 01-3.96-3.962V10.98H2.838a1.731 1.731 0 01-1.605-1.073 1.734 1.734 0 01.377-1.895L9.364.254a.925.925 0 011.272 0l7.754 7.759c.498.499.646 1.242.376 1.894-.27.652-.9 1.073-1.605 1.073h-3.202v4.058A3.965 3.965 0 019.999 19H10zM2.989 9.179H7.84v5.731c0 1.13.81 2.163 1.934 2.278a2.163 2.163 0 002.386-2.15V9.179h4.851L10 2.163 2.989 9.179z">
                                            </path>
                                        </svg>
                                    </span>  
                            </button>
                            <span style="color: var(--text-light)" x-text="review.likes_count "></span>
                            
                        </span>
                    </div>
                </div>
            </div>
        </template>
        {{-- <div class="d-flex justify-content-center mt-5 review-paginator-wrapper">
            {{ $reviews->links('pagination::bootstrap-5') }}
        </div> --}}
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
    window.toggleLike = async function (review) {
            const originalLiked = review.is_liked;
            const originalCount = review.likes_count;

            review.is_liked = !review.is_liked;
            review.likes_count += review.is_liked ? 1 : -1;

            try {
                const res = await fetch(`/review/like/${review.id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content')
                    }
                });

                if (!res.ok) {
                    if (res.status === 401) alert('Bạn cần đăng nhập để like!');
                    throw new Error('Lỗi network');
                }

                const data = await res.json();
                

                review.likes_count = data.likes_count;
                review.is_liked = data.liked;

            } catch (error) {

                review.is_liked = originalLiked;
                review.likes_count = originalCount;
                console.error(error);
            }
        }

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