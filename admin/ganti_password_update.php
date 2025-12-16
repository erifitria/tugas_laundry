<?php
include '../koneksi.php'
 
$password = $_POST['password'];

mysqli_query($koneksi, "update admin set password='$password'");

echo <"script>alert('password Telah Diubah'); window.location.href='ganti_password.php'</script>";

?>