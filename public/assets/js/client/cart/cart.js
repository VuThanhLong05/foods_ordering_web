document.addEventListener("DOMContentLoaded", () => {
    const minusBtn = document.querySelectorAll("#minus-btn");
    const plusBtn = document.querySelectorAll("#plus-btn");
    const subtotalAmount = document.getElementById("subtotalAmount");
    const totalAmount = document.getElementById("totalAmount");
    const checkoutBtn = document.getElementById("checkoutBtn");


    minusBtn.forEach((button) => {
        button.addEventListener("click", async function () {
            const itemTotalPrice =
                this.parentElement.querySelector(".cart-item-price");

            const itemId = this.dataset.itemId;
            const quantityVal =
                this.parentElement.querySelector(".quantity-value");
            let quantity = parseInt(quantityVal.textContent);
            if (quantity > 1) {
                quantityVal.textContent = quantity - 1;
                const updatedItem = await updateItem(
                    itemId,
                    parseInt(quantityVal.textContent)
                );
                const itemTotalPriceRes = updatedItem.item_total_price;
                itemTotalPrice.innerHTML = new Intl.NumberFormat("vi-VN").format(parseInt(itemTotalPriceRes)) + "<span class='currency'>đ</span>";
                subtotalAmount.innerHTML = new Intl.NumberFormat("vi-VN").format(parseInt(updatedItem.cart_subtotal_amount)) + " VNĐ";
                totalAmount.innerHTML = new Intl.NumberFormat("vi-VN").format(parseInt(updatedItem.cart_subtotal_amount)) + " VNĐ";
                checkoutBtn.innerHTML = "Thanh toán " + new Intl.NumberFormat("vi-VN").format(parseInt(updatedItem.cart_subtotal_amount)) + "đ";
            }
        });
    });

    plusBtn.forEach((button) => {
        button.addEventListener("click", async function () {
            const itemTotalPrice =
                this.parentElement.querySelector(".cart-item-price");
            const itemId = this.dataset.itemId;

            const quantityVal =
                this.parentElement.querySelector(".quantity-value");
            let quantity = parseInt(quantityVal.textContent);
            if (quantity >= 1) {
                quantityVal.textContent = quantity + 1;
                const updatedItem = await updateItem(
                    itemId,
                    parseInt(quantityVal.textContent)
                );
                const itemTotalPriceRes = updatedItem.item_total_price;

                itemTotalPrice.innerHTML =
                    new Intl.NumberFormat("vi-VN").format(parseInt(itemTotalPriceRes)) + "<span class='currency'>đ</span>";
                subtotalAmount.innerHTML = new Intl.NumberFormat("vi-VN").format(parseInt(updatedItem.cart_subtotal_amount)) + " VNĐ";
                totalAmount.innerHTML = new Intl.NumberFormat("vi-VN").format(parseInt(updatedItem.cart_subtotal_amount)) + " VNĐ";
                checkoutBtn.innerHTML = "Thanh toán " + new Intl.NumberFormat("vi-VN").format(parseInt(updatedItem.cart_subtotal_amount)) + "đ";
            }
        });
    });
    async function updateItem(itemId, newQty) {
        const url = "/cart/item/" + itemId;
        const updateData = {
            quantity: newQty,
        };
        const res = await fetch(url, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
            },
            body: JSON.stringify(updateData),
        });
        const data = await res.json();
        console.log(data);
        return data;
    }
});
