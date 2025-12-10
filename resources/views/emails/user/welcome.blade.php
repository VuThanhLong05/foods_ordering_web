<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <title>Chào Mừng Bạn Đến Với FoodHub!</title>
    <style>
        /* CSS được tối ưu hóa cho bố cục email cơ bản */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', Arial, sans-serif;
            background-color: #f7f7f7;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            /* Dùng border-collapse cho table nếu chuyển sang table layout */
            border-collapse: collapse;
        }

        /* HEADER */
        .header {
            padding: 15px 30px;
            text-align: left;
            background-color: #ffffff;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 800;
            color: #ff6b35; /* Màu Cam/Đỏ mới của FoodHub */
            text-decoration: none;
        }

        /* MAIN CONTENT AREA */
        .content-area {
            position: relative;
        }

        /* IMAGE BANNER & WELCOME TEXT CONTAINER */
        .image-banner-container {
            padding: 40px 40px 30px 40px;
            color: #ffffff;
            text-align: center;
            /* Đảm bảo văn bản đọc được trên hình nền */
            background-color: #ff6b35; /* Màu nền dự phòng */
            /* Để dùng hình nền trong email, bạn cần VML cho Outlook và thuộc tính inline background cho các client khác */
            background-image: url('https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600&auto=format&fit=crop&q=80'); 
            background-size: cover;
            background-position: center;
            /* Thêm lớp phủ (overlay) để làm nổi bật chữ trắng */
            position: relative;
        }

        .image-banner-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.4); /* Overlay tối nhẹ */
            z-index: 1;
        }

        .image-banner-content {
            position: relative;
            z-index: 2;
        }


        .welcome-text {
            font-size: 14px;
            font-weight: bold;
            margin-top: 0;
            margin-bottom: 5px;
        }

        .headline {
            font-size: 32px;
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
            background-color: #ffc72c; /* Vàng nổi bật */
            color: #ff6b35; /* Chữ cam FoodHub */
            padding: 12px 25px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            border-radius: 5px;
        }

        /* FOOTER */
        .footer {
            padding: 20px 40px;
            background-color: #f5f5f5; /* Footer màu xám nhạt */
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
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="email-container" style="max-width: 600px; margin: 0 auto; background-color: #ffffff;">
        <header class="header">
            <a href="http://127.0.0.1:8000" class="logo" style="display: flex; align-items: center; gap: 10px; font-size: 24px; font-weight: 800; color: #ff6b35; text-decoration: none;">
                &#x1F37D; 
                <span>FoodHub</span>
            </a>
        </header>

        <main class="content-area">
            
            <div class="image-banner-container">
                <div class="image-banner-content">
                    <p class="welcome-text">Xin chào, {{ $user->name }}!</p>
                    <h1 class="headline">Chào mừng bạn đến với FoodHub!</h1>
                    <p class="body-copy">
                        Cảm ơn bạn đã tham gia vào cộng đồng yêu ẩm thực của FoodHub. Bây giờ bạn đã có tài khoản, bạn có thể dễ dàng lưu món ăn yêu thích, theo dõi đơn hàng và nhận thông báo về những ưu đãi mới nhất.
                        <br><br>
                        Hãy bắt đầu khám phá menu phong phú và trải nghiệm đặt món tiện lợi ngay hôm nay!
                    </p>
                    <a href="#" class="cta-button" style="display: inline-block; background-color: #ffc72c; color: #ff6b35; padding: 12px 25px; text-decoration: none; font-weight: bold; font-size: 16px; border-radius: 5px;">
                        Khám Phá Menu Ngay
                    </a>
                </div>
            </div>
        </main>

        <footer class="footer">
            <div class="links-row">
                <a href="#" style="color: #333; text-decoration: none; font-weight: bold;">FoodHub.com</a>
                <div class="social-icons">
                    <a href="#" style="margin-left: 10px; color: #333; text-decoration: none; font-weight: bold;">F</a> 
                    <a href="#" style="margin-left: 10px; color: #333; text-decoration: none; font-weight: bold;">X</a> 
                    <a href="#" style="margin-left: 10px; color: #333; text-decoration: none; font-weight: bold;">I</a> 
                    <a href="#" style="margin-left: 10px; color: #333; text-decoration: none; font-weight: bold;">Y</a>
                </div>
            </div>
            <hr class="separator" style="border: 0; height: 1px; background-color: #ddd; margin: 15px 0;">
            <div class="legal-links">
                <a href="#" style="color: #555; text-decoration: none; margin: 0 5px;">Corporate</a> |
                <a href="#" style="color: #555; text-decoration: none; margin: 0 5px;">Privacy</a> |
                <a href="#" style="color: #555; text-decoration: none; margin: 0 5px;">Terms & Conditions</a> |
                <a href="#" style="color: #555; text-decoration: none; margin: 0 5px;">Unsubscribe</a>
            </div>
            <p class="fine-print">
                ©2025 FoodHub. All Rights Reserved. Địa chỉ: 123 Food Street, Hanoi, Vietnam.
            </p>
            <p class="fine-print">
                Bạn nhận được email này vì đã đăng ký tài khoản FoodHub Mobile App.
            </p>
            <p class="fine-print">
                Để đảm bảo nhận được email, vui lòng thêm **noreply@foodhub.com** vào danh sách người gửi an
                toàn của bạn.
            </p>
            <p class="fine-print">
                Bạn có câu hỏi? <a href="#" style="color: #555; text-decoration: none; font-weight: bold;">**Liên hệ với chúng tôi**</a>.
            </p>
        </footer>
    </div>
</body>

</html>