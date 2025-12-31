@extends('layouts.layout_admin')

@section('title', 'Hỗ trợ khách hàng')

@section('content')
<div class="container-fluid p-0" style="height: calc(100vh - 100px);">
    <div class="card h-100 border-0 shadow-sm">
        <div class="row g-0 h-100">
            <!-- Sidebar: Danh sách hội thoại -->
            <div class="col-12 col-md-4 col-lg-3 border-end h-100 d-flex flex-column bg-white">
                <div class="p-3 border-bottom">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-chat-dots me-2"></i>Tin nhắn</h5>
                </div>

                <div class="flex-grow-1 overflow-auto">
                    <div class="list-group list-group-flush" id="conversation-list">
                        @forelse($conversations as $conversation)
                        @php
                        $isGuest = !$conversation->user_id;
                        $name = $isGuest
                        ? 'Khách #' . $conversation->customer_id
                        : ($conversation->user->name ?? 'User #' . $conversation->user_id);
                        $lastMsg = $conversation->messages->last();
                        $time = $lastMsg ? $lastMsg->created_at->format('H:i d/m') : '';
                        @endphp
                        <a href="javascript:void(0)"
                            class="list-group-item list-group-item-action conversation-item py-3 border-0 border-bottom"
                            data-id="{{ $conversation->id }}">
                            <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                <strong class="text-truncate text-dark conversation-name">{{ $name }}</strong>
                                <small class="text-muted" style="font-size: 0.75rem;">{{ $time }}</small>
                            </div>
                            <p class="mb-0 text-muted small text-truncate">
                                {{ $lastMsg ? \Illuminate\Support\Str::limit($lastMsg->content, 40) : 'Chưa có tin nhắn' }}
                            </p>
                        </a>
                        @empty
                        <div class="text-center p-4 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Chưa có cuộc hội thoại nào
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Main: Khung chat -->
            <div class="col-12 col-md-8 col-lg-9 h-100 d-flex flex-column bg-light">
                <!-- Chat Header -->
                <div class="px-4 py-3 border-bottom bg-white d-flex justify-content-between align-items-center shadow-sm" style="z-index: 10; height: 70px;">

                    <div class="d-flex align-items-center">
                        <div class="position-relative me-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px; font-size: 18px;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <!-- <span class="position-absolute bottom-0 start-100 translate-middle p-1 bg-success border border-white rounded-circle"></span> -->
                        </div>

                        <div class="d-flex flex-column justify-content-center">
                            <h6 class="mb-0 fw-bold text-dark" id="chat-header-title">Chọn hội thoại</h6>
                            <!-- <small class="text-muted" id="chat-sub-title" style="font-size: 12px;">Đang chờ kết nối...</small> -->
                        </div>
                    </div>

                    <div id="chat-actions" class="{{ isset($conversation) ? '' : 'd-none' }}">
                        <button type="button"
                            id="btn-end-chat"
                            class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold transition-hover"
                            data-id="{{ isset($conversation) ? $conversation->id : '' }}">
                            <i class="bi bi-x-circle-fill me-1"></i> Kết thúc
                        </button>
                    </div>
                </div>

                <!-- Chat Messages -->
                <div id="admin-chat-messages" class="flex-grow-1 overflow-auto p-4" style="scroll-behavior: smooth;">
                    <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted opacity-50">
                        <i class="bi bi-chat-square-text fs-1 mb-3"></i>
                        <p>Chọn một khách hàng từ danh sách bên trái để bắt đầu trò chuyện</p>
                    </div>
                </div>

                <!-- Chat Input -->
                <div class="p-3 border-top bg-white">
                    <form id="admin-chat-form" class="d-flex gap-2 align-items-center" enctype="multipart/form-data">
                        <input type="file" id="chat-image" accept="image/*" class="form-control rounded-pill px-4 py-2 w-100" style="max-width: 200px; ">
                        <input type="text" id="admin-chat-input" class="form-control rounded-pill px-4 py-2" placeholder="Nhập tin nhắn trả lời..." autocomplete="off">
                        <button type="submit" class="btn btn-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .conversation-item.active {
        background-color: #e9ecef;
        border-left: 4px solid #0d6efd;
    }
</style>
@endsection
