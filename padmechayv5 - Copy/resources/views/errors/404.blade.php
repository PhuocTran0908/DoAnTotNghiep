
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f8faff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .container {
            text-align: center;
            padding: 30px;
            max-width: 600px;
        }

        .error-code {
            font-size: 150px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -10px;
            background: linear-gradient(135deg, #4776e6, #8e54e9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }

        .error-title {
            font-size: 30px;
            color: #1e293b;
            margin-bottom: 15px;
        }

        .error-description {
            color: #64748b;
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 35px;
        }

        .home-button {
            display: inline-block;
            padding: 14px 30px;
            background: linear-gradient(135deg, #4776e6, #8e54e9);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            border-radius: 10px;
            transition: all .3s ease;
            box-shadow: 0 8px 20px rgba(71, 118, 230, .2);
        }

        .home-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(71, 118, 230, .3);
        }

        .error-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .footer {
            margin-top: 50px;
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .error-code {
                font-size: 110px;
            }

            .error-title {
                font-size: 23px;
            }

            .error-description {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="error-icon">🔍</div>

        <div class="error-code">404</div>

        <h1 class="error-title">
            Oops! Không tìm thấy trang
        </h1>

        <p class="error-description">
            Xin lỗi, trang bạn đang tìm kiếm không tồn tại,
            đã bị xóa hoặc đường dẫn không chính xác.
            <br>
            Vui lòng kiểm tra lại đường dẫn hoặc quay về trang chủ.
        </p>

        <a href="{{ url('/') }}" class="home-button">
            ← Quay về trang chủ
        </a>

        <div class="footer">
            © {{ date('Y') }} Your Website. All rights reserved.
        </div>

    </div>

</body>
</html>
