<?php
include "configru.php";

/* =========================
   PROSES SIMPAN DATA
========================= */
if (isset($_POST['simpan'])) {

    $hari          = $_POST['hari'];
    $tanggal       = $_POST['tanggal'];
    $tempat        = $_POST['tempat'];
    $waktu         = $_POST['waktu'];
    $durasi        = 180;
    $sesi          = $_POST['sesi'];
    $program_studi = $_POST['program_studi'];
    $keterangan    = $_POST['keterangan'];
    $ttd           = $_POST['ttd'];
    $waktu_input   = date("Y-m-d H:i:s");

    mysqli_query($conn, "INSERT INTO kegiatan 
    (hari, tanggal, tempat, waktu, durasi, sesi, program_studi, keterangan, ttd, waktu_input)
    VALUES
    ('$hari','$tanggal','$tempat','$waktu','$durasi','$sesi','$program_studi','$keterangan','$ttd','$waktu_input')");

    echo "<script>window.location='';</script>";
}

/* =========================
   AMBIL DATA
========================= */
$data = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Kegiatan</title>
<style>

* {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    margin:0;
    padding:30px;
    background:#f4f6f9;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

/* CONTAINER */
.table-container{
    background:#ffffff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    overflow-x:auto;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    font-size:14px;
    min-width:1200px;
}

th{
    background:#0d6efd;
    color:white;
    padding:10px;
    border:1px solid #dcdcdc;
    text-align:center;
    position:sticky;
    top:0;
}

td{
    border:1px solid #e1e1e1;
    padding:8px;
    text-align:center;
    background:#fff;
}

tr:hover td{
    background:#f2f6ff;
}

/* INPUT ROW */
.input-row{
    background:#e8f0ff;
}

/* FORM ELEMENTS */
select, input{
    padding:6px 7px;
    font-size:13px;
    width:100%;
    border:1px solid #ced4da;
    border-radius:6px;
    outline:none;
}

select:focus, input:focus{
    border-color:#0d6efd;
}

/* BUTTON */
button{
    background:#0d6efd;
    border:none;
    color:white;
    padding:7px 14px;
    border-radius:6px;
    cursor:pointer;
    font-size:13px;
    font-weight:500;
}

button:hover{
    background:#0b5ed7;
}

.no{
    width:40px;
}

</style>
</head>
<body>
<div class ="top-header">
    <a href="dashboard.php">⬅ Dashboard</a>
</div>
<h2>DATA KEGIATAN</h2>

<div class="table-container">
<form method="POST">
<table>

<tr>
    <th class="no">NO</th>
    <th>HARI</th>
    <th>TANGGAL</th>
    <th>TEMPAT</th>
    <th>WAKTU</th>
    <th>DURASI</th>
    <th>SESI</th>
    <th>PROGRAM STUDI</th>
    <th>KETERANGAN</th>
    <th>TTD</th>
    <th>WAKTU INPUT</th>
    <th>AKSI</th>
</tr>

<!-- BARIS INPUT -->
<tr class="input-row">
    <td>#</td>

    <td>
        <input type="text" name="hari" id="hari" readonly required>
    </td>

    <td>
        <input type="date" name="tanggal" id="tanggal" required onchange="autoHari()">
    </td>

    <td>
        <select name="tempat" required>
            <option value="">-- Tempat --</option>
            <option>Ruang Ujian 1</option>
            <option>Ruang Ujian 2</option>
            <option>Ruang Ujian 3</option>
            <option>Ruang Rapat Bersama</option>
            <option>Ruang Sidang 1 Gedung PG</option>
            <option>Ruang Sidang 2 Gedung PG</option>
            <option>Ruang Rapat Gedung PG</option>
        </select>
    </td>

    <td>
        <select name="waktu" required>
            <option value="">-- Waktu --</option>
            <option>08.00 - 11.00</option>
            <option>11.00 - 14.00</option>
            <option>14.00 - 17.00</option>
        </select>
    </td>

    <td>
        <input type="text" value="180 menit" readonly>
    </td>

    <td>
        <select name="sesi" required>
            <option value="">--</option>
            <option>1</option>
            <option>2</option>
            <option>3</option>
        </select>
    </td>

    <td>
        <select name="program_studi" required>
            <option value="">Program Studi</option>
            <optgroup label="FEB ULM">
                <option>D3 - Akuntansi</option>
                <option>D3 - Perpajakan</option>
                <option>S1 - Akuntansi</option>
                <option>S1 - Manajemen</option>
                <option>S1 - Ekonomi Pembangunan</option>
                <option>S2 - Akuntansi</option>
                <option>S2 - Manajemen</option>
                <option>S2 - Ekonomi Pembangunan</option>
                <option>S3 - Doktor Ilmu Manajemen</option>
            </optgroup>
        </select>
    </td>

    <td>
        <input type="text" name="keterangan">
    </td>

    <td>
        <select name="ttd" required>
            <option value="">-- TTD --</option>
            <option>Bahar</option>
            <option>Yudha</option>
        </select>
    </td>

    <td>-</td>

    <td>
        <button type="submit" name="simpan">SIMPAN</button>
    </td>
</tr>

<!-- DATA DARI DATABASE -->
<?php 
$no = 1;
while ($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row['hari']) ?></td>
    <td><?= htmlspecialchars($row['tanggal']) ?></td>
    <td><?= htmlspecialchars($row['tempat']) ?></td>
    <td><?= htmlspecialchars($row['waktu']) ?></td>
    <td><?= htmlspecialchars($row['durasi']) ?> menit</td>
    <td><?= htmlspecialchars($row['sesi']) ?></td>
    <td><?= htmlspecialchars($row['program_studi']) ?></td>
    <td><?= htmlspecialchars($row['keterangan']) ?></td>
    <td><?= htmlspecialchars($row['ttd']) ?></td>
    <td><?= htmlspecialchars($row['waktu_input']) ?></td>
    <td>✔</td>
</tr>
<?php } ?>

</table>
</form>
</div>

<script>
function autoHari() {
    let tgl = document.getElementById('tanggal').value;
    let hari = document.getElementById('hari');

    if(!tgl){
        hari.value = "";
        return;
    }

    let date = new Date(tgl);
    let namaHari = ["Minggu","Senin","Selasa","Rabu","Kamis","Jum'at","Sabtu"];

    hari.value = namaHari[date.getDay()];
}
</script>

</body>
</html>
