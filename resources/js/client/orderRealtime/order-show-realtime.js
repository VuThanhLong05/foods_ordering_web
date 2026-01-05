import {
    subscribeOrderChannel,
    showClientToast,
    renderStatusText,
} from "./order-realtime-core";

import { incrementNotificationBadge } from "./order-realtime-core";
import { appendNotificationRealtime } from "./order-realtime-core";

console.log("🔥 order-show-realtime loaded");

(function () {
    const container = document.querySelector("[data-order-id]");
    if (!container) return;

    const CURRENT_ORDER_ID = container.dataset.orderId;

    const CSRF_TOKEN =
        document.querySelector('meta[name="csrf-token"]')?.content || "";

    subscribeOrderChannel(handleOrderUpdate);

    function handleOrderUpdate(payload) {
        console.log("📡 SHOW nhận update:", payload);

        const { order, notification_id, message } = payload;
        if (String(order.id) !== String(CURRENT_ORDER_ID)) return;

        updateShowPage(order);

        incrementNotificationBadge();
        appendNotificationRealtime(payload);

        showClientToast(
            `Đơn hàng <b>#${
                order.code_order
            }</b> trạng thái: ${renderStatusText(order.status)}`
        );
    }

    function updateShowPage(order) {
        const header = document.querySelector("[data-order-actions-header]");
        if (header) {
            header.innerHTML = renderShowHeaderActions(order);
        }

        const status = document.querySelector("[data-order-status-container]");
        if (status) {
            status.innerHTML = `
                <small class="text-muted d-block mb-1">Trạng thái đơn hàng</small>
                ${renderShowStatus(order.status)}
            `;
        }

        const payment = document.querySelector(
            "[data-payment-status-container]"
        );
        if (payment) {
            payment.innerHTML = `
                <small class="text-muted d-block mb-1">Trạng thái thanh toán</small>
                ${
                    order.payment?.status == 1
                        ? `<span class="badge bg-success px-3 py-2">Đã thanh toán</span>`
                        : `<span class="badge bg-warning px-3 py-2">Chưa thanh toán</span>`
                }
            `;
        }
    }

    function renderShowStatus(status) {
        switch (status) {
            case "pending":
                return `<span class="badge px-3 py-2 bg-warning">Đang chờ</span>`;
            case "confirmed":
                return `<span class="badge px-3 py-2 bg-primary">Đã xác nhận</span>`;
            case "finished":
                return `<span class="badge px-3 py-2 bg-success">Hoàn thành</span>`;
            case "canceled":
                return `<span class="badge px-3 py-2 bg-danger">Đã hủy</span>`;
            default:
                return `<span class="badge px-3 py-2 bg-secondary">${status}</span>`;
        }
    }

    function renderShowHeaderActions(order) {
        let html = "";

        if (order.status === "finished") {
            html += `
                <form action="/order/orders/${order.id}/reorder"
                      method="POST" class="d-inline me-1">
                    <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                    <button class="btn btn-outline-success btn-sm">
                        <i class="bi bi-repeat me-1"></i> Đặt lại
                    </button>
                </form>
            `;
        }

        if (order.status === "pending") {
            html += `
                <form action="/order/orders/${order.id}/cancel"
                      method="POST"
                      class="d-inline me-1"
                      onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng?')">
                    <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                    <input type="hidden" name="_method" value="PUT">
                    <button class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-x-circle me-1"></i>Hủy đơn
                    </button>
                </form>
            `;
        }

        if (order.payment?.status === 0 && order.status !== "canceled") {
            html += `
                <a href="/payment/vnpay/${order.id}"
                   class="btn btn-outline-info btn-sm">
                    <i class="bi bi-credit-card me-1"></i>Thanh toán
                </a>
            `;
        }

        return html;
    }
})();
