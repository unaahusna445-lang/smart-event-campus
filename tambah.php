<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Event</title>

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
    text-align:center;
    font-size:28px;
    font-weight:bold;
    border-radius:20px 20px 0 0 !important;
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
🌸 Tambah Event Baru
</div>

<div class="card-body">

<form action="proses_tambah.php" method="POST">

<div class="mb-3">
<label>Nama Event</label>
<input type="text" name="nama_event" class="form-control" required>
</div>

<div class="row">

<div class="col-md-6 mb-3">
<label>Kategori</label>

<select name="kategori" class="form-select" required>

<option value="">-- Pilih Kategori --</option>

<option value="Seminar">Seminar</option>

<option value="Workshop">Workshop</option>

<option value="Lomba">Lomba</option>

<option value="Pelatihan">Pelatihan</option>

</select>

</div>

<div class="col-md-6 mb-3">
<label>Status Event</label>

<select name="status" class="form-select" required>

<option value="">-- Pilih Status --</option>

<option value="Akan Datang">Akan Datang</option>

<option value="Berlangsung">Berlangsung</option>

<option value="Selesai">Selesai</option>

</select>

</div>

</div>

<div class="row">

<div class="col-md-4 mb-3">
<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Jam Mulai</label>
<input type="time" name="jam_mulai" class="form-control" required>
</div>

<div class="col-md-4 mb-3">
<label>Jam Selesai</label>
<input type="time" name="jam_selesai" class="form-control" required>
</div>

</div>

<div class="mb-3">
<label>Lokasi</label>
<input type="text" name="lokasi" class="form-control" required>
</div>

<div class="row">

<div class="col-md-6 mb-3">
<label>Penyelenggara</label>
<input type="text" name="penyelenggara" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label>Contact Person</label>
<input type="text" name="contact_person" class="form-control" placeholder="08xxxxxxxxxx" required>
</div>

</div>

<div class="mb-3">
<label>Kuota Peserta</label>
<input type="number" name="kuota" class="form-control" min="1" required>
</div>

<div class="mb-3">
<label>Deskripsi Event</label>

<textarea
name="deskripsi"
rows="5"
class="form-control"
required></textarea>

</div>

<div class="text-center">

<button type="submit" class="btn btn-pink btn-lg">

<i class="bi bi-save"></i>
Simpan Event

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