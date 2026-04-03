<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <style>
        *{
            box-sizing: border-box;
        }

        body{
            margin: 0;
            background: #f3f3f3;
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
        }

        .container{
            width: 760px;
            margin: 70px auto 0 auto;
        }

        h1{
            font-size: 54px;
            font-weight: 600;
            margin: 0 0 35px 160px;
            color: #1f1f1f;
        }

        .form-row{
            display: flex;
            align-items: center;
            margin-bottom: 28px;
        }

        .form-row label{
            width: 160px;
            font-size: 22px;
            color: #222;
        }

        .form-row input{
            width: 340px;
            height: 56px;
            border: 1px solid #d8d8d8;
            border-radius: 8px;
            background: #fff;
            padding: 12px 14px;
            font-size: 20px;
            outline: none;
        }

        .action-row{
            margin-left: 160px;
            display: flex;
            align-items: flex-start;
            gap: 70px;
            margin-top: 8px;
        }

        .btn-register{
            background: #18864b;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 13px 28px;
            font-size: 18px;
            cursor: pointer;
        }

        .login-link{
            color: #1768ff;
            font-size: 18px;
            line-height: 1.6;
            text-decoration: underline;
            margin-top: 2px;
        }

        .message{
            margin-left: 160px;
            margin-top: 20px;
            font-size: 18px;
            color: #444;
        }

        .error{
            margin-left: 160px;
            margin-top: 20px;
            font-size: 18px;
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registration</h1>

        <form action="/register" method="POST">
            @csrf

            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>

            <div class="form-row">
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name') }}">
            </div>

            <div class="form-row">
                <label>Password</label>
                <input type="password" name="password">
            </div>

            <div class="action-row">
                <button type="submit" class="btn-register">Register</button>
                <a href="/login" class="login-link">Sudah punya<br>akun? Login</a>
            </div>

            @if(session('success'))
                <div class="message">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif
        </form>
    </div>
</body>
</html>