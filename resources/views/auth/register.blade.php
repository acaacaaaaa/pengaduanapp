<!DOCTYPE html>
<html>
<head>
    <title>Register - Sistem Pengaduan Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body{
            margin:0;
            font-family: 'Poppins', sans-serif;
            background: url('{{ asset("2.png") }}') no-repeat center center/cover;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .overlay{
            background: rgba(0,0,0,0.6);
            width:100%;
            height:100%;
            position:absolute;
        }

        .container{
            position:relative;
            background: rgba(255,255,255,0.95);
            width:400px;
            padding:40px;
            border-radius:20px;
            box-shadow:0 15px 40px rgba(0,0,0,0.5);
            text-align:center;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn{
            from{opacity:0; transform:translateY(-20px);}
            to{opacity:1; transform:translateY(0);}
        }

        .logo{
            width:100px;
            margin-bottom:15px;
        }

        h2{
            color:#003366;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:12px;
            margin:8px 0;
            border-radius:10px;
            border:1px solid #ccc;
        }

        button{
            width:100%;
            padding:12px;
            background:#003366;
            color:white;
            border:none;
            border-radius:10px;
            font-weight:bold;
        }

        button:hover{
            background:#0055aa;
        }

        .link{
            margin-top:15px;
            font-size:14px;
        }

        a{
            text-decoration:none;
            color:#003366;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="container">

    <img src="{{ asset('1.png') }}" class="logo">

    <h2>Daftar Siswa</h2>

    <form method="POST" action="{{ url('/register') }}">
        @csrf
        <input type="text" name="name" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Daftar</button>
    </form>

    <div class="link">
        <a href="{{ url('/login') }}">Sudah punya akun? Login</a>
    </div>

</div>

</body>
</html>