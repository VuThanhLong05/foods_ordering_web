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

// document.addEventListener("DOMContentLoaded", () => {

//     function updateItem(itemEl, newQty) {
//         const itemId = itemEl.dataset.itemId;
//         const url = updateUrl.replace(':id', itemId);

//         fetch(url, {
//             method: "POST",
//             headers: {
//                 "Content-Type": "application/json",
//                 "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
//             },
//             body: JSON.stringify({ quantity: newQty })
//         })
//         .then(res => res.json())
//         .then(data => {
//             // Update quantity hiển thị
//             itemEl.querySelector(".quantity-value").textContent = data.quantity;

//             // Update thành tiền
//             const unitPrice = parseInt(itemEl.dataset.unitPrice);
//             itemEl.querySelector(".cart-item-price").innerHTML =
//                 new Intl.NumberFormat("vi-VN").format(unitPrice * data.quantity) + "<span class='currency'>đ</span>";

//             // Update tổng tiền
//             document.getElementById("subtotalAmount").textContent =
//                 new Intl.NumberFormat("vi-VN").format(data.subtotal) + " VNĐ";

//             document.getElementById("totalAmount").textContent =
//                 new Intl.NumberFormat("vi-VN").format(data.subtotal) + " VNĐ";

//             document.getElementById("checkoutBtn").textContent =
//                 "Thanh toán " + new Intl.NumberFormat("vi-VN").format(data.subtotal) + "đ";
//         });
//     }

//     // Xử lý click nút + hoặc -
//     document.querySelectorAll(".cart-item").forEach(itemEl => {
//         const minusBtn = itemEl.querySelector(".quantity-minus");
//         const plusBtn = itemEl.querySelector(".quantity-plus");
//         const qtyEl = itemEl.querySelector(".quantity-value");

//         minusBtn.addEventListener("click", () => {
//             let qty = parseInt(qtyEl.textContent);
//             if (qty > 1) updateItem(itemEl, qty - 1);
//         });

//         plusBtn.addEventListener("click", () => {
//             let qty = parseInt(qtyEl.textContent);
//             updateItem(itemEl, qty + 1);
//         });
//     });

// });
