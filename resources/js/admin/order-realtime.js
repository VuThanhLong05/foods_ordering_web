/**
 * 1. CÁC HÀM HỖ TRỢ
 */

// Hàm tạo HTML hiển thị phương thức thanh toán
function getPaymentHtml(payment) {
    if (!payment) return `<span class="badge bg-danger">Chưa thanh toán</span>`;

    if (payment.method === "cash") {
        return `<span class="badge bg-success-subtle text-success px-3 py-1">
                    <p class="bi bi-cash-coin me-1 mt-1 mb-1">Tiền mặt</p>
                </span>`;
    }
    if (payment.method === "momo") {
        return `<img src="https://kiwaco.vn/Uploads/thanh-toan-tien-nuoc-qua-kenh-thanh-toan-momo.png" style="width:70px">`;
    }
    if (payment.method === "vnpay") {
        return `<img src="https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png" style="width:80px">`;
    }

    return payment.status == 1
        ? `<span class="badge bg-success">Đã thanh toán</span>`
        : `<span class="badge bg-danger">Chưa thanh toán</span>`;
}

// Hàm tạo HTML hiển thị trạng thái đơn hàng
function getStatusHtml(status) {
    switch (status) {
        case "pending":
            return `<span class="badge bg-warning"><p class="mt-1 mb-1" style="margin:0 7px">Đang chờ</p></span>`;
        case "confirmed":
            return `<span class="badge bg-primary"><p class="ms-2 me-2 mt-1 mb-1">Xác nhận</p></span>`;
        case "finished":
            return `<span class="badge bg-success"><p class="mt-1 mb-1" style="margin:0 1px">Hoàn thành</p></span>`;
        case "canceled":
            return `<span class="badge bg-danger"><p class="mt-1 mb-1" style="margin:0 14px">Đã hủy</p></span>`;
        default:
            return `<span class="badge bg-secondary">${status}</span>`;
    }
}

// Hàm hiển thị Toast thông báo Admin
function showAdminToast(message) {
    // 1. Kiểm tra xem container đã có chưa
    let container = document.getElementById("toast-floating-container");

    // Nếu chưa có, tạo mới và gắn thẳng vào BODY (quan trọng để thoát khỏi layout cũ)
    if (!container) {
        container = document.createElement("div");
        container.id = "toast-floating-container";

        // CSS trực tiếp để đảm bảo nó NỔI và cố định góc trên phải
        container.style.position = "fixed";
        container.style.top = "20px";
        container.style.right = "20px";
        container.style.zIndex = "999999"; // Số lớn để đè lên mọi thứ
        container.style.display = "flex";
        container.style.flexDirection = "column";
        container.style.gap = "10px"; // Khoảng cách giữa các thông báo nếu có nhiều

        document.body.appendChild(container);
    }

    // 2. Tạo phần tử Toast (Thiết kế nhỏ gọn)
    const toastId = 'toast-' + Date.now();
    const toastEl = document.createElement("div");

    // Style cho thông báo: Nhỏ, bo tròn, có bóng đổ (shadow)
    toastEl.className = "toast show align-items-center text-white bg-danger border-0 shadow-lg";
    toastEl.id = toastId;
    toastEl.setAttribute("role", "alert");
    toastEl.style.minWidth = "250px"; // Độ rộng vừa phải
    toastEl.style.maxWidth = "300px";
    toastEl.style.transition = "all 0.3s ease";
    toastEl.style.opacity = "0"; // Bắt đầu ẩn để làm hiệu ứng hiện ra
    toastEl.style.transform = "translateX(50px)"; // Hiệu ứng trượt từ phải sang

    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body p-2 d-flex align-items-center">
                <i class="bi bi-exclamation-circle-fill fs-5 me-2"></i>
                <div>
                    <strong class="d-block" style="font-size: 0.85rem;">Thông báo mới</strong>
                    <span style="font-size: 0.8rem;">${message}</span>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" onclick="this.closest('.toast').remove()"></button>
        </div>
    `;

    // 3. Đưa vào container
    container.appendChild(toastEl);

    // 4. Hiệu ứng Animation hiện ra
    requestAnimationFrame(() => {
        toastEl.style.opacity = "1";
        toastEl.style.transform = "translateX(0)";
    });

    // 5. Tự động tắt sau 5 giây
    setTimeout(() => {
        toastEl.style.opacity = "0";
        toastEl.style.transform = "translateX(50px)";
        // Xóa khỏi DOM sau khi animation kết thúc
        setTimeout(() => toastEl.remove(), 300);
    }, 5000);

    // Phát âm thanh nhẹ (tuỳ chọn)
    playNotificationSound();
}

/**
 * 2. XỬ LÝ SỰ KIỆN: ĐƠN HÀNG MỚI (ORDER CREATED)
 */
window.Echo.private("admin.orders").listen(".order.created", (e) => {
    // console.log("🆕 Order mới:", e.order);

    const order = e.order;
    const tbody = document.querySelector("table tbody");

    // Chỉ chạy nếu đang ở trang danh sách (có tbody)
    if (tbody) {
        const row = document.createElement("tr");
        row.classList.add("align-middle");
        row.dataset.orderId = order.id;

        // Sử dụng lại hàm getPaymentHtml và getStatusHtml ở trên để code gọn hơn
        row.innerHTML = `
            <th scope="row">#NEW</th>
            <td class="text-center">${order.code_order}</td>
            <td class="text-center">${order.customer?.name ?? "Khách lẻ"}</td>
            <td class="text-center">${Number(
                order.total
            ).toLocaleString()} VND</td>
            <td class="text-center payment-cell">
                ${getPaymentHtml(order.payment)}
            </td>
            <td class="text-center status-cell">
                ${getStatusHtml("pending")}
            </td>
            <td class="text-center">
                ${new Date(order.placed_at).toLocaleString("vi-VN")}
            </td>
            <td class="text-center">
                <a title="Chi tiết" href="/admin/order/show/${
                    order.id
                }" class="btn btn-primary">
                    <i class="bi bi-eye"></i>
                </a>
                <a title="Chỉnh sửa" href="/admin/order/edit/${
                    order.id
                }" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i>
                </a>
            </td>
        `;

        // Hiệu ứng nháy màu để chú ý
        row.style.backgroundColor = "#ffffcc";
        tbody.prepend(row);
        setTimeout(() => (row.style.backgroundColor = ""), 3000);
    }

    showAdminToast(`Đơn hàng mới #${order.code_order}`);
});

/**
 * 3. XỬ LÝ SỰ KIỆN: CẬP NHẬT ĐƠN HÀNG (ORDER UPDATED)
 */

window.Echo.private("admin.orders").listen(".order.updated", (e) => {
    const order = e.order;
    // console.log("📦 Order updated:", order.id, order.status);

    // --- TRƯỜNG HỢP 1: Đang ở trang Chi Tiết Đơn Hàng / Chỉnh sửa
    const currentOrderId = document.body.dataset.orderId;

    if (currentOrderId && currentOrderId == order.id) {
        // 1. Cập nhật Trạng thái đơn hàng
        const statusEl = document.getElementById("order-status");
        if (statusEl) {
            if (statusEl.tagName === "SELECT") {
                statusEl.value = order.status;
            } else {
                statusEl.textContent = order.status;
            }
        }

        // 2. Cập nhật Phương thức thanh toán
        const methodEl = document.getElementById("payment-method");
        if (methodEl) {
            if (methodEl.tagName === "SELECT") {
                methodEl.value = order.payment?.method;
            } else {
                const methods = {
                    cash: "Tiền mặt",
                    momo: "Momo",
                    vnpay: "VNPAY",
                };
                methodEl.textContent =
                    methods[order.payment?.method] || order.payment?.method;
            }
        }

        // 3. Cập nhật Trạng thái thanh toán
        const paymentStatusEl = document.getElementById("payment-status");
        if (paymentStatusEl) {
            if (paymentStatusEl.tagName === "SELECT") {
                paymentStatusEl.value = order.payment?.status;
            } else {
                paymentStatusEl.textContent =
                    order.payment?.status == 1
                        ? "Đã thanh toán"
                        : "Chưa thanh toán";
            }
        }

        // 4. Cập nhật Tổng tiền (Nếu có thay đổi món ăn)
        const totalEl = document.getElementById("order-total");
        if (totalEl) {
            totalEl.textContent =
                Number(order.total).toLocaleString("vi-VN") + " VND";
        }

        // 5. Hiệu ứng thông báo
        // showAdminToast(`Hệ thống: Đơn hàng #${order.id} vừa được cập nhật.`);

        return;
    }

    // --- TRƯỜNG HỢP 2: Đang ở trang Danh Sách Đơn Hàng (Admin List) ---
    // Tìm dòng tương ứng với order id
    const row = document.querySelector(`tr[data-order-id="${order.id}"]`);

    if (row) {
        // A. Cập nhật Payment (Cột thứ 5 - index 4 hoặc class payment-cell)
        const paymentCell =
            row.querySelector(".payment-cell") || row.children[4];
        if (paymentCell) {
            paymentCell.innerHTML = getPaymentHtml(order.payment);
        }

        // B. Cập nhật Status (Cột thứ 6 - index 5 hoặc class status-cell)
        const statusCell = row.querySelector(".status-cell") || row.children[5];
        if (statusCell) {
            statusCell.innerHTML = getStatusHtml(order.status);
        }

        // C. Xử lý riêng khi khách HỦY (Disable nút edit)
        if (order.status === "canceled") {
            const editBtn = row.querySelector('a[title="Chỉnh sửa"]');
            if (editBtn) {
                editBtn.classList.add("disabled"); // Bootstrap class disable
                editBtn.style.pointerEvents = "none";
            }
            // Thông báo toast
            showAdminToast(`Đơn hàng #${order.code_order} đã bị khách hủy`);
        }
    }
});
