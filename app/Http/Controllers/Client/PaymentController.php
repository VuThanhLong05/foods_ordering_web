<?php

namespace App\Http\Controllers\Client;

use App\Events\Order\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderNotification;
use App\Models\Payment;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Redirect sang VNPay
     */
    protected $invoiceService;

    // Sử dụng Dependency Injection để inject Service
    public function __construct(InvoiceService $invoiceService)
    {
        $this->invoiceService = $invoiceService;
    }
    public function vnpay(Order $order)
    {
        // Chỉ cho phép thanh toán khi order chưa paid
        if ($order->status !== 'pending') {
            return redirect()
                ->route('client.cart.index')
                ->with('error', 'Đơn hàng không hợp lệ để thanh toán');
        }

        $amount = $order->total * 100;

        $data = [
            'vnp_Version'     => '2.1.0',
            'vnp_Command'     => 'pay',
            'vnp_TmnCode'     => config('vnpay.tmn_code'),
            'vnp_Amount'     => $amount,
            'vnp_CurrCode'   => 'VND',
            'vnp_TxnRef'     => $order->id,
            'vnp_OrderInfo'  => 'Thanh toán đơn hàng #' . $order->code_order,
            'vnp_OrderType'  => 'billpayment',
            'vnp_Locale'     => 'vn',
            'vnp_ReturnUrl'  => route('client.payment.vnpay.return'),
            'vnp_IpAddr'     => request()->ip(),
            'vnp_CreateDate' => now()->format('YmdHis'),
        ];

        // SORT KEY
        ksort($data);

        // BUILD HASH DATA (CHUẨN VNPAY)
        $hashData = [];
        foreach ($data as $key => $value) {
            if ($value !== null && $value !== '') {
                $hashData[] = urlencode($key) . '=' . urlencode($value);
            }
        }
        $hashData = implode('&', $hashData);

        // CREATE SECURE HASH
        $secureHash = hash_hmac(
            'sha512',
            $hashData,
            config('vnpay.hash_secret')
        );

        // REDIRECT TO VNPAY
        return redirect(
            config('vnpay.url') . '?' .
                http_build_query($data) .
                '&vnp_SecureHash=' . $secureHash
        );
    }

    /**
     * VNPay return
     */
    public function vnpayReturn(Request $request)
    {
        $input = $request->all();
        $vnpSecureHash = $input['vnp_SecureHash'] ?? '';
        unset($input['vnp_SecureHash'], $input['vnp_SecureHashType']);

        ksort($input);

        $hashData = [];
        foreach ($input as $key => $value) {
            if ($value !== null && $value !== '') {
                $hashData[] = urlencode($key) . '=' . urlencode($value);
            }
        }
        $hashData = implode('&', $hashData);

        $myHash = hash_hmac('sha512', $hashData, config('vnpay.hash_secret'));

        if ($myHash !== $vnpSecureHash) {
            return redirect()
                ->route('client.cart.index')
                ->with('error', 'Chữ ký VNPay không hợp lệ');
        }

        // THANH TOÁN THẤT BẠI
        if ($request->vnp_ResponseCode !== '00') {

            $order = Order::find($request->vnp_TxnRef);

            if ($order && $order->status === 'pending') {
                $order->update(['status' => 'canceled']);

                $notification = OrderNotification::create([
                    'order_id'     => $order->id,
                    'user_id'      => $order->user_id,
                    'customer_id'  => $order->customer_id,
                    'guest_cookie' => $order->customer?->guest_cookie,
                    'type'         => 'order_status',
                    'data' => [
                        'message' => "Thanh toán VNPay cho đơn #{$order->code_order} thất bại",
                    ],
                ]);

                broadcast(new OrderStatusUpdated($order, $notification->id));
            }

            return redirect()
                ->route('client.cart.index')
                ->with('error', 'Thanh toán VNPay không thành công');
        }

        // THANH TOÁN THÀNH CÔNG
        $order = Order::findOrFail($request->vnp_TxnRef);

        DB::transaction(function () use ($order, $request) {
            Payment::where('order_id', $order->id)->update([
                'method'         => 'vnpay',
                'status'         => 1,
                'paid_at'        => now(),
                'transaction_id' => $request->vnp_TransactionNo,
            ]);

            $order->update([
                'status' => 'confirmed',
            ]);
        });

        $order->refresh();

        $notification = OrderNotification::create([
            'order_id'     => $order->id,
            'user_id'      => $order->user_id,
            'customer_id'  => $order->customer_id,
            'guest_cookie' => $order->customer?->guest_cookie,
            'type'         => 'order_status',
            'data' => [
                'message' => "Thanh toán VNPay thành công cho đơn #{$order->code_order}",
            ],
        ]);

        broadcast(new OrderStatusUpdated($order, $notification->id));

        $this->invoiceService->sendInvoice($order);

        return redirect()
            ->route('client.order.index')
            ->with('success', 'Thanh toán VNPay thành công');
    }
}
