<?php

include "config/koneksi.php";

// Mengambil data dari form
$nama_event     = $_POST['nama_event'];
$kategori       = $_POST['kategori'];
$tanggal        = $_POST['tanggal'];
$jam_mulai      = $_POST['jam_mulai'];
$jam_selesai    = $_POST['jam_selesai'];
$lokasi         = $_POST['lokasi'];
$penyelenggara  = $_POST['penyelenggara'];
$contact_person = $_POST['contact_person'];
$kuota          = $_POST['kuota'];
$status         = $_POST['status'];
$deskripsi      = $_POST['deskripsi'];

// Simpan ke database
$query = "INSERT INTO event
(
nama_event,
kategori,
tanggal,
jam_mulai,
jam_selesai,
lokasi,
penyelenggara,
contact_person,
kuota,
status,
deskripsi
)

VALUES
(
'$nama_event',
'$kategori',
'$tanggal',
'$jam_mulai',
'$jam_selesai',
'$lokasi',
'$penyelenggara',
'$contact_person',
'$kuota',
'$status',
'$deskripsi'
)";

mysqli_query($koneksi, $query);

// Kembali ke halaman data event
header("Location: data_event.php?status=tambah");
exit();

?>