<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderItemRequest extends FormRequest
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
        return [
            // Kiểm tra food_item_id
            'food_item_id' => [
                'required', 
                'integer', 
                'exists:food_items,id' // Đảm bảo ID món ăn tồn tại trong bảng 'food_items'
            ],
            
            // Kiểm tra quantity
            'food-item-quantity' => [
                'required', 
                'integer', 
                'min:0' // Đảm bảo số lượng phải lớn hơn hoặc bằng 1
            ],
            
            // Nếu bạn có trường tùy chỉnh khác, hãy thêm vào đây.
            // Ví dụ: 'notes' => ['nullable', 'string', 'max:255']
        ];
    }
    
    /**
     * Lấy các thông báo lỗi tùy chỉnh cho các quy tắc kiểm tra hợp lệ.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'food_item_id.required' => 'Vui lòng chọn một món ăn để thêm vào đơn.',
            'food_item_id.integer' => 'Mã món ăn không hợp lệ.',
            'food_item_id.exists' => 'Món ăn này không tồn tại trong hệ thống.',
            
            'quantity.required' => 'Số lượng không được để trống.',
            'quantity.integer' => 'Số lượng phải là một số nguyên.',
            'quantity.min' => 'Số lượng phải tối thiểu là 1.',
        ];
    }

}
