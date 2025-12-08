// // Product Slider
// const productTrack = document.getElementById('productTrack');
// const prevProductBtn = document.getElementById('prevProduct');
// const nextProductBtn = document.getElementById('nextProduct');
// let currentProductIndex = 0;
// const productCardWidth = 345; // 320px + 25px gap

// function updateProductSlider() {
//     if (!productTrack) return;

//     const maxScroll = productTrack.children.length - Math.floor(productTrack.parentElement.offsetWidth / productCardWidth);

//     if (currentProductIndex < 0) currentProductIndex = 0;
//     if (currentProductIndex > maxScroll) currentProductIndex = maxScroll;

//     const translateX = -(currentProductIndex * productCardWidth);
//     productTrack.style.transform = `translateX(${translateX}px)`;
// }

// nextProductBtn?.addEventListener('click', () => {
//     currentProductIndex++;
//     updateProductSlider();
// });

// prevProductBtn?.addEventListener('click', () => {
//     currentProductIndex--;
//     updateProductSlider();
// });

// // Add to cart functionality
// document.querySelectorAll('.btn-add-cart').forEach(btn => {
//     btn.addEventListener('click', function(e) {
//         e.preventDefault();
//         const productCard = this.closest('.product-card');
//         const productName = productCard.querySelector('.product-name').textContent;
//         const productId = this.getAttribute('data-product-id');

//         // Animation
//         this.innerHTML = '<i class="fas fa-check"></i> Đã thêm';
//         this.style.background = 'var(--success)';
//         this.style.color = 'white';
//         this.style.borderColor = 'var(--success)';

//         setTimeout(() => {
//             this.innerHTML = 'Thêm';
//             this.style.background = '';
//             this.style.color = '';
//             this.style.borderColor = '';
//         }, 2000);

//         console.log('Added to cart:', productName, 'ID:', productId);

//         // TODO: Gọi API để thêm vào giỏ hàng
//         // addToCartAPI(productId);
//     });
// });

// // Hàm thêm vào giỏ hàng (để customize sau)
// function addToCartAPI(productId) {
//     // Ví dụ với Fetch API
//     /*
//     fetch('/api/cart/add', {
//         method: 'POST',
//         headers: {
//             'Content-Type': 'application/json',
//             'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
//         },
//         body: JSON.stringify({
//             product_id: productId,
//             quantity: 1
//         })
//     })
//     .then(response => response.json())
//     .then(data => {
//         console.log('Cart updated:', data);
//         // Update cart badge number
//         updateCartBadge();
//     })
//     .catch(error => console.error('Error:', error));
//     */
// }

// // Update cart badge
// function updateCartBadge() {
//     // TODO: Lấy số lượng giỏ hàng và update badge
// }
