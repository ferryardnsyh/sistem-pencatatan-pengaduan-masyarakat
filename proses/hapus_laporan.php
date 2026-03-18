<?php
include "../config/database.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM laporan WHERE id='$id'");

header("location:../admin/dashboard.php");
?>