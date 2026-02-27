<!DOCTYPE html>
<html>
<head>
    <title>Detail Pengaduan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * { box-sizing: border-box; }

        body{
            margin:0;
            font-family:'Poppins', sans-serif;
            background-color:#f4f6f9;
            padding:40px 20px;
        }

        .container{
            max-width:800px;
            margin:auto;
        }

        .card{
            background:#ffffff;
            padding:30px;
            border-radius:12px;
            box-shadow:0 4px 15px rgba(0,0,0,0.08);
        }

        h2{
            margin-top:0;
            margin-bottom:25px;
            color:#333;
        }

        .btn-back{
            display:inline-block;
            margin-bottom:20px;
            padding:8px 15px;
            background:#6c757d;
            color:#fff;
            text-decoration:none;
            border-radius:6px;
            font-size:14px;
        }

        .btn-back:hover{
            background:#5c636a;
        }

        .detail-item{
            margin-bottom:18px;
        }

        .label{
            font-weight:600;
            font-size:14px;
            color:#555;
        }

        .value{
            margin-top:4px;
            font-size:14px;
            color:#333;
        }

        .badge{
            padding:6px 14px;
            border-radius:20px;
            font-size:12px;
            font-weight:500;
            display:inline-block;
            color:#fff;
        }

        .menunggu{ background:#ffc107; color:#000; }
        .proses{ background:#0d6efd; }
        .selesai{ background:#198754; }
        .ditolak{ background:#dc3545; }

        .img-box{
            margin-top:20px;
        }

        .img-box img{
            width:300px;
            border-radius:8px;
            box-shadow:0 4px 12px rgba(0,0,0,0.1);
        }

        .no-photo{
            margin-top:15px;
            font-size:14px;
            color:#777;
        }
    </style>
</head>

<body>

<div class="container">
<div class="card">

    <a href="/siswa/pengaduan" class="btn-back">← Kembali</a>

    <h2>Detail Pengaduan</h2>

    <div class="detail-item">
        <div class="label">Judul</div>
        <div class="value">{{ $pengaduan->judul }}</div>
    </div>

    <div class="detail-item">
        <div class="label">Kategori</div>
        <div class="value">{{ $pengaduan->kategori }}</div>
    </div>

    <div class="detail-item">
        <div class="label">Lokasi</div>
        <div class="value">{{ $pengaduan->lokasi }}</div>
    </div>

    <div class="detail-item">
        <div class="label">Deskripsi</div>
        <div class="value">{{ $pengaduan->deskripsi }}</div>
    </div>

    <div class="detail-item">
        <div class="label">Status</div>
        <div class="value">
            <span class="badge 
                @if($pengaduan->status == 'menunggu') menunggu
                @elseif($pengaduan->status == 'proses') proses
                @elseif($pengaduan->status == 'selesai') selesai
                @elseif($pengaduan->status == 'ditolak') ditolak
                @endif">
                {{ ucfirst($pengaduan->status) }}
            </span>
        </div>
    </div>

    <div class="detail-item">
        <div class="label">Tanggapan Admin</div>
        <div class="value">
            {{ $pengaduan->tanggapan_admin ?? '-' }}
        </div>
    </div>

    {{-- FOTO TETAP SAMA SEPERTI CODINGAN AWAL --}}
    @if($pengaduan->foto)
        <div class="img-box">
            <img src="{{ asset('uploads/' . $pengaduan->foto) }}">
        </div>
    @else
        <div class="no-photo">Tidak ada foto</div>
    @endif

</div>
</div>

</body>
</html>