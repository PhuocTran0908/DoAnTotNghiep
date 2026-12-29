<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán thành công</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #e8fff3, #f1f5ff);
            padding: 20px;
        }

        .success-card {
            width: 100%;
            max-width: 450px;
            background: white;
            border-radius: 24px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.6s ease;
        }

        .check-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: #e4f9ed;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #16a34a;
            font-size: 48px;
            font-weight: bold;
            animation: pop 0.5s ease;
        }

        h1 {
            color: #16a34a;
            font-size: 27px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #64748b;
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .payment-info {
            background: #f8fafc;
            border-radius: 15px;
            padding: 20px;
            text-align: left;
            margin-bottom: 25px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-row span:first-child {
            color: #64748b;
        }

        .info-row span:last-child {
            color: #1e293b;
            font-weight: 600;
            text-align: right;
        }

        .amount {
            color: #16a34a !important;
            font-size: 20px;
        }

        .status {
            color: #16a34a !important;
        }

        .btn-home {
            display: block;
            width: 100%;
            padding: 15px;
            background: #16a34a;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-home:hover {
            background: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.2);
        }

        .footer {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 22px;
        }

        @keyframes pop {
            0% {
                transform: scale(0);
            }

            70% {
                transform: scale(1.15);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

    <div class="success-card">

        <div class="check-icon">✓</div>

        <h1>Thanh toán thành công!</h1>

        <p class="subtitle">
            Giao dịch của bạn đã được xác nhận thành công.
            Cảm ơn bạn đã sử dụng dịch vụ!
        </p>

        <div class="payment-info">

            <div class="info-row">
                <span>Mã đơn hàng</span>
                <span>{{ $order->order_code }}</span>
            </div>

            <div class="info-row">
                <span>Phương thức</span>
                <span>Chuyển khoản ngân hàng</span>
            </div>

            <div class="info-row">
                <span>Số tiền</span>
                <span class="amount">{{ number_format($order->total_amount) }}</span>
            </div>

            <div class="info-row">
                <span>Trạng thái</span>
                <span class="status">✓ Đã thanh toán</span>
            </div>

            <div class="info-row">
                <span>Thời gian</span>
                <span id="payment-time"></span>
            </div>

        </div>

        <a href="/" class="btn-home">
            Quay về trang chủ →
        </a>

        <div class="footer">
            Giao dịch được xử lý an toàn và bảo mật.
        </div>

    </div>

    <script>
        document.getElementById("payment-time").textContent =
            new Date().toLocaleString("vi-VN");
    </script>

</body>

</html>
