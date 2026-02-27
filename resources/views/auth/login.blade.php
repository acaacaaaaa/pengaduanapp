<!DOCTYPE html>
<html>
<head>
    <title>Login - Sistem Pengaduan Sekolah</title>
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
            margin-bottom:10px;
        }

        h2{
            margin:5px 0;
            color:#003366;
        }

        .school-name{
            font-size:14px;
            color:#555;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:12px;
            margin:8px 0;
            border-radius:10px;
            border:1px solid #ccc;
            font-size:14px;
        }

        button{
            width:100%;
            padding:12px;
            background:#003366;
            color:white;
            border:none;
            border-radius:10px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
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

        .footer{
            margin-top:20px;
            font-size:12px;
            color:#777;
        }
    </style>
</head>
<body>

<div class="overlay"></div>

<div class="container">

    <img src="{{ asset('1.png') }}" class="logo">

    <h2>Sistem Pengaduan Digital</h2>
    <div class="school-name">SMK / SMA / SMK MUHAMMADIYAH 1 BANTUL</div>

    @if(session('success'))
        <div style="color:green; font-size:13px;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <div class="link">
        <a href="{{ url('/register') }}">Daftar Siswa</a>
    </div>

    <div class="footer">
        © 2026 Sekolah Anda - All Rights Reserved
    </div>

</div>

</body>
</html>