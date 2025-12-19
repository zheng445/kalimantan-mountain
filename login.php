<?php
include 'koneksi.php'; 
$username = $_POST['username'];
$password = $_POST['password'];
$login = ("select * from login where username='$username' and password='$password'");
$result = mysqli_query($db, $login);

if (mysqli_num_rows($result) > 0) {
    header("location:koneksiberhasil.php");
} else {
    echo "Login Gagal";
    header("location:formlogin.php");
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, array(
    'secret' => '6LerU1orAAAAAN3p0ktxFc0zDGResuQpvv-g--v6',
    'response' => $_POST['g-recaptcha-response'],
)); 
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response);

if($data->success){
    echo "captcha valid";
    header("location:koneksiberhasil.php");
}else{
    echo "captcha invalid";
    header("location:formlogin.php");
}

?>