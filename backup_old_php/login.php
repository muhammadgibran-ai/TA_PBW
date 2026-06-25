<?php
require_once __DIR__ . '/auth.php';
ensure_customer_order_tables();

$message = '';
$messageClass = 'note';

if (isset($_GET['error'])) {
    $message = $_GET['error'] === 'admin'
        ? 'Silakan login sebagai admin untuk mengakses dashboard.'
        : 'Username atau password tidak sesuai.';
}

if (isset($_GET['success']) && $_GET['success'] === 'register') {
    $message = 'Registrasi berhasil. Silakan login sebagai pelanggan.';
}

if (isset($_GET['success']) && $_GET['success'] === 'logout') {
    $message = 'Anda berhasil keluar.';
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, 'SELECT id_user, id_customer, nama_lengkap, username, email, password, role FROM users WHERE username = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = [
            'id_user' => $user['id_user'],
            'id_customer' => $user['id_customer'] ?? null,
            'nama_lengkap' => $user['nama_lengkap'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        if ($user['role'] === 'admin') {
            header('Location: dashboard.php');
            exit;
        }

        ensure_customer_profile($_SESSION['user']);
        header('Location: customer-dashboard.php');
        exit;
    } else {
        $message = 'Username atau password tidak sesuai.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Depot Telur 36</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Space+Mono:wght@400;700&display=swap"
        rel="stylesheet">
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
                url('images/toko1.jpeg') center / cover;
            color: var(--off-white);
            font-family: var(--font-mono);
        }

        .login-shell {
            width: min(100%, 460px);
            background: rgba(23, 23, 23, 0.92);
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
            font-size: clamp(3rem, 12vw, 5rem);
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

        input {
            width: 100%;
            border: 1px solid var(--line);
            background: var(--panel);
            color: var(--off-white);
            font: 1rem var(--font-mono);
            padding: 14px 16px;
            outline: none;
        }

        input:focus {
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

        button,
        .register-link,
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

        .back-link {
            margin-top: 14px;
            color: var(--off-white);

        }

        .register-link {
            margin-top: 14px;
            color: var(--accent);

        }

        .note {
            margin-top: 22px;
            color: var(--muted);
            font-size: 0.78rem;
            line-height: 1.7;
        }

        .note.success {
            color: var(--accent);
        }
    </style>
</head>

<body>
    <main class="login-shell">
        <div class="brand">
            <p class="brand__name">Depot Telur <span>36</span></p>
            <p class="brand__label">Login Area</p>
        </div>



        <?php if ($message !== '') { ?>
            <p class="<?php echo h($messageClass); ?>"><?php echo h($message); ?></p>
        <?php } ?>

        <form action="" method="post">
            <label>
                Username
                <input type="text" name="username" autocomplete="username" required>
            </label>

            <label class="password-field">
                Password
                <input type="password" name="password" autocomplete="current-password" required>
                <button type="button" class="toggle-password" aria-label="Tampilkan password" data-target="password">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                    </svg>
                </button>
            </label>

            <button type="submit" >Masuk</button>
        </form>
        <div class="form-row">
            <a href="register.php" class="register-link">Belum punya akun? Daftar di sini </a>
            <a style="text-align: right;" href="index.html" class="back-link">Kembali ke Beranda</a>
        </div>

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
