<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Skills For Innovation Indonesia</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f7fb;
    overflow: hidden;
}

/* ===== BACKGROUND IMAGE LEFT ===== */
body::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 45%;
    height: 100%;
    background:
        linear-gradient(rgba(86, 179, 251, 0.55), rgba(124, 58, 237, 0.75)),
        url("/images/city.jpg");
    background-size: cover;
    background-position: center;
    border-top-right-radius: 40px;
    border-bottom-right-radius: 40px;
    animation: bgZoom 20s infinite alternate ease-in-out;
}

/* ===== BACK HOME ===== */
.back-home {
    position: absolute;
    top: 2rem;
    left: 2rem;
    color: white;
    text-decoration: none;
    font-weight: 500;
    z-index: 3;
    animation: fadeDown 1s ease;
}

/* ===== LOGIN CARD ===== */
.login-container {
    position: relative;
    z-index: 2;
    background: white;
    width: 900px;
    max-width: 95%;
    min-height: 520px;
    border-radius: 20px;
    box-shadow: 0 30px 80px rgba(0,0,0,0.2);
    padding: 3rem 3.5rem;
    margin-left: auto;
    display: flex;
    flex-direction: column;
    justify-content: center;
    animation: slideIn 1s ease;
}

/* ===== HEADER ===== */
.login-header h1 {
    font-size: 2.1rem;
    margin-bottom: 0.3rem;
    animation: fadeUp 0.8s ease;
}

.login-header p {
    color: #6b7280;
    font-size: 0.95rem;
    margin-bottom: 2rem;
    animation: fadeUp 1s ease;
}

/* ===== FORM ===== */
.form-group {
    margin-bottom: 1.2rem;
    animation: fadeUp 1.1s ease;
}

.form-group label {
    font-size: 0.85rem;
    color: #374151;
    display: block;
    margin-bottom: 0.3rem;
}

.form-group input {
    width: 100%;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    border: 1.5px solid #e5e7eb;
    font-size: 0.95rem;
    transition: 0.3s;
}

.form-group input:focus {
    outline: none;
    border-color: #7c3aed;
    box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.2);
}

/* ===== PASSWORD ===== */
.password-field {
    position: relative;
}

.password-field input {
    padding-right: 45px;
}

.toggle-password {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 18px;
    transition: 0.3s;
}

.toggle-password:hover {
    transform: translateY(-50%) scale(1.2);
}

/* ===== REMEMBER ===== */
.remember-forgot {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 1rem 0 1.5rem;
    font-size: 0.85rem;
    animation: fadeUp 1.2s ease;
}

.remember-forgot a {
    color: #7c3aed;
    text-decoration: none;
}

.checkbox {
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

/* ===== BUTTON ===== */
.btn-login {
    width: 100%;
    padding: 0.85rem;
    border-radius: 10px;
    background: linear-gradient(135deg, #f97316, #fb923c);
    color: white;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: 0.4s;
    animation: fadeUp 1.3s ease;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(249, 115, 22, 0.4);
}

/* ===== SIGNUP ===== */
.signup-link {
    margin-top: 1.5rem;
    text-align: center;
    font-size: 0.9rem;
    animation: fadeUp 1.4s ease;
}

.signup-link a {
    color: #3ad8ed;
    font-weight: 600;
    text-decoration: none;
}

/* ===== ANIMATIONS ===== */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(60px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeDown {
    from {
        opacity: 0;
        transform: translateY(-15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes bgZoom {
    from {
        transform: scale(1);
    }
    to {
        transform: scale(1.1);
    }
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    body::before {
        width: 100%;
        border-radius: 0;
    }

    .login-container {
        margin: auto;
    }
}
</style>
</head>

<body>

<a href="/" class="back-home">← Kembali</a>

<div class="login-container">
    <div class="login-header">
        <h1>Welcome Back</h1>
        <p>Selamat Datang Kembali!</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" placeholder="Enter username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="password-field">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePassword()">👁</span>
            </div>
        </div>

        <div class="remember-forgot">
            <label class="checkbox">
                <input type="checkbox" name="remember">
                <span>Remember me</span>
        </div>

        <button type="submit" class="btn-login">Sign In</button>

        <div class="signup-link">
            Belum punya akun?
            <a href="{{ route('register') }}">Register Sekarang</a>
        </div>
    </form>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.querySelector('.toggle-password');

    if (input.type === "password") {
        input.type = "text";
        icon.textContent = "🙈";
    } else {
        input.type = "password";
        icon.textContent = "👁";
    }
}
</script>

</body>
</html>
