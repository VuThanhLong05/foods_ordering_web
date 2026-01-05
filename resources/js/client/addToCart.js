export function addToCartHandler(event) {
        const flashMessage = document.getElementById("flash-message");

        const addButtons = document.querySelectorAll("#btn-add");
        const badgeCartCount = document.getElementById("cart-badge-count");
        addButtons.forEach(async function (button) {
            button.addEventListener("click", async function (event) {
                const foodData = {
                    food_item_id: this.parentElement.querySelector('input[name="food_item_id"]').value,
                    quantity: this.parentElement.querySelector('input[name="quantity"]').value
                };
                console.log(foodData);
                event.preventDefault();
                const res = await fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'content-type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(foodData)
                });
                const data = await res.json();
                if (data.success) {
                    badgeCartCount.textContent = data.cart_item_total_count;
                    showMessage(data.message, 'success');
                } else {
                    showMessage(data.message, 'failure');
                    alert('Thêm vào giỏ hàng thất bại!');
                }
            });
        });
        
  
}