import "./bootstrap";
import "./echo";

// Client realtime (index + show)
if (
    document.querySelector("tr[data-order-id]") ||
    document.querySelector("[data-order-id]")
) {
    import("./client/order-realtime");
}

// Admin realtime
if (window.location.pathname.startsWith("/admin")) {
    import("./admin/order-realtime");
}

// Chat
import "./chat";
import "./client/chat-ui";

import Alpine from "alpinejs";
window.Alpine = Alpine;
Alpine.start();
