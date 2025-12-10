<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function vnpay(Order $order)
    {
        $amount = $order->total * 100;

        $data = [
            'vnp_Version' => '2.1.0',
            'vnp_Command' => 'pay',
            'vnp_TmnCode' => env('VNP_TMN_CODE'),
            'vnp_Amount' => $amount,
            'vnp_CurrCode' => 'VND',
            'vnp_TxnRef' => $order->id,   // 🔥 GẮN ORDER_ID
            'vnp_OrderInfo' => 'Thanh toán đơn hàng #' . $order->id,
            'vnp_OrderType' => 'billpayment',
            'vnp_Locale' => 'vn',
            'vnp_ReturnUrl' => route('client.payment.vnpay.return'),
            'vnp_IpAddr' => request()->ip(),
            'vnp_CreateDate' => now()->format('YmdHis'),
        ];

        ksort($data);
        $hashData = urldecode(http_build_query($data));

        $secureHash = hash_hmac(
            'sha512',
            $hashData,
            config('vnpay.hash_secret')
        );

        return redirect(
            config('vnpay.url') . '?' .
                http_build_query($data) .
                '&vnp_SecureHash=' . $secureHash
        );
    }

    public function vnpayReturn(Request $request)
    {
        $input = $request->all();
        $vnpSecureHash = $input['vnp_SecureHash'];

        unset($input['vnp_SecureHash']);
        unset($input['vnp_SecureHashType']);

        ksort($input);
        $hashData = urldecode(http_build_query($input));

        $myHash = hash_hmac(
            'sha512',
            $hashData,
            config('vnpay.hash_secret')
        );

        // ❌ Sai chữ ký → bỏ
        if ($myHash !== $vnpSecureHash) {
            return redirect()
                ->route('client.cart.index')
                ->with('error', 'Chữ ký không hợp lệ');
        }

        // ❌ Thanh toán fail
        if ($request->vnp_ResponseCode !== '00') {
            return redirect()
                ->route('client.cart.index')
                ->with('error', 'Thanh toán không thành công');
        }

        DB::transaction(function () use ($request) {

            $order = Order::findOrFail($request->vnp_TxnRef);

            // ✅ Cập nhật payment
            Payment::where('order_id', $order->id)->update([
                'status' => true,
                'paid_at' => now(),
                'transaction_id' => $request->vnp_TransactionNo,
            ]);

            // ✅ Cập nhật order
            $order->update([
                'status' => 'paid',
            ]);
        });

        return redirect()
            ->route('client.home')
            ->with('success', 'Thanh toán thành công');
    }
}
