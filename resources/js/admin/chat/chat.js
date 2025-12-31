/**
 * Admin Chat Module
 */
import axios from "axios";

function initAdminChat() {
    const conversationListContainer =
        document.getElementById("conversation-list");
    const messagesContainer = document.getElementById("admin-chat-messages");
    const chatInput = document.getElementById("admin-chat-input");
    const imageInput = document.getElementById("chat-image");
    const chatForm = document.getElementById("admin-chat-form");
    const headerTitle = document.getElementById("chat-header-title");

    if (!conversationListContainer) return;

    let activeConversationId = null;

    // 1. Event Delegation
    conversationListContainer.addEventListener("click", async (e) => {
        const item = e.target.closest(".conversation-item");
        if (!item) return;

        const id = item.dataset.id;
        if (!id || id == activeConversationId) return;

        document
            .querySelectorAll(".conversation-item")
            .forEach((el) => el.classList.remove("active", "bg-light"));
        item.classList.add("active", "bg-light");

        const name = item.querySelector(".conversation-name")?.textContent;
        if (headerTitle && name) headerTitle.textContent = name;

        // FIX: update header action khi chọn conversation
        const chatActions = document.getElementById("chat-actions");
        const endBtn = document.getElementById("btn-end-chat");

        if (chatActions && endBtn) {
            chatActions.classList.remove("d-none");
            endBtn.dataset.id = id;
        }

        await loadConversation(id);
    });

    // 2. Load Conversation
    async function loadConversation(id) {
        activeConversationId = id;

        if (messagesContainer) {
            messagesContainer.innerHTML =
                '<div class="text-center py-4 text-muted">Đang tải tin nhắn...</div>';
        }

        try {
            const response = await axios.get(`/admin/chat/${id}`);
            const { messages } = response.data;

            renderMessages(messages);

            if (chatInput) chatInput.focus();
        } catch (error) {
            console.error("Load chat error:", error);
            if (messagesContainer)
                messagesContainer.innerHTML =
                    '<div class="text-center text-danger py-4">Lỗi tải dữ liệu.</div>';
        }
    }

    // 3. Realtime admin.chat
    if (window.Echo) {
        window.Echo.private("admin.chat").listen(".message.sent", (e) => {
            handleNewMessage(e.message);
        });
    }

    function handleNewMessage(msg) {
        // FIX 0: BỎ QUA ECHO CỦA CHÍNH ADMIN (TEXT)
        if (
            msg.sender_type === "admin" &&
            activeConversationId == msg.conversation_id
        ) {
            // Update time cho bubble preview (text)
            const lastBubble = messagesContainer.lastElementChild;

            if (lastBubble) {
                const timeEl = lastBubble.querySelector(".time");
                if (timeEl) {
                    timeEl.textContent = msg.created_at_formatted || "";
                }
            }

            return;
        }

        // FIX 1: REPLACE PREVIEW IMAGE (blob → storage)
        if (msg.image) {
            const previewImgs =
                messagesContainer.querySelectorAll("img[src^='blob:']");

            if (previewImgs.length) {
                const lastPreview = previewImgs[previewImgs.length - 1];

                lastPreview.src = `/storage/${msg.image}`;

                const timeEl = lastPreview
                    .closest(".rounded-3")
                    ?.querySelector(".time");

                if (timeEl) {
                    timeEl.textContent = msg.created_at_formatted || "";
                }

                return;
            }
        }

        let item = document.querySelector(
            `.conversation-item[data-id="${msg.conversation_id}"]`
        );

        if (!item) {
            const conv = msg.conversation || {};

            item = document.createElement("div");
            item.className = "conversation-item p-3 border-bottom";
            item.dataset.id = msg.conversation_id;

            item.innerHTML = `
            <div class="d-flex justify-content-between">
                <strong class="conversation-name">
                    ${conv.name || "Khách mới"}
                </strong>
                <small>${msg.created_at_formatted || ""}</small>
            </div>
            <p class="mb-0 text-muted small text-truncate">
                ${msg.content || "[Hình ảnh]"}
            </p>
        `;

            conversationListContainer.prepend(item);
        } else {
            const preview = item.querySelector("p");
            if (preview) preview.textContent = msg.content || "[Hình ảnh]";

            const timeEl = item.querySelector("small");
            if (timeEl) timeEl.textContent = msg.created_at_formatted;

            conversationListContainer.prepend(item);
        }

        if (activeConversationId == msg.conversation_id) {
            appendMessage(msg);
            scrollToBottom();

            // FIX: HIỆN NÚT KẾT THÚC KHI CÓ CONVERSATION ACTIVE
            const chatActions = document.getElementById("chat-actions");
            const endBtn = document.getElementById("btn-end-chat");

            if (chatActions && endBtn) {
                chatActions.classList.remove("d-none");
                endBtn.dataset.id = msg.conversation_id;
            }
        }
    }

    if (chatForm) {
        chatForm.addEventListener("submit", async (e) => {
            e.preventDefault();

            if (!activeConversationId) {
                alert("Vui lòng chọn cuộc hội thoại trước.");
                return;
            }

            const content = chatInput.value.trim();
            const hasImage = imageInput && imageInput.files.length > 0;

            if (!content && !hasImage) return;

            const formData = new FormData();
            formData.append("conversation_id", activeConversationId);

            if (content) {
                formData.append("content", content);
            }

            let tempImageUrl = null;
            if (hasImage) {
                const file = imageInput.files[0];
                formData.append("image", file);

                // TẠO PREVIEW NGAY
                tempImageUrl = URL.createObjectURL(file);
            }

            appendMessage({
                sender_type: "admin",
                content: content,
                image: tempImageUrl,
                created_at_formatted: "Đang gửi...",
            });

            scrollToBottom();

            chatInput.value = "";
            if (imageInput) imageInput.value = "";

            try {
                await axios.post("/admin/chat/send", formData, {
                    headers: {
                        "Content-Type": "multipart/form-data",
                    },
                });
                // Echo sẽ update cho các client khác
            } catch (error) {
                console.error("Admin send error:", error);
                alert("Lỗi gửi tin nhắn");
            }
        });
    }

    function renderMessages(messages) {
        if (!messagesContainer) return;
        messagesContainer.innerHTML = "";

        if (messages.length === 0) {
            messagesContainer.innerHTML =
                '<div class="text-center py-4 text-muted small">Chưa có tin nhắn nào.</div>';
            return;
        }

        messages.forEach((msg) => appendMessage(msg));
        scrollToBottom();
    }

    function appendMessage(msg) {
        if (!messagesContainer) return;

        const isAdmin = msg.sender_type === "admin";
        const div = document.createElement("div");

        div.className = `d-flex mb-2 ${
            isAdmin ? "justify-content-end" : "justify-content-start"
        }`;

        const bubbleClass = isAdmin
            ? "bg-primary text-white"
            : "bg-light text-dark border";

        let contentHtml = "";

        if (msg.image) {
            let imgSrc = msg.image;

            if (!imgSrc.startsWith("blob:")) {
                imgSrc = `/storage/${imgSrc}`;
            }

            contentHtml += `<img src="${imgSrc}" class="img-fluid rounded mb-1" style="max-width:200px;">`;
        }

        if (msg.content) {
            contentHtml += `<div>${msg.content}</div>`;
        }

        div.innerHTML = `
        <div class="${bubbleClass} py-2 px-3 rounded-3" style="max-width:75%;">
            ${contentHtml}
            <div class="time small ${
                isAdmin ? "text-white-50" : "text-muted"
            } text-end mt-1" style="font-size:0.7rem;">
                ${msg.created_at_formatted || ""}
            </div>
        </div>
    `;

        messagesContainer.appendChild(div);
    }

    function scrollToBottom() {
        if (messagesContainer)
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    document.addEventListener("click", async function (e) {
        if (e.target && e.target.id === "btn-end-chat") {
            const id = e.target.getAttribute("data-id");

            if (!confirm("Xác nhận kết thúc phiên chat?")) return;

            try {
                const response = await axios.delete(
                    `/admin/chat/conversations/${id}`
                );
                if (response.data.success) {
                    window.location.reload();
                }
            } catch (error) {
                alert("Không thể xóa.");
            }
        }
    });
}

// Init
if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initAdminChat);
} else {
    initAdminChat();
}
