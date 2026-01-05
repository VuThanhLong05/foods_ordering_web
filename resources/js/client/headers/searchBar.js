import { debounce } from '../../debounce';

export function searchBarHandler(event) {
    const storageUrl = document.querySelector('meta[name="storage-url"]').getAttribute('content');
    const searchForm = document.querySelector('.search-bar');
    const searchResult = searchForm?.querySelector('.live-search-results');
    const inputQuery = searchForm?.querySelector('input[name="query"]');
    inputQuery?.addEventListener('input', debounce(async function (e) {
        if (this.value.length > 0) {
            const res = await fetch(`/live-search?query=${this.value}`, {
                method: 'GET',
                headers: {
                    'content-type': 'application/json',
                    // 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
            });
            const data = await res.json();
            if (data.success) {
                searchResult.innerHTML = '';
                console.log(data);
                searchResult.style.display = 'block';
                data.foodItems.forEach(item => {
                    const foodImg = item.image_path ? `${storageUrl}/${item.image_path}` : ``;
                    const forSaleImg = `${storageUrl}/icons/for_sale.png`;
                    const formattedPrice = new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(item.price);
                    searchResult.innerHTML += `
                      <li>
                            <a href="${route('client.detailFoodItem', { slug: item.slug })}">
                                <div class="img-container">
                                    <img class="food-img" src="${foodImg}" alt="${item.name}">
                                    <img class="for-sale-icons" src="${forSaleImg}" alt="sale">
                                </div>

                                <div class="search-item-info">
                                    <span class="item-name">${item.name}</span>
                                    <span class="item-price">${formattedPrice}</span>
                                </div>

                                <span class="item-category">${item.category.name}</span>
                            </a>
                        </li>
                     
                    `;

                });
            }

        } else searchResult.style.display = 'none';

    }, 500));



};