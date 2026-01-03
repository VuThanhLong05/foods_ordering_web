@props([
    'name' => 'rating', 
    'value' => 5,
    'order_id'])

<div class="card col-6 start-50 top-50 translate-middle position-fixed" style="z-index:1001">
    <form action="{{ route('client.order.review', $order_id) }}" method="POST">
        @csrf
        <div class="card-body d-flex flex-column  justify-content-between align-content-center w-100 " x-data="{ 
                rating: {{ $value }}, 
                hoverRating: 0}">
            <h3 class="mb-3">Đánh giá sản phẩm</h3>
            {{-- <input type="hidden" name="foodItems_id" value=""> --}}
            <input type="hidden" name="rating" :value="rating">
            <div class="d-flex  w-100 mb-2 py-2 border-bottom" @mouseleave="hoverRating = 0" x-data="{ 
                rate(amount) { 
                    if (this.rating == amount) { this.rating = 0; } // Bấm lại thì bỏ chọn
                    else { this.rating = amount; }
                }
            }">
                <span class="col-4">Đánh giá món ăn</span>
                <div class="d-flex justify-content-around w-100 ">
                    <template  x-for="star in 5">
                        <button type="button" @click="rate(star)" @mouseenter="hoverRating = star" class=" border-0"
                            style="background-color: transparent; width: 10%; height: 10%; color: var(--secondary);"
                            :title="star + ' sao'">
                            <svg :class="{
                                    'fill-rating stroke-rating': hoverRating >= star || (rating >= star && hoverRating === 0),
                                }" fill="none" viewBox="0 0 30 30" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M23.226809 28.390899l-1.543364-9.5505903 6.600997-6.8291523-9.116272-1.4059447-4.01304-8.63019038-4.013041 8.63019038-9.116271 1.4059447 6.600997 6.8291523-1.543364 9.5505903 8.071679-4.5038874 8.071679 4.5038874z" />
                            </svg>
                        </button>
                    </template>
                </div>
            </div>
            <div class=" d-flex row pt-2 w-100  mb-2 py-2 border-bottom">
                <span class="label align-self-start col-6">Chất lượng</span>
                <span class=" text-center  col-6" :class="{
                        'text-danger':  (hoverRating ? hoverRating : rating)<=2 ,
                        'text-success': (hoverRating ? hoverRating : rating) >2 && (hoverRating ? hoverRating : rating) <=3,
                        'rating-excellent': (hoverRating ? hoverRating : rating) >3 && (hoverRating ? hoverRating : rating) <=5,
                    }" x-text="
                        (hoverRating ? hoverRating : rating) < 2 ? 'Tệ' :
                        (hoverRating ? hoverRating : rating) < 3 ? 'Không hài lòng' :
                        (hoverRating ? hoverRating : rating) < 4 ? 'Bình thường' :
                        (hoverRating ? hoverRating : rating) < 5 ? 'Hài lòng' :
                        'Tuyệt vời'"></span>
            </div>
            <div class="d-flex flex-column pt-2 w-100  mb-2 py-2 border-bottom">
                <span>Chất lượng món ăn</span>
                <textarea class="form-control" name="quality" placeholder="Để lại đánh giá của bạn."
                    style="height: 75px"></textarea>
            </div>
             <div class="d-flex flex-column pt-2 w-100  mb-2 py-2 border-bottom">
                <span>Chất lượng phục vụ</span>
                <textarea class="form-control" name="services" placeholder="Để lại đánh giá của bạn."
                    style="height: 75px"></textarea>
            </div>
            <div class="d-flex pt-2 w-100  mb-2 py-2 border-bottom">
                <textarea class="form-control border-0" name="comment" name="comment"
                    placeholder="Hãy chia sẻ điều bạn thích về sản phẩm này cùng chất lượng dịch vụ với  những người khác nhé"
                    style="height: 100px;"></textarea>
            </div>
            <div class="d-flex pt-2 w-100 justify-content-around  mb-2 py-2 ">
                <button type="button"
                    class=" justify-content-center col-6  rounded-2 btn border border-neutral-50 rating-cls-btn"
                    style="width:40%; color:var(--text);">Đóng</button>
                <button type="submit" class=" justify-content-center col-6 border-1 rounded-2 btn rating-confirm-btn"
                    style="color:var(--text); width:40%; border-color: var(--primary);">Xác nhận</button>
            </div>
        </div>
    </form>
</div>