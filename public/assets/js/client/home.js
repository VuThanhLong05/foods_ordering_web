// document.addEventListener("DOMContentLoaded", function () {
//     const addButtons = document.querySelectorAll("#btn-add");
//     const badgeCartCount = document.getElementById("cart-badge-count");
//     addButtons.forEach(async function (button) {
//         button.addEventListener("click", async function (event) {
//             const foodData = {
//                 food_item_id: this.parentElement.querySelector('input[name="food_item_id"]').value,
//                 quantity: this.parentElement.querySelector('input[name="quantity"]').value
//             };
//             console.log(foodData);
//             event.preventDefault();
//             const res = await fetch('/cart/add', {
//                 method: 'POST',
//                 headers: {
//                     'content-type': 'application/json',
//                     'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
//                 },
//                 body: JSON.stringify(foodData)
//             });
//             const data = await res.json();
//             if (data.success) {
//                 alert('Thêm vào giỏ hàng thành công!');
//                 badgeCartCount.textContent = data.cart_item_total_count;
//             } else {
//                 alert('Thêm vào giỏ hàng thất bại!');
//             }
//             // badgeCartCount.textContent = data.cart_item_total_count;
//             console.log(data);    
//         });
//     });

// });