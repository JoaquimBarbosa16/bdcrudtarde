<?php
session_start();
include_once './config/config.php';
include_once './classes/Usuario.php';
$usuario = new Usuario($db);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        if ($dados_usuario = $usuario->login($email, $senha)) {
            $_SESSION['usuario_id'] = $dados_usuario['id'];
            header('Location: portal.php');
            exit();
        } else {
            $mensagem_erro = "Credenciais inválidas. Verifique e tente novamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUTENTICAÇÃO — Sistema</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .hex-pattern {
            position: fixed;
            top: 0; right: 0;
            width: 40%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            opacity: 0.035;
        }
        .hex-pattern svg { width: 100%; height: 100%; }
        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.82rem;
            color: var(--text-muted);
        }
        .login-footer a { color: var(--amber); text-decoration: none; }
        .login-footer a:hover { color: var(--amber-bright); }
        .logo-mark {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 0.6rem;
        }
        .logo-mark-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--amber));
            opacity: 0.4;
        }
        .logo-mark-icon {
            width: 24px; height: 24px;
            border: 1px solid var(--amber);
            display: flex; align-items: center; justify-content: center;
            font-family: var(--font-mono);
            font-size: 0.7rem;
            color: var(--amber);
        }
    </style>
</head>
<body>
    <div class="hex-pattern">
        <svg viewBox="0 0 400 800" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="hex" x="0" y="0" width="50" height="86.6" patternUnits="userSpaceOnUse">
                    <polygon points="25,2 48,14.3 48,38.9 25,51.2 2,38.9 2,14.3" fill="none" stroke="#e88200" stroke-width="0.8"/>
                    <polygon points="25,45 48,57.3 48,81.9 25,94.2 2,81.9 2,57.3" fill="none" stroke="#e88200" stroke-width="0.8"/>
                </pattern>
            </defs>
            <rect width="400" height="800" fill="url(#hex)"/>
        </svg>
    </div>

    <div class="page-wrapper">
        <div class="panel">
            <div class="panel-header">
                <div class="logo-mark">
                    <div class="logo-mark-icon">⬡</div>
                    <div class="logo-mark-line"></div>
                </div>
                <div class="panel-tag">// sistema de controle v1.0</div>
                <div class="panel-title">AUTEN<span>TI</span>CAÇÃO</div>
            </div>
            <div class="panel-body">
                <form method="POST" autocomplete="off">
                    <div class="field">
                        <label>── endereço de e-mail</label>
                        <input type="email" name="email" placeholder="usuario@dominio.com" required>
                    </div>
                    <div class="field">
                        <label>── senha de acesso</label>
                        <input type="password" name="senha" placeholder="••••••••" required>
                    </div>
                    <?php if (isset($mensagem_erro)): ?>
                        <div class="alert alert-error">⚠ <?php echo $mensagem_erro; ?></div>
                    <?php endif; ?>
                    <button type="submit" name="login" class="btn btn-primary">
                        ▶ &nbsp;ACESSAR SISTEMA
                    </button>
                </form>
                <div class="divider">sem conta</div>
                <div class="login-footer">
                    <a href="registrar.php">→ Criar novo registro de usuário</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
