<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Kursus</title>
    

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(to bottom,#fff7fb,#f5f7ff,#eef4ff);
            overflow:hidden;
            position:relative;
        }

        body::before{
            content:'';
            position:absolute;
            width:450px;
            height:450px;
            background:#ddd6fe;
            border-radius:50%;
            filter:blur(140px);
            top:-120px;
            left:-120px;
        }

        body::after{
            content:'';
            position:absolute;
            width:450px;
            height:450px;
            background:#fbcfe8;
            border-radius:50%;
            filter:blur(140px);
            bottom:-120px;
            right:-120px;
        }

        .container{
            width:420px;
            background:rgba(255,255,255,0.6);
            backdrop-filter:blur(20px);
            padding:45px;
            border-radius:35px;
            box-shadow:0 20px 50px rgba(0,0,0,0.08);
            position:relative;
            z-index:2;
        }

        .logo{
            text-align:center;
            font-size:35px;
            font-weight:700;
            margin-bottom:10px;
            background:linear-gradient(to right,#7c3aed,#ec4899);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .subtitle{
            text-align:center;
            color:#64748b;
            margin-bottom:35px;
        }

        .input-group{
            margin-bottom:20px;
        }

        .input-group label{
            display:block;
            margin-bottom:10px;
            color:#475569;
            font-weight:500;
        }

        .input-group input{
            width:100%;
            padding:16px;
            border:none;
            border-radius:18px;
            background:white;
            outline:none;
            font-size:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.04);
        }

        .btn{
            width:100%;
            padding:16px;
            border:none;
            border-radius:18px;
            background:linear-gradient(to right,#8b5cf6,#ec4899);
            color:white;
            font-size:16px;
            cursor:pointer;
            margin-top:10px;
            transition:0.3s;
            box-shadow:0 10px 25px rgba(236,72,153,0.2);
        }

        .btn:hover{
            transform:translateY(-4px);
        }

        .bottom-text{
            text-align:center;
            margin-top:25px;
            color:#64748b;
        }

        .bottom-text a{
            text-decoration:none;
            color:#7c3aed;
            font-weight:600;
        }

        .error{
            background:#fee2e2;
            color:#dc2626;
            padding:15px;
            border-radius:15px;
            margin-bottom:20px;
            text-align:center;
        }

    </style>

</head>
<body>

    <div class="container">

        <div class="logo">
            E-Kursus
        </div>

        <p class="subtitle">
            Selamat datang kembali 👋
        </p>

        @if(session('error'))

    <div class="error">
        {{ session('error') }}
    </div>

    @endif

        <form action="/login-proses" method="POST">

            @csrf

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password">
            </div>

            <button type="submit" class="btn">
                Login
            </button>

        </form>

        <div class="bottom-text">
            Belum punya akun?
            <a href="/register">Register</a>
        </div>

    </div>

</body>
</html>