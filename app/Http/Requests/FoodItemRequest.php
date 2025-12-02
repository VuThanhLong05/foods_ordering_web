<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FoodItemRequest extends FormRequest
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
        $foodItemId = $this->route('id');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('food_items', 'name')->ignore($foodItemId),
            ],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|boolean',
            'prep_time' => 'required|integer|min:0',
            'is_featured' => 'sometimes|boolean',
            'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'Tên món ăn là bắt buộc.',
            'name.unique' => 'Tên món ăn đã tồn tại.',
            'name.string' => 'Tên món ăn phải là chuỗi ký tự.',
            'name.max' => 'Tên món ăn không được vượt quá 255 ký tự.',
            'description.string' => 'Mô tả món ăn phải là chuỗi ký tự.',
            'price.required' => 'Giá món ăn là bắt buộc.',
            'price.numeric' => 'Giá món ăn phải là số.',
            'price.min' => 'Giá món ăn không được nhỏ hơn 0.',
            'category_id.required' => 'Danh mục món ăn là bắt buộc.',
            'category_id.exists' => 'Danh mục món ăn không tồn tại.',
            'status.required' => 'Trạng thái món ăn là bắt buộc.',
            'status.boolean' => 'Trạng thái món ăn không hợp lệ.',
            'image.image' => 'Tệp tải lên phải là hình ảnh.',
            'image.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif, svg.',
            'image.max' => 'Kích thước hình ảnh không được vượt quá 2MB.',
            'prep_time.required' => 'Thời gian chuẩn bị là bắt buộc.',
            'prep_time.integer' => 'Thời gian chuẩn bị phải là số nguyên.',
            'prep_time.min' => 'Thời gian chuẩn bị không được nhỏ hơn 0.',
        ];
    }
}
