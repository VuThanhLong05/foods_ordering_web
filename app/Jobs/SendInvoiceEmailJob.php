<?php

// app/Jobs/SendInvoiceEmailJob.php
namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use App\Mail\OrderInvoiceMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log; // Thêm Log để debug

// app/Jobs/SendInvoiceEmailJob.php

class SendInvoiceEmailJob implements ShouldQueue
{
    use  Dispatchable,InteractsWithQueue, Queueable, SerializesModels;

    public $order;
    public $invoicePath ; // <-- KHỞI TẠO NULL VÀ LÀ PUBLIC

    public function __construct(Order $order, string $invoicePath)
    {
        $this->order = $order;
        $this->invoicePath = $invoicePath;
    }

    // Phương thức này được Laravel gọi khi một Job được nối tiếp
    // public function viaChain(array $data)
    // {
    //     // Gán giá trị trả về từ Job trước (GenerateInvoicePdfJob)
    //     // Laravel sẽ truyền giá trị trả về của Job trước vào tham số đầu tiên của mảng $data
    //     if (isset($data[0])) {
    //         $this->invoicePath = (string) $data[0];
    //     }
    // }

    public function handle(): void 
    {
        $path = $this->invoicePath;

        // Debug Log
        if (empty($path)) {
            Log::error("SendInvoiceEmailJob Error: Path is NULL. Order ID: " . $this->order->id);
            return;
        }

        // Kiểm tra file có thực sự tồn tại không (đề phòng Job 1 thất bại ngầm)
        if (!Storage::disk('public')->exists($path)) {
            Log::error("SendInvoiceEmailJob Error: File does not exist on disk: " . $path);
            // Có thể thêm logic retry tại đây nếu muốn
            return;
        }

        Log::info("SendInvoiceEmailJob: Found file at " . $path);

        $recipient = null;
        if ($this->order->customer && $this->order->customer->email) {
            $recipient = $this->order->customer->email;
        } elseif ($this->order->user && $this->order->user->email) {
            $recipient = $this->order->user->email;
        }

        if ($recipient) {
            Mail::to($recipient)
                ->send(new OrderInvoiceMail($this->order, $path));
            
            Log::info("Email sent to {$recipient}");
        } else {
            Log::warning("No recipient email found for Order #{$this->order->id}");
        }
    }
}
