<?php

include "config/koneksi.php";

$id               = $_POST['id'];
$nama_event       = $_POST['nama_event'];
$kategori         = $_POST['kategori'];
$tanggal          = $_POST['tanggal'];
$jam_mulai        = $_POST['jam_mulai'];
$jam_selesai      = $_POST['jam_selesai'];
$lokasi           = $_POST['lokasi'];
$penyelenggara    = $_POST['penyelenggara'];
$contact_person   = $_POST['contact_person'];
$kuota            = $_POST['kuota'];
$status           = $_POST['status'];
$deskripsi        = $_POST['deskripsi'];

mysqli_query($koneksi, "UPDATE event SET

nama_event='$nama_event',
kategori='$kategori',
tanggal='$tanggal',
jam_mulai='$jam_mulai',
jam_selesai='$jam_selesai',
lokasi='$lokasi',
penyelenggara='$penyelenggara',
contact_person='$contact_person',
kuota='$kuota',
status='$status',
deskripsi='$deskripsi'

WHERE id='$id'");

header("Location:data_event.php?status=edit");
exit();

?>