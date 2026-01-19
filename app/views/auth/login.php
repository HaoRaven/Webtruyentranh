<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Manhua Nature</title>
    <style>
        :root {
            --nature-green: #6b8e23; /* Xanh lá dịu */
            --soft-bg: #f0f4f0;      /* Nền xám xanh nhạt */
            --text-color: #4a5d4a;   /* Chữ xanh đậm trầm */
            --input-bg: #ffffff;
            --accent: #a3b18a;       /* Màu lá khô hài hòa */
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--soft-bg);
            /* Hiệu ứng gradient nhẹ như màu sương sớm */
            background: linear-gradient(135deg, #e0eadd 0%, #f0f4f0 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: var(--text-color);
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            width: 100%;
            max-width: 380px;
            padding: 40px;
            border-radius: 20px; /* Bo góc tròn mềm mại */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 500;
            color: var(--nature-green);
            letter-spacing: 1px;
        }

        .error-msg {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
            border-left: 4px solid #f5c6cb;
        }

        .form-group {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 14px;
            background-color: var(--input-bg);
            border: 1.5px solid #e0e0e0;
            border-radius: 12px;
            box-sizing: border-box;
            outline: none;
            transition: all 0.3s ease;
            color: var(--text-color);
        }

        input:focus {
            border-color: var(--nature-green);
            box-shadow: 0 0 8px rgba(107, 142, 35, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: var(--nature-green);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s, transform 0.2s;
        }

        button:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 14px;
            color: #889688;
        }

        .footer a {
            color: var(--nature-green);
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Trang trí một chút họa tiết lá cây đơn giản */
        .leaf-icon {
            text-align: center;
            font-size: 24px;
            margin-bottom: 10px;
            display: block;
            opacity: 0.6;
        }
    </style>
</head>
<body>

<div class="login-card">
    <span class="leaf-icon">🌿</span>
    <h2>Chào mừng trở lại</h2>

    <?php if (!empty($error)): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="/Webtruyentranh/index.php?controller=auth&action=login">
        <div class="form-group">
            <input type="text" name="login" placeholder="Email hoặc tên đăng nhập" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Mật khẩu" required>
        </div>

        <button type="submit">Vào thư viện</button>
    </form>

    <div class="footer">
        <p>Mới đến đây? 
            
            <a href="index.php?controller=auth&action=register">
                Đăng ký ngay
            </a>

        <p><a href="#">Quên mật khẩu?</a></p>
    </div>
</div>

</body>
</html>