<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>McDonald's Email Clone</title>
    <style>
        /* Thiết lập chung và font */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-color: #f7f7f7; /* Màu nền nhẹ cho thân email */
}

.email-container {
    max-width: 600px; /* Chiều rộng tiêu chuẩn cho email */
    margin: 0 auto;
    background-color: #ffffff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

/* Header - Logo */
.header {
    padding: 10px 20px;
    text-align: left;
    background-color: #ffffff;
}

.logo {
    width: 30px; /* Kích thước logo nhỏ */
    height: auto;
    display: block;
}

/* Main Content Area */
.content-area {
    position: relative;
}

/* Offer Banner - FREE medium fries */
.offer-banner {
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
    background-color: #ffffff;
    padding: 8px 20px;
    border-radius: 0 0 10px 10px;
    text-align: center;
    line-height: 1.2;
    box-shadow: 0 3px 5px rgba(0, 0, 0, 0.2);
}

.offer-title {
    display: block;
    font-size: 24px;
    font-weight: bold;
    color: #cc0000; /* Đỏ McDonald's */
    text-transform: uppercase;
}

.offer-subtitle {
    display: block;
    font-size: 18px;
    font-weight: bold;
    color: #333;
}

.offer-small {
    display: block;
    font-size: 12px;
    color: #555;
}

/* Fries Image Section */
.fries-image-container {
    background-color: #cc0000; /* Đỏ */
    overflow: hidden;
}

.fries-image {
    /* Đây là nơi chứa hình ảnh khoai tây chiên */
    /* Trong bản clone này, bạn cần thay thế 'path/to/your/fries_image.png' bằng URL ảnh thực tế */
    /* Vì không có ảnh gốc, tôi sẽ dùng placeholder và style để mô phỏng bố cục */
    display: block;
    width: 100%;
    height: auto;
    /* Dùng background image và pseudo-element cho môi trường email thực tế */
}

/* Red Bottom Box - Text & CTA */
.red-box {
    background-color: #cc0000; /* Đỏ */
    padding: 20px 40px;
    color: #ffffff;
    text-align: center;
}

.fry-day-text {
    font-size: 14px;
    font-weight: bold;
    margin-top: 0;
    margin-bottom: 5px;
}

.headline {
    font-size: 28px;
    font-weight: 900;
    line-height: 1.1;
    margin-top: 0;
    margin-bottom: 20px;
}

.body-copy {
    font-size: 16px;
    line-height: 1.5;
    margin-bottom: 30px;
}

/* CTA Button */
.cta-button {
    display: inline-block;
    background-color: #ffc72c; /* Vàng McDonald's */
    color: #cc0000; /* Chữ đỏ */
    padding: 12px 25px;
    text-decoration: none;
    font-weight: bold;
    font-size: 16px;
    border-radius: 5px;
    transition: background-color 0.3s;
}

.cta-button:hover {
    background-color: #f7b400;
}

/* Footer */
.footer {
    padding: 20px 40px;
    background-color: #ffffff;
    font-size: 12px;
    color: #555;
    text-align: center;
}

.links-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.links-row a {
    color: #333;
    text-decoration: none;
    font-weight: bold;
}

.social-icons a {
    margin-left: 10px;
    color: #333;
    text-decoration: none;
    font-weight: bold;
    /* Thay thế bằng icon thực tế trong môi trường sản xuất */
}

.separator {
    border: 0;
    height: 1px;
    background-color: #ddd;
    margin: 15px 0;
}

.legal-links a {
    color: #555;
    text-decoration: none;
    margin: 0 5px;
}

.fine-print {
    text-align: left;
    margin-top: 15px;
    line-height: 1.4;
    font-size: 11px;
}

.fine-print a {
    color: #555;
    text-decoration: none;
}
    </style>
</head>
<body>
    <div class="email-container">
        <header class="header">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/36/McDonald%27s_logo.svg/1200px-McDonald%27s_logo.svg.png" alt="McDonald's Logo" class="logo">
        </header>

        <main class="content-area">
            <div class="offer-banner">
                <span class="offer-title">Free</span>
                <span class="offer-subtitle">medium fries</span>
                <span class="offer-small">w/ $1 min. purchase</span>
            </div>

            <div class="fries-image-container">
                <img src="path/to/your/fries_image.png" alt="A close-up of medium fries spilling out of a red McDonald's carton." class="fries-image">
            </div>
            
            <div class="red-box">
                <p class="fry-day-text">National French Fry Day</p>
                <h1 class="headline">Like you need an excuse for free fries</h1>
                <p class="body-copy">
                    Get free medium fries with McValue™ on any $1+ order in the app.
                    Your (probably) celebrate crispy fries every trippy, right? Right.
                </p>
                <a href="#" class="cta-button">Get Free Fries in the App</a>
            </div>
        </main>

        <footer class="footer">
            <div class="links-row">
                <a href="#">McDonalds.com</a>
                <div class="social-icons">
                    <a href="#">f</a> 
                    <a href="#">X</a> 
                    <a href="#">IG</a> 
                    <a href="#">YT</a>
                </div>
            </div>
            <hr class="separator">
            <div class="legal-links">
                <a href="#">Corporate</a> | 
                <a href="#">Privacy</a> | 
                <a href="#">Terms & Conditions</a> | 
                <a href="#">Unsubscribe</a>
            </div>
            <p class="fine-print">
                ©2025 McDonald's. All Rights Reserved. 110 N Carpenter Street, Chicago, IL 60607
            </p>
            <p class="fine-print">
                Valid 1x on Fridays through 12/31/2025 at participating McDonald's. Excludes tax, fees not on menu price.
            </p>
            <p class="fine-print">
                You are receiving this email as you have downloaded and registered for the McDonald's mobile app. Who this email is intended to you? To receive these types of emails, download and register for the **McDonald's mobile app**.
            </p>
            <p class="fine-print">
                To ensure delivery to your inbox, please add **McDonalds@mc.e.mcdonalds.com** to your safe sender list or address book.
            </p>
            <p class="fine-print">
                Have questions? <a href="#">**Contact us**</a> online.
            </p>
        </footer>
    </div>
</body>
</html>