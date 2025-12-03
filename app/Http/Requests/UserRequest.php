<?php

namespace App\Http\Requests;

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
        $userId = $this->route('user') ? $this->route('user')->id : null;

        $rules = [
            'name' => 'required|string|max:150',
            'email' => [
                'required',
                'email',
                'max:150',
                'unique:users,email,' . ($userId ?? 'NULL'),
            ],

            // Các trường mới được thêm vào:
            'phone' => 'nullable|string|max:30', // Max 30 theo CSDL
            'address' => 'nullable|string|max:255',
            'role' => 'required|in:owner,admin,customer', // Phải là một trong các giá trị ENUM
        ];

        // LOGIC MẬT KHẨU

        // 1. Tạo mới (POST): Mật khẩu là bắt buộc
        if ($this->isMethod('post')) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }
        // 2. Cập nhật (PUT/PATCH): Mật khẩu là tùy chọn, chỉ validate nếu có nhập
        else {
            // Kiểm tra xem trường password có tồn tại và khác rỗng không
            if ($this->has('password') && $this->get('password')) {
                 $rules['password'] = 'nullable|string|min:8|confirmed';
            } else {
                 $rules['password'] = 'nullable'; // Nếu không nhập, không cần validation min:8
            }
        }

        return $rules;
    }

    /**
     * Lấy các thông báo lỗi tùy chỉnh.
     */
    public function messages(): array
    {
        return [
            // RULES CŨ
            'name.required' => 'Tên người dùng là bắt buộc.',
            'name.string' => 'Tên người dùng phải là chuỗi ký tự.',
            'name.max' => 'Tên người dùng không được vượt quá 150 ký tự.', // Sửa max

            'email.required' => 'Email là bắt buộc.',
            'email.email' => 'Email phải có định dạng hợp lệ.',
            'email.max' => 'Email không được vượt quá 150 ký tự.', // Sửa max
            'email.unique' => 'Email này đã được sử dụng.',

            'password.required' => 'Mật khẩu là bắt buộc.',
            'password.string' => 'Mật khẩu phải là chuỗi ký tự.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',

            // RULES MỚI
            'role.required' => 'Vai trò của người dùng là bắt buộc.',
            'role.in' => 'Vai trò phải là một trong các giá trị hợp lệ (owner, admin, customer).',

            'phone.max' => 'Số điện thoại không được vượt quá 30 ký tự.',
            'address.max' => 'Địa chỉ không được vượt quá 255 ký tự.',
        ];
    }

    /**
     * Lấy các thuộc tính tùy chỉnh (dùng trong thông báo lỗi).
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
