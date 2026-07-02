<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Kursus Member</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    display:flex;
    background:#f8faff;
    min-height:100vh;
}

.sidebar{
    width:260px;
    background:rgba(255,255,255,.8);
    backdrop-filter:blur(20px);
    padding:35px 25px;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.logo{
    font-size:32px;
    font-weight:700;
    text-align:center;
    margin-bottom:50px;
    background:linear-gradient(to right,#7c3aed,#ec4899);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.menu a{

    display:block;
    text-decoration:none;
    padding:16px;
    margin-bottom:15px;
    border-radius:18px;
    color:#475569;
    transition:.3s;

}

.menu a:hover{

    background:linear-gradient(to right,#8b5cf6,#ec4899);
    color:white;

}

.main{

    flex:1;
    padding:40px;

}

.welcome{

    margin-bottom:35px;

}

.welcome h1{

    font-size:38px;
    color:#1e293b;

}

.welcome p{

    color:#64748b;
    margin-top:8px;

}

.cards{

    display:flex;
    gap:20px;
    margin-bottom:40px;

}

.info-card{

    width:240px;
    background:white;
    padding:25px;
    border-radius:25px;
    box-shadow:0 15px 35px rgba(0,0,0,.05);

}

.info-card h2{

    font-size:38px;
    color:#8b5cf6;

}

.info-card p{

    color:#64748b;
    margin-top:8px;

}

.course{

    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;

}

.card{

    background:white;
    border-radius:25px;
    padding:25px;
    box-shadow:0 15px 35px rgba(0,0,0,.05);

}

.card h2{

    color:#7c3aed;
    margin-bottom:15px;

}

.info{

    color:#64748b;
    margin-bottom:10px;

}

.desc{

    margin-top:15px;
    color:#475569;
    line-height:28px;

}

.btn{

    display:inline-block;
    padding:12px 25px;
    border:none;
    border-radius:12px;
    background:#8b5cf6;
    color:white;
    cursor:pointer;
    margin-top:20px;

}

.btn:hover{

    background:#7c3aed;

}

.status{

    display:inline-block;
    margin-top:20px;
    background:#dcfce7;
    color:#166534;
    padding:8px 16px;
    border-radius:12px;

}

.search-box{

    display:flex;
    gap:15px;
    margin-bottom:35px;

}

.search-box input{

    flex:1;
    padding:16px 20px;
    border:none;
    outline:none;
    border-radius:15px;
    background:white;
    font-size:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.06);

}

.search-box input::placeholder{

    color:#94a3b8;

}

.btn-search{

    padding:16px 30px;
    border:none;
    border-radius:15px;
    background:linear-gradient(to right,#8b5cf6,#ec4899);
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:.3s;

}

.btn-search:hover{

    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(139,92,246,.3);

}

.btn-delete{

    display:inline-block;
    padding:12px 20px;
    background:#ef4444;
    color:white;
    border-radius:12px;
    text-decoration:none;
    transition:.3s;
    font-weight:500;

}

.btn-delete:hover{

    background:#dc2626;

}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">

E-Kursus

</div>

<div class="menu">

<a href="/member">Dashboard</a>

<a href="/member/course">Lihat Kursus</a>

<a href="/member/mycourse">Kursus Saya</a>

<a href="/logout">Logout</a>

</div>

</div>

<div class="main">

<div class="welcome">

<h1>

Halo, {{ session('name') }} 👋

</h1>

<p>

Selamat datang Anggota E-Kursus

</p>

</div>

@yield('content')

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function hapus(id){

    Swal.fire({

        title:'Berhenti Mengambil Kursus?',

        text:'Apakah Anda yakin ingin berhenti mengikuti kursus ini?',

        icon:'warning',

        showCancelButton:true,

        confirmButtonColor:'#ef4444',

        cancelButtonColor:'#64748b',

        confirmButtonText:'Ya',

        cancelButtonText:'Batal'

    }).then((result)=>{

        if(result.isConfirmed){

            window.location="/member/course/delete/"+id;

        }

    });

}

function ambilKursus(id){

    Swal.fire({

        title:'Ambil Kursus?',

        text:'Apakah Anda yakin ingin mengambil kursus ini?',

        icon:'question',

        showCancelButton:true,

        confirmButtonColor:'#8b5cf6',

        cancelButtonColor:'#64748b',

        confirmButtonText:'Ya, Ambil',

        cancelButtonText:'Batal'

    }).then((result)=>{

        if(result.isConfirmed){

            document.getElementById('form-'+id).submit();

        }

    });

}

</script>
</body>

</html>