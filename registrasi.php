<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="CSS/stylelogin.css">
</head>
<body>
    <form action="registerproses.php" method="post">
    <div class="login-container">
        <h1>REGISTRASI</h1>
        <div class="input-group">
            <input type="text" placeholder="USERNAME" name="USERNAME">
        </div>
        <div class="input-group">
            <input type="password" placeholder="PASSWORD" name="PASSWORD">
        </div>
        <div class="input-group">
            <input type="email" name="email" placeholder="Email">
        </div>
        <br/>
        <button type="submit" class="login-button" name="login">Login</button>
    </form>
    </div>
</body>
</html>