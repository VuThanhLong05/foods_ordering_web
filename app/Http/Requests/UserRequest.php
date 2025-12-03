<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Xác định xem người dùng có được phép thực hiện request này hay không.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Định nghĩa các quy tắc kiểm tra dữ liệu (validation rules).
     */
    public function rules(): array
    {
        // Lấy userId từ route, nếu có (cho việc update)
        $userId = $this->route('id');

        $rules = [
            'name' => 'required|string|max:150',
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users')->ignore($userId),
            ],
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'role' => 'required|in:owner,admin,customer',
        ];

        if ($this->isMethod('post')) {
            $rules['password'] = 'required|string|min:8|confirmed';
        } else {
            if ($this->filled('password')) {
                $rules['password'] = 'nullable|string|min:8|confirmed';
            } else {
                $rules['password'] = 'nullable';
            }
        }

        return $rules;
    }

    /**
     * Thông báo lỗi tùy chỉnh.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Tên người dùng là bắt buộc.',
            'name.string' => 'Tên người dùng phải là chuỗi ký tự.',
            'name.max' => 'Tên người dùng không được vượt quá 150 ký tự.',

            'email.required' => 'Email là bắt buộc.',
            'email.email' => 'Email phải có định dạng hợp lệ.',
            'email.max' => 'Email không được vượt quá 150 ký tự.',
            'email.unique' => 'Email này đã được sử dụng.',

            'password.required' => 'Mật khẩu là bắt buộc.',
            'password.string' => 'Mật khẩu phải là chuỗi ký tự.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',

            'role.required' => 'Vai trò của người dùng là bắt buộc.',
            'role.in' => 'Vai trò phải là một trong các giá trị hợp lệ (owner, admin, customer).',

            'phone.max' => 'Số điện thoại không được vượt quá 30 ký tự.',
            'address.max' => 'Địa chỉ không được vượt quá 255 ký tự.',
        ];
    }

    /**
     * Thuộc tính tùy chỉnh (hiển thị tên field trong thông báo lỗi).
     */
    public function attributes(): array
    {
        return [
            'name' => 'tên người dùng',
            'email' => 'email',
            'password' => 'mật khẩu',
            'phone' => 'số điện thoại',
            'address' => 'địa chỉ',
            'role' => 'vai trò',
        ];
    }
}
