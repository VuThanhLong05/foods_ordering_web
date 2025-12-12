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
        if ( $order->payment->status == true) {
            // Cần làm mới quan hệ nếu nó vừa được cập nhật
            $order->load(['payment', 'customer']);


            // Dispatch Job và dùng afterCommit()
            $filename = 'invoices/invoice-' . $order->id . '-' . now()->format('YmdHis') . '.pdf';

            // 2. TRUYỀN TÊN FILE VÀO CẢ HAI JOB
            GenerateInvoicePdfJob::dispatch($order, $filename) // Truyền filename vào Job 1
                ->chain([
                    new SendInvoiceEmailJob($order, $filename) // Truyền filename vào Job 2
                ]);
        }


        // Thêm logic khác nếu cần (ví dụ: ghi log đơn hàng đã được xử lý hóa đơn)
    }
}