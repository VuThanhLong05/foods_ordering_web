<?php

namespace App\Jobs;

use App\Models\Order;
// Source - https://stackoverflow.com/a
// Posted by user22463904
// Retrieved 2025-12-10, License - CC BY-SA 4.0

use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;

class GenerateInvoicePdfJob implements ShouldQueue
{
    // Thêm Dispatchable để tương thích với cấu trúc Job chuẩn
    use Dispatchable, Queueable;

    public $order;
    public $filename;
    public function __construct(Order $order, string $filename)
    {
        // Load quan hệ (giữ nguyên logic cũ của bạn)
        $relations = ['orderItem.foodItem', 'payment'];
        if ($order->customer_id) $relations[] = 'customer';
        if ($order->user_id) $relations[] = 'user';

        $this->order = $order->load($relations);

        // --- Bổ sung Logic Base64 Encoding ---
        foreach ($this->order->orderItem as $item) {
            if (isset($item->foodItem) && $item->foodItem->image_path) {
                $absolutePath = storage_path('app/public/' . $item->foodItem->image_path);

                if (file_exists($absolutePath)) {
                    // Đọc file và encode sang Base64
                    $data = file_get_contents($absolutePath);
                    $base64 = base64_encode($data);

                    // Xác định MIME type (thường là jpeg hoặc png)
                    $mime = mime_content_type($absolutePath);

                    // Lưu chuỗi Base64 vào OrderItem để sử dụng trong View
                    $item->base64_image = 'data:' . $mime . ';base64,' . $base64;
                } else {
                    $item->base64_image = null;
                }
            }
        }
        // -------------------------------------

        $this->filename = $filename;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("Job 1 Start: Creating PDFs for " . $this->filename);

        $order = $this->order;

        $receiptFilename = 'receipt/' . $this->filename; // VD: receipt/invoices/order_123.pdf
        $invoiceFilename = $this->filename;             // VD: invoices/order_123.pdf

        $pdf = PDF::loadView('invoices.invoice', compact('order'));
        $receipt = PDF::loadView('invoices.receipt', compact('order'));

        $pdf->setOptions([
            'isRemoteEnabled' => true,
            'defaultFont' => 'DejaVu Sans',
            'chroot' => public_path(), // Cho phép đọc font, ảnh
        ]);

        $receipt->setOptions([
            'isRemoteEnabled' => true,
            'defaultFont' => 'DejaVu Sans',
            'chroot' => public_path(), // Bổ sung chroot cho receipt
        ]);


        Storage::disk('local')->put($receiptFilename, $receipt->output());

        Storage::disk('public')->put($invoiceFilename, $pdf->output());

        // Storage::disk('local')->put($invoiceFilename, $pdf->output());
        Log::info("Job 1 Success: PDF Saved to " . $this->filename);
    }
}
