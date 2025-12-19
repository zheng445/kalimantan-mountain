<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
      <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link rel="stylesheet" href="CSS/stylelogin.css">
</head>
<body>
    <form action="login.php" method="post">
    <div class="login-container">
        <h1>FORM LOGIN</h1>
        <div class="input-group">
            <input type="text" placeholder="USERNAME" name="">
        </div>
        <div class="input-group">
            <input type="password" placeholder="PASSWORD" name="">
        </div>
         <div 
            class="g-recaptcha" data-sitekey="6LerU1orAAAAAM_p85wYBBHEy79hEkTH1zmXJkkM" nama="captcha">
        </div>
        <div class="input-group">
            <p>Belum Punya Akun? <a href="registrasi.php">Daftar</a></p>
        </div>
        <br/>
        <button type="submit" class="login-button" name="login">Login</button>
    </form>
    </div>
</body>
</html>