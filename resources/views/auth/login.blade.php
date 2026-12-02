<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0875c9">
    <title>Đăng nhập - digiTal</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        html {
            -webkit-text-size-adjust: 100%;
        }

        body {
            min-height: 100vh;
            background: #f5f8fc;
            color: #17233b;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: calc(20px + env(safe-area-inset-top, 0px)) 16px calc(20px + env(safe-area-inset-bottom, 0px));
        }

        .box {
            width: 100%;
            max-width: 420px;
        }

        .logo {
            color: #0875c9;
            font-size: 40px;
            font-weight: 800;
            letter-spacing: -1px;
            text-align: center;
        }

        .logo small {
            display: block;
            font-size: 12px;
            letter-spacing: 0;
            margin-top: -2px;
        }

        .card {
            background: #fff;
            border: 1px solid #e0e8f1;
            border-radius: 21px;
            padding: 26px 20px;
            margin-top: 24px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .04);
        }

        .card h1 {
            font-size: 22px;
            margin-bottom: 18px;
        }

        .field {
            margin-bottom: 16px;
        }

        .field label {
            display: block;
            font-weight: 700;
            font-size: 14px;
            color: #475569;
            margin-bottom: 7px;
        }

        .field input[type="text"],
        .field input[type="password"] {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 14px;
            font-size: 16px;
            background: #fff;
            color: #17233b;
        }

        .field input.invalid {
            border-color: #dc2626;
            background: #fff7f7;
        }

        .err {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #475569;
            margin-bottom: 18px;
        }

        .remember input {
            width: 18px;
            height: 18px;
        }

        button {
            width: 100%;
            border: 0;
            cursor: pointer;
            background: linear-gradient(110deg, #064b78, #0876bd);
            color: #fff;
            padding: 16px;
            border-radius: 14px;
            font-size: 17px;
            font-weight: 700;
            touch-action: manipulation;
        }
    </style>
</head>

<body>
    <div class="box">
        <div class="logo">
            digiTal
            <small>Dịch Vụ Số Hóa</small>
        </div>

        <form class="card" method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <h1>Đăng nhập</h1>

            <div class="field">
                <label for="login">Email hoặc số điện thoại</label>
                <input type="text" id="login" name="login" value="{{ old('login') }}"
                    class="{{ $errors->has('login') ? 'invalid' : '' }}" autocomplete="username" autocapitalize="none"
                    autofocus>
                @error('login')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password"
                    class="{{ $errors->has('password') ? 'invalid' : '' }}" autocomplete="current-password">
                @error('password')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ghi nhớ đăng nhập
            </label>

            <button type="submit">Đăng nhập</button>
        </form>
    </div>
</body>

</html>