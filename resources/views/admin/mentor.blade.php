<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mentor</title>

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
            background:#f1f5f9;
            outline:none;
        }

        .btn{
            padding:15px 30px;
            border:none;
            border-radius:18px;
            background:linear-gradient(to right,#8b5cf6,#ec4899);
            color:white;
            cursor:pointer;
            font-size:15px;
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

        .action a{
            text-decoration:none;
            margin-right:10px;
            font-weight:500;
        }

.action{
    display:flex;
    gap:10px;
}

.edit,
.delete{
    display:inline-block;
    padding:8px 18px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    font-size:14px;
    font-weight:500;
    transition:.3s;
}

.edit{
    background:#8b5cf6;
}

.edit:hover{
    background:#7c3aed;
}

.delete{
    background:#ef4444;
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
            Data Mentor
        </h1>

        <div class="card">

            <form action="/mentor/store" method="POST">

                @csrf

                <div class="input-group">

                    <label>Nama Mentor</label>

                    <input type="text" name="name">

                </div>

                <div class="input-group">

                    <label>Pekerjaan</label>

                    <input type="text" name="job">

                </div>

                <button type="submit" class="btn">
                    Tambah Mentor
                </button>

            </form>

        </div>

        <div class="card">

            <table>

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Pekerjaan</th>
                    <th>Aksi</th>
                </tr>

                @foreach($mentor as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->name }}</td>

                    <td>{{ $item->job }}</td>

<td>

    <div class="action">

        <a href="/mentor/edit/{{ $item->id }}"
           class="edit">
            Edit
        </a>

<a href="#"
   class="delete"
   onclick="hapusMentor({{ $item->id }})">

    Hapus

</a>

    </div>

</td>

                    </td>

                </tr>

                @endforeach

            </table>

        </div>

    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

function hapusMentor(id){

Swal.fire({

title:'Hapus Mentor?',

text:'Data yang sudah dihapus tidak dapat dikembalikan.',

icon:'warning',

showCancelButton:true,

confirmButtonText:'Ya, Hapus',

cancelButtonText:'Batal',

confirmButtonColor:'#ef4444',

cancelButtonColor:'#64748b'

}).then((result)=>{

if(result.isConfirmed){

window.location="/mentor/delete/"+id;

}

})

}

</script>
</body>
</html>