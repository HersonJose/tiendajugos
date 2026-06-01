<?php
session_start();

// Dentro de admin/login.php y admin/panel.php
require_once '../includes/config.php';

// Si ya está logueado, redirigir al panel
if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header('Location: panel.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Credenciales fijas (seguras)
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged'] = true;
        $_SESSION['admin_user']   = 'admin';
        header('Location: panel.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | FreshSip</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0a0f;
            --bg2: #111118;
            --bg3: #1a1a24;
            --card: #16161f;
            --border: rgba(255,255,255,0.07);
            --accent: #7fff6e;
            --accent2: #ffce3d;
            --accent3: #ff6b6b;
            --text: #f0f0f5;
            --text-muted: #8888a0;
            --font-head: 'Syne', sans-serif;
            --font-body: 'DM Sans', sans-serif;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--font-body);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Fondo animado */
        .bg-glow {
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 30% 40%, rgba(127,255,110,0.06) 0%, transparent 70%),
                radial-gradient(ellipse 40% 60% at 70% 70%, rgba(255,206,61,0.04) 0%, transparent 60%);
            pointer-events: none;
        }

        .grid-lines {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        /* LOGIN BOX */
        .login-wrap {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 24px;
        }

        .login-box {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px 36px;
            box-shadow: 0 24px 64px rgba(0,0,0,0.5);
        }

        /* LOGO */
        .login-logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-logo .icon {
            font-size: 2.8rem;
            display: block;
            margin-bottom: 10px;
        }

        .login-logo h1 {
            font-family: var(--font-head);
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .login-logo p {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-top: 4px;
            font-weight: 300;
        }

        /* FORM */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            padding: 13px 16px;
            font-family: var(--font-body);
            font-size: 0.95rem;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-group input:focus {
            border-color: rgba(127,255,110,0.4);
            box-shadow: 0 0 0 3px rgba(127,255,110,0.08);
        }

        .form-group input::placeholder { color: var(--text-muted); }

        /* ERROR */
        .error-msg {
            background: rgba(255,107,107,0.1);
            border: 1px solid rgba(255,107,107,0.3);
            border-radius: 10px;
            padding: 12px 16px;
            color: var(--accent3);
            font-size: 0.85rem;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* BUTTON */
        .login-btn {
            width: 100%;
            background: var(--accent);
            color: #0a0a0f;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-family: var(--font-head);
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all .25s;
            margin-top: 8px;
            letter-spacing: 0.02em;
        }

        .login-btn:hover {
            opacity: 0.88;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(127,255,110,0.25);
        }

        .login-btn:active { transform: translateY(0); }

        /* FOOTER LINK */
        .login-footer {
            text-align: center;
            margin-top: 24px;
        }

        .login-footer a {
            color: var(--text-muted);
            font-size: 0.82rem;
            text-decoration: none;
            transition: color .2s;
        }

        .login-footer a:hover { color: var(--accent); }

        /* BADGE */
        .admin-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: rgba(127,255,110,0.08);
            border: 1px solid rgba(127,255,110,0.15);
            border-radius: 99px;
            padding: 5px 14px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--accent);
            width: fit-content;
            margin: 0 auto 24px;
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin: 24px 0;
        }
    </style>
</head>
<body>

<div class="bg-glow"></div>
<div class="grid-lines"></div>

<div class="login-wrap">
    <div class="login-box">

        <div class="login-logo">
            <span class="icon">🥤</span>
            <h1>FreshSip Store</h1>
            <p>Panel de Administración</p>
        </div>

        <div class="admin-badge">🔐 Acceso restringido</div>

        <?php if ($error): ?>
        <div class="error-msg">
            ⚠️ <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Usuario</label>
                <input type="text" name="username" placeholder="admin" autocomplete="username" required>
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
            </div>
            <button type="submit" class="login-btn">Ingresar al Panel</button>
        </form>

        <div class="divider"></div>

        <div class="login-footer">
            <a href="../index.php">← Volver a la tienda</a>
        </div>

    </div>
</div>

</body>
</html>
