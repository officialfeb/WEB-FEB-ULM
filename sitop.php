<?php
session_start();
include "configsitop.php";

// cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$level    = isset($_SESSION['level']) ? $_SESSION['level'] : 'user';

// halaman default
$page = isset($_GET['page']) ? $_GET['page'] : "data";

// nomor surat otomatis
$nomor_otomatis = "374/UN8.1.12/SITOP/2025";

// ================= SIMPAN DATA =================
if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama'];
    $nim    = $_POST['nim'];
    $no_wa  = $_POST['no_wa'];
    $org    = $_POST['organisasi'];
    $keg    = $_POST['kegiatan'];
    $hari   = $_POST['hari_tanggal'];
    $tempat = $_POST['tempat'];
    $jam_mulai   = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    $waktu = $jam_mulai . " - " . $jam_selesai;

    if ($level != "admin") {
        $status = "PENDING";
        $ket = "";
    } else {
        $status = $_POST['status'];
        $ket = $_POST['keterangan'];
    }

    $no_srt = $nomor_otomatis;

    mysqli_query($conn, "INSERT INTO sitop 
    (nama,nim,no_wa,organisasi,kegiatan,hari_tanggal,tempat,waktu,status,nomor_surat,keterangan) 
    VALUES 
    ('$nama','$nim','$no_wa','$org','$keg','$hari','$tempat','$waktu','$status','$no_srt','$ket')");

    header("Location: sitop.php?page=data");
    exit;
}

// ================= HAPUS DATA =================
if (isset($_GET['hapus']) && $level == "admin") {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM sitop WHERE id='$id'");
    header("Location: sitop.php?page=data");
    exit;
}

// ================= UPDATE DATA =================
if (isset($_POST['update']) && $level == "admin") {
    $id     = $_POST['id'];
    $status = $_POST['status'];
    $ket    = $_POST['keterangan'];

    mysqli_query($conn, "UPDATE sitop SET 
        status='$status',
        keterangan='$ket'
        WHERE id='$id'
    ");

    header("Location: sitop.php?page=data");
    exit;
}

// ================= AMBIL DATA =================
$data = mysqli_query($conn, "SELECT * FROM sitop ORDER BY id DESC");

function formatTanggalIndonesia($tanggal){
    $hari = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ];

    $bulan = [
        'January'=>'Januari','February'=>'Februari','March'=>'Maret','April'=>'April',
        'May'=>'Mei','June'=>'Juni','July'=>'Juli','August'=>'Agustus',
        'September'=>'September','October'=>'Oktober','November'=>'November','December'=>'Desember'
    ];

    $namaHari = $hari[date('l', strtotime($tanggal))];
    $tgl = date('d', strtotime($tanggal));
    $namaBulan = $bulan[date('F', strtotime($tanggal))];
    $tahun = date('Y', strtotime($tanggal));

    return "$namaHari - $tgl $namaBulan $tahun";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>SITOP Premium</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{ font-family: 'Poppins', sans-serif; box-sizing:border-box; }

body{
    margin:0;
    display:flex;
    background:linear-gradient(135deg,#0f172a,#1e293b,#334155);
    min-height:100vh;
}

.sidebar{
    width:250px;
    background:linear-gradient(180deg,#020617,#111827,#1e293b);
    color:white;
    padding:25px;
    height:100vh;
    text-align:center;
    box-shadow:5px 0 30px rgba(0,0,0,0.5);
}

.sidebar img{width:90px;margin-bottom:10px;}
.sidebar h2{letter-spacing:5px;margin-bottom:20px;}

.sidebar p{
    background:#0f172a;
    padding:12px;
    border-radius:15px;
    font-size:14px;
    margin-bottom:25px;
}

.sidebar a{
    display:block;
    padding:14px;
    text-decoration:none;
    color:white;
    background:#1f2937;
    border-radius:12px;
    margin-bottom:12px;
    transition:.3s;
    font-size:15px;
}
.sidebar a:hover{background:#2563eb;transform:translateX(5px);}

.content{
    flex:1;
    padding:35px;
    animation:fadeIn .6s ease;
}
@keyframes fadeIn{
    from{opacity:0;transform:translateY(10px);}
    to{opacity:1;transform:translateY(0);}
}

.card{
    background:rgba(255,255,255,0.95);
    padding:25px;
    border-radius:22px;
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
    margin-bottom:30px;
    position: relative;
}

.logo{
    position:absolute;
    top:10px;
    right:25px;
}
.logo img{width:90px;opacity:0.4;}

label{
    margin-top:8px;
    display:block;
    font-size:14px;
    font-weight:500;
}

input,select,textarea{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #cbd5e1;
    font-size:14px;
    background:#f8fafc;
    outline:none;
}
input:focus,select:focus,textarea:focus{
    border:1px solid #2563eb;
    box-shadow:0 0 5px #2563eb;
}

button{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    padding:12px 28px;
    border:none;
    border-radius:12px;
    margin-top:15px;
    cursor:pointer;
    font-weight:600;
    transition:.3s;
}
button:hover{transform:scale(1.05);}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}
.form-full{grid-column:1/3;}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:15px;
    overflow:hidden;
    font-size:14px;
}

th{
    background:#1e3a8a;
    color:white;
    padding:12px;
    text-transform:uppercase;
}

td{
    padding:12px;
    border-bottom:1px solid #e2e8f0;
}

tr:hover{background:#f1f5f9;}

.badge{
    padding:6px 15px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    display:inline-block;
}

.DI{background:#dcfce7;color:#166534;}
.DITOLAK{background:#fee2e2;color:#991b1b;}
.PENDING{background:#fef9c3;color:#854d0e;}

.hapus{
    background:#dc2626;
    padding:6px 10px;
    border-radius:8px;
    color:white;
    text-decoration:none;
    font-size:13px;
}

.edit{
    background:#f59e0b;
    padding:6px 10px;
    border-radius:8px;
    color:white;
    text-decoration:none;
    font-size:13px;
}
</style>

</head>
<body>

<div class="sidebar">
    <img src="logo.png">
    <h2>S I T O P</h2>

    <p>
        Selamat datang,<br>
        <b><?= $username ?></b><br>
        Level: <b><?= strtoupper($level) ?></b>
    </p>

    <a href="sitop.php?page=data">📋 Data SITOP</a>
    <a href="sitop.php?page=tambah">➕ Tambah SITOP</a>
    <a href="dashboard.php">🏠 Back to Dashboard</a>
</div>

<div class="content">

<?php if($page == "tambah"){ ?>

<div class="card">
<h2>Tambah Data SITOP</h2>
<form method="POST">
<div class="form-grid">

<div>
<label>Nama</label>
<input type="text" name="nama" required>
</div>

<div>
<label>NIM</label>
<input type="text" name="nim">
</div>

<div>
<label>No WhatsApp</label>
<input type="text" name="no_wa">
</div>

<div>
<label>Organisasi</label>
<input type="text" name="organisasi">
</div>

<div class="form-full">
<label>Kegiatan</label>
<textarea name="kegiatan"></textarea>
</div>

<div>
<label>Hari & Tanggal</label>
<input type="date" name="hari_tanggal" value="<?= date('Y-m-d'); ?>" required>
</div>

<div>
<label>Tempat</label>
<input type="text" name="tempat">
</div>

<div>
<label>Jam Mulai</label>
<input type="time" name="jam_mulai" required>
</div>

<div>
<label>Jam Selesai</label>
<input type="time" name="jam_selesai" required>
</div>

<?php if($level == "admin"){ ?>
<div class="form-full">
<label>Nomor Surat</label>
<input type="text" value="<?= $nomor_otomatis ?>" readonly>
</div>

<div>
<label>Status</label>
<select name="status">
    <option value="DI IZINKAN">DI IZINKAN</option>
    <option value="DITOLAK">DITOLAK</option>
    <option value="PENDING">PENDING</option>
</select>
</div>

<div class="form-full">
<label>Keterangan (Admin)</label>
<textarea name="keterangan"></textarea>
</div>

<?php } else { ?>
<b class="form-full">Status otomatis: PENDING</b>
<?php } ?>

</div>
<button type="submit" name="simpan">SIMPAN DATA</button>
</form>
</div>

<?php } elseif($page=="edit" && isset($_GET['id']) && $level=="admin"){
$id = $_GET['id'];
$e = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM sitop WHERE id='$id'"));
?>

<div class="card">
<h2>Edit Status SITOP</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $e['id']; ?>">

<label>Nama</label>
<input type="text" value="<?= $e['nama']; ?>" disabled>

<label>Status</label>
<select name="status">
<option value="DI IZINKAN" <?=($e['status']=="DI IZINKAN")?"selected":""?>>DI IZINKAN</option>
<option value="DITOLAK" <?=($e['status']=="DITOLAK")?"selected":""?>>DITOLAK</option>
<option value="PENDING" <?=($e['status']=="PENDING")?"selected":""?>>PENDING</option>
</select>

<label>Keterangan</label>
<textarea name="keterangan"><?= $e['keterangan']; ?></textarea>

<button type="submit" name="update">UPDATE DATA</button>
</form>
</div>

<?php } else { ?>

<div class="card">
<div class="logo">
</div>

<h2>Data SITOP</h2>
<table>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>NIM</th>
    <th>Organisasi</th>
    <th>Kegiatan</th>
    <th>Tanggal</th>
    <th>Waktu</th>
    <th>Status</th>
    <th>Keterangan</th>
    <?php if($level=="admin"){ ?><th>Aksi</th><?php } ?>
</tr>

<?php $no=1; while($d = mysqli_fetch_array($data)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['nim']; ?></td>
    <td><?= $d['organisasi']; ?></td>
    <td><?= $d['kegiatan']; ?></td>
    <td><?= formatTanggalIndonesia($d['hari_tanggal']); ?></td>
    <td><?= $d['waktu']; ?></td>
    <td>
        <?php 
        if($d['status']=="DI IZINKAN"){
            echo "<span class='badge DI'>{$d['status']}</span>";
        }elseif($d['status']=="DITOLAK"){
            echo "<span class='badge DITOLAK'>{$d['status']}</span>";
        }else{
            echo "<span class='badge PENDING'>{$d['status']}</span>";
        }
        ?>
    </td>
    <td><?= $d['keterangan']; ?></td>

    <?php if($level=="admin"){ ?>
    <td>
        <a class="edit" href="sitop.php?page=edit&id=<?= $d['id'];?>">Edit</a>
        <a class="hapus" href="sitop.php?hapus=<?= $d['id'];?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
    <?php } ?>
</tr>
<?php } ?>

</table>
</div>

<?php } ?>

</div>
</body>
</html>
