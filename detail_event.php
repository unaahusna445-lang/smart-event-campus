<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit();
}

include "config/koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($koneksi,"SELECT * FROM event WHERE id='$id'");

$row=mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Detail Event</title>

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

.card{

border:none;

border-radius:20px;

box-shadow:0 10px 20px rgba(0,0,0,.1);

}

.title{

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

</div>

</nav>

<div class="container mt-5">

<div class="card p-4">

<h2 class="title mb-4">

<i class="bi bi-calendar-event"></i>

Detail Event

</h2>

<table class="table">

<tr>

<th width="220">Nama Event</th>

<td><?= $row['nama_event']; ?></td>

</tr>

<tr>

<th>Kategori</th>

<td><?= $row['kategori']; ?></td>

</tr>

<tr>

<th>Status</th>

<td>

<?php

if($row['status']=="Akan Datang"){

echo "<span class='badge bg-success'>Akan Datang</span>";

}

elseif($row['status']=="Berlangsung"){

echo "<span class='badge bg-primary'>Berlangsung</span>";

}

else{

echo "<span class='badge bg-secondary'>Selesai</span>";

}

?>

</td>

</tr>

<tr>

<th>Tanggal</th>

<td><?= date('d F Y',strtotime($row['tanggal'])); ?></td>

</tr>

<tr>

<th>Jam</th>

<td>

<?= substr($row['jam_mulai'],0,5); ?>

-

<?= substr($row['jam_selesai'],0,5); ?>

</td>

</tr>

<tr>

<th>Lokasi</th>

<td><?= $row['lokasi']; ?></td>

</tr>

<tr>

<th>Penyelenggara</th>

<td><?= $row['penyelenggara']; ?></td>

</tr>

<tr>

<th>Contact Person</th>

<td><?= $row['contact_person']; ?></td>

</tr>

<tr>

<th>Kuota</th>

<td><?= $row['kuota']; ?> Peserta</td>

</tr>

<tr>

<th>Deskripsi</th>

<td><?= nl2br($row['deskripsi']); ?></td>

</tr>

</table>

<div class="mt-4">

<a href="event.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

<a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning">

<i class="bi bi-pencil-square"></i>

Edit

</a>

</div>

</div>

</div>

</body>

</html>