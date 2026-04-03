<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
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
            width: 900px;
            margin: 120px auto 0 auto;
        }

        h1{
            font-size: 62px;
            font-weight: 600;
            margin: 0 0 25px 0;
            color: #1f1f1f;
        }

        .btn-logout{
            display: inline-block;
            background: #1468ff;
            color: #fff;
            text-decoration: none;
            padding: 14px 26px;
            border-radius: 8px;
            font-size: 18px;
        }

        @media (max-width: 900px){
            .container{
                width: 92%;
                margin-top: 60px;
            }

            h1{
                font-size: 42px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Selamat datang, {{ $user->name }}</h1>
        <a href="/logout" class="btn-logout">Logout</a>
    </div>
</body>
</html>