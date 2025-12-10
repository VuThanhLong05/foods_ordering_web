<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateInvoicePdfJob implements ShouldQueue
{
    use Queueable;

    protected $order;
    public function __construct(Order $order)
    {
        //
        $this->$order = $order->load(['customer,orderItem']);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //
        $order = $this->order;
        // $pdf = PDF::loadView('invoices.order_invoice', compact('order'));
        $filename = 'invoices/invoice-' . $order->id . '-' . now()->format('YmdHis') . '.pdf';

        // 2. Lưu file PDF vào Public Storage (hoặc S3)
        // Đảm bảo disk 'public' đã được symlinked: php artisan storage:link
        // Storage::disk('public')->put($filename, $pdf->output());
    }
}
