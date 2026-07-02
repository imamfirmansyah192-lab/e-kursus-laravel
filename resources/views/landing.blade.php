<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Kursus</title>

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
            background:#f8faff;
            overflow-x:hidden;
            color:#1e293b;
        }

        html{
            scroll-behavior:smooth;
        }

        nav{
            width:100%;
            padding:20px 90px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:fixed;
            top:0;
            z-index:999;
            backdrop-filter:blur(14px);
            background:rgba(255,255,255,0.6);
            border-bottom:1px solid rgba(255,255,255,0.5);
        }

        .logo{
            font-size:32px;
            font-weight:700;
            background:linear-gradient(to right,#7c3aed,#ec4899);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .nav-right{
            display:flex;
            gap:15px;
        }

        nav a{
            text-decoration:none;
            padding:12px 28px;
            border-radius:40px;
            color:white;
            font-weight:500;
            transition:0.3s;
            background:linear-gradient(to right,#8b5cf6,#ec4899);
            box-shadow:0 10px 25px rgba(236,72,153,0.18);
        }

        nav a:hover{
            transform:translateY(-4px);
        }

        .hero{
            min-height:100vh;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:140px 90px 80px;
            position:relative;
            overflow:hidden;
        }

        .hero::before{
            content:'';
            position:absolute;
            width:500px;
            height:500px;
            background:#ddd6fe;
            border-radius:50%;
            filter:blur(140px);
            top:-120px;
            left:-180px;
            opacity:0.8;
        }

        .hero::after{
            content:'';
            position:absolute;
            width:450px;
            height:450px;
            background:#fbcfe8;
            border-radius:50%;
            filter:blur(140px);
            bottom:-100px;
            right:-140px;
            opacity:0.8;
        }

        .hero-left{
            width:50%;
            z-index:2;
        }

        .badge{
            display:inline-block;
            padding:10px 18px;
            border-radius:30px;
            background:white;
            color:#7c3aed;
            margin-bottom:25px;
            font-size:14px;
            box-shadow:0 10px 25px rgba(0,0,0,0.05);
        }

        .hero-left h1{
            font-size:72px;
            line-height:90px;
            margin-bottom:25px;
        }

        .hero-left span{
            background:linear-gradient(to right,#7c3aed,#ec4899);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .hero-left p{
            font-size:19px;
            color:#64748b;
            line-height:34px;
            margin-bottom:40px;
            width:90%;
        }

        .hero-btn{
            display:flex;
            gap:18px;
        }

        .btn1{
            padding:16px 35px;
            border:none;
            border-radius:40px;
            background:linear-gradient(to right,#8b5cf6,#ec4899);
            color:white;
            font-size:16px;
            cursor:pointer;
            box-shadow:0 10px 25px rgba(139,92,246,0.2);
            transition:0.3s;
        }

        .btn2{
            padding:16px 35px;
            border:none;
            border-radius:40px;
            background:white;
            color:#7c3aed;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
            box-shadow:0 10px 25px rgba(0,0,0,0.05);
        }

        .btn1:hover,
        .btn2:hover{
            transform:translateY(-5px);
        }

        .hero-right{
            width:42%;
            z-index:2;
            position:relative;
        }

        .dashboard{
            background:rgba(255,255,255,0.6);
            backdrop-filter:blur(18px);
            padding:30px;
            border-radius:35px;
            box-shadow:0 20px 50px rgba(0,0,0,0.08);
        }

        .dashboard-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
        }

        .dots{
            display:flex;
            gap:8px;
        }

        .dot{
            width:13px;
            height:13px;
            border-radius:50%;
        }

        .dot:nth-child(1){ background:#fb7185; }
        .dot:nth-child(2){ background:#facc15; }
        .dot:nth-child(3){ background:#4ade80; }

        .course-grid{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:18px;
        }

        .mini-card{
            background:white;
            padding:22px;
            border-radius:22px;
            box-shadow:0 10px 25px rgba(0,0,0,0.04);
            transition:0.3s;
        }

        .mini-card:hover{
            transform:translateY(-7px);
        }

        .mini-card h3{
            color:#7c3aed;
            margin-bottom:10px;
        }

        .mini-card p{
            color:#64748b;
            font-size:14px;
            line-height:24px;
        }

        .stats{
            display:flex;
            gap:18px;
            margin-top:25px;
        }

        .stat-box{
            flex:1;
            background:white;
            padding:20px;
            border-radius:20px;
            text-align:center;
            box-shadow:0 10px 20px rgba(0,0,0,0.04);
        }

        .stat-box h2{
            font-size:30px;
            color:#7c3aed;
            margin-bottom:5px;
        }

        .stat-box p{
            color:#64748b;
        }

        .section{
            padding:120px 90px;
        }

        .title{
            text-align:center;
            font-size:52px;
            margin-bottom:15px;
        }

        .subtitle{
            text-align:center;
            color:#64748b;
            margin-bottom:70px;
            font-size:18px;
        }

        .card-container{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:35px;
        }

        .card{
            background:rgba(255,255,255,0.7);
            backdrop-filter:blur(15px);
            padding:35px;
            border-radius:30px;
            transition:0.4s;
            cursor:pointer;
            box-shadow:0 15px 35px rgba(0,0,0,0.05);
        }

        .card:hover{
            transform:translateY(-12px);
        }

        .card h3{
            margin-bottom:18px;
            font-size:26px;
            color:#7c3aed;
        }

        .card p{
            color:#64748b;
            line-height:30px;
        }

        footer{
            text-align:center;
            padding:40px;
            color:#64748b;
        }

        @media(max-width:1000px){

            nav{
                padding:20px 30px;
            }

            .hero{
                flex-direction:column;
                padding:140px 30px 80px;
                gap:60px;
            }

            .hero-left,
            .hero-right{
                width:100%;
            }

            .hero-left h1{
                font-size:50px;
                line-height:65px;
            }

            .section{
                padding:100px 30px;
            }

            .search-box{

    display:flex;
    gap:15px;
    margin-bottom:30px;

}

.search-box input{

    flex:1;
    padding:15px;
    border:none;
    border-radius:15px;
    background:white;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
    outline:none;

}

.btn-search{

    padding:15px 25px;
    border:none;
    border-radius:15px;
    background:#8b5cf6;
    color:white;
    cursor:pointer;

}

.btn-search:hover{

    background:#7c3aed;

}

        }

    </style>

</head>
<body>

    <nav>

        <div class="logo">
            E-Kursus
        </div>

        <div class="nav-right">
            <a href="/login">Login</a>
            <a href="/register">Register</a>
        </div>

    </nav>

    <section class="hero">

        <div class="hero-left">

            <div class="badge">
                ✨ Platform Belajar Online Modern
            </div>

            <h1>
                Upgrade Skill <br>
                Jadi <span>Lebih Mudah</span>
            </h1>

            <p>
                Belajar web development, UI/UX design, dan programming
                bersama mentor profesional dengan tampilan belajar
                modern dan interaktif.
            </p>

        </div>

        <div class="hero-right">

            <div class="dashboard">

                <div class="dashboard-header">

                    <div class="dots">
                        <div class="dot"></div>
                        <div class="dot"></div>
                        <div class="dot"></div>
                    </div>

                    <p>Dashboard Learning</p>

                </div>

                <div class="course-grid">

                    <div class="mini-card">
                        <h3>Laravel</h3>
                        <p>Belajar framework modern untuk website.</p>
                    </div>

                    <div class="mini-card">
                        <h3>UI/UX</h3>
                        <p>Design aesthetic dan user friendly.</p>
                    </div>

                    <div class="mini-card">
                        <h3>Python</h3>
                        <p>Belajar coding dari dasar sampai mahir.</p>
                    </div>

                    <div class="mini-card">
                        <h3>Mentor</h3>
                        <p>Dibimbing mentor profesional berpengalaman.</p>
                    </div>

                </div>

                <div class="stats">

                    <div class="stat-box">
                        <h2>{{ $anggota }}</h2>
                        <p>Anggota</p>
                    </div>

                    <div class="stat-box">
                        <h2>{{ $course }}</h2>
                        <p>Kursus</p>
                    </div>

                    <div class="stat-box">
                        <h2>{{ $mentor }}</h2>
                        <p>Mentor</p>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="section">

        <h1 class="title">Kursus Populer</h1>

        <p class="subtitle">
            Pilihan kelas terbaik untuk meningkatkan kemampuanmu.
        </p>

        <div class="card-container">

    @foreach($popularCourse as $item)

    <div class="card">

        <h3>{{ $item->title }}</h3>

        <p>
            {{ $item->description }}
        </p>

    </div>

    @endforeach

</div>

    </section>

    <section class="section">

        <h1 class="title">Mentor Profesional</h1>

        <p class="subtitle">
            Dibimbing langsung oleh mentor berpengalaman.
        </p>

        <div class="card-container">

    @foreach($professionalMentor as $item)

    <div class="card">

        <h3>{{ $item->name }}</h3>

        <p>
            {{ $item->job }}
        </p>

    </div>

    @endforeach

</div>

    </section>

    <footer>
        © 2026 E-Kursus • Modern Learning Platform
    </footer>

</body>
</html>
