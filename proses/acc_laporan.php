<?php
include "../config/database.php";

$id = $_GET['id'];

mysqli_query($conn,"UPDATE laporan SET status='Diproses' WHERE id='$id'");

header("location:../admin/dashboard.php");
?>