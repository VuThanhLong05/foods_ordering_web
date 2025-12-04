<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // Thêm dòng này

class CategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // 1. Xác định tham số ID trong Route
        // Thường là 'category' cho Route::resource, hoặc 'id' nếu bạn tự định nghĩa.
        // Dùng một biến để đảm bảo code rõ ràng.
        $categoryId = $this->route('category') ?? $this->route('id');

        return [
            'name' => [
                'required',
                'string',
                // 2. Sử dụng Rule::unique()->ignore() để loại trừ ID hiện tại
                Rule::unique('categories', 'name')->ignore($categoryId),
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
        ];
    }

    /**
     * Custom messages for validation
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Tên danh mục không được bỏ trống.',
            'name.string' => 'Tên danh mục phải là chuỗi ký tự.',
            'name.unique' => 'Đã tồn tại tên danh mục này.',
            'description.string' => 'Mô tả phải là chuỗi'
        ];
    }
}
