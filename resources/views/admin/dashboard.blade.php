<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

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
            overflow-x:hidden;
        }

        .sidebar{
            width:260px;
            background:rgba(255,255,255,0.7);
            backdrop-filter:blur(20px);
            padding:35px 25px;
            border-right:1px solid rgba(255,255,255,0.5);
            box-shadow:0 10px 30px rgba(0,0,0,0.04);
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
            transform:translateX(5px);
        }

        .main{
            flex:1;
            padding:40px;
            position:relative;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:40px;
        }

        .topbar h1{
            font-size:38px;
            color:#1e293b;
        }

        .profile{
            background:white;
            padding:12px 25px;
            border-radius:18px;
            box-shadow:0 5px 15px rgba(0,0,0,0.04);
            color:#64748b;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;
            margin-bottom:40px;
        }

        .card{
            background:rgba(255,255,255,0.7);
            backdrop-filter:blur(15px);
            padding:30px;
            border-radius:28px;
            box-shadow:0 15px 35px rgba(0,0,0,0.05);
            transition:0.3s;
            position:relative;
            overflow:hidden;
        }

        .card:hover{
            transform:translateY(-10px);
        }

        .card::before{
            content:'';
            position:absolute;
            width:180px;
            height:180px;
            background:#ddd6fe;
            border-radius:50%;
            top:-70px;
            right:-70px;
            opacity:0.5;
        }

        .card h2{
            font-size:40px;
            margin-bottom:10px;
            color:#7c3aed;
            position:relative;
            z-index:2;
        }

        .card p{
            color:#64748b;
            position:relative;
            z-index:2;
        }

        .content-box{
            background:rgba(255,255,255,0.7);
            backdrop-filter:blur(15px);
            padding:35px;
            border-radius:30px;
            box-shadow:0 15px 35px rgba(0,0,0,0.05);
        }

        .content-box h2{
            margin-bottom:20px;
            color:#1e293b;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#f1f5f9;
            padding:18px;
            text-align:left;
            color:#475569;
        }

        table td{
            padding:18px;
            color:#64748b;
            border-bottom:1px solid #e2e8f0;
        }

        .status{
            background:#dcfce7;
            color:#166534;
            padding:8px 14px;
            border-radius:30px;
            font-size:13px;
            display:inline-block;
        }

    </style>

</head>
<body>

    <div class="sidebar">

        <div class="logo">
            E-Kursus
        </div>

        <div class="menu">

            <a href="">
                Dashboard
            </a>

            <a href="/course">
                Data Kursus
            </a>

            <a href="/mentor">
                Data Mentor
            </a>

            <a href="/anggota">
                Data Anggota
            </a>

            <a href="/">
                Logout
            </a>

        </div>

    </div>

    <div class="main">

        <div class="topbar">

            <h1>
                Dashboard Admin
            </h1>

            <div class="profile">
                👋 {{ session('name') }}
            </div>

        </div>

        <div class="cards">

            <div class="card">
                <h2>{{ $course }}</h2>
                <p>Total Kursus</p>
            </div>

            <div class="card">
                <h2>{{ $mentor }}</h2>
                <p>Total Mentor</p>
            </div>

            <div class="card">
                <h2>{{ $student }}</h2>
                <p>Total Anggota</p>
            </div>

        </div>

        <div class="content-box">

            <h2>
                Kursus Terbaru
            </h2>

            <table>

@foreach($courses as $item)

<tr>

    <td>{{ $item->title }}</td>

    <td>{{ $item->mentor->name }}</td>

    <td>
        <span class="status">
            Aktif
        </span>
    </td>

</tr>

@endforeach

            </table>

        </div>

    </div>

</body>
</html>