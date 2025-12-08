<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use \Illuminate\Validation\Rule;
class OrderRequest extends FormRequest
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
            'user_id' => ['nullable','exists:users.id'],
            'customer_id' => ['nullable','exists:customers.id'],
            'promotion_id' => ['nullable','exists:promotions.id'],

            'subtotal' => ['required', 'numeric', 'min:0'],
            'total' => ['required', 'numeric', 'min:0'], 
            'discount' => ['required', 'numeric', 'min:0'],

            'payment_method' => ['required', Rule::in(['cash', 'online'])],
            'status' => ['required', Rule::in(['pending', 'confirmed', 'finished', 'canceled'])],

            'note' => ['nullable', 'string', 'max:1000'],
            'pickup_time' => ['nullable', 'date'],

        ];
    }
    public function message(){
        return[
            'user_id.exists' => 'Người dùng được chọn không tồn tại trong hệ thống.',
            'customer_id.exists' => 'Khách hàng được chọn không tồn tại.',
            'promotion_id.exists' => 'Mã khuyến mãi không hợp lệ.',

            'subtotal.required' => 'Vui lòng nhập tổng phụ (subtotal).',
            'subtotal.numeric' => 'Tổng phụ phải là một số.',
            'subtotal.min' => 'Tổng phụ không được nhỏ hơn 0.',

            'total.required' => 'Vui lòng nhập tổng cộng (total).',
            'total.numeric' => 'Tổng cộng phải là một số.',
            'total.min' => 'Tổng cộng không được nhỏ hơn 0.',
 

            'discount.required' => 'Vui lòng nhập số tiền giảm giá (nhập 0 nếu không có).',
            'discount.numeric' => 'Giảm giá phải là một số.',
            'discount.min' => 'Giảm giá không được nhỏ hơn 0.',

            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in' => 'Phương thức thanh toán không hợp lệ (chỉ chấp nhận Tiền mặt hoặc Online).',

            'status.required' => 'Vui lòng chọn trạng thái đơn hàng.',
            'status.in' => 'Trạng thái đơn hàng không hợp lệ.',

            'note.string' => 'Ghi chú phải là chuỗi ký tự.',
            'note.max' => 'Ghi chú không được vượt quá 1000 ký tự.',
            
            'pickup_time.date' => 'Thời gian lấy hàng không đúng định dạng ngày giờ.',
            'pickup_time.after' => 'Thời gian lấy hàng phải là thời điểm trong tương lai.',
        ];
    }
}
