<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán QR</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #172033;
        }

        .payment-container {
            width: 100%;
            max-width: 480px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0, 0, 0, .08);
        }

        .header {
            background: #101827;
            color: white;
            padding: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 19px;
            font-weight: 800;
        }

        .secure {
            color: #4ade80;
            font-size: 11px;
            font-weight: 700;
        }

        .content {
            padding: 25px;
        }

        .status {
            text-align: center;
            margin-bottom: 22px;
        }

        .status span {
            background: #fff7ed;
            color: #ea580c;
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .amount {
            margin-top: 20px;
            font-size: 34px;
            font-weight: 800;
            color: #111827;
        }

        .subtitle {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 5px;
        }

        .qr-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 22px;
            text-align: center;
            margin-bottom: 20px;
        }

        .qr-box img {
            width: 210px;
            max-width: 100%;
            display: block;
            margin: auto;
            border-radius: 8px;
        }

        .qr-title {
            font-weight: 700;
            margin-top: 15px;
        }

        .qr-desc {
            color: #94a3b8;
            font-size: 12px;
            margin-top: 6px;
        }

        .bank-info {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 18px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 13px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #94a3b8;
            font-size: 13px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 700;
            text-align: right;
            word-break: break-word;
        }

        .copy-btn {
            border: none;
            background: #eff6ff;
            color: #2563eb;
            padding: 7px 10px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            margin-left: 5px;
        }

        .timer {
            background: #f8fafc;
            text-align: center;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
        }

        .timer-label {
            font-size: 12px;
            color: #94a3b8;
        }

        .countdown {
            font-size: 29px;
            font-weight: 800;
            margin: 8px 0;
            color: #2563eb;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-size: 12px;
        }

        @media(max-width: 400px) {
            .content {
                padding: 17px;
            }

            .amount {
                font-size: 29px;
            }

            .info-row {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <div class="payment-container">

        <div class="header">
            <div class="logo">PAYMENT GATEWAY</div>
            <div class="secure">● SECURE PAYMENT</div>
        </div>

        <div class="content">

            <div class="status">
                <span>● ĐANG CHỜ THANH TOÁN</span>

                <div class="amount">{{ number_format($orderTotalPrice, 0, ',', '.') }} ₫</div>
                <div class="subtitle">Số tiền cần thanh toán</div>
            </div>

            <div class="qr-box">

                <!-- Thay URL bằng QR SePay thực tế -->
                <img id="qrImage" src="{{ $qrUrl }}" alt="QR thanh toán">

                <div class="qr-title">
                    Quét mã QR để thanh toán
                </div>

                <div class="qr-desc">
                    Mở ứng dụng ngân hàng và quét mã QR
                </div>

            </div>

            <div class="bank-info">

                <div class="info-row">
                    <span class="info-label">Ngân hàng</span>
                    <span class="info-value">VietinBank</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Số tài khoản</span>
                    <div>
                        <span class="info-value">0000000001</span>
                        <button class="copy-btn" onclick="copyText('0000000001')">
                            Copy
                        </button>
                    </div>
                </div>

                <div class="info-row">
                    <span class="info-label">Chủ tài khoản</span>
                    <span class="info-value">Tran Xuan P</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nội dung CK</span>
                    <div>
                        <span class="info-value">{{ $orderCode }}</span>
                        <button class="copy-btn" onclick="copyText('{{ $orderCode }}')">
                            Copy
                        </button>
                    </div>
                </div>

            </div>

            <div class="timer">
                <div class="timer-label">
                    Thời gian thanh toán còn lại
                </div>

                <div class="countdown" id="countdown">
                    15:00
                </div>

                <div class="timer-label">
                    Vui lòng hoàn tất trước khi hết thời gian
                </div>
            </div>

        </div>

        <div class="footer">
            🔒 Giao dịch được bảo vệ an toàn
            <br><br>
            © 2026 PAYMENT GATEWAY
        </div>

    </div>

    <script>
        // Copy nội dung
        function copyText(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Đã sao chép: ' + text);
            });
        }

        // Countdown 15 phút
        let time = 10 * 60;

        const countdown = document.getElementById('countdown');

        const timer = setInterval(() => {

            let minutes = Math.floor(time / 60);
            let seconds = time % 60;

            countdown.innerText =
                String(minutes).padStart(2, '0') + ':' +
                String(seconds).padStart(2, '0');

            if (time <= 0) {
                clearInterval(timer);
                countdown.innerText = 'HẾT HẠN';
                return;
            }

            time--;

        }, 1000);
    </script>

    {{-- Ajax Polling - kiểm tra thanh toán mỗi 5s --}}

    <script>
        const checkUrl = @json(route('payment.check', ['orderCode' => $orderCode]));
        const successUrl = @json(route('payment.success', ['orderCode' => $orderCode]));
        console.log(successUrl)
        let isPaid = false;
        let isChecking = false;

        function checkPayment() {

            if (isPaid || isChecking) return;

            isChecking = true;

            fetch(checkUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    cache: 'no-store'
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Request failed');
                    }

                    return response.json();
                })
                .then(data => {
                    if (data.status === 3) {

                        isPaid = true;
                        console.log('123123');
                        window.location.replace(successUrl);
                    }

                })
                .catch(error => {
                    console.log('Lỗi kiểm tra:', error);
                })
                .finally(() => {
                    isChecking = false;
                });
        }

        // Kiểm tra ngay khi mở trang
        checkPayment();

        // Sau đó kiểm tra mỗi 3 giây
        const paymentInterval = setInterval(checkPayment, 3000);
    </script>

</body>

</html>
