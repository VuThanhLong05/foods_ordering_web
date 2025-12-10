<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>
        .body {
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

        .jollibee-icon {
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
            /* Quan trọng để đường kẻ chỉ nằm dưới số tiền */
        }

        /* --- Chi tiết Thanh toán --- */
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
                <div class="jollibee-icon"></div>
            </div>
            <h1>Jollibee</h1>
            <h2>Jollibee Las Vegas</h2>
            <p>3890 S Maryland Parkway, Suite 137</p>
            <p>Las Vegas NV 89119</p>
            <p>(702) 893-3005</p>
            <p>Jb-lasvegas@jollibeeusa.com</p>
        </div>

        <div class="divider">***************************************************</div>

        <div class="transaction-details">
            <p>5/24/2025, 11:47:32 AM</p>
            <p>Invoice number: 340</p>
            <p>Order # 358</p>
            <p>Order taker: Lila T.</p>
        </div>

        <div class="divider">---------------------------------------------------</div>

        <div class="item-list">
            <p class="section-title">Details</p>

            <div class="item">
                <span class="item-name">1 Family bundle--10pcs</span>
                <span class="item-price">$29.99</span>
            </div>
            <div class="item">
                <span class="item-name">Chickenjoy bucket + 3 large sides</span>
            </div>
        </div>

        <div class="divider-thin">---------------------------------------------------</div>

        <div class="summary">
            <div class="summary-row">
                <span class="label">Subtotal</span>
                <span class="value">$29.99</span>
            </div>
            <div class="summary-row">
                <span class="label">Tax</span>
                <span class="value">$2.51</span>
            </div>
            <div class="summary-row total-row">
                <span class="label"></span>
                <span class="value total-price">$32.50</span>
            </div>
        </div>

        <div class="divider-thin">---------------------------------------------------</div>

        <div class="payment-details">
            <div class="payment-row">
                <span class="p-label">Card number</span>
                <span class="p-value">**** **** **** 4922</span>
            </div>
            <div class="payment-row">
                <span class="p-label">Card type</span>
                <span class="p-value">Debit</span>
            </div>
            <div class="payment-row">
                <span class="p-label">Card entry</span>
                <span class="p-value">Chip</span>
            </div>
            <div class="payment-row">
                <span class="p-label">Date/time</span>
                <span class="p-value">11/20/2019 11:09 AM</span>
            </div>
            <div class="payment-row">
                <span class="p-label">Reference #</span>
                <span class="p-value reference">62845289260246240685C</span>
            </div>
            <div class="payment-row status-row">
                <span class="p-label">Status</span>
                <span class="p-value status-approved">APPROVED</span>
            </div>
        </div>

        <div class="divider">***************************************************</div>

        <div class="footer">
            <p class="center-text">We'd love to hear about your experience. Please take our quick survey within 48 hours
                for a chance to win a free Peach Mango Pie!</p>
            <p class="center-text link-text">www.jollibeefoods.com</p>
        </div>

    </div>

</body>

</html>