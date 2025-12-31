/**
 * Client Chat Module (Updated for Public UUID Flow)
 */
import axios from "axios";

class ClientChat {
    constructor() {
        this.conversationId = null;
        this.conversationUuid = null;
        this.isOpen = false;
        this.isLoaded = false;

        // ✅ FIX: chống render trùng
        this.renderedMessageIds = new Set();
        this.isListening = false;

        this.elements = {
            floatBtn: document.getElementById("chat-float-btn"),
            box: document.getElementById("chat-box"),
            closeBtn: document.getElementById("chat-close"),
            messagesContainer: document.getElementById("chat-messages"),
            form: document.getElementById("chat-form"),
            input: document.getElementById("chat-input"),
            reportBtn: document.getElementById("chat-report-btn"),
            ordersList: document.getElementById("chat-orders-list"),
            ordersContainer: document.querySelector(
                "#chat-orders-list .orders-container"
            ),
            closeOrdersBtn: document.getElementById("close-orders-list"),
            imageInput: document.getElementById("chat-image"),
            imageBtn: document.getElementById("chat-image-btn"),
        };

        this.init();
    }

    init() {
        if (!this.elements.floatBtn || !this.elements.box) return;
        this.bindEvents();
    }

    bindEvents() {
        this.elements.floatBtn.addEventListener("click", () => this.openChat());
        this.elements.closeBtn.addEventListener("click", () =>
            this.closeChat()
        );
        this.elements.form.addEventListener("submit", (e) => {
            e.preventDefault();
            this.sendMessage();
        });

        if (this.elements.reportBtn) {
            this.elements.reportBtn.addEventListener("click", () =>
                this.toggleOrdersList()
            );
        }
        if (this.elements.closeOrdersBtn) {
            this.elements.closeOrdersBtn.addEventListener("click", () =>
                this.elements.ordersList.classList.add("d-none")
            );
        }
        this.elements.imageBtn.addEventListener("click", () => {
            this.elements.imageInput.click();
        });
    }

    async openChat() {
        this.elements.box.classList.remove("chat-hidden");
        this.elements.floatBtn.classList.add("hidden");
        this.isOpen = true;

        if (!this.isLoaded) {
            await this.loadHistory();
        }
        this.scrollToBottom();
    }

    closeChat() {
        this.elements.box.classList.add("chat-hidden");
        this.elements.floatBtn.classList.remove("hidden");
        this.isOpen = false;
    }

    async loadHistory() {
        try {
            this.elements.messagesContainer.innerHTML =
                '<div class="text-center text-muted small py-2">Đang tải...</div>';

            const response = await axios.get("/chat/history");

            const { conversation_id, uuid, messages } = response.data;

            this.conversationId = conversation_id;
            this.conversationUuid = uuid;

            this.elements.messagesContainer.innerHTML = "";
            this.renderedMessageIds.clear(); // ✅ FIX: reset map

            if (messages && messages.length > 0) {
                messages.forEach((msg) => {
                    msg.is_history = true;
                    this.appendMessage(msg);
                });
            } else {
                this.elements.messagesContainer.innerHTML =
                    '<div class="text-center text-muted small py-2">Bắt đầu trò chuyện!</div>';
            }

            this.isLoaded = true;
            this.listenForNewMessages();
        } catch (error) {
            console.error("Chat load error:", error);
            this.elements.messagesContainer.innerHTML =
                '<div class="text-danger small text-center">Lỗi tải tin nhắn.</div>';
        }
    }

    listenForNewMessages() {
        if (this.isListening) return;
        if (!window.Echo) return;

        // CUSTOMER ĐÃ LOGIN → PRIVATE
        if (window.AUTH_USER_ID) {
            window.Echo.private(`chat.user.${window.AUTH_USER_ID}`)
                .listen(".message.sent", (e) => {
                    this.appendMessage(e.message);
                    this.scrollToBottom();
                })
                .error((error) => {
                    console.error("Private chat error:", error);
                });

            this.isListening = true;
            return;
        }

        // GUEST → PUBLIC UUID
        if (!this.conversationUuid) return;

        window.Echo.channel(`chat.uuid.${this.conversationUuid}`)
            .listen(".message.sent", (e) => {
                this.appendMessage(e.message);
                this.scrollToBottom();
            })
            .error((error) => {
                console.error("Public chat error:", error);
            });

        this.isListening = true;
    }

    async sendMessage() {
        const content = this.elements.input.value.trim();
        const hasImage =
            this.elements.imageInput &&
            this.elements.imageInput.files.length > 0;

        if (!content && !hasImage) return;
        if (!this.conversationId) return;

        const formData = new FormData();
        formData.append("conversation_id", this.conversationId);

        if (content) {
            formData.append("content", content);
        }

        let tempImageUrl = null;
        if (hasImage) {
            const file = this.elements.imageInput.files[0];
            formData.append("image", file);

            // preview ảnh ngay
            tempImageUrl = URL.createObjectURL(file);
        }

        // TEMP MESSAGE
        const tempMsg = {
            id: `temp-${Date.now()}`,
            sender_type: window.AUTH_USER_ID ? "user" : "customer",
            content: content,
            image: tempImageUrl,
            created_at_formatted: "Đang gửi...",
            is_temp: true,
        };

        const tempDiv = this.appendMessage(tempMsg);
        this.scrollToBottom();

        this.elements.input.value = "";
        if (this.elements.imageInput) this.elements.imageInput.value = "";

        try {
            const headers = {};
            if (window.Echo && window.Echo.socketId()) {
                headers["X-Socket-ID"] = window.Echo.socketId();
            }

            const response = await axios.post("/chat/send", formData, {
                headers: {
                    ...headers,
                    "Content-Type": "multipart/form-data",
                },
            });

            // UPDATE TEMP MESSAGE WITH REAL DATA
            if (response.data.message) {
                const realMsg = response.data.message;
                realMsg.created_at_formatted = realMsg.created_at_formatted || "Gửi thành công";
                realMsg.is_temp = false;

                // Replace temp div content
                tempDiv.innerHTML = this.generateMessageHTML(realMsg);
            }
        } catch (error) {
            console.error("Send error:", error);
            alert("Không thể gửi tin nhắn");
        }
    }

    // FIX CORE DUPLICATE RENDER
    appendMessage(msg) {
        // 1. Chống render trùng theo ID
        if (msg.id && this.renderedMessageIds.has(msg.id)) return;

        // 2. Bỏ qua message Echo của chính mình
        if (!msg.is_temp && !msg.is_history && this.isMyMessage(msg)) return;

        // 3. Đánh dấu đã render
        if (msg.id) this.renderedMessageIds.add(msg.id);

        const isMe = this.isMyMessage(msg);

        const div = document.createElement("div");
        div.className = `d-flex mb-2 ${
            isMe ? "justify-content-end" : "justify-content-start"
        }`;

        div.innerHTML = this.generateMessageHTML(msg);

        this.elements.messagesContainer.appendChild(div);

        return div; // Return for temp message update
    }

    generateMessageHTML(msg) {
    const isMe = this.isMyMessage(msg);
    const bubbleClass = isMe ? "text-white" : "bg-light text-dark border";
    const bubbleStyle = isMe ? "background-color: #fd7e14;" : "";

    let contentHtml = "";

    if (msg.image) {
        let imgSrc = msg.image;

        if (!imgSrc.startsWith("blob:")) {
            imgSrc = `/storage/${msg.image}`;
        }

        contentHtml += `
        <div class="chat-image-wrapper mb-1">
            <img src="${imgSrc}" />
        </div>
        `;
    }

    if (msg.content) {
        contentHtml += `<div class="content mt-1">${msg.content}</div>`;
    }

    return `
        <div class="${bubbleClass} py-2 px-3 rounded-3 chat-bubble"
             style="max-width:75%; word-break: break-word; overflow: hidden; ${bubbleStyle}">
            ${contentHtml}
            <div class="time small ${
                isMe ? "text-white-50" : "text-muted"
            } text-end mt-1" style="font-size: 0.7rem;">
                ${msg.created_at_formatted || ""}
            </div>
        </div>
    `;
}


    // FIX: tách logic xác định message của mình
    isMyMessage(msg) {
        return (
            (window.AUTH_USER_ID && msg.sender_type === "user") ||
            (!window.AUTH_USER_ID && msg.sender_type === "customer")
        );
    }

    scrollToBottom() {
        this.elements.messagesContainer.scrollTop =
            this.elements.messagesContainer.scrollHeight;
    }

    async toggleOrdersList() {
        if (this.elements.ordersList.classList.contains("d-none")) {
            this.elements.ordersList.classList.remove("d-none");
            await this.loadOrders();
        } else {
            this.elements.ordersList.classList.add("d-none");
        }
    }

    async loadOrders() {
        this.elements.ordersContainer.innerHTML =
            '<div class="text-center p-3 small text-muted">Đang tải...</div>';
        try {
            const res = await axios.get("/chat/orders");
            this.renderOrders(res.data.orders);
        } catch (e) {
            this.elements.ordersContainer.innerHTML =
                '<div class="text-center p-3 text-danger small">Lỗi tải đơn hàng.</div>';
        }
    }

    renderOrders(orders) {
        if (!orders || orders.length === 0) {
            this.elements.ordersContainer.innerHTML =
                '<div class="text-center p-3 small text-muted">Trống.</div>';
            return;
        }
        let html = "";
        orders.forEach((order) => {
            html += `
                <div class="p-2 border-bottom bg-white" style="cursor: pointer;"
                     onclick="window.clientChatInstance.selectOrder(${
                         order.id
                     }, '${order.total}', '${order.code_order}')">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong class="text-primary">#${
                            order.code_order
                        }</strong>
                        <span class="fw-bold text-dark">${order.total}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small>${order.item_count} món</small>
                        <small class="fw-bold text-dark">${this.renderStatusText(
                            order.status
                        )}</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small>Thời gian đặt: ${order.time}</small>
                    </div>
                </div>`;
        });
        this.elements.ordersContainer.innerHTML = html;
    }

    renderStatusText(status) {
        const map = {
            pending: { text: "Đang chờ", class: "bg-warning text-white" },
            confirmed: { text: "Đã xác nhận", class: "bg-info text-white" },
            finished: { text: "Hoàn thành", class: "bg-success text-white" },
            canceled: { text: "Đã hủy", class: "bg-danger text-white" },
        };

        const config = map[status] || {
            text: status,
            class: "bg-secondary text-white",
        };

        return `<span class="badge ${config.class}" style="font-size: 0.7rem;">${config.text}</span>`;
    }

    selectOrder(id, total, code_order) {
        this.elements.input.value = `Báo cáo đơn #${code_order}`;
        this.sendMessage();
        this.elements.ordersList.classList.add("d-none");
    }
}

document.addEventListener("DOMContentLoaded", () => {
    if (!window.clientChatInstance) {
        window.clientChatInstance = new ClientChat();
    }
});
