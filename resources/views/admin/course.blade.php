<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Course</title>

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
        }

        .title{
            font-size:40px;
            margin-bottom:30px;
            color:#1e293b;
        }

        .card{
            background:rgba(255,255,255,0.7);
            backdrop-filter:blur(15px);
            padding:30px;
            border-radius:30px;
            box-shadow:0 15px 35px rgba(0,0,0,0.05);
            margin-bottom:40px;
        }

        input,
        textarea,
        select{
            width:100%;
            padding:16px;
            border:none;
            border-radius:18px;
            background:#f1f5f9;
            margin-bottom:20px;
            outline:none;
        }

        textarea{
            resize:none;
            height:120px;
        }

        select{
    width:100%;
    padding:16px;
    border:none;
    border-radius:18px;
    background:#f1f5f9;
    margin-bottom:20px;
    outline:none;
}

        .btn{
            padding:15px 30px;
            border:none;
            border-radius:18px;
            background:linear-gradient(to right,#8b5cf6,#ec4899);
            color:white;
            cursor:pointer;
            transition:0.3s;
        }

        .btn:hover{
            transform:translateY(-3px);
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
            border-bottom:1px solid #e2e8f0;
            color:#64748b;
        }

.delete{
    display:inline-block;
    padding:8px 18px;
    background:#ef4444;
    color:white;
    text-decoration:none;
    border-radius:10px;
    transition:.3s;
    font-size:14px;
}

.delete:hover{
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

            <a href="/admin">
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

        <h1 class="title">
            Data Kursus
        </h1>

        <div class="card">

            <form action="/course/store" method="POST">

                @csrf

                <select name="mentor_id">

                    <option>
                        Pilih Mentor
                    </option>

                    @foreach($mentor as $item)

                    <option value="{{ $item->id }}">
                        {{ $item->name }}
                    </option>

                    @endforeach

                </select>

                <input type="text"
                       name="title"
                       placeholder="Nama Kursus">

                <textarea name="description"
                          placeholder="Deskripsi Kursus"></textarea>

                          <label>Hari</label>

<select name="day">

    <option value="Senin">Senin</option>
    <option value="Selasa">Selasa</option>
    <option value="Rabu">Rabu</option>
    <option value="Kamis">Kamis</option>
    <option value="Jumat">Jumat</option>
    <option value="Sabtu">Sabtu</option>
    <option value="Minggu">Minggu</option>

</select>

<label>Jam Mulai</label>

<input type="time" name="start_time">

<label>Jam Selesai</label>

<input type="time" name="end_time">

                <button type="submit" class="btn">
                    Tambah Kursus
                </button>

            </form>

        </div>

        <div class="card">

            <table>

<tr>
    <th>No</th>
    <th>Kursus</th>
    <th>Mentor</th>
    <th>Hari</th>
    <th>Jam</th>
    <th>Deskripsi</th>
    <th>Aksi</th>
</tr>

                @foreach($course as $item)

<tr>

    <td>{{ $loop->iteration }}</td>

    <td>{{ $item->title }}</td>

    <td>{{ $item->mentor->name }}</td>

    <td>{{ $item->day }}</td>

    <td>
        {{ substr($item->start_time,0,5) }}
        -
        {{ substr($item->end_time,0,5) }}
    </td>

    <td>{{ $item->description }}</td>

    <td>

<a href="#"
   class="delete"
   onclick="hapusCourse({{ $item->id }})">

    Hapus

</a>
    </td>

</tr>

                    </td>

                </tr>

                @endforeach

            </table>

        </div>

    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

function hapusCourse(id){

Swal.fire({

title:'Hapus Kursus?',

text:'Data yang sudah dihapus tidak dapat dikembalikan.',

icon:'warning',

showCancelButton:true,

confirmButtonText:'Ya, Hapus',

cancelButtonText:'Batal',

confirmButtonColor:'#ef4444',

cancelButtonColor:'#64748b'

}).then((result)=>{

if(result.isConfirmed){

window.location="/course/delete/"+id;

}

})

}

</script>
</body>
</html>