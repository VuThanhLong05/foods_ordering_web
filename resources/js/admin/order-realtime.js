// import Echo from "laravel-echo";
// console.log('🔥 ADMIN ORDER REALTIME JS LOADED');

// Khách hủy đơn hàng------------------------------
window.Echo.private("admin.orders").listen(".order.updated", (e) => {
    const order = e.order;

    // Chỉ xử lý khi client hủy
    if (order.status !== "canceled") return;

    // 1️⃣ Tìm dòng order
    const row = document.querySelector(`tr[data-order-id="${order.id}"]`);
    if (!row) return;

    // 2️⃣ Update badge trạng thái
    const statusCell = row.querySelector("td:nth-child(6)");
    statusCell.innerHTML = `
            <span class="badge bg-danger">
                <p class="mt-1 mb-1" style="margin:0 14px 0 14px">Đã hủy</p>
            </span>
        `;

    // 3️⃣ Disable nút edit
    const editBtn = row.querySelector('a[title="Chỉnh sửa"]');
    if (editBtn) {
        // editBtn.classList.add("disabled");
        editBtn.style.pointerEvents = "none";
    }

    // 4️⃣ Toast thông báo
    showAdminToast(`Đơn hàng #${order.code_order} đã bị khách hủy`);
});

/**
 * Toast bootstrap
 */
function showAdminToast(message) {
    const container = document.getElementById("toast-container");

    const toastEl = document.createElement("div");
    toastEl.className = "toast align-items-center text-bg-danger border-0";
    toastEl.setAttribute("role", "alert");
    toastEl.setAttribute("aria-live", "assertive");
    toastEl.setAttribute("aria-atomic", "true");

    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-x-circle-fill me-2"></i>${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    container.appendChild(toastEl);

    const toast = new bootstrap.Toast(toastEl, { delay: 5000 });
    toast.show();

    toastEl.addEventListener("hidden.bs.toast", () => toastEl.remove());
}

// Khách đặt hàng mới------------------------------
// console.log("🔥 ADMIN ORDER REALTIME JS LOADED");

window.Echo.private("admin.orders").listen(".order.created", (e) => {
        console.log("🆕 Order mới:", e.order);

        prependOrderRow(e.order);
        showAdminToast(`Đơn hàng mới #${e.order.code_order}`);
    });

/**
 * Thêm order mới lên đầu bảng
 */
function prependOrderRow(order) {
    const tbody = document.querySelector("table tbody");
    if (!tbody) return;

    const row = document.createElement("tr");
    row.classList.add("align-middle");
    row.dataset.orderId = order.id;

    row.innerHTML = `
        <th scope="row">#NEW</th>
        <td class="text-center">${order.code_order}</td>
        <td class="text-center">${order.customer?.name ?? "Khách lẻ"}</td>
        <td class="text-center">${Number(order.total).toLocaleString()} VND</td>
        <td class="text-center">
            ${renderPayment(order.payment)}
        </td>
        <td class="text-center">
            <span class="badge bg-warning">
                <p class="mt-1 mb-1" style="margin:0 7px">Đang chờ</p>
            </span>
        </td>
        <td class="text-center">
            ${new Date(order.placed_at).toLocaleString("vi-VN")}
        </td>
        <td class="text-center">
            <a href="/admin/orders/${order.id}" class="btn btn-primary btn-sm">
                <i class="bi bi-eye"></i>
            </a>
        </td>
    `;

    tbody.prepend(row);
}

function renderPayment(payment) {
    if (!payment) {
        return `<span class="badge bg-danger">Chưa thanh toán</span>`;
    }

    if (payment.method === "cash") {
        return `<span class="text-success">Tiền mặt</span>`;
    }

    if (payment.method === "momo") {
        return `<img src="https://kiwaco.vn/Uploads/thanh-toan-tien-nuoc-qua-kenh-thanh-toan-momo.png" style="width:70px">`;
    }

    if (payment.method === "vnpay") {
        return `<img src="https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png" style="width:80px">`;
    }

    return "";
}

// Cập nhật trạng thái đơn hàng trang show order admin----------------
// console.log("🔥 ADMIN ORDER SHOW REALTIME LOADED");

const orderId = document.body.dataset.orderId;

window.Echo.private("admin.orders").listen(".order.updated", (e) => {
    if (e.order.id != orderId) return;

    console.log("📦 Order updated", e.order);

    // status
    const statusEl = document.getElementById("order-status");
    if (statusEl) {
        statusEl.textContent = e.order.status;
    }

    // payment status
    const paymentEl = document.getElementById("payment-status");
    if (paymentEl) {
        paymentEl.textContent = e.order.payment?.status ?? "—";
    }

    // total
    const totalEl = document.getElementById("order-total");
    if (totalEl) {
        totalEl.textContent =
            new Intl.NumberFormat("vi-VN").format(e.order.total) + " VND";
    }
});
