<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | MotoSearch</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="flex-center">

    <div class="glass">
        <div class="login-header">
            <h1 class="logo">REG<span>ISTER</span></h1>
            <p style="color: #71717a; font-size: 0.8rem; margin-top: 5px;">New Technician Account</p>
        </div>

        <form action="register_process.php" method="POST">
            <div class="form-group">
                <label class="label-text">Username</label>
                <input type="text" name="new_user" class="input-field" required>
            </div>

            <div class="form-group">
                <label class="label-text">Password</label>
                <div class="relative">
                    <input type="password" name="new_pass" id="passwordInput" class="input-field" style="padding-right: 60px;" required>
                    <button type="button" onclick="togglePassword()" id="toggleTxt" class="toggle-btn">Show</button>
                </div>
                
                <div class="strength-container">
                    <div id="strengthBar" class="strength-bar" style="background-color: #3f3f46;"></div>
                </div>
                <p id="strengthText" style="font-size: 10px; text-transform: uppercase; font-weight: 900; margin-top: 5px; color: #52525b; letter-spacing: 1px;">Enter Password</p>
            </div>

            <button type="submit" class="btn-ignition">Create Account</button>
            
            <div class="footer-link">
                <p>Already have an account? <a href="index.php">Login</a></p>
            </div>
        </form>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordInput');
            const toggleTxt = document.getElementById('toggleTxt');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleTxt.innerText = 'Hide';
            } else {
                passwordInput.type = 'password';
                toggleTxt.innerText = 'Show';
            }
        }

        const passwordInput = document.getElementById('passwordInput');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');

        passwordInput.addEventListener('input', () => {
            const val = passwordInput.value;
            let strength = 0;

            if (val.length > 5) strength += 25;
            if (val.match(/[a-z]/) && val.match(/[A-Z]/)) strength += 25;
            if (val.match(/[0-9]/)) strength += 25;
            if (val.match(/[^a-zA-Z0-9]/)) strength += 25;

            strengthBar.style.width = strength + '%';

            if (strength <= 25) {
                strengthBar.style.backgroundColor = '#ef4444';
                strengthText.innerText = 'Weak';
                strengthText.style.color = '#ef4444';
            } else if (strength <= 75) {
                strengthBar.style.backgroundColor = '#eab308';
                strengthText.innerText = 'Medium';
                strengthText.style.color = '#eab308';
            } else {
                strengthBar.style.backgroundColor = '#22c55e';
                strengthText.innerText = 'Strong - Racing Ready';
                strengthText.style.color = '#22c55e';
            }
        });
    </script>
</body>
</html>