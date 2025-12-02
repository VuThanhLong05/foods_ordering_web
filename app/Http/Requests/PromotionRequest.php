<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PromotionRequest extends FormRequest
{
    /**
     * Xác định xem người dùng có được phép thực hiện request này hay không.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Lấy các quy tắc kiểm tra (validation rules) áp dụng cho request.
     */
    public function rules(): array
    {
        // Lấy ID của Promotion nếu đang ở chế độ cập nhật để loại trừ nó khỏi kiểm tra unique
        $promotionId = $this->route('promotion') ? $this->route('promotion') : $this->id;

        return [
            'name' => 'required|max:100',
            // Đã cập nhật để dùng $promotionId cho kiểm tra unique
            'code' => 'required|max:50|unique:promotions,code,' . $promotionId,
            'description' => 'nullable|string',

            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',

            'max_discount_amount' => 'nullable|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',

            'usage_limit' => 'nullable|integer|min:0',
            'usage_limit_per_user' => 'nullable|integer|min:0',
            'used_count' => 'nullable|integer|min:0',

            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',

            'active' => 'required|boolean',
        ];
    }

    /**
     * Lấy các thông báo lỗi tùy chỉnh cho các quy tắc kiểm tra đã định nghĩa.
     */
    public function messages(): array
    {
        return [
            // Thông báo cho trường 'name'
            'name.required' => 'Tên khuyến mãi là bắt buộc.',
            'name.max' => 'Tên khuyến mãi không được vượt quá 100 ký tự.',

            // Thông báo cho trường 'code'
            'code.required' => 'Mã khuyến mãi là bắt buộc.',
            'code.max' => 'Mã khuyến mãi không được vượt quá 50 ký tự.',
            'code.unique' => 'Mã khuyến mãi này đã tồn tại.',

            // Thông báo cho trường 'description'
            'description.string' => 'Mô tả phải là chuỗi ký tự.',

            // Thông báo cho trường 'type'
            'type.required' => 'Loại khuyến mãi là bắt buộc.',
            'type.in' => 'Loại khuyến mãi phải là "percent" (phần trăm) hoặc "fixed" (giá trị cố định).',

            // Thông báo cho trường 'value'
            'value.required' => 'Giá trị khuyến mãi là bắt buộc.',
            'value.numeric' => 'Giá trị khuyến mãi phải là số.',
            'value.min' => 'Giá trị khuyến mãi phải lớn hơn hoặc bằng 0.',

            // Thông báo cho trường 'max_discount_amount'
            'max_discount_amount.numeric' => 'Giảm tối đa phải là số.',
            'max_discount_amount.min' => 'Giảm tối đa phải lớn hơn hoặc bằng 0.',

            // Thông báo cho trường 'min_order_amount'
            'min_order_amount.numeric' => 'Giá trị đơn hàng tối thiểu phải là số.',
            'min_order_amount.min' => 'Giá trị đơn hàng tối thiểu phải lớn hơn hoặc bằng 0.',

            // Thông báo cho trường 'usage_limit'
            'usage_limit.integer' => 'Giới hạn sử dụng toàn cục phải là số nguyên.',
            'usage_limit.min' => 'Giới hạn sử dụng toàn cục phải lớn hơn hoặc bằng 0.',

            // Thông báo cho trường 'usage_limit_per_user'
            'usage_limit_per_user.integer' => 'Giới hạn sử dụng mỗi người dùng phải là số nguyên.',
            'usage_limit_per_user.min' => 'Giới hạn sử dụng mỗi người dùng phải lớn hơn hoặc bằng 0.',

            // Thông báo cho trường 'used_count'
            'used_count.integer' => 'Số lần đã sử dụng phải là số nguyên.',
            'used_count.min' => 'Số lần đã sử dụng phải lớn hơn hoặc bằng 0.',

            // Thông báo cho trường 'starts_at'
            'starts_at.date' => 'Ngày bắt đầu không hợp lệ.',

            // Thông báo cho trường 'ends_at'
            'ends_at.date' => 'Ngày kết thúc không hợp lệ.',
            'ends_at.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.',

            // Thông báo cho trường 'active'
            'active.required' => 'Trạng thái hoạt động là bắt buộc.',
            'active.boolean' => 'Trạng thái hoạt động phải là đúng (true) hoặc sai (false).',
        ];
    }
}
