<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký | Web Truyện Trung Quốc</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --nature-green: #6b8e23;
            --soft-bg: #f0f4f0;
            --text-color: #4a5d4a;
            --input-bg: #ffffff;
            --error-red: #721c24;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0eadd 0%, #f0f4f0 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: var(--text-color);
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            width: 100%;
            max-width: 400px;
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-sizing: border-box;
        }

        .leaf-icon {
            text-align: center;
            font-size: 24px;
            margin-bottom: 5px;
            display: block;
            opacity: 0.7;
        }

        h1 {
            text-align: center;
            margin: 0 0 10px;
            font-weight: 500;
            color: var(--nature-green);
            font-size: 24px;
        }

        .header-desc {
            text-align: center;
            font-size: 14px;
            margin-bottom: 25px;
            color: #889688;
        }

        .alert-error {
            background-color: #f8d7da;
            color: var(--error-red);
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-field {
            position: relative;
            margin-bottom: 18px;
        }

        .form-field input {
            width: 100%;
            padding: 14px;
            background-color: var(--input-bg);
            border: 1.5px solid #e0e0e0;
            border-radius: 12px;
            box-sizing: border-box;
            outline: none;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .form-field input:focus {
            border-color: var(--nature-green);
            box-shadow: 0 0 8px rgba(107, 142, 35, 0.1);
        }

        /* Float Label Animation */
        .form-field label {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            pointer-events: none;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .form-field input:focus + label,
        .form-field input:not(:placeholder-shown) + label {
            top: -10px;
            left: 10px;
            background: white;
            padding: 0 5px;
            font-size: 12px;
            color: var(--nature-green);
        }

        .password-reveal {
            position: absolute;
            right: 14px;
            top: 14px;
            background: none;
            border: none;
            color: #aaa;
            cursor: pointer;
        }

        .signin-button {
            width: 100%;
            padding: 14px;
            background-color: var(--nature-green);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .signin-button:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .signup-prompt {
            margin-top: 25px;
            text-align: center;
            font-size: 14px;
            color: #889688;
        }

        .signup-prompt a {
            color: var(--nature-green);
            text-decoration: none;
            font-weight: 600;
        }

        .error-message {
            color: #e74c3c;
            font-size: 11px;
            margin-top: 4px;
            display: block;
            margin-left: 5px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <span class="leaf-icon">🌿</span>
    <h1>Đăng ký</h1>
    <p class="header-desc">Gia nhập thế giới truyện tranh kỳ ảo</p>

    <?php if (!empty($error)): ?>
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="post" id="registerForm" novalidate>
        
        <div class="form-field">
            <input type="text" id="fullname" name="fullname" required placeholder=" " 
                   value="<?= isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : '' ?>">
            <label for="fullname">Tên hiển thị</label>
            <span class="error-message" id="fullnameError"></span>
        </div>

        <div class="form-field">
            <input type="email" id="email" name="email" required placeholder=" "
                   value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
            <label for="email">Địa chỉ Email</label>
            <span class="error-message" id="emailError"></span>
        </div>

        <div class="form-field">
            <input type="password" id="password" name="password" required placeholder=" ">
            <label for="password">Mật khẩu</label>
            <button type="button" class="password-reveal toggle-password">
                <i class="fas fa-eye"></i>
            </button>
            <span class="error-message" id="passwordError"></span>
        </div>

        <div class="form-field">
            <input type="password" id="confirm_password" name="confirm_password" required placeholder=" ">
            <label for="confirm_password">Xác nhận mật khẩu</label>
            <button type="button" class="password-reveal toggle-password">
                <i class="fas fa-eye"></i>
            </button>
            <span class="error-message" id="confirmError"></span>
        </div>

        <button type="submit" class="signin-button">
            <span class="button-text">Tạo tài khoản</span>
        </button>
    </form>

    <div class="signup-prompt">
        <span>Đã có tài khoản? </span>
        <a href="index.php?controller=auth&action=login">
                Đăng nhập ngay
            </a>
    </div>
</div>

<script>
    // Script hỗ trợ ẩn/hiện mật khẩu
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            const icon = this.querySelector('i');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });
</script>

</body>
</html>