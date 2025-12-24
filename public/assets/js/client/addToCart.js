export function addToCartHandler(event) {
    // document.addEventListener("DOMContentLoaded", function () {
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
                    // alert('Thêm vào giỏ hàng thành công!');
                    badgeCartCount.textContent = data.cart_item_total_count;
                    showMessage(data.message, 'success');
                } else {
                    showMessage(data.message, 'failure');
                    alert('Thêm vào giỏ hàng thất bại!');
                }
                // badgeCartCount.textContent = data.cart_item_total_count;

                console.log(data);
            });
        });

    // });
    function showMessage(message, type) {
        const flashMessage = document.getElementById("flash-message-container");
        flashMessage.textContent = message;
        flashMessage.style.display = 'block';
        flashMessage.classList.remove("show");
        console.log(type);
        setTimeout(() => {
            flashMessage.classList.add("show");
        }, 10);
        if (type == 'success') {
            flashMessage.style.backgroundColor = 'var(--primary)';
        } else {
            flashMessage.style.backgroundColor = 'var(--danger)';
        }
        setTimeout(() => {
            flashMessage.classList.remove("show");
        }, 3000);
        setTimeout(() => {
            flashMessage.style.display = 'none';
        }, 3500);

    }
}