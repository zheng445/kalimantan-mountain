<?php
include("koneksi.php");

$USERNAME = $_POST['USERNAME'];
$PASSWORD = $_POST['PASSWORD'];
$EMAIL = $_POST['email'];

$sql = "INSERT INTO login (USERNAME, PASSWORD, email) VALUES ('$USERNAME', '$PASSWORD', '$EMAIL')";

if (mysqli_query($db, $sql)) {
    header("location:formlogin.php");
} else {
    echo "pendaftaran gagal: " . $sql . "<br>" . mysqli_error($db);
} 

?>