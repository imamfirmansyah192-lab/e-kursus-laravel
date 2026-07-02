<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Anggota</title>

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

    background:#f8faff;
    padding:40px;

}

.container{

    max-width:700px;
    margin:auto;

}

.card{

    background:white;
    padding:35px;
    border-radius:25px;
    box-shadow:0 15px 35px rgba(0,0,0,.05);

}

h1{

    margin-bottom:30px;
    color:#1e293b;

}

.input-group{

    margin-bottom:20px;

}

.input-group label{

    display:block;
    margin-bottom:10px;
    font-weight:500;

}

.input-group input{

    width:100%;
    padding:15px;
    border:none;
    border-radius:15px;
    background:#f1f5f9;
    outline:none;

}

.btn{

    width:100%;
    padding:15px;
    border:none;
    border-radius:15px;
    background:linear-gradient(to right,#8b5cf6,#ec4899);
    color:white;
    cursor:pointer;

}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h1>Edit Anggota</h1>

<form action="/anggota/update/{{ $anggota->id }}" method="POST">

@csrf

<div class="input-group">

<label>Nama</label>

<input
type="text"
name="name"
value="{{ $anggota->name }}">

</div>

<div class="input-group">

<label>Username</label>

<input
type="text"
name="username"
value="{{ $anggota->username }}">

</div>

<div class="input-group">

<label>Password Baru</label>

<input
type="password"
name="password"
placeholder="Kosongkan jika tidak diubah">

</div>

<button class="btn">

Update Anggota

</button>

</form>

</div>

</div>

</body>
</html>