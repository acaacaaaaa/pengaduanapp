<!DOCTYPE html>
<html>
<head>
<title>Admin - Data Pengaduan</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background:linear-gradient(135deg,#f1f5f9,#e2e8f0);
}
.navbar{
    background:white;
    padding:18px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}
.container{ padding:30px; }
.card{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}
table{ width:100%; border-collapse:collapse; }
th{
    background:#1e40af;
    color:white;
    padding:12px;
    text-align:center;
}
td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #f1f5f9;
}
tr:hover{ background:#f8fafc; }
.row-danger{ background:#fee2e2 !important; }

.badge{
    padding:6px 14px;
    border-radius:20px;
    color:white;
    font-size:12px;
}
.menunggu{ background:#f59e0b; }
.diproses{ background:#3b82f6; }
.selesai{ background:#10b981; }
.ditolak{ background:#ef4444; }

.durasi-box{
    padding:6px 12px;
    border-radius:8px;
    font-size:12px;
}
.durasi-hijau{ background:#dcfce7; color:#166534; }
.durasi-kuning{ background:#fef9c3; color:#854d0e; }
.durasi-merah{ background:#fee2e2; color:#991b1b; }

.stats{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}
.stat-card{
    flex:1;
    background:white;
    padding:15px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}
.stat-card h3{ margin:0; font-size:22px; }

.icon-btn{
    width:36px;height:36px;
    display:flex;align-items:center;justify-content:center;
    border-radius:50%;
    color:white;border:none;
    cursor:pointer;text-decoration:none;
}
.detail-btn{ background:#3b82f6; }
.delete-btn{ background:#ef4444; }
</style>
</head>

<body>

<div class="navbar">
<strong>Data Pengaduan Siswa</strong>
<div>Login sebagai: <b>{{ session('user_name') }}</b></div>
</div>

<div class="container">
<div class="card">

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2 style="margin:0;">Daftar Pengaduan</h2>

    <a href="/admin/dashboard" 
       style="
            background:#34495e;
            color:white;
            padding:5px 12px;
            font-size:13px;
            border-radius:6px;
            text-decoration:none;
            transition:0.3s;">
        ← Dashboard
    </a>
</div>

<div class="stats">
<div class="stat-card">
<h3 id="totalPengaduan">0</h3>
<p>Total</p>
</div>
<div class="stat-card">
<h3 id="terlambatCount">0</h3>
<p>Terlambat</p>
</div>
<div class="stat-card">
<h3 id="diprosesCount">0</h3>
<p>Diproses</p>
</div>
</div>

<input type="text" id="searchInput" placeholder="Cari nama..."
style="margin-bottom:10px;padding:6px;border-radius:6px;border:1px solid #ccc;">

<select onchange="location = this.value;" style="margin-bottom:15px;padding:6px;">
<option value="">Urutkan</option>
<option value="?sort=nama_asc">Nama A-Z</option>
<option value="?sort=nama_desc">Nama Z-A</option>
<option value="?sort=tanggal_terbaru">Tanggal Terbaru</option>
<option value="?sort=tanggal_terlama">Tanggal Terlama</option>
</select>

<label>
<input type="checkbox" id="filterTerlambat">
Tampilkan hanya yang terlambat
</label>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Judul</th>
<th>Tgl Pengajuan</th>
<th>Tgl Tanggapan</th>
<th>Status</th>
<th>Durasi</th>
<th>Foto</th>
<th>Aksi</th>
</tr>

@foreach($data as $item)
<tr class="data-row"
data-created="{{ $item->created_at }}"
data-status="{{ strtolower($item->status) }}">

<td>{{ $loop->iteration }}</td>
<td>{{ $item->user->name ?? '-' }}</td>
<td>{{ $item->judul }}</td>
<td>{{ $item->created_at->format('d-m-Y H:i') }}</td>

<td>
@if($item->status != 'menunggu')
{{ $item->updated_at->format('d-m-Y H:i') }}
@else
-
@endif
</td>

<td>
<span class="badge {{ strtolower($item->status) }}">
{{ ucfirst($item->status) }}
</span>
</td>

<td>
<div class="durasi-box">
<span class="durasi-text"></span>
</div>
</td>

<td>
@if($item->foto)
<img src="{{ asset('uploads/' . $item->foto) }}" width="60">
@endif
</td>

<td>
<div style="display:flex;gap:6px;justify-content:center;">
<a href="/admin/pengaduan/{{ $item->id }}" class="icon-btn detail-btn">👁</a>
<form action="/admin/pengaduan/delete/{{ $item->id }}" method="POST">
@csrf
<button onclick="return confirm('Yakin hapus?')" class="icon-btn delete-btn">🗑</button>
</form>
</div>
</td>

</tr>
@endforeach

</table>


</div>
</div>

<script>
function updateDurasi(){
const rows=document.querySelectorAll('.data-row');
let total=0,terlambat=0,diproses=0;
let bulan={};

rows.forEach(row=>{
total++;
const created=new Date(row.dataset.created);
const status=row.dataset.status;
const now=new Date();
const diff=now-created;
const detik=Math.floor(diff/1000);
const hari=Math.floor(detik/86400);
const jam=Math.floor((detik%86400)/3600);
const menit=Math.floor((detik%3600)/60);
const sisa=detik%60;

row.querySelector('.durasi-text').innerText=
`${hari}H ${jam}J ${menit}M ${sisa}D`;

const box=row.querySelector('.durasi-box');
box.classList.remove('durasi-hijau','durasi-kuning','durasi-merah');

if(hari<2) box.classList.add('durasi-hijau');
else if(hari<3) box.classList.add('durasi-kuning');
else{
box.classList.add('durasi-merah');
row.classList.add('row-danger');
terlambat++;
}

if(status==='diproses') diproses++;

let key=created.getMonth()+1;
bulan[key]=(bulan[key]||0)+1;

if(document.getElementById('filterTerlambat').checked && hari<3)
row.style.display='none';
else row.style.display='';
});

document.getElementById('totalPengaduan').innerText=total;
document.getElementById('terlambatCount').innerText=terlambat;
document.getElementById('diprosesCount').innerText=diproses;

const ctx=document.getElementById('chartPengaduan');
new Chart(ctx,{
type:'bar',
data:{labels:Object.keys(bulan),
datasets:[{label:'Pengaduan per Bulan',
data:Object.values(bulan)}]}
});
}

document.getElementById('searchInput').addEventListener('keyup',function(){
let v=this.value.toLowerCase();
document.querySelectorAll('.data-row').forEach(row=>{
let nama=row.children[1].innerText.toLowerCase();
row.style.display=nama.includes(v)?'':'none';
});
});

document.getElementById('filterTerlambat')
.addEventListener('change',updateDurasi);

setInterval(updateDurasi,1000);
updateDurasi();
</script>

</body>
</html>