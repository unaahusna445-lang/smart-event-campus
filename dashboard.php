<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include "config/koneksi.php";

// Statistik
$total = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM event"));
$seminar = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM event WHERE kategori='Seminar'"));
$workshop = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM event WHERE kategori='Workshop'"));
$lomba = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM event WHERE kategori='Lomba'"));
$pelatihan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM event WHERE kategori='Pelatihan'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard</title>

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
    box-shadow:0 8px 20px rgba(0,0,0,.1);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card i{
    font-size:45px;
}

.btn-pink{
    background:#FF4F9A;
    color:white;
}

.btn-pink:hover{
    background:#E63D87;
    color:white;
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

<span class="text-white me-3">
Halo,
<b><?= $_SESSION['username']; ?></b>
</span>

<a href="logout.php" class="btn btn-light">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-5">

<h2 class="mb-4 text-center text-danger">
Dashboard
</h2>

<div class="row">
<div class="col-md-3 mb-4">
<a href="event.php" style="text-decoration:none;color:black;">
<div class="card p-4 text-center">
<i class="bi bi-calendar-event text-primary"></i>
<h2><?= $total ?></h2>
<p>Total Event</p>
</div>
</a>
</div>

<div class="col-md-3 mb-4">
<a href="event.php?kategori=Seminar" style="text-decoration:none;color:black;">
<div class="card p-4 text-center">

<i class="bi bi-mortarboard-fill text-success"></i>

<h2><?= $seminar ?></h2>

<p>Seminar</p>

</div>
</a>
</div>

<div class="col-md-3 mb-4">
<a href="event.php?kategori=Workshop" style="text-decoration:none;color:black;">
<div class="card p-4 text-center">

<i class="bi bi-laptop text-warning"></i>

<h2><?= $workshop ?></h2>

<p>Workshop</p>

</div>
</a>
</div>

<div class="col-md-3 mb-4">
<a href="event.php?kategori=Lomba" style="text-decoration:none;color:black;">
<div class="card p-4 text-center">

<i class="bi bi-trophy-fill text-danger"></i>

<h2><?= $lomba ?></h2>

<p>Lomba</p>

</div>
</a>
</div>

<div class="col-md-3 mb-4">
<a href="event.php?kategori=Pelatihan" style="text-decoration:none;color:black;">
<div class="card p-4 text-center">

<i class="bi bi-book-half text-info"></i>

<h2><?= $pelatihan ?></h2>

<p>Pelatihan</p>

</div>
</a>
</div>
</div>

<div class="text-center mt-4">

<a href="data_event.php" class="btn btn-pink btn-lg me-3">
<i class="bi bi-table"></i>
Data Event
</a>

<a href="tambah.php" class="btn btn-success btn-lg">
<i class="bi bi-plus-circle"></i>
Tambah Event
</a>

</div>
</div>

</body>
</html>