<?php

include "config/koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM event WHERE id='$id'");

header("Location:data_event.php");

?>