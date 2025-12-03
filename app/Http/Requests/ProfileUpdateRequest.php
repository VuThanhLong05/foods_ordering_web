<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Lấy ID của chính người đang đăng nhập
        $userId = Auth::id();

        $rules = [
            'name'    => ['required', 'string', 'max:150'],
            'email'   => [
                'required',
                'email',
                'max:150',
                // Quan trọng: Bỏ qua chính ID người dùng đang đăng nhập
                Rule::unique('users')->ignore($userId),
            ],
            'phone'   => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
        ];

        // Logic Mật khẩu: Chỉ validate khi người dùng có nhập mật khẩu mới
        if ($this->filled('password')) {
            $rules['old_password'] = ['required', 'current_password'];
            $rules['password']     = ['required', 'string', 'min:8', 'confirmed'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập họ tên.',
            'email.unique'  => 'Email này đã được sử dụng bởi tài khoản khác.',
            'old_password.current_password' => 'Mật khẩu cũ không chính xác.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
        ];
    }
}
