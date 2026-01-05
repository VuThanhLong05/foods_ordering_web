/**
 * Load badge số notification chưa đọc
 */
export async function loadNotificationBadge() {
    try {
        const res = await fetch("/notifications/unread-count");
        const text = await res.text();
        const count = parseInt(text, 10);

        if (isNaN(count)) return;

        const badge = document.getElementById("notification-badge");
        if (!badge) return;

        if (count > 0) {
            badge.textContent = count;
            badge.classList.remove("d-none");
        } else {
            badge.classList.add("d-none");
        }
    } catch (e) {
        console.error("Load notification badge failed", e);
    }
}

/**
 * Load danh sách notification vào dropdown
 */
export async function loadNotifications() {
    try {
        const res = await fetch("/notifications");
        const notifications = await res.json();

        const list = document.getElementById("notification-list");
        if (!list) return;

        list.innerHTML = "";

        if (notifications.length === 0) {
            list.innerHTML = `
                <li class="px-3 py-2 text-muted small">
                    Không có thông báo
                </li>
            `;
            return;
        }

        notifications.forEach((n) => {
            // console.log(n);
            const li = document.createElement("li");
            li.className =
                "dropdown-item small border-bottom notification-item";
            if (!n.read_at) {
                li.classList.add("fw-bold");
            }

            li.innerHTML = `
                <a href="/order/${n.order_id}"
                class="d-block text-decoration-none text-dark notification-item"
                data-id="${n.id}">
                    <div>
                        <div>${n.data.message}</div>
                        <small class="text-muted">${new Date(
                            n.created_at
                        ).toLocaleString()}</small>
                    </div>
                </a>
            `;

            li.querySelector("a").onclick = async () => {
                await fetch(`/notifications/${n.id}/read`, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector(
                            'meta[name="csrf-token"]'
                        )?.content,
                    },
                });

                li.classList.remove("fw-bold");
                loadNotificationBadge();
            };

            list.appendChild(li);
        });
    } catch (e) {
        console.error("Load notifications failed", e);
    }
}
