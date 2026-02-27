<!DOCTYPE html>
<html>
<head>
    <title>Admin - Detail Pengaduan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>

/* IMPORT FONT MODERN */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

body{
    margin:0;
    font-family:'Inter',sans-serif;
    background:#f1f5f9;
    display:flex;
}

/* SIDEBAR */
.sidebar{
    width:220px;
    background:#0f172a;
    color:white;
    height:100vh;
    padding:22px;
    position:fixed;
}

.sidebar h3{
    text-align:center;
    margin-bottom:35px;
    font-size:20px;
    font-weight:600;
}

.sidebar a{
    display:block;
    color:#e2e8f0;
    padding:12px;
    margin-bottom:10px;
    border-radius:10px;
    text-decoration:none;
    font-size:15px;
    transition:.3s;
}

.sidebar a:hover{
    background:#1e293b;
}

/* MAIN */
.main{
    margin-left:240px;
    width:100%;
}

/* NAVBAR */
.navbar{
    background:white;
    padding:20px 35px;
    font-size:18px;
    font-weight:600;
    box-shadow:0 2px 12px rgba(0,0,0,0.05);
}

/* CONTAINER */
.container{
    padding:40px;
}

/* CARD */
.card{
    background:white;
    padding:40px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.07);
}

/* TITLE */
h2{
    font-size:24px;
    font-weight:600;
    margin-bottom:30px;
    color:#0f172a;
}

/* INFO */
.info{
    margin-bottom:24px;
    font-size:16px;
    line-height:1.8;
}

/* LABEL */
.label{
    display:block;
    font-size:14px;
    font-weight:500;
    color:#64748b;
    margin-bottom:6px;
}

/* VALUE */
.info{
    color:#020617;
    font-weight:500;
}

/* IMAGE */
img{
    margin-top:12px;
    max-width:340px;
    border-radius:14px;
    box-shadow:0 8px 22px rgba(0,0,0,0.15);
}

/* FORM LABEL */
label{
    font-size:15px;
    font-weight:600;
    color:#334155;
}

/* INPUT */
select,
textarea{
    width:100%;
    padding:14px;
    border-radius:10px;
    border:1px solid #cbd5e1;
    margin-top:8px;
    font-size:15px;
    transition:.25s;
}

select:focus,
textarea:focus{
    border-color:#2563eb;
    outline:none;
    box-shadow:0 0 0 3px rgba(37,99,235,.15);
}

/* BUTTON */
button{
    margin-top:15px;
    background:#2563eb;
    color:white;
    padding:12px 24px;
    border:none;
    border-radius:10px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#1d4ed8;
}

/* BACK BUTTON */
.btn-back{
    display:inline-block;
    margin-bottom:30px;
    background:#0f172a;
    color:white;
    padding:10px 18px;
    border-radius:10px;
    font-size:14px;
    text-decoration:none;
}

/* SUCCESS */
.success{
    background:#ecfdf5;
    color:#065f46;
    padding:14px;
    border-radius:10px;
    font-size:15px;
    margin-bottom:25px;
}

/* HR */
hr{
    margin:40px 0;
    border:none;
    height:1px;
    background:#e2e8f0;
}

/* MOBILE */
@media(max-width:768px){
.sidebar{display:none;}
.main{margin-left:0;}
}

</style>


</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>Admin Panel</h3>
    <a href="/admin/pengaduan">Data Pengaduan</a>
    <a href="/logout">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <div class="navbar">
        <div><strong>Detail Pengaduan</strong></div>
        <div>Admin</div>
    </div>

    <div class="container">
        <div class="card">

            <a href="/admin/pengaduan" class="btn-back">← Kembali</a>

            <h2>Detail Laporan Siswa</h2>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="info">
                <span class="label">Nama Siswa:</span>
                {{ $pengaduan->user->name }}
            </div>

            <div class="info">
                <span class="label">Judul:</span>
                {{ $pengaduan->judul }}
            </div>

            <div class="info">
                <span class="label">Status Saat Ini:</span>
                {{ ucfirst($pengaduan->status) }}
            </div>

            <div class="info">
                <span class="label">Deskripsi:</span><br>
                {{ $pengaduan->deskripsi }}
            </div>

            @if($pengaduan->foto)
                <div class="info">
                    <span class="label">Foto Bukti:</span><br>
                    <img src="{{ asset('uploads/' . $pengaduan->foto) }}">
                </div>
            @endif

            <hr style="margin:30px 0;">

            <h3>Update Status & Tanggapan</h3>

            <form method="POST" action="/admin/pengaduan/update/{{ $pengaduan->id }}">
                @csrf

                <label>Status</label>
                <select name="status">
                    <option value="menunggu" {{ $pengaduan->status == 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>
                    <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>
                    <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                    <option value="ditolak" {{ $pengaduan->status == 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>

                <br><br>

                <label>Tanggapan Admin</label>
                <textarea name="tanggapan_admin" rows="4">
{{ $pengaduan->tanggapan_admin }}
                </textarea>

                <br><br>

                <button type="submit">Simpan Perubahan</button>
            </form>

        </div>
    </div>

</div>

</body>
</html>