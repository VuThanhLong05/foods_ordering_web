<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Mail\Mailables\Attachment; // <-- CẦN THIẾT CHO attachments()

class OrderInvoiceMail extends Mailable implements ShouldQueue // Có thể bỏ implements ShouldQueue nếu đã dùng trait
{
    use Dispatchable, Queueable, SerializesModels;

    public $order;
    public $invoicePath;

    public function __construct(Order $order, ?string $invoicePath)
    {
        $this->order = $order;
        $this->invoicePath = $invoicePath;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // Sử dụng $this->order->id trong tiêu đề
        return new Envelope(
            subject: 'Hóa đơn đơn hàng FoodHub #' . $this->order->id,
            from: env('MAIL_FROM_ADDRESS'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
        view: 'invoices.order_confirmation', 
        
        with: [
            'order' => $this->order,
            
            // Định nghĩa Closure để nhúng ảnh
            'embedImage' => function ($path, $name, $m) {
                // Kiểm tra đường dẫn tuyệt đối (Absolute Path)
                $absolutePath = storage_path('app/public/' . $path);
                
                if (file_exists($absolutePath)) {
                    // $m là đối tượng Mailer, sử dụng $m->embed() là hợp lệ
                    return $m->embed($absolutePath);
                }
                // Nếu file không tồn tại, trả về null
                return null; 
            }
        ],
    );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {

       $pdfPath = storage_path('app/public/' . $this->invoicePath);

        if (file_exists($pdfPath)) {
             return [
                Attachment::fromPath($pdfPath)
                    ->as('HoaDon_FoodHub_' . $this->order->id . '.pdf')
                    ->withMime('application/pdf'),
            ];
        }
        return [];
    }
}
