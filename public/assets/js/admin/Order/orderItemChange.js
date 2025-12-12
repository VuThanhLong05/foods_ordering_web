document.addEventListener("DOMContentLoaded", function () {
    //-------------------------------------------UPDATE ORDER----------------------------------------
    const orderStatus  = document.getElementById('order-status');
    const paymentStatus = document.getElementById('payment-status');
    
    orderStatus.addEventListener('change',function (){
        const status = this.value;
        console.log(status);
        
        if(status == 'confirmed' || status == 'finished'){
            paymentStatus.value = 1;
        }else paymentStatus.value = 0;
    });
    // ------------------------------------------UPDATE ORDER_ITEMS----------------------------------
    // Lắng nghe sự kiện thay đổi của TẤT CẢ input số lượng
    document.querySelectorAll(".item-quantity").forEach(function (input) {
        // Lấy giá trị gốc từ data-attribute
        const originalQuantity = parseInt(input.dataset.originalQuantity);

        // Tìm nút xác nhận trong form cha của input này
        const form = input.closest(".update-item-form");
        const confirmBtn = form.querySelector(".btn-confirm-update");

        // 1. Logic kiểm tra thay đổi khi người dùng nhập số
        input.addEventListener("input", function () {
            const currentValue = parseInt(this.value);
            console.log("current" + currentValue);
            console.log("origin" + originalQuantity);

            if (currentValue !== originalQuantity) {
                confirmBtn.hidden = false; // Hiện nút
            } else {
                confirmBtn.hidden = true; // Ẩn nút
            }
        });

        // 2. Logic cho nút TĂNG/GIẢM

        // Lắng nghe nút Tăng (class .btn-increment)
        form.querySelector(".btn-increment").addEventListener(
            "click",
            function () {
                input.value = parseInt(input.value) + 1;
                // Kích hoạt sự kiện 'input' để kiểm tra thay đổi
                input.dispatchEvent(new Event("input"));
            }
        );

        // Lắng nghe nút Giảm (class .btn-decrement)
        form.querySelector(".btn-decrement").addEventListener(
            "click",
            function () {
                let currentValue = parseInt(input.value);
                if (currentValue > 0) {
                    input.value = currentValue - 1;
                    // Kích hoạt sự kiện 'input' để kiểm tra thay đổi
                    input.dispatchEvent(new Event("input"));
                }
            }
        );
    });

    //------------------------------------------Thêm ORDER_ITEMS----------------------------------
    const categorySelect = document.getElementById("Category");
    const foodItemSelect = document.getElementById("food_item_id");
    const foodItemQuantity = document.getElementById("food-item-quantity");
    const formatter = new Intl.NumberFormat("vi-VN", {
        style: "currency",
        currency: "VND",
    });
    
    categorySelect.addEventListener("change", async function () {
        const categoryId = this.value;
        foodItemSelect.innerText = "-- Đang tải món ăn --";
        foodItemSelect.disabled = true;
        
        if (categoryId) {
            try {
                console.log(foodItemQuantity);
                const res = await fetch(
                    `/admin/order/order-items/food-items-by-category/${categoryId}`
                );
                const foodItems = await res.json();
                if (Array.isArray(foodItems) && foodItems.length > 0) {
                    foodItems.forEach((foodItem) => {
                        const foodItemsOption = document.createElement("option");
                        foodItemsOption.value = foodItem.id;
                        foodItemsOption.textContent = `${
                            foodItem.name
                        } - ${formatter.format(foodItem.price)}`;
                        foodItemSelect.appendChild(foodItemsOption);
                    });
                    foodItemSelect.disabled = false;
                    foodItemQuantity.disabled = false;
                } else {
                    foodItemQuantity.disabled = true;
                    foodItemSelect.innerHTML =
                        '<option value="">-- Không có món nào hoạt động trong danh mục này --</option>';
                }
            } catch (e) {
                console.log("Lỗi", e);
                foodItemSelect.innerHTML = "-- Lỗi tải món ăn --";
            }
        } else {
            foodItemSelect.innerHTML =
                '<option value="">-- Vui lòng chọn danh mục trước --</option>';
            foodItemSelect.disabled = true;
        }
    });
    // foodItemSelect.addEventListener("change", function () {
    //     const foodItemVal = this.value;
    //     console.log(foodItemVal);

    //     if (foodItemVal) {
    //         console.log(foodItemVal);
    //         foodItemQuantity.disabled = false;
    //     }
    // });

});
