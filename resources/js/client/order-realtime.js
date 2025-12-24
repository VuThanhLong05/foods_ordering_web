
// console.log("🔥 order-realtime.js LOADED");

// 1. CẤU HÌNH & CONSTANTS
const AUTH_USER_ID = window.AUTH_USER_ID ?? null;
const GUEST_CUSTOMER_ID = window.GUEST_CUSTOMER_ID ?? null;
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content;

// Xác định kênh lắng nghe
if (AUTH_USER_ID) {
    window.Echo.private(`orders.user.${AUTH_USER_ID}`).listen(".order.updated", (e) => {handleOrderUpdate(e.order);});
    console.log("Kênh lắng nghe: orders.user." + AUTH_USER_ID);
}
else if (GUEST_CUSTOMER_ID) {
    // guest dùng channel thường
    window.Echo.channel(`orders.guest.${GUEST_CUSTOMER_ID}`).listen(".order.updated", (e) => {handleOrderUpdate(e.order);});
    console.log("Kênh lắng nghe: orders.guest." + GUEST_CUSTOMER_ID);
}

/**
 * Hàm điều phối cập nhật (Xử lý cả trang Index và trang Show)
 */
function handleOrderUpdate(order) {
    // 1. Nếu đang ở trang Danh Sách (Index)
    const row = document.querySelector(`tr[data-order-id="${order.id}"]`);
    if (row) {
        updateIndexRow(row, order);
    }

    // 2. Nếu đang ở trang Chi Tiết (Show) - Kiểm tra URL hoặc biến global ID
    const showPageContainer = document.querySelector("[data-order-id]");
    const currentOrderId = showPageContainer?.dataset.orderId;
    // Kiểm tra xem trang hiện tại có phải đang show đơn hàng này không
    if (showPageContainer && String(order.id) === String(currentOrderId)) {
        updateShowPage(order);
    }

    // 3. Thông báo Toast
    showClientToast(
        `Đơn hàng <b>#${order.code_order}</b> trạng thái: ${renderStatusText(
            order.status
        )}`
    );
}

//  * PHẦN 1: XỬ LÝ TRANG DANH SÁCH (INDEX)

function updateIndexRow(row, order) {
    // Cập nhật trạng thái đơn hàng (Cột TT đơn hàng)
    const statusCell = row.querySelector(".order-status");
    if (statusCell) {
        statusCell.innerHTML = renderIndexStatus(order.status);
    }

    // Cập nhật trạng thái thanh toán (Cột TT Thanh toán)
    const paymentCell =
        row.querySelector(".payment-status-cell") || row.children[4];
    if (paymentCell) {
        paymentCell.innerHTML = renderIndexPayment(order.payment);
    }

    // Cập nhật các nút thao tác (Cột Thao tác) quan trọng nhất ở đây
    const actionCell = row.querySelector(".order-actions");
    if (actionCell) {
        actionCell.innerHTML = renderIndexActions(order, order.payment);
        console.log("Updated action buttons for order", order);
    }

    // Hiệu ứng highlight dòng vừa cập nhật
    row.classList.add("table-info");
    setTimeout(() => row.classList.remove("table-info"), 3000);
}

function renderIndexStatus(status) {
    switch (status) {
        case "pending":
            return `<span class="badge bg-warning px-3 py-2"><i class="bi bi-clock-fill me-1"></i>Đang chờ</span>`;
        case "confirmed":
            return `<span class="badge bg-primary px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i>Xác nhận</span>`;
        case "finished":
            return `<span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i>Hoàn thành</span>`;
        case "canceled":
            return `<span class="badge bg-danger px-3 py-2"><i class="bi bi-x-circle-fill me-1"></i>Đã hủy</span>`;
        default:
            return `<span class="badge bg-secondary px-3 py-2">${status}</span>`;
    }
}

function renderIndexPayment(payment) {
    // Nếu không có thông tin payment
    if (!payment) {
        return `<span class="badge bg-danger px-3 py-2"><i class="bi bi-exclamation-circle-fill me-1"></i>Chưa thanh toán</span>`;
    }

    // Nếu có payment, hiển thị method
    switch (payment.method) {
        case "cash":
            return `<span class="badge bg-success-subtle text-success px-3 py-2"><i class="bi bi-cash-coin me-1"></i>Tiền mặt</span>`;
        case "momo":
            return `<div class="d-flex justify-content-center align-items-center"><img src="https://kiwaco.vn/Uploads/thanh-toan-tien-nuoc-qua-kenh-thanh-toan-momo.png" style="width:80px;color:transparent" alt="MoMo" class="img-fluid"></div>`;
        case "vnpay":
            return `<div class="d-flex justify-content-center align-items-center"><img alt="VNPAY" src="https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png" class="img-fluid" style="width:100px;color:transparent""></div>`;
        default:
            return `<span class="badge bg-success px-3 py-2">Đã thanh toán</span>`;
    }
}

function renderIndexActions(order, payment) {
    const status = order.status;
    const paymentStatus = payment ? payment.status : null;
    const baseUrl = window.location.origin;

    // 1. Nút Chi tiết đơn hàng
    let html = `
        <a title="Chi tiết"
            href="${baseUrl}/order/${order.id}"
            class="btn btn-outline-primary btn-sm">
            <i class="bi bi-eye me-1"></i>Chi tiết
        </a>
    `;

    // 2. Nút Đặt lại (Hiện khi đơn đã Hoàn thành) - Đây là form submit bình thường
    if (status === "finished") {
        html += `
            <form action="${baseUrl}/order/orders/${order.id}/reorder" method="POST" class="d-inline">
                <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                <button type="submit" class="btn btn-outline-success btn-sm" title="Đặt lại">
                    <i class="bi bi-repeat me-1"></i> Đặt lại
                </button>
            </form>
        `;
    }

    // 3. Nút Hủy
    if (status === "pending" || status === "canceled") {
        html += `
            <form action="${baseUrl}/order/orders/${order.id}/cancel"
                method="POST"
                class="d-inline"
                onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?')">

                <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                <input type="hidden" name="_method" value="PUT">

                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hủy">
                    <i class="bi bi-x-circle me-1"></i> Hủy
                </button>
            </form>
            `;
    }

    // 4. Nút Thanh toán
    if (paymentStatus === 0 && status !== "canceled" && status !== "finished") {
        html += `
            <a title="Thanh toán"
                href="${baseUrl}/payment/vnpay/${order.id}"
                class="btn btn-outline-info btn-sm ms-1">
                <i class="bi bi-cash me-1"></i>Thanh toán
            </a>
        `;
    }

    return html;
}

/**
 * PHẦN 2: XỬ LÝ TRANG CHI TIẾT (SHOW)
 */
function updateShowPage(order) {
    // Header actions
    const headerActionDiv = document.querySelector(
        "[data-order-actions-header]"
    );
    if (headerActionDiv) {
        headerActionDiv.innerHTML = renderShowHeaderActions(order);
    }

    // Order status
    const orderStatusContainer = document.querySelector(
        "[data-order-status-container]"
    );
    if (orderStatusContainer) {
        orderStatusContainer.innerHTML = `
            <small class="text-muted d-block mb-1">Trạng thái đơn hàng</small>
            ${renderShowStatus(order.status)}
        `;
    }

    // Payment status
    const paymentStatusContainer = document.querySelector(
        "[data-payment-status-container]"
    );
    if (paymentStatusContainer) {
        const isPaid = order.payment && order.payment.status == 1;
        paymentStatusContainer.innerHTML = `
            <small class="text-muted d-block mb-1">Trạng thái thanh toán</small>
            ${
                isPaid
                    ? `<span class="badge bg-success px-3 py-2">Đã thanh toán</span>`
                    : `<span class="badge bg-warning px-3 py-2">Chưa thanh toán</span>`
            }
        `;
    }

    // Cập nhật bảng thông tin đơn hàng
    const paymentCell = document.querySelector(".payment-status-cell");
    if (paymentCell) {
        paymentCell.innerHTML = renderShowPayment(order.payment);
    }
}

// Render Badge Status cho trang Show (có thể tùy chỉnh khác với Index nếu cần)
function renderShowStatus(status) {
    switch (status) {
        case "pending":
            return `<span class="badge px-3 py-2 bg-warning">Đang chờ</span>`;
        case "confirmed":
            return `<span class="badge px-3 py-2 bg-primary">Đã xác nhận</span>`;
        // case "delivering": // Giả sử có trạng thái này
        //     return `<span class="badge px-3 py-2 bg-info">Đang giao hàng</span>`;
        case "finished":
            return `<span class="badge px-3 py-2 bg-success">Hoàn thành</span>`;
        case "canceled":
            return `<span class="badge px-3 py-2 bg-danger">Đã hủy</span>`;
        default:
            return `<span class="badge px-3 py-2 bg-secondary">${status}</span>`;
    }
}

// Nút đặt lại / hủy / thanh toán trên trang Show
function renderShowHeaderActions(order) {
    const urlReorder = `/order/orders/${order.id}/reorder`;
    const urlCancel = `/order/orders/${order.id}/cancel`;
    const urlPay = `/payment/vnpay/${order.id}`;

    let html = "";

    // Đăt lại
    if (order.status === "finished") {
        html += `
            <form action="${urlReorder}" method="POST" class="d-inline me-1">
                <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                <button class="btn btn-outline-success btn-sm" title="Đặt lại">
                    <i class="bi bi-repeat me-1"></i> Đặt lại
                </button>
            </form>
        `;
    }

    // Nút hủy
    if (order.status === "pending") {
        html += `
            <form action="${urlCancel}" method="POST" class="d-inline me-1"
                  onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng?')">
                <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                <input type="hidden" name="_method" value="PUT">
                <button class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-x-circle me-1"></i>Hủy đơn
                </button>
            </form>
        `;
    }

    // Nút Thanh toán
    const isUnpaid = order.payment && order.payment.status === 0;
    if (isUnpaid && order.status !== "canceled") {
        html += `
            <a href="${urlPay}" class="btn btn-outline-info btn-sm">
                <i class="bi bi-credit-card me-1"></i>Thanh toán
            </a>
        `;
    }

    return html;
}

function renderShowPayment(payment) {
    switch (payment.method) {
        case "cash":
            return `<span class="badge bg-success-subtle text-success px-3 py-2">
                        <i class="bi bi-cash-coin me-1"></i>Tiền mặt
                    </span>`;
        case "momo":
            return `<img src="https://kiwaco.vn/Uploads/thanh-toan-tien-nuoc-qua-kenh-thanh-toan-momo.png"
                                    style="max-width:90px; height:auto;"
                                    alt="MoMo">`;
        case "vnpay":
            return `<img src="https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png"
                                    style="max-width:90px; height:auto;"
                                    alt="VNPAY">`;
        default:
            return `<span class="badge bg-secondary">Phương thức khác</span>`;
    }
}

/**
 * Hàm giúp tạo HTML thống nhất cho trạng thái đơn hàng dưới dạng text
 */
function renderStatusText(status) {
    const map = {
        pending: "Đang chờ",
        confirmed: "Đã xác nhận",
        finished: "Hoàn thành",
        canceled: "Đã hủy",
    };
    return map[status] || status;
}

function showClientToast(messageHtml) {
    let container = document.getElementById("toast-container");
    if (!container) {
        container = document.createElement("div");
        container.id = "toast-container";
        container.className = "toast-container position-fixed top-0 end-0 p-3";
        container.style.zIndex = "9999";
        document.body.appendChild(container);
    }

    const toastEl = document.createElement("div");
    toastEl.className =
        "toast align-items-center text-bg-primary border-0 shadow-lg";
    toastEl.setAttribute("role", "alert");
    toastEl.setAttribute("aria-live", "assertive");
    toastEl.setAttribute("aria-atomic", "true");

    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body fs-6">
                <i class="bi bi-bell-fill me-2"></i>${messageHtml}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    container.appendChild(toastEl);
    const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
    toast.show();
    toastEl.addEventListener("hidden.bs.toast", () => toastEl.remove());
}
