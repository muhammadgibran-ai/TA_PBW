<?php
require_once __DIR__ . '/auth.php';
ensure_customer_order_tables();

$message = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm_password) {
        $message = 'Konfirmasi password tidak sama.';
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'pelanggan';

        $stmt = mysqli_prepare($conn, 'INSERT INTO users (nama_lengkap, username, email, password, role) VALUES (?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'sssss', $nama_lengkap, $username, $email, $passwordHash, $role);

        if (mysqli_stmt_execute($stmt)) {
            $idUser = (int) mysqli_insert_id($conn);
            $idCustomer = next_customer_id();
            $customer = mysqli_prepare($conn, 'INSERT INTO customer (id_customer, nama_customer) VALUES (?, ?)');
            mysqli_stmt_bind_param($customer, 'ss', $idCustomer, $nama_lengkap);
            mysqli_stmt_execute($customer);

            $update = mysqli_prepare($conn, 'UPDATE users SET id_customer = ? WHERE id_user = ?');
            mysqli_stmt_bind_param($update, 'si', $idCustomer, $idUser);
            mysqli_stmt_execute($update);

            header('Location: login.php?success=register');
            exit;
        }

        $message = 'Username atau email sudah digunakan.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Depot Telur 36</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --off-white: #f4f4f0;
            --carbon: #171717;
            --panel: #242424;
            --muted: #a7a7a0;
            --accent: #dfff00;
            --line: rgba(255, 255, 255, 0.12);
            --font-display: 'Barlow Condensed', sans-serif;
            --font-mono: 'Space Mono', monospace;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 28px;
            background:
                linear-gradient(rgba(18, 18, 18, 0.82), rgba(18, 18, 18, 0.92)),
                url('images/Toko1.jpeg') center / cover;
            color: var(--off-white);
            font-family: var(--font-mono);
        }

        .register-shell {
            width: min(100%, 520px);
            background: rgba(23, 23, 23, 0.93);
            border: 1px solid var(--line);
            padding: 34px;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.45);
        }

        .brand {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            align-items: flex-start;
            margin-bottom: 34px;
        }

        .brand__name {
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 900;
            letter-spacing: 0.08em;
            line-height: 0.9;
            text-transform: uppercase;
        }

        .brand__name span {
            color: var(--accent);
        }

        .brand__label {
            color: var(--muted);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            text-align: right;
        }

        h1 {
            font-family: var(--font-display);
            font-size: clamp(3.2rem, 12vw, 5.6rem);
            line-height: 0.82;
            margin-bottom: 18px;
            text-transform: uppercase;
        }

        .intro {
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        form {
            display: grid;
            gap: 16px;
        }

        label {
            display: grid;
            gap: 8px;
            color: var(--muted);
            font-size: 0.78rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        input,
        select {
            width: 100%;
            border: 1px solid var(--line);
            background: var(--panel);
            color: var(--off-white);
            font: 1rem var(--font-mono);
            padding: 14px 16px;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: var(--accent);
        }

        .password-field {
            position: relative;
        }

        .password-field input {
            padding-right: 54px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            bottom: 8px;
            width: 36px;
            min-height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--line);
            background: transparent;
            color: var(--off-white);
            cursor: pointer;
            font-size: 1rem;
            letter-spacing: 0;
            margin: 0;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        button,
        .login-link,
        .back-link {
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            text-decoration: none;
            text-transform: uppercase;
            font: 700 0.86rem var(--font-mono);
            letter-spacing: 0.16em;
            cursor: pointer;
        }

        button {
            margin-top: 8px;
            background: var(--accent);
            color: var(--carbon);
        }

        .login-link {
            margin-top: 14px;
            color: var(--accent);
        }

        .back-link {
            margin-top: 10px;
            color: var(--off-white);
        }

        .note {
            margin-top: 22px;
            color: var(--muted);
            font-size: 0.78rem;
            line-height: 1.7;
        }

        .alert {
            margin-bottom: 18px;
            color: var(--accent);
            font-size: 0.86rem;
            line-height: 1.6;
        }

        @media (max-width: 560px) {
            .register-shell {
                padding: 26px;
            }

            .brand {
                flex-direction: column;
                gap: 10px;
            }

            .brand__label {
                text-align: left;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="register-shell">
        <div class="brand">
            <p class="brand__name">Depot Telur <span>36</span></p>
            <p class="brand__label">Register Area</p>
        </div>

        <?php if ($message !== '') { ?>
            <p class="alert"><?php echo h($message); ?></p>
        <?php } ?>

        <form action="" method="post">
            <label>
                Nama Lengkap
                <input type="text" name="nama_lengkap" autocomplete="name" required>
            </label>

            <div>
                <label>
                    Username
                    <input type="text" name="username" autocomplete="username" required>
                </label>


            </div>

            <label>
                Email
                <input type="email" name="email" autocomplete="email" required>
            </label>

            <div class="form-row">
                <label class="password-field">
                    Password
                    <input type="password" name="password" autocomplete="new-password" required>
                    <button type="button" class="toggle-password" aria-label="Tampilkan password">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </label>

                <label class="password-field">
                    Konfirmasi Password
                    <input type="password" name="confirm_password" autocomplete="new-password" required>
                    <button type="button" class="toggle-password" aria-label="Tampilkan password">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </label>
            </div>

            <button type="submit">Daftar</button>
        </form>

        <a href="login.php" class="login-link">Sudah Punya Akun? Login</a>
        <a href="index.html" class="back-link">Kembali ke Beranda</a>
    </main>
    <script>
        document.querySelectorAll('.toggle-password').forEach(function(button) {
            button.addEventListener('click', function() {
                var input = button.parentElement.querySelector('input');
                var isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                button.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });
    </script>
</body>
</html>
