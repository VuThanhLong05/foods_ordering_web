<?php

namespace App\Http\Controllers\Client;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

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
        $order = null;
        $vnpSecureHash = $input['vnp_SecureHash'] ?? '';
        unset($input['vnp_SecureHash'], $input['vnp_SecureHashType']);

        // SORT
        ksort($input);

        // BUILD HASH DATA
        $hashData = [];
        foreach ($input as $key => $value) {
            if ($value !== null && $value !== '') {
                $hashData[] = urlencode($key) . '=' . urlencode($value);
            }
        }
        $hashData = implode('&', $hashData);

        // VERIFY HASH
        $myHash = hash_hmac(
            'sha512',
            $hashData,
            config('vnpay.hash_secret')
        );

        if ($myHash !== $vnpSecureHash) {
            return redirect()
                ->route('client.cart.index')
                ->with('error', 'Chữ ký VNPay không hợp lệ');
        }

        // THANH TOÁN THẤT BẠI
        if ($request->vnp_ResponseCode !== '00') {

            $order = Order::find($request->vnp_TxnRef);
            if ($order && $order->status === 'pending') {
                $order->update([
                    'status' => 'canceled',
                ]);
            }

            return redirect()
                ->route('client.cart.index')
                ->with('error', 'Thanh toán VNPay không thành công');
        }

        // THANH TOÁN THÀNH CÔNG
        DB::transaction(function () use ($order, $request) {

            $order = Order::findOrFail($request->vnp_TxnRef);

            Payment::where('order_id', $order->id)->update([
                'method' => 'vnpay',
                'status'         => 1,
                'paid_at'        => now(),
                'transaction_id' => $request->vnp_TransactionNo,
            ]);

            $order->update([
                'status' => 'confirmed',
            ]);
        });
        $order = Order::findOrFail($request->vnp_TxnRef);
       
        if ($order) {
            // Cần tải lại Order để có trạng thái mới nhất (confirmed)

            $this->invoiceService->sendInvoice($order);
        }
        return redirect()
            ->route('client.order.index')
            ->with('success', 'Thanh toán VNPay thành công');
    }
}
