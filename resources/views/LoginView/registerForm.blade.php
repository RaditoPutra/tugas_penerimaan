<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="{{ asset('css/register.css') }}" rel="stylesheet">
</head>
<body>
    <div class="login-box">
        <h2>Register</h2>
        <form id="registerForm" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="bio">Bio</label>
                <textarea id="bio" name="bio" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir">
            </div>
            <div class="form-group">
                <label for="foto">Foto Profil</label>
                <input type="file" id="foto" name="foto" accept="image/*">
            </div>
            <button type="submit">Register</button>
        </form>
        <p id="message" style="color:red;"></p>

        <p style="margin-top:15px; text-align:center;">
            Sudah punya akun? <a href="/login">Login</a>
        </p>
    </div>

    <script>
        const form = document.getElementById('registerForm');
        const message = document.getElementById('message');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(form);

            try {
                const response = await fetch("{{ url('/api/user/register') }}", {
                    method: "POST",
                    body: formData
                });

                const data = await response.json();

                if (response.ok) {
                    message.style.color = "green";
                    message.textContent = "Register berhasil! Silakan login.";
                    setTimeout(() => {
                        window.location.href = "/login";
                    }, 1500);
                } else {
                    message.style.color = "red";
                    message.textContent = data.message || "Register gagal!";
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
