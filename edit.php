<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include "config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM event WHERE id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#FFF0F6;
}

.card{
    max-width:850px;
    margin:auto;
    margin-top:40px;
    margin-bottom:40px;
    border:none;
    border-radius:20px;
    box-shadow:0 10px 20px rgba(0,0,0,.1);
}

.card-header{
    background:#FF4F9A;
    color:white;
    font-size:28px;
    font-weight:bold;
    text-align:center;
}

.btn-pink{
    background:#FF4F9A;
    color:white;
}

.btn-pink:hover{
    background:#E63D87;
    color:white;
}

label{
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">

🌸 Edit Event

</div>

<div class="card-body">

<form action="proses_edit.php" method="POST">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

<div class="mb-3">

<label>Nama Event</label>

<input
type="text"
name="nama_event"
class="form-control"
value="<?= $row['nama_event']; ?>"
required>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label>Kategori</label>

<select
name="kategori"
class="form-select">

<option value="Seminar" <?=($row['kategori']=="Seminar")?"selected":"";?>>Seminar</option>

<option value="Workshop" <?=($row['kategori']=="Workshop")?"selected":"";?>>Workshop</option>

<option value="Lomba" <?=($row['kategori']=="Lomba")?"selected":"";?>>Lomba</option>

<option value="Pelatihan" <?=($row['kategori']=="Pelatihan")?"selected":"";?>>Pelatihan</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option value="Akan Datang" <?=($row['status']=="Akan Datang")?"selected":"";?>>Akan Datang</option>

<option value="Berlangsung" <?=($row['status']=="Berlangsung")?"selected":"";?>>Berlangsung</option>

<option value="Selesai" <?=($row['status']=="Selesai")?"selected":"";?>>Selesai</option>

</select>

</div>

</div>

<div class="row">

<div class="col-md-4 mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
value="<?= $row['tanggal']; ?>">

</div>

<div class="col-md-4 mb-3">

<label>Jam Mulai</label>

<input
type="time"
name="jam_mulai"
class="form-control"
value="<?= $row['jam_mulai']; ?>">

</div>

<div class="col-md-4 mb-3">

<label>Jam Selesai</label>

<input
type="time"
name="jam_selesai"
class="form-control"
value="<?= $row['jam_selesai']; ?>">

</div>

</div>

<div class="mb-3">

<label>Lokasi</label>

<input
type="text"
name="lokasi"
class="form-control"
value="<?= $row['lokasi']; ?>">

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label>Penyelenggara</label>

<input
type="text"
name="penyelenggara"
class="form-control"
value="<?= $row['penyelenggara']; ?>">

</div>

<div class="col-md-6 mb-3">

<label>Contact Person</label>

<input
type="text"
name="contact_person"
class="form-control"
value="<?= $row['contact_person']; ?>">

</div>

</div>

<div class="mb-3">

<label>Kuota</label>

<input
type="number"
name="kuota"
class="form-control"
value="<?= $row['kuota']; ?>">

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="5"><?= $row['deskripsi']; ?></textarea>

</div>

<div class="text-center">

<button class="btn btn-pink btn-lg">

<i class="bi bi-save"></i>

Update Event

</button>

<a href="data_event.php" class="btn btn-secondary btn-lg">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

</div>

</form>

</div>

</div>

</div>

</body>

</html>