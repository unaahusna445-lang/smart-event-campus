<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include "config/koneksi.php";

// Pencarian
if (isset($_GET['keyword']) && $_GET['keyword'] != "") {

    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);

    $data = mysqli_query($koneksi,
        "SELECT * FROM event
        WHERE nama_event LIKE '%$keyword%'
        ORDER BY id DESC");

} else {

    $data = mysqli_query($koneksi,
        "SELECT * FROM event
        ORDER BY id DESC");

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function hapusEvent(id){

    Swal.fire({
        title: 'Hapus Event?',
        text: "Data yang dihapus tidak dapat dikembalikan.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#FF4F9A',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result)=>{

        if(result.isConfirmed){

            window.location='hapus.php?id='+id;

        }

    });

}
</script>

<nav class="navbar navbar-dark">

<div class="container">

<span class="navbar-brand">
🌸 Smart Event Campus
</span>

<div>

<a href="dashboard.php" class="btn btn-light">
<i class="bi bi-house-fill"></i> Dashboard
</a>

</div>
</div>
</nav>

<div class="container mt-5">

<div class="card p-4">

<div class="d-flex justify-content-between align-items-center mb-3">

<h3>
📅 Data Event
</h3>

<a href="tambah.php" class="btn btn-pink">

<i class="bi bi-plus-circle"></i>

Tambah Event

</a>
</div>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="keyword"
class="form-control"
placeholder="🔍 Cari nama event..."
value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>">

<button class="btn btn-pink">

Cari

</button>
</div>
</form>

<?php if(isset($_GET['status'])){ ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

<?php if($_GET['status']=="tambah"){ ?>

Swal.fire({
icon:'success',
title:'Berhasil',
text:'Data event berhasil ditambahkan'
});

<?php } ?>

<?php if($_GET['status']=="edit"){ ?>

Swal.fire({
icon:'success',
title:'Berhasil',
text:'Data event berhasil diperbarui'
});

<?php } ?>

<?php if($_GET['status']=="hapus"){ ?>

Swal.fire({
icon:'success',
title:'Berhasil',
text:'Data event berhasil dihapus'
});

<?php } ?>

</script>

<?php } ?>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th width="60">No</th>
<th>Nama Event</th>
<th width="140">Kategori</th>
<th width="150">Tanggal</th>
<th>Lokasi</th>
<th width="170">Aksi</th>

</tr>
</thead>

<tbody>

<?php

$no = 1;

if(mysqli_num_rows($data) > 0){

while($row = mysqli_fetch_assoc($data)){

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

<td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>

<td><?= $row['lokasi']; ?></td>

<td class="text-center">

<a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<button
class="btn btn-danger btn-sm"
onclick="hapusEvent(<?= $row['id']; ?>)">

<i class="bi bi-trash"></i>

</button>
</td>
</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6" class="text-center text-muted">

Belum ada data event.

</td>

</tr>

<?php

}

?>

</tbody>
</table>
</div>
</div>
</body>
</html>