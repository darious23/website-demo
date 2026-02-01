<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoSearch | Racing Entry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="flex-center">

    <div class="glass">
        <div class="login-header">
            <h1 class="logo">MOTO<span>SEARCH</span></h1>
            <div class="underline-decor"></div>
        </div>

        <form action="login_process.php" method="POST">
            <div class="form-group">
                <input type="text" name="user_id" placeholder="Username" class="input-field" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" class="input-field" required>
            </div>

            <button type="submit" class="btn-ignition">IGNITION</button>
        </form>

        <div class="footer-link">
            <p>Need Access? <a href="register.php">Register Shop Account</a></p>
        </div>
    </div>

</body>
</html>