<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        <form id="loginForm">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
        <p id="message" style="color:red;"></p>

        <p style="margin-top:15px; text-align:center;">
            Belum punya akun? <a href="/register">Daftar di sini</a>
        </p>
    </div>

    <script>
        const form = document.getElementById('loginForm');
        const message = document.getElementById('message');

        form.addEventListener('submit', async (e) => {
            e.preventDefault(); 

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            try {
                const response = await fetch("{{ url('/api/user/login') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (response.ok) {
                    localStorage.setItem("access_token", data.access_token);
                    message.style.color = "green";
                    message.textContent = "Login berhasil!";
                    window.location.href = "/profilView";
                } else {
                    message.style.color = "red";
                    message.textContent = data.message || "Login gagal!";
                }
            } catch (err) {
                message.style.color = "red";
                message.textContent = "Terjadi kesalahan, coba lagi.";
                console.error(err);
            }
        });
    </script>
</body>
</html>
