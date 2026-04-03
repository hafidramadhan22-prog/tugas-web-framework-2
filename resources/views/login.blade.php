<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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

        .btn-login{
            background: #18864b;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 13px 28px;
            font-size: 18px;
            cursor: pointer;
        }

        .register-link{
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

        @media (max-width: 900px){
            .container{
                width: 92%;
                margin-top: 40px;
            }

            h1{
                margin-left: 0;
                font-size: 42px;
            }

            .form-row{
                flex-direction: column;
                align-items: flex-start;
            }

            .form-row label{
                width: 100%;
                margin-bottom: 8px;
            }

            .form-row input{
                width: 100%;
            }

            .action-row,
            .message{
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>

        <form action="/auth" method="POST">
            @csrf

            <div class="form-row">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>

            <div class="form-row">
                <label>Password</label>
                <input type="password" name="password">
            </div>

            <div class="action-row">
                <button type="submit" class="btn-login">Login</button>
                <a href="/registration" class="register-link">Belum punya<br>akun? Register</a>
            </div>

            @if(session('error'))
                <div class="message">{{ session('error') }}</div>
            @endif
        </form>
    </div>
</body>
</html>