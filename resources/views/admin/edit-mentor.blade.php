<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mentor</title>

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
            background:#f8faff;
            overflow:hidden;
            position:relative;
        }

        body::before{
            content:'';
            position:absolute;
            width:400px;
            height:400px;
            background:#ddd6fe;
            border-radius:50%;
            filter:blur(130px);
            top:-100px;
            left:-100px;
            opacity:0.7;
        }

        body::after{
            content:'';
            position:absolute;
            width:400px;
            height:400px;
            background:#fbcfe8;
            border-radius:50%;
            filter:blur(130px);
            bottom:-100px;
            right:-100px;
            opacity:0.7;
        }

        .card{
            width:500px;
            background:rgba(255,255,255,0.65);
            backdrop-filter:blur(18px);
            padding:40px;
            border-radius:35px;
            box-shadow:0 20px 45px rgba(0,0,0,0.08);
            position:relative;
            z-index:2;
        }

        .title{
            font-size:38px;
            margin-bottom:10px;
            color:#1e293b;
        }

        .subtitle{
            color:#64748b;
            margin-bottom:35px;
        }

        .input-group{
            margin-bottom:22px;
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
            box-shadow:0 5px 15px rgba(0,0,0,0.04);
        }

        .btn{
            width:100%;
            padding:16px;
            border:none;
            border-radius:18px;
            background:linear-gradient(to right,#8b5cf6,#ec4899);
            color:white;
            cursor:pointer;
            font-size:16px;
            transition:0.3s;
            box-shadow:0 10px 25px rgba(236,72,153,0.2);
        }

        .btn:hover{
            transform:translateY(-4px);
        }

    </style>

</head>
<body>

    <div class="card">

        <h1 class="title">
            Edit Mentor
        </h1>

        <p class="subtitle">
            Update data mentor ✨
        </p>

        <form action="/mentor/update/{{ $mentor->id }}" method="POST">

            @csrf

            <div class="input-group">

                <label>Nama Mentor</label>

                <input type="text"
                       name="name"
                       value="{{ $mentor->name }}">

            </div>

            <div class="input-group">

                <label>Pekerjaan</label>

                <input type="text"
                       name="job"
                       value="{{ $mentor->job }}">

            </div>

            <button type="submit" class="btn">
                Update Mentor
            </button>

        </form>

    </div>

</body>
</html>