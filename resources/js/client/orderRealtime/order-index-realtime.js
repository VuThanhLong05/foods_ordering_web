import {
    subscribeOrderChannel,
    showClientToast,
    renderStatusText,
} from "./order-realtime-core";

import { incrementNotificationBadge } from "./order-realtime-core";
import { appendNotificationRealtime } from "./order-realtime-core";

console.log("🔥 order-index-realtime loaded");

(function () {
    const rowExists = document.querySelector("tr[data-order-id]");
    if (!rowExists) return;

    const CSRF_TOKEN = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    subscribeOrderChannel(handleOrderUpdate);

    function handleOrderUpdate(payload) {
        console.log("📡 INDEX nhận update:", payload);

        const { order, notification_id, message } = payload;
        const row = document.querySelector(`tr[data-order-id="${order.id}"]`);
        if (!row) return;

        updateIndexRow(row, order);

        incrementNotificationBadge();
        appendNotificationRealtime(payload);

        showClientToast(
            `Đơn hàng <b>#${
                order.code_order
            }</b> trạng thái: ${renderStatusText(order.status)}`
        );
    }

    function updateIndexRow(row, order) {
        const statusCell = row.querySelector(".order-status");
        if (statusCell) {
            statusCell.innerHTML = renderIndexStatus(order.status);
        }

        const paymentCell = row.querySelector(".payment-status-cell");
        if (paymentCell) {
            paymentCell.innerHTML = renderIndexPayment(order.payment);
        }

        const actionCell = row.querySelector(".order-actions");
        if (actionCell) {
            actionCell.innerHTML = renderIndexActions(order, order.payment);
        }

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
        if (!payment) {
            return `<span class="badge bg-danger px-3 py-2"><i class="bi bi-exclamation-circle-fill me-1"></i>Chưa thanh toán</span>`;
        }

        switch (payment.method) {
            case "cash":
                return `<span class="badge bg-success-subtle text-success px-3 py-2">
                            <i class="bi bi-cash-coin me-1"></i>Tiền mặt
                        </span>`;
            case "momo":
                return `<img src="https://kiwaco.vn/Uploads/thanh-toan-tien-nuoc-qua-kenh-thanh-toan-momo.png"
                            style="max-width:70px; height:auto;">`;
            case "vnpay":
                return `<img src="https://stcd02206177151.cloud.edgevnpay.vn/assets/images/business/cong-thanh-toan-vnpay-032024.png"
                            style="max-width:80px; height:auto;">`;
        }
    }

    function renderIndexActions(order, payment) {
        const baseUrl = window.location.origin;
        let html = `
            <a href="${baseUrl}/order/${order.id}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-eye me-1"></i>Chi tiết
            </a>
        `;

        if (order.status === "finished") {
            html += `
                <form action="${baseUrl}/order/orders/${order.id}/reorder"
                      method="POST" class="d-inline">
                    <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                    <button class="btn btn-outline-success btn-sm">
                        <i class="bi bi-repeat me-1"></i> Đặt lại
                    </button>
                </form>
            `;
        }

        if (order.status === "pending") {
            html += `
                <form action="${baseUrl}/order/orders/${order.id}/cancel"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng?')">
                    <input type="hidden" name="_token" value="${CSRF_TOKEN}">
                    <input type="hidden" name="_method" value="PUT">
                    <button class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-x-circle me-1"></i>Hủy
                    </button>
                </form>
            `;
        }

        if (
            payment &&
            payment.status === 0 &&
            order.status !== "finished" &&
            order.status !== "canceled"
        ) {
            html += `
                <a href="${baseUrl}/payment/vnpay/${order.id}"
                   class="btn btn-outline-info btn-sm">
                    <i class="bi bi-cash me-1"></i>Thanh toán
                </a>
            `;
        }

        return html;
    }
})();
