<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Xác Minh Email Của Bạn</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style type="text/css">
        /* CSS Chung */
        body { margin: 0; padding: 0; font-family: 'Inter', Arial, sans-serif; background-color: #f7f7f7; }
        table { border-collapse: collapse; }
        td { padding: 0; }
        
        /* Container chính */
        .email-container {
            max-width: 600px;
            width: 100%;
            margin: 0 auto;
            background-color: #ffffff;
        }

        /* Header Logo */
        .header-cell {
            padding: 15px 30px;
            text-align: left;
            background-color: #ffffff;
        }
        .logo-text {
            font-size: 24px;
            font-weight: 800;
            color: #ff6b35;
            text-decoration: none;
        }

        /* Phần Nội dung chính */
        .content-cell {
            padding: 40px 40px 40px 40px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        .title {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin: 0 0 20px 0;
        }
        .body-copy {
            font-size: 16px;
            line-height: 1.6;
            color: #555;
            margin-bottom: 30px;
        }

        /* CTA Button */
        .cta-button {
            display: inline-block;
            background-color: #ff6b35; /* Dùng màu cam thương hiệu */
            color: #ffffff;
            padding: 12px 25px;
            text-decoration: none;
            font-weight: bold;
            font-size: 16px;
            border-radius: 5px;
            text-align: center;
            /* Inline style cho Outlook */
            mso-padding-alt: 12px 25px;
        }

        /* Footer */
        .footer-cell {
            padding: 20px 40px;
            background-color: #f5f5f5;
            font-size: 12px;
            color: #999;
            text-align: center;
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f7f7f7;">

    <table role="presentation" class="email-container" align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="max-width: 600px; background-color: #ffffff;">
        
        <tr>
            <td class="header-cell" style="padding: 15px 30px;">
                <a href="https://www.google.com/?hl=vi" class="logo-text" style="font-size: 24px; font-weight: 800; color: #ff6b35; text-decoration: none;">
                    &#x1F37D; FoodHub
                </a>
            </td>
        </tr>

        <tr>
            <td align="center" class="content-cell" style="padding: 40px 40px 40px 40px; border-bottom: 1px solid #eee;">
                
                <h1 class="title" style="font-size: 28px; font-weight: 700; color: #333; margin: 0 0 20px 0;">
                    Xác Minh Địa Chỉ Email
                </h1>
                
                <p class="body-copy" style="font-size: 16px; line-height: 1.6; color: #555; margin-bottom: 30px;">
                    Cảm ơn bạn đã đăng ký tài khoản FoodHub. Vui lòng nhấp vào nút dưới đây để xác nhận địa chỉ email này là của bạn.
                </p>

                <table role="presentation" border="0" cellpadding="0" cellspacing="0" align="center">
                    <tr>
                        <td align="center" style="border-radius: 5px; background-color: #ff6b35;">
                            <a href="{{ $actionUrl }}" target="_blank" class="cta-button" style="display: block; padding: 12px 25px; text-decoration: none; font-weight: bold; font-size: 16px; color: #ffffff; border-radius: 5px;">
                                {{ $actionText ?? 'Xác Minh Email Của Tôi' }} 
                            </a>
                        </td>
                    </tr>
                </table>
                
                <p class="body-copy" style="font-size: 16px; line-height: 1.6; color: #555; margin-top: 30px; margin-bottom: 0;">
                    Liên kết xác minh này sẽ hết hạn trong 60 phút.
                </p>

            </td>
        </tr>

        <tr>
            <td align="center" class="footer-cell" style="padding: 20px 40px; background-color: #f5f5f5; font-size: 12px; color: #999; text-align: center;">
                
                <p style="margin: 0;">
                    Nếu bạn gặp sự cố khi nhấp vào nút "{{ $actionText ?? 'Xác Minh Email Của Tôi' }}", vui lòng sao chép và dán liên kết sau vào trình duyệt web của bạn:
                </p>
                <p style="margin-top: 5px; font-size: 10px; word-break: break-all;">
                    <a href="{{ $actionUrl }}" style="color: #ff6b35; text-decoration: none;">
                        {{ $actionUrl }}
                    </a>
                </p>

                <p style="margin-top: 20px; color: #777;">
                    &copy; {{ date('Y') }} FoodHub. All Rights Reserved.
                </p>
            </td>
        </tr>

    </table>
    </body>
</html>