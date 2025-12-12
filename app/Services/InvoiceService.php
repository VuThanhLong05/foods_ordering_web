<?php

namespace App\Services;

use App\Models\Order;
use App\Jobs\GenerateInvoicePdfJob;
use App\Jobs\SendInvoiceEmailJob;
use Illuminate\Support\Facades\Log;

class InvoiceService
{
    /**
     * Xử lý toàn bộ quy trình gửi hóa đơn sau khi thanh toán thành công.
     * * @param Order $order
     * @return void
     */
    public function sendInvoice(Order $order): void
    {

        $order->refresh();
        $isGuest = empty($order->customer?->email) || empty($order->user?->email) && empty($order->user_id);
        if ($order->payment->status == true) {
            // Cần làm mới quan hệ nếu nó vừa được cập nhật
            $order->load(['payment', 'customer']);
            // Dispatch Job và dùng afterCommit()
            $filename = 'invoices/invoice-' . $order->id . '-' . now()->format('YmdHis') . '.pdf';

            // 2. TRUYỀN TÊN FILE VÀO CẢ HAI JOB
            GenerateInvoicePdfJob::dispatch($order, $filename);
            if (!$isGuest) {
                // Khách hàng có email, cần gửi email
                SendInvoiceEmailJob::dispatch($order, $filename);
                Log::info("Invoice Service: Đã đẩy Job gửi Email vào hàng đợi.");
            } else {
                // Khách vãng lai, CHỈ cần in hóa đơn nhiệt (đã xử lý trong GenerateInvoicePdfJob)
                Log::info("Invoice Service: Bỏ qua bước gửi Email cho Khách Vãng Lai.");
            }
            
        }


    }
}
