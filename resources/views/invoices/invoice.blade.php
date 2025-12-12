<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Hóa Đơn #{{ $order->id }}</title>
    <style>
        /* CSS cho PDF (Cần đơn giản, không dùng các tính năng CSS phức tạp) */
        /* QUAN TRỌNG: Cần font hỗ trợ tiếng Việt (DejaVu Sans thường được DomPDF hỗ trợ) */
        body { 
           font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px; 
            line-height: 1.5; 
        }
        .invoice-box { 
            max-width: 800px; 
            margin: auto; 
            padding: 20px; 
            /* Bỏ border/box-shadow cho giao diện sạch hơn */
        }
        .header h1 { 
            color: #ff6b35; 
            margin: 0; 
        }
        .header p { 
            font-size: 11px; 
            color: #555;
        }
        .details table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px;
        }
        .details td { 
            padding: 5px 0; 
            vertical-align: top;
        }
        /* Style cho chữ in đậm */
        strong { 
            font-weight: bold; 
        }

        /* Bảng chi tiết sản phẩm */
        .item-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        .item-table th, .item-table td { 
            border: 1px solid #eee; 
            padding: 8px; 
            text-align: left; 
        }
        .item-table th { 
            background-color: #f7f7f7; 
            font-weight: bold;
        }
        .text-right { 
            text-align: right; 
        }
        
        /* Bảng tổng tiền */
        .totals-container {
            width: 100%;
            display: block; /* Quan trọng cho căn chỉnh cuối */
        }
        .totals-table { 
            width: 40%; /* Chỉ chiếm 40% chiều rộng */
            margin-top: 20px; 
            float: right; /* Đẩy sang phải */
            border-collapse: collapse;
        }
        .totals-table td { 
            padding: 5px; 
            text-align: right; 
            border: none;
        }
        .totals-table .label {
            width: 70%; /* Căn chỉnh cột nhãn */
            font-weight: bold;
        }
        .totals-table .value {
            width: 30%; /* Căn chỉnh cột giá trị */
            font-weight: bold;
        }
        .total-line {
            border-top: 2px solid #ff6b35; /* Đường kẻ phân cách */
            margin-top: 10px;
            padding-top: 5px;
        }
        .clear-float {
            clear: both;
        }
    </style>
</head>
<body>

<div class="invoice-box">
    <div class="header" style="text-align: center; margin-bottom: 20px;">
        <h1>FOODHUB</h1>
        <p>123 Food Street, Hanoi, Vietnam | Điện thoại: 0123.456.789</p>
        <hr style="border-top: 1px solid #eee;">
    </div>

    <div class="details">
        <table>
            <tr>
                <td width="50%">
                    <strong>Hóa Đơn Mã #{{ $order->id }}</strong><br>
                    Ngày đặt: {{ $order->placed_at->format('d/m/Y H:i') }}<br>
                    Phương thức thanh toán: {{ $order->payment->method ?? 'N/A' }}
                </td>
                <td width="50%" style="text-align: right;">
                    <strong>Khách hàng:</strong> {{ $order->customer->name ?? 'Khách lẻ' }}<br>
                    Email: <a href="mailto:{{ $order->customer->email ?? 'N/A' }}">{{ $order->customer->email ?? 'N/A' }}</a><br>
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
                <th width="15%" class="text-right">Đơn giá</th>
                <th width="15%" class="text-right">Số lượng</th>
                <th width="20%" class="text-right">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->orderItem as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->name }}</td>
                <td class="text-right">{{ number_format($item->price, 0, ',', '.') }} VNĐ</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->total, 0, ',', '.') }} VNĐ</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-container">
        <table class="totals-table">
            <tr>
                <td class="label"><strong>Tổng tiền hàng:</strong></td>
                <td class="value">{{ number_format($order->subtotal, 0, ',', '.') }} VNĐ</td>
            </tr>
            <tr>
                <td class="label"><strong>Giảm giá:</strong></td>
                <td class="value">- {{ number_format($order->discount, 0, ',', '.') }} VNĐ</td>
            </tr>
            <tr>
                <td colspan="2"><hr style="border-top: 2px solid #ff6b35;"></td>
            </tr>
            <tr>
                <td class="label" style="color: #ff6b35; font-size: 14px;"><strong>TỔNG THANH TOÁN:</strong></td>
                <td class="value" style="color: #ff6b35; font-size: 14px;">{{ number_format($order->total, 0, ',', '.') }} VNĐ</td>
            </tr>
        </table>
    </div>
    <div class="clear-float"></div>

    <div style="text-align: center; margin-top: 30px; border-top: 1px solid #eee; padding-top: 10px;">
        <p>Cảm ơn quý khách đã ủng hộ!</p>
    </div>
</div>

</body>
</html>