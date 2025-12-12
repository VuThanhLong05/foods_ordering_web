<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác nhận đơn hàng #{{ $order->id }}</title>
    <style>
        /* BASE CSS */
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        .header {
            text-align: center;
            padding: 20px 0;
        }

        .logo {
            color: #ff6b35;
            font-size: 28px;
            font-weight: bold;
            text-decoration: none;
            display: block;
        }

        .content {
            padding: 20px 30px;
        }

        /* SECTION STYLES */
        .section {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .food-image {
            max-width: 40px;
            max-height: 40px;
            object-fit: cover;
            margin-right: 10px;
            border-radius: 4px;
            /* Tùy chọn */
            vertical-align: middle;
        }

        .item-name-cell {
            display: flex;
            align-items: center;
        }

        .title {
            color: #ee4d2d;
            /* Màu cam Shopee */
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        /* INFO TABLES */
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 5px 0;
            vertical-align: top;
        }

        /* ITEM LIST STYLES */
        .item-list-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .item-list-table td {
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .item-name {
            font-weight: bold;
            color: #333;
            font-size: 15px;
            margin-bottom: 3px;
            display: block;
        }

        .item-detail-text {
            font-size: 12px;
            color: #777;
        }

        .item-price {
            text-align: right;
            font-weight: bold;
            color: #ee4d2d;
        }

        /* TOTALS SUMMARY */
        .total-summary {
            margin-top: 20px;
            padding: 10px 0;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
        }

        .total-summary table {
            width: 100%;
        }

        .total-summary td {
            padding: 5px 0;
            text-align: right;
        }

        .grand-total {
            color: #ee4d2d;
            font-size: 18px;
            font-weight: bold;
        }

        .footer {
            padding: 15px 30px;
            font-size: 12px;
            color: #777;
            text-align: center;
            border-top: 1px solid #eee;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <p href="#" class="logo">FOODHUB</p>
        </div>

        <div class="content">

            <p>Xin chào {{ $order->customer->name ?? 'quý khách' }},</p>
            <p>Đơn hàng <strong>#{{ $order->id }}</strong> của bạn đã được xác nhận. Vui lòng kiểm tra chi tiết đơn hàng
                và hóa đơn đính kèm.</p>

            <div class="section" style="border-top: 3px solid #ff6b35;">
                <div class="title" style="color: #ff6b35;">HÓA ĐƠN GỐC</div>
                <table class="info-table">
                    <tr>
                        <td width="40%"><strong>Mã đơn hàng:</strong></td>
                        <td width="60%">#{{ $order->code_order }}</td>
                    </tr>
                    <tr>
                        <td><strong>Ngày đặt hàng:</strong></td>
                        <td>{{ $order->placed_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Khách hàng:</strong></td>
                        <td>{{ $order->customer->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Phương thức:</strong></td>
                        <td>{{ $order->payment->method ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>

            <div class="section">
                <div class="title">THỰC ĐƠN ĐÃ ĐẶT</div>

                <table class="item-list-table">
                    @foreach ($order->orderItem as $item)
                        <tr>
                            <td style="width: 70%; display: flex; justify-content: center;" >
                                @php
                                    // Tên quan hệ FoodItem đã được tải lồng nhau
                                    $imagePath = $item->foodItem->image_path;

                                    // GỌI CLOSURE: $message là biến tự động được Laravel cung cấp cho view email
                                    $cid = $embedImage($imagePath, $item->name, $message); 
                                @endphp

                                @if ($cid)
                                    <img src="{{ $cid }}" alt="{{ $item->name }}"
                                        style="max-height: 50px; object-fit: cover; margin-right: 10px; border-radius: 4px;"
                                        width="50" height="50" />
                                @else
                                    <div
                                        style="width: 50px; height: 50px; background-color: #f0f0f0; margin-right: 10px; display: inline-block; vertical-align: middle; line-height: 50px; text-align: center; font-size: 10px; color: #777; border-radius: 4px;">
                                        Ảnh</div>
                                @endif

                                <div style="display: inline-block; vertical-align: middle;">
                                    <span class="item-name">{{ $item->name }}</span><br>
                                    <span class="item-detail-text">Số lượng: {{ $item->quantity }}</span>
                                </div>
                                
                            </td>
                            <td style="width: 30%;" class="item-price">
                                {{ number_format($item->total) }} VNĐ
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>

            <div class="total-summary">
                <table>
                    <tr>
                        <td style="width: 70%; text-align: left;">Tổng tiền hàng:</td>
                        <td style="width: 30%;">{{ number_format($order->subtotal) }} VNĐ</td>
                    </tr>
                    <tr>
                        <td style="text-align: left;">Giảm giá:</td>
                        <td>- {{ number_format($order->discount) }} VNĐ</td>
                    </tr>
                    <tr>
                        <td style="text-align: left;"><span class="grand-total">TỔNG THANH TOÁN:</span></td>
                        <td><span class="grand-total">{{ number_format($order->total) }} VNĐ</span></td>
                    </tr>
                </table>
            </div>

            <div class="section" style="text-align: center;">
                <div class="title">BƯỚC TIẾP THEO</div>
                <p style="font-size: 13px;">Nếu bạn có bất kỳ thắc mắc nào về đơn hàng, vui lòng liên hệ với chúng tôi
                    ngay lập tức.</p>

                <p style="margin-top: 20px;">
                    <a href="{{ url('/orders/' . $order->id) }}"
                        style="background-color: #ee4d2d; color: #ffffff !important; padding: 10px 20px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 16px;">
                        Kiểm tra trạng thái đơn hàng
                    </a>
                </p>
            </div>

        </div>

        <div class="footer">
            <p>Đây là email tự động, vui lòng không trả lời.</p>
            <p>© {{ date('Y') }} FoodHub. All rights reserved.</p>
        </div>
    </div>
</body>

</html>