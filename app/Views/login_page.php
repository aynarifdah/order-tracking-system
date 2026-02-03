<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Order Tracking</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            min-height: 100vh;
            background: #f5f7fb;
            display: flex;
            flex-direction: column;
        }

        .page-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 620px; /* 🔥 Diperlebar */
            background: #fff;
            border-radius: 16px;
            padding: 45px 50px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.12);
        }

        .login-wrapper h2 {
            text-align: center;
            margin-bottom: 8px;
            color: #111827;
            font-weight: 600;
        }

        .login-wrapper p {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
            display: block;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            transition: 0.2s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
        }

        .actions {
            margin-top: 35px;
            display: flex;
            gap: 15px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border-radius: 10px;
            border: none;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .btn-login {
            background: #4f46e5;
            color: #fff;
        }

        .btn-login:hover {
            background: #4338ca;
        }

        .btn-back {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-back:hover {
            background: #d1d5db;
        }

        footer {
            background-color: #111827;
            color: #e5e7eb;
            text-align: center;
            padding: 14px 10px;
            font-size: 13px;
        }

        @media (max-width: 640px) {
            .login-wrapper {
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body>

    <div class="page-wrapper">
        <div class="login-wrapper">
            <h2>Welcome Back 👋</h2>
            <p>Login to manage order tracking system</p>

            <form method="post" action="<?= site_url('login') ?>">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-login">Login</button>
                    <button type="button" class="btn btn-back" onclick="history.back()">Back</button>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; <?= date('Y') ?> Kanara Foundation · CodeIgniter 4</p>
    </footer>

</body>
</html>
