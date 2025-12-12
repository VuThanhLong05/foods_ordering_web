<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        .body {
            font-family: 'DejaVu Sans', sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            padding: 20px 0;
            width: 300px;
        }

        .receipt {
            width: 300px;
            /* Chiều rộng giả lập hóa đơn in nhiệt */
            background-color: #ffffff;
            padding: 20px 15px;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-family: monospace;
            /* Font giả lập máy in nhiệt */
            font-size: 14px;
            line-height: 1.4;
            color: #333;
        }

        /* --- Header --- */
        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo-placeholder {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 5px;
        }

        .FoodHub-icon {
            /* Mô phỏng hình dạng mũ đầu bếp đơn giản */
            width: 30px;
            height: 15px;
            border: 3px solid black;
            border-radius: 50% 50% 0 0;
            border-bottom: none;
            position: relative;
            top: 5px;
        }

        .header h1 {
            font-size: 20px;
            margin: 0;
            font-weight: 900;
        }

        .header h2 {
            font-size: 14px;
            margin: 5px 0 10px 0;
        }

        .header p {
            margin: 0;
            font-size: 13px;
            text-align: center;
        }

        /* --- Phân cách --- */
        .divider {
            text-align: center;
            margin: 10px 0;
            overflow: hidden;
            /* Quan trọng để ************ không bị xuống dòng */
            white-space: nowrap;
        }

        .divider-thin {
            text-align: center;
            margin: 5px 0;
            overflow: hidden;
            white-space: nowrap;
        }

        /* --- Chi tiết Giao dịch & Món ăn --- */
        .transaction-details p,
        .item-list p {
            margin: 2px 0;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 5px !important;
        }

        .item {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }

        .item-name {
            flex-grow: 1;
            text-align: left;
        }

        .item-price {
            text-align: right;
            font-weight: bold;
        }

        /* --- Tổng kết --- */
        .summary {
            margin: 10px 0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }

        .summary-row.total-row {
            margin-top: 5px;
        }

        .total-price {
            font-size: 18px;
            font-weight: bold;
            border-top: 1px solid #333;
            /* Đường kẻ trên tổng số */
            padding-top: 3px;
            display: inline-block;
        }

        .payment-details {
            margin: 10px 0;
        }

        .payment-row {
            display: flex;
            justify-content: space-between;
            margin: 2px 0;
        }

        .p-label {
            text-align: left;
        }

        .p-value {
            text-align: right;
        }

        .reference {
            font-size: 12px;
        }

        .status-row {
            margin-top: 5px;
        }

        .status-approved {
            font-weight: bold;
        }

        /* --- Footer --- */
        .footer {
            margin-top: 10px;
            text-align: center;
            font-size: 13px;
        }

        .center-text {
            text-align: center;
            margin: 5px 0;
        }

        .link-text {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="receipt">
        <div class="header">
            <div class="logo-placeholder">
                <div class="FoodHub-icon"></div>
            </div>
            <h1>FoodHub</h1>
            <h2>FoodHub Las Vegas</h2>
            <p>3890 S Maryland Parkway, Suite 137</p>
            <p>Las Vegas NV 89119</p>
            <p>(702) 893-3005</p>
            <p>FH-lasvegas@FoodHub.com</p>
        </div>

        <div class="divider">***************************************************</div>

        <div class="transaction-details">
            <p>{{ $order->updated_at->format('d/m/Y H:i') }}</p>
            <p>Ma hoa don: {{ $order->code_order }}</p>
            @php
                $num = Str::afterLast($order->code_order, '-');
            @endphp
            <p>Don hang # {{ $num }}</p>
            <p>Nguoi nhan: {{ Str::slug($order->user?->name ?? $order->customer?->name ?? 'Khach vang lai')}}</p>
        </div>

        <div class="divider">---------------------------------------------------</div>

        <div class="item-list">
            <p class="section-title">CHI TIET</p>
            @foreach ($order->orderItem as $item)
            <div class="item">
                <span class="item-name">{{ $item->name }}</span>
                <span class="item-price">{{ number_format($item->total, 0, ',', '.') }} VND</span>
            </div>
            <div class="item">
                <span class="item-name">{{ $item->foodItem->name }}</span>
                <span class="item-name">{{ $item->quantity }}</span>
            </div>
            @endforeach
        </div>

        <div class="divider-thin">---------------------------------------------------</div>

        <div class="summary">
            <div class="summary-row">
                <span class="label">Tong</span>
                <span class="value">{{number_format( $order->subtotal, 0, ',', '.') }} VND</span>
            </div>
            <div class="summary-row">
                <span class="label">Giam gia</span>
                <span class="value">{{number_format( $order?->discount ?? 0, 0, ',', '.') }} VND</span>
            </div>
            <div class="divider-thin">---------------------------------------------------</div>
            <div class="summary-row">
                <span class="label">Tong thanh toan</span>
                <span class="value ">{{number_format( $order->total, 0, ',', '.') }}</span>
            </div>
        </div>


        <div class="divider">***************************************************</div>

        <div class="footer">
            <p class="center-text">Chung toi rat mong cho nhan duoc su danh gia cua ban! Hen gap lai ban vao mot ngay khong xa!</p>
            <p class="center-text link-text">www.FoodHubfoods.com</p>
        </div>

    </div>

</body>

</html>