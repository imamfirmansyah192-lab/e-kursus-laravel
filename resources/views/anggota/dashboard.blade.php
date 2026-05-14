<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Member</title>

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
            display:flex;
            background:#f8faff;
            min-height:100vh;
        }

        .sidebar{
            width:260px;
            background:rgba(255,255,255,0.7);
            backdrop-filter:blur(20px);
            padding:35px 25px;
            border-right:1px solid rgba(255,255,255,0.5);
        }

        .logo{
            font-size:32px;
            font-weight:700;
            margin-bottom:50px;
            text-align:center;
            background:linear-gradient(to right,#7c3aed,#ec4899);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .menu a{
            display:block;
            text-decoration:none;
            padding:16px 20px;
            margin-bottom:15px;
            border-radius:18px;
            color:#475569;
            transition:0.3s;
            font-weight:500;
        }

        .menu a:hover{
            background:linear-gradient(to right,#8b5cf6,#ec4899);
            color:white;
        }

        .main{
            flex:1;
            padding:40px;
        }

        .title{
            font-size:38px;
            margin-bottom:10px;
            color:#1e293b;
        }

        .subtitle{
            color:#64748b;
            margin-bottom:40px;
        }

        .courses{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:25px;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:30px;
            box-shadow:0 15px 35px rgba(0,0,0,0.05);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-8px);
        }

        .card h2{
            margin-bottom:15px;
            color:#7c3aed;
        }

        .mentor{
            color:#ec4899;
            font-weight:600;
            margin-bottom:15px;
        }

        .desc{
            color:#64748b;
            line-height:1.7;
        }

        .cards{
    display:flex;
    gap:20px;
    margin-bottom:40px;
    }

.info-card{
    width:250px;
    background:white;
    padding:30px;
    border-radius:30px;
    box-shadow:0 15px 35px rgba(0,0,0,0.05);
}

.info-card h2{
    font-size:40px;
    color:#7c3aed;
    margin-bottom:10px;
}

.info-card p{
    color:#64748b;
}

    </style>

</head>
<body>

    <div class="sidebar">

        <div class="logo">
            E-Kursus
        </div>

        <div class="menu">

            <a href="/member">
                Dashboard
            </a>

            <a href="/logout">
                Logout
            </a>

        </div>

    </div>

    <div class="main">

        <h1 class="title">
            Halo {{ session('name') }} 👋
        </h1>

        <p class="subtitle">
            Selamat datang di dashboard member E-Kursus
        </p>

        <div class="cards">

    <div class="info-card">

        <h2>{{ $mentor }}</h2>

        <p>Mentor Aktif</p>

    </div>

    <div class="info-card">

        <h2>{{ $totalCourse }}</h2>

        <p>Total Kursus</p>

    </div>

</div>

        <div class="courses">

            @foreach($course as $item)

            <div class="card">

                <h2>
                    {{ $item->title }}
                </h2>

                <div class="mentor">
                    Mentor : {{ $item->mentor->name }}
                </div>

                <div class="desc">
                    {{ $item->description }}
                </div>

            </div>

            @endforeach

        </div>

    </div>

</body>
</html>