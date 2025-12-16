
// trang client index order - realtime update khi có thay đổi từ admin
// console.log('🔥 CLIENT ORDER REALTIME LOADED');

const userId = window.AUTH_USER_ID ?? null;
const customerId = window.GUEST_CUSTOMER_ID ?? null;

// USER đăng nhập
if (userId) {
    Echo.private(`orders.user.${userId}`)
        .listen('.order.updated', (e) => {
            updateOrderRow(e.order);
        });
}

// GUEST
if (!userId && customerId) {
    Echo.private(`orders.guest.${customerId}`)
        .listen('.order.updated', (e) => {
            updateOrderRow(e.order);
        });
}

function updateOrderRow(order) {
    const row = document.querySelector(`tr[data-order-id="${order.id}"]`);
    if (!row) return;

    // 1️⃣ Update trạng thái
    const statusCell = row.querySelector('.order-status');
    statusCell.innerHTML = renderStatus(order.status);

    // 2️⃣ Update action buttons
    const actionCell = row.querySelector('.order-actions');
    actionCell.innerHTML = renderActions(order);

    // 3️⃣ Toast
    showClientToast(`Đơn hàng #${order.code_order} đã được cập nhật`);
}

function renderStatus(status) {
    switch (status) {
        case 'pending':
            return `<span class="badge bg-warning px-3 py-2">
                <i class="bi bi-clock-fill me-1"></i>Đang chờ
            </span>`;
        case 'confirmed':
            return `<span class="badge bg-primary px-3 py-2">
                <i class="bi bi-check-circle-fill me-1"></i>Xác nhận
            </span>`;
        case 'finished':
            return `<span class="badge bg-success px-3 py-2">
                <i class="bi bi-check-circle-fill me-1"></i>Hoàn thành
            </span>`;
        case 'canceled':
            return `<span class="badge bg-danger px-3 py-2">
                <i class="bi bi-x-circle-fill me-1"></i>Đã hủy
            </span>`;
        default:
            return `<span class="badge bg-secondary px-3 py-2">${status}</span>`;
    }
}

function renderActions(order) {
    let html = `
        <a href="/orders/${order.id}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-eye me-1"></i>Chi tiết
        </a>
    `;

    if (order.status === 'pending') {
        html += `
            <form method="POST" action="/order/orders/${order.id}/cancel" class="d-inline"
                onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng #${order.code_order}?');">
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                <button class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-x-circle me-1"></i>Hủy
                </button>
            </form>
        `;
    }

    if (order.status === 'finished') {
        html += `
            <form method="POST" action="/order/orders/${order.id}/reorder" class="d-inline">
                <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                <button class="btn btn-outline-success btn-sm">
                    <i class="bi bi-repeat me-1"></i>Đặt lại
                </button>
            </form>
        `;
    }

    return html;
}

function showClientToast(message) {
    // alert(message)
}



// -----------------------
