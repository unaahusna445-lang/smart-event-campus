<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include "config/koneksi.php";

// Filter kategori
$kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($koneksi, $_GET['kategori']) : "";

// Pencarian
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, $_GET['keyword']) : "";

// Query
$query = "SELECT * FROM event WHERE 1";

if ($kategori != "") {
    $query .= " AND kategori='$kategori'";
}

if ($keyword != "") {
    $query .= " AND nama_event LIKE '%$keyword%'";
}

$query .= " ORDER BY tanggal ASC";

$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#FFF0F6;
}

.navbar{
    background:#FF4F9A;
}

.navbar-brand{
    font-weight:bold;
}

.card{
    border:none;
    border-radius:20px;
    box-shadow:0 10px 20px rgba(0,0,0,.1);
}

.btn-pink{
    background:#FF4F9A;
    color:white;
}

.btn-pink:hover{
    background:#E63D87;
    color:white;
}

.table thead{
    background:#FF4F9A;
    color:white;
    text-align:center;
}

.table tbody td{
    vertical-align:middle;
}

.table tbody tr:hover{
    background:#FFE5F1;
}

h3{
    color:#FF4F9A;
    font-weight:bold;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark">

<div class="container">

<span class="navbar-brand">

🌸 Smart Event Campus

</span>

<div>

<a href="dashboard.php" class="btn btn-light">

<i class="bi bi-house-fill"></i>

Dashboard

</a>

</div>

</div>

</nav>

<div class="container mt-5">

<div class="card p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h3>

📅
<?php
if($kategori==""){
    echo "Semua Event";
}else{
    echo "Kategori : ".$kategori;
}
?>

</h3>

<a href="tambah.php" class="btn btn-pink">

<i class="bi bi-plus-circle"></i>

Tambah Event

</a>

</div>

<form method="GET">

<?php if($kategori!=""){ ?>

<input type="hidden" name="kategori" value="<?= $kategori ?>">

<?php } ?>

<div class="input-group mb-4">

<input
type="text"
name="keyword"
class="form-control"
placeholder="Cari nama event..."
value="<?= $keyword ?>">

<button class="btn btn-pink">

<i class="bi bi-search"></i>

Cari

</button>

</div>

</form>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>No</th>

<th>Nama Event</th>

<th>Kategori</th>

<th>Status</th>

<th>Tanggal</th>

<th>Jam</th>

<th>Lokasi</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td class="text-center"><?= $no++; ?></td>

<td><?= $row['nama_event']; ?></td>

<td class="text-center">

<?php

switch($row['kategori']){

    case "Seminar":
        echo "<span class='badge bg-primary'>Seminar</span>";
        break;

    case "Workshop":
        echo "<span class='badge bg-success'>Workshop</span>";
        break;

    case "Lomba":
        echo "<span class='badge bg-danger'>Lomba</span>";
        break;

    default:
        echo "<span class='badge bg-warning text-dark'>Pelatihan</span>";
        break;

}

?>

</td>

<td class="text-center">

<?php

switch($row['status']){

    case "Akan Datang":
        echo "<span class='badge bg-success'>Akan Datang</span>";
        break;

    case "Berlangsung":
        echo "<span class='badge bg-primary'>Berlangsung</span>";
        break;

    default:
        echo "<span class='badge bg-secondary'>Selesai</span>";
        break;

}

?>

</td>

<td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>

<td>

<?= substr($row['jam_mulai'],0,5); ?>

-

<?= substr($row['jam_selesai'],0,5); ?>

</td>

<td><?= $row['lokasi']; ?></td>

<td class="text-center">

<a href="detail_event.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm">

<i class="bi bi-eye-fill"></i>

</a>

<a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<a
href="hapus.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus event ini?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php

}

if(mysqli_num_rows($data)==0){

?>

<tr>

<td colspan="8" class="text-center text-muted">

Belum ada data event.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<div class="text-center mt-4">

<a href="dashboard.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali ke Dashboard

</a>

</div>

</div>

</div>

</body>

</html>