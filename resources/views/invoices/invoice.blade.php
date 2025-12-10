<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Hóa Đơn #{{ $order->id }}</title>
    <style>
        /* CSS cho PDF (Cần đơn giản, không dùng các tính năng CSS phức tạp) */
        body { font-family: 'dejavu sans', sans-serif; font-size: 12px; line-height: 1.5; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); }
        .header h1 { color: #ff6b35; margin: 0; }
        .details table { width: 100%; border-collapse: collapse; }
        .details td { padding: 5px 0; }
        .item-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .item-table th, .item-table td { border: 1px solid #eee; pzadding: 8px; text-align: left; }
        .item-table th { background-color: #f7f7f7; }
        .totals-table { width: 100%; margin-top: 20px; }
        .totals-table td { padding: 5px; text-align: right; }
        .totals-table .total-row td { font-weight: bold; border-top: 2px solid #ff6b35; }
        /* Font Việt hóa cho DomPDF (Cần cài đặt thêm font) */
    </style>
</head>
<body>

<div class="invoice-box">
    <div class="header" style="text-align: center; margin-bottom: 20px;">
        <h1>FOODHUB</h1>
        <p>123 Food Street, Hanoi, Vietnam | Điện thoại: 0123.456.789</p>
    </div>

    <div class="details">
        <table>
            <tr>
                <td width="50%">
                    **Hóa Đơn Mã #{{ $order->id }}**<br>
                    Ngày đặt: {{ $order->placed_at->format('d/m/Y H:i') }}<br>
                    Phương thức thanh toán: {{ $order->payment_method }}
                </td>
                <td width="50%" style="text-align: right;">
                    **Khách hàng:** {{ $order->customer->name ?? 'Khách lẻ' }}<br>
                    Email: {{ $order->customer->email ?? 'N/A' }}<br>
                    Điện thoại: {{ $order->customer->phone ?? 'N/A' }}
                </td>
            </tr>
        </table>
    </div>

    <table class="item-table">
        <thead>
            <tr>
                <th width="5%">STT</th>
                <th width="45%">Tên món ăn</th>
                <th width="15%">Đơn giá</th>
                <th width="15%">Số lượng</th>
                <th width="20%">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->orderItem as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ number_format($item->price) }} VNĐ</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->total) }} VNĐ</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td width="70%"></td>
            <td width="20%">**Tổng tiền hàng:**</td>
            <td width="10%">{{ number_format($order->subtotal) }} VNĐ</td>
        </tr>
        <tr>
            <td></td>
            <td>**Giảm giá:**</td>
            <td>- {{ number_format($order->discount) }} VNĐ</td>
        </tr>
        <tr class="total-row">
            <td></td>
            <td>**TỔNG THANH TOÁN:**</td>
            <td>{{ number_format($order->total) }} VNĐ</td>
        </tr>
    </table>

    <div style="text-align: center; margin-top: 30px;">
        <p>Cảm ơn quý khách đã ủng hộ!</p>
    </div>
</div>

</body>
</html>