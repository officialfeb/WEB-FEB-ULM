<?php
session_start();
include "config.php";

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$level    = $_SESSION['level'];

// ======================================
// BLOK USER AGAR TIDAK BISA LIHAT DATA
// ======================================
if ($level == "user" && isset($_GET['page']) && $_GET['page'] == "data") {
    echo "<script>
        alert('Anda hanya memiliki akses untuk menambah surat.');
        window.location='index.php?page=input';
    </script>";
    exit;
}

// =========================
// SIMPAN DATA BARU (AMAN)
// =========================
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['update'])) {

    $stmt = $conn->prepare("INSERT INTO surat_masuk 
        (pengirim, nomor_surat, tanggal_surat, perihal, tujuan)
        VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("sssss",
        $_POST['pengirim'],
        $_POST['nomor_surat'],
        $_POST['tanggal_surat'],
        $_POST['perihal'],
        $_POST['tujuan']
    );

    $stmt->execute();
    $stmt->close();

    echo "<script>alert('✅ Surat berhasil ditambahkan!');window.location='index.php?page=input';</script>";
    exit;
}

// =========================
// UPDATE DATA (ADMIN ONLY)
// =========================
if (isset($_POST['update']) && $level == "admin") {

    $stmt = $conn->prepare("
        UPDATE surat_masuk SET
        pengirim=?,
        nomor_surat=?,
        tanggal_surat=?,
        perihal=?,
        tujuan=?
        WHERE id=?
    ");

    $stmt->bind_param("sssssi",
        $_POST['pengirim'],
        $_POST['nomor_surat'],
        $_POST['tanggal_surat'],
        $_POST['perihal'],
        $_POST['tujuan'],
        $_POST['id']
    );

    $stmt->execute();
    $stmt->close();

    echo "<script>alert('✅ Data berhasil diperbarui!');window.location='index.php?page=data';</script>";
    exit;
}

// =========================
// HAPUS DATA (ADMIN ONLY)
// =========================
if (isset($_GET['page']) && $_GET['page'] == "hapus" && $level == "admin") {

    $stmt = $conn->prepare("DELETE FROM surat_masuk WHERE id=?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php?page=data");
    exit;
}

// Total surat masuk
$totalSurat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM surat_masuk"))['cnt'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - Surat Masuk</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
:root{
    --bg:#eef3fa;
    --card:#ffffff;
    --accent:#0b74ff;
    --muted:#667085;
    --danger:#e74c3c;
}

body{
    margin:0;
    background:var(--bg);
    font-family:'Poppins',sans-serif;
}

.page-transition {
    animation: fadeSlide 0.5s ease;
}
@keyframes fadeSlide {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.wrap{display:flex;min-height:100vh}
.sidebar{
    width:250px;
    background:#fff;
    padding:20px;
    border-right:1px solid #ddd;
}

.logo{font-weight:700;font-size:22px;color:var(--accent);margin-bottom:15px}

.nav a{
    display:block;
    padding:10px;
    border-radius:8px;
    margin-bottom:8px;
    text-decoration:none;
    color:#333;
}
.nav a:hover{background:#e8f1ff}

.main{flex:1;padding:20px}

.header-box {
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#ffffff;
    padding:15px 20px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.08);
    margin-bottom:20px;
}

.header-text {
    font-size:18px;
    font-weight:600;
}

.header-logo {
    width:60px;
    height:60px;
    border-radius:10px;
}

/* CARD */
.card{
    background:var(--card);
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 18px rgba(0,0,0,0.06);
    margin-bottom:20px;
}

/* TABLE */
.table{
    width:100%;
    border-collapse:collapse;
    margin:0 auto;
}
.table th,.table td{
    padding:12px;
    border-bottom:1px solid #ddd;
    font-size:14px;
    text-align:center;
    vertical-align:middle;
}
.table th{ background:#eaf3ff; }

.icon-btn{
    display:inline-block;
    padding:6px 10px;
    border-radius:6px;
    color:white;
    margin-right:5px;
    text-decoration:none;
}
.icon-edit{background:#2ecc71;}
.icon-delete{background:#e74c3c;}

.search-box {
    width:260px;
    background:white;
    border-radius:50px;
    padding:8px 14px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    display:flex;
}

/* FORM */
.form-elegant {
    max-width: 800px;
    margin: auto;
    background: white;
    padding: 25px 30px;
    border-radius: 16px;
    box-shadow: 0 12px 28px rgba(0,0,0,0.08);
}
.form-elegant h2 {
    text-align: center;
    color: var(--accent);
}

.form-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.form-group { position: relative; }
.form-group i {
    position:absolute;
    left:12px;
    top:50%;
    transform:translateY(-50%);
    color: var(--accent);
    pointer-events: none;
}

.form-group input,
.form-group textarea {
    width:100%;
    padding:12px 14px 12px 40px;
    border-radius:10px;
    border:1.6px solid #ccd6e0;
    font-size:14px;
    box-sizing:border-box;
}

textarea {
    min-height:80px;
    resize:vertical;
    grid-column:span 2;
}

.btn-submit {
    grid-column:span 2;
    background:var(--accent);
    border:none;
    padding:12px;
    color:white;
    border-radius:10px;
    cursor:pointer;
}

.btn-back {
    grid-column:span 2;
    text-decoration:none;
    background:#4a90e2;
    padding:10px;
    text-align:center;
    color:white;
    border-radius:8px;
}

/* LOADING */
#rasuk-loader{
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.85);
    backdrop-filter: blur(15px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 999999;
    color: white;
    font-size: 18px;
}

.rasuk-spinner{
    width: 80px;
    height: 80px;
    border: 6px solid rgba(255,255,255,0.2);
    border-top: 6px solid #0b74ff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 15px;
}

@keyframes spin {
    0% { transform: rotate(0deg);}
    100% { transform: rotate(360deg);}
}
</style>
</head>

<body>

<!-- LOADING -->
<div id="rasuk-loader">
    <div class="rasuk-spinner"></div>
    <p>Memuat Data Rasuk...</p>
</div>

<div class="wrap">

<aside class="sidebar page-transition">
    <div class="logo">📁 RASUK SURAT</div>

    <nav class="nav">
        <?php if($level != 'user'){ ?>
            <a href="index.php?page=data">📄 Data Surat</a>
        <?php } ?>
        <a href="index.php?page=input">➕ Tambah Surat</a>
        <a href="dashboard.php">⬅ Dashboard</a>
    </nav>
</aside>

<main class="main page-transition">

<div class="header-box">
    <div class="header-text">
        Selamat datang, <?= $username ?> (<?= $level ?>)
        <br><small>Total surat: <b><?= $totalSurat ?></b></small>
    </div>
    <img src="logo.png" class="header-logo">
</div>

<?php
$page = isset($_GET['page']) ? $_GET['page'] : "input";

// ===================
// TAMBAH SURAT
// ===================
if ($page == "input") { ?>
<div class="form-elegant">
<h2>📥 Tambah Surat Masuk</h2>

<form method="POST" class="form-grid">

<div class="form-group">
<i class="fa fa-user"></i>
<input type="text" name="pengirim" placeholder="Nama Pengirim" required>
</div>

<div class="form-group">
<i class="fa fa-hashtag"></i>
<input type="text" name="nomor_surat" placeholder="Nomor Surat" required>
</div>

<div class="form-group">
<i class="fa fa-calendar"></i>
<input type="date" name="tanggal_surat" required>
</div>

<div class="form-group">
<i class="fa fa-location-arrow"></i>
<input type="text" name="tujuan" placeholder="Tujuan" required>
</div>

<div class="form-group">
<i class="fa fa-envelope-open-text"></i>
<textarea name="perihal" placeholder="Perihal Surat" required></textarea>
</div>

<button class="btn-submit">💾 Simpan Surat</button>

</form>
</div>
<?php } ?>

<?php
// ===================
// DATA SURAT (ADMIN / PETUGAS ONLY)
// ===================
if ($page == "data" && ($level == "admin" || $level == "petugas")) {

$q = isset($_GET['q']) ? $_GET['q'] : "";
$where = "";

if ($q != "") {
    $safe = mysqli_real_escape_string($conn, $q);
    $where = "WHERE pengirim LIKE '%$safe%' 
       OR nomor_surat LIKE '%$safe%'
       OR perihal LIKE '%$safe%'
       OR tujuan LIKE '%$safe%'";
}

$data = mysqli_query($conn, "SELECT * FROM surat_masuk $where ORDER BY id DESC");
$no = mysqli_num_rows($data);
?>

<div class="card">
<h3>📄 Data Surat Masuk</h3>

<form>
<div class="search-box">
    <input type="text" name="q" placeholder="Cari..." value="<?= $q ?>">
    <input type="hidden" name="page" value="data">
</div>
</form>
<br>

<table class="table">
<tr>
<th>No</th>
<th>Pengirim</th>
<th>No Surat</th>
<th>Tanggal</th>
<th>Perihal</th>
<th>Tujuan</th>
<?php if ($level == "admin") echo "<th>Aksi</th>"; ?>
</tr>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<tr>
<td><?= $no-- ?></td>
<td><?= htmlspecialchars($d['pengirim']) ?></td>
<td><?= htmlspecialchars($d['nomor_surat']) ?></td>
<td><?= htmlspecialchars($d['tanggal_surat']) ?></td>
<td><?= htmlspecialchars($d['perihal']) ?></td>
<td><?= htmlspecialchars($d['tujuan']) ?></td>

<?php if ($level == "admin") { ?>
<td>
<a class="icon-btn icon-edit" href="index.php?page=edit&id=<?= $d['id'] ?>">✏️</a>
<a class="icon-btn icon-delete" href="index.php?page=hapus&id=<?= $d['id'] ?>" onclick="return confirm('Hapus data?')">🗑️</a>
</td>
<?php } ?>
</tr>
<?php } ?>

</table>
</div>

<?php } ?>

</main>
</div>

<script>
window.addEventListener("load", function(){
    let page = "<?php echo isset($_GET['page']) ? $_GET['page'] : 'input'; ?>";

    if(page === "data"){
        let loader = document.getElementById("rasuk-loader");
        setTimeout(function(){
            loader.style.opacity = "0";
            loader.style.transition = "0.8s";

            setTimeout(function(){
                loader.style.display = "none";
            }, 800);

        }, 1500);
    } else {
        document.getElementById("rasuk-loader").style.display = "none";
    }
});
</script>

</body>
</html>
