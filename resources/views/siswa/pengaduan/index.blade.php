<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaduan Saya</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .pengaduan-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 60px;
            padding: 20px;
        }

        .pengaduan-card {
            width: 100%;
            max-width: 1000px;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h3 {
            margin: 0;
            font-weight: 600;
            color: #333;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-primary {
            display: inline-block;
            background: #0d6efd;
            padding: 8px 16px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-primary:hover {
            background: #0b5ed7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background-color: #f8f9fa;
            font-weight: 600;
            border-bottom: 1px solid #dee2e6;
        }

        td {
            border-bottom: 1px solid #f1f1f1;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            color: white;
            text-transform: capitalize;
        }

        .diproses { background: #0d6efd; }
        .selesai { background: #198754; }
        .ditolak { background: #dc3545; }

        .btn-detail {
            background: #0d6efd;
            padding: 5px 12px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 12px;
            margin-right: 5px;
        }

        .btn-detail:hover {
            background: #0b5ed7;
        }

        .btn-hapus {
            background: #dc3545;
            padding: 5px 12px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }

        .btn-hapus:hover {
            background: #bb2d3b;
        }

        img {
            width: 55px;
            height: 55px;
            border-radius: 6px;
            object-fit: cover;
        }

        .logout {
            background: #6c757d;
            padding: 6px 14px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }

        .logout:hover {
            background: #5c636a;
        }
    </style>
</head>
<body>

<div class="pengaduan-wrapper">
    <div class="pengaduan-card">

        <div class="top-bar">
            <h3>Pengaduan Saya</h3>
            <a href="/logout" class="logout">Logout</a>
        </div>

        <a href="/siswa/pengaduan/create" class="btn-primary">
            + Buat Pengaduan
        </a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
              @foreach($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>
                        <span class="badge {{ $item->status }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>
                        @if($item->foto)
                            <img src="{{ asset('uploads/'.$item->foto) }}">
                        @endif
                    </td>
                    <td>
                        <a href="/siswa/pengaduan/{{ $item->id }}" class="btn-detail">
                            Detail
                        </a>

                        <a href="/siswa/pengaduan/delete/{{ $item->id }}" class="btn-hapus">
                            Hapus
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

</body>
</html>