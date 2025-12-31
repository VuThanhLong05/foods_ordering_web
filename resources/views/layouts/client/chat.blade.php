<div id="chat-box" class="chat-hidden">
    <div class="chat-header d-flex justify-content-between align-items-center px-3">
        <span class="fw-bold">Hỗ trợ khách hàng</span>
        <div>
            <button id="chat-report-btn" class="btn btn-sm text-white me-1" title="Báo cáo đơn hàng"><i class="bi bi-clipboard-x"></i></button>
            <button id="chat-close" class="btn btn-sm text-white fs-5">×</button>
        </div>
    </div>

    <div id="chat-messages" class="chat-messages">
        {{-- tin nhắn render bằng JS --}}
    </div>

    {{-- Danh sách đơn hàng để báo cáo (Popup) --}}
    <div id="chat-orders-list" class="d-none position-absolute bg-white shadow w-100" style="bottom: 60px; left: 0; z-index: 100; border-top: 1px solid #dee2e6; max-height: 250px; overflow-y: auto;">
        <div class="p-2 bg-light border-bottom d-flex justify-content-between align-items-center sticky-top">
            <small class="fw-bold text-dark">Chọn đơn hàng</small>
            <button id="close-orders-list" class="btn-close btn-close-sm"></button>
        </div>
        <div class="orders-container">
            {{-- JS render orders here --}}
        </div>
    </div>

    <form id="chat-form" class="chat-form">
        <input type="file" id="chat-image" accept="image/*" hidden>
        <button type="button" id="chat-image-btn">
            <i class="bi bi-image"></i>
        </button>

        <input id="chat-input" type="text" placeholder="Nhập tin nhắn..." autocomplete="off" style="width: 45%;">
        <button type="submit">
            <i class="bi bi-send-fill"></i>
        </button>
    </form>

</div>
