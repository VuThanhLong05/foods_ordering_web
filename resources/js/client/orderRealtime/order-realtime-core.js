console.log("🔥 order-realtime-core loaded");
import { loadNotificationBadge } from "../notification.js";

export function subscribeOrderChannel(onMessage) {
    const AUTH_USER_ID = window.AUTH_USER_ID ?? null;
    const GUEST_COOKIE = window.GUEST_COOKIE ?? null;

    if (AUTH_USER_ID) {
        console.log("📡 orders.user." + AUTH_USER_ID);
        window.Echo.private(`orders.user.${AUTH_USER_ID}`).listen(
            ".order.updated",
            (e) => onMessage(e)
        );
        return;
    }

    if (GUEST_COOKIE) {
        console.log("📡 orders.guest." + GUEST_COOKIE);
        window.Echo.channel(`orders.guest.${GUEST_COOKIE}`).listen(
            ".order.updated",
            (e) => onMessage(e)
        );
        return;
    }

    // Delay fallback (giữ logic cũ)
    setTimeout(() => {
        const updatedGuestId = window.GUEST_COOKIE;
        if (updatedGuestId) {
            console.log("📡 orders.guest (delayed)." + updatedGuestId);
            window.Echo.channel(`orders.guest.${updatedGuestId}`).listen(
                ".order.updated",
                (e) => onMessage(e)
            );
        }
    }, 1000);
}

export function showClientToast(messageHtml) {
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
        "toast align-items-center text-white border-0 shadow-lg";
    toastEl.style.backgroundColor = "#ff6b35";

    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body fs-6 fw-medium">
                <i class="bi bi-bell-fill me-2"></i>${messageHtml}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>
    `;

    container.appendChild(toastEl);

    if (typeof bootstrap !== "undefined") {
        const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
        toast.show();

        toastEl.addEventListener("hidden.bs.toast", () => {
            toastEl.remove();
        });
    }
}

export function renderStatusText(status) {
    const map = {
        pending: "Đang chờ",
        confirmed: "Đã xác nhận",
        finished: "Hoàn thành",
        canceled: "Đã hủy",
    };
    return map[status] || status;
}

function incrementNotificationBadge() {
    const badge = document.getElementById("notification-badge");
    if (!badge) return;

    let count = parseInt(badge.textContent || "0", 10);
    badge.textContent = count + 1;
    badge.classList.remove("d-none");
}

export { incrementNotificationBadge };

function appendNotificationRealtime(payload) {
    const list = document.getElementById("notification-list");
    if (!list) return;

    const { notification_id, order, message } = payload;

    const li = document.createElement("li");
    li.className =
        "dropdown-item small fw-bold border-bottom notification-item";

    li.innerHTML = `
        <a href="/order/${order.id}"
           class="d-block text-decoration-none text-dark"
           data-id="${notification_id}">
            <div>${message}</div>
            <small class="text-muted">${new Date(
                payload.created_at
            ).toLocaleString()}</small>
        </a>
    `;

    const link = li.querySelector("a");

    link.addEventListener("click", async (e) => {
        e.preventDefault();

        await fetch(`/notifications/${notification_id}/read`, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                )?.content,
            },
        });

        li.classList.remove("fw-bold");
        loadNotificationBadge();

        // ✅ dùng link.href – KHÔNG BAO GIỜ NULL
        window.location.href = link.href;
    });

    list.prepend(li);
}


export { appendNotificationRealtime };
