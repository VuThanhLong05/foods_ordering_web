@extends('layouts.layout_client')

@section('title', 'Lịch sử đặt hàng')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/client/profile/profile.css') }}">
@endsection

@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/client/profile/profile.css') }}">

    <div class="container py-5">
        <div class="row justify-content-between mb-4">
            <div class="col-md-3">
                <div class="card-box d-flex flex-column justify-content-center align-items-center h-100">
                    <div class="avatar-placeholder">{{ Str::upper(Str::substr(Str::afterLast($user->name, ' '), 0, 1)) }}
                    </div>
                    <div class="user-name mt-2 fw-bold">{{ $user->name }}</div>
                    <div class="user-handle text-muted small">{{ $user->email }}</div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="card-box h-100 position-relative d-flex flex-column justify-content-around">
                    <i class="fas fa-pen icon-edit" id="editProfile"></i>
                    <h5 class="section-title">Thông tin cá nhân</h5>

                    <div class="info-item mb-2 justify-content-between">
                        <div>
                            <i class="far fa-envelope me-2"></i>
                            <span>{{ $user->email }}</span>
                        </div>
                        <div>
                            @if(Auth::user()->hasVerifiedEmail()) <span class="text-success"> Đã xác thực </span>
                            @else
                                <div class="text-danger d-flex  align-items-center">
                                    <i class="fas fa-exclamation-triangle me-2 text-danger"></i>
                                    <form method="POST" action="{{ route('verification.send') }}">
                                        @csrf
                                        <button type="submit" style="background-color:#fff; " class="text-danger border-0">Xác thực
                                            ngay</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="info-item mb-2">
                        <i class="fas fa-phone me-2"></i>
                        <span class="{{ !$user->customer->phone ? 'text-placeholder' : '' }}">
                            {{ $user->customer->phone ?? 'Thêm số điện thoại' }}
                        </span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-location-dot me-2"></i>
                        <span class="{{ !$user->customer->address ? 'text-placeholder' : '' }}">{{ $user->customer->address ?? 'Thêm địa chỉ' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-box">
            <x-orders :orders="$orders"></x-orders>
        </div>
        <div class="container mt-5 position-fixed top-50 start-50 translate-middle col-lg-4" id="editProfileForm"
            style="z-index: 1001;margin-top:0 !important;" hidden>
            <div class="card mx-auto shadow-sm ms-0 me-0 " style="max-width: 500px; border-radius: 15px;">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center mt-2 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Thông tin cá nhân</h5>
                    <button type="button" class="btn-close edit-form-close" aria-label="Close"></button>
                </div>

                <div class="card-body px-4 pb-4">
                    <form action="{{ route('client.updateProfile') }}" method="POST">
                        @csrf
                        @method('put')
                        <div class="mb-3">
                            <label class="form-label text-muted small">Họ và tên</label>
                            <input type="text" class="form-control py-2" name="name" value="{{ $user->name }}"
                                style="border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted small">Email</label>
                            <input type="email" name="email" class="form-control py-2" value="{{ $user->email }}"
                                style="border-radius: 10px;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control py-2"
                                value="{{ $user?->customer->phone }}" style="border-radius: 10px;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted small">Địa chỉ</label>
                            <textarea name="address" type="text" class="form-control py-2"
                                style="border-radius: 10px;">{{ $user?->customer->address }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success px-4 py-2 fw-bold"
                                style="background-color: #137e31; border: none; border-radius: 10px;">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection