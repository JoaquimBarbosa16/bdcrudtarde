<?php
include_once './config/config.php';
include_once './classes/Usuario.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = new Usuario($db);
    $nome  = $_POST['nome'];
    $sexo  = $_POST['sexo'];
    $fone  = $_POST['fone'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $usuario->criar($nome, $sexo, $fone, $email, $senha);
    header('Location: portal.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTRAR USUÁRIO — Sistema</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-wrapper">
        <div class="panel panel-wide">
            <div class="panel-header">
                <div class="panel-tag">// novo registro</div>
                <div class="panel-title">CADAS<span>TRO</span></div>
            </div>
            <div class="panel-body">
                <form method="POST" autocomplete="off">
                    <div class="field-row">
                        <div class="field">
                            <label>── nome completo</label>
                            <input type="text" name="nome" placeholder="Nome Sobrenome" required>
                        </div>
                        <div class="field">
                            <label>── telefone</label>
                            <input type="text" name="fone" placeholder="(00) 00000-0000" required>
                        </div>
                    </div>
                    <div class="field">
                        <label>── gênero</label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="sexo" value="M" required>
                                Masculino
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="sexo" value="F">
                                Feminino
                            </label>
                        </div>
                    </div>
                    <div class="field">
                        <label>── endereço de e-mail</label>
                        <input type="email" name="email" placeholder="usuario@dominio.com" required>
                    </div>
                    <div class="field">
                        <label>── senha de acesso</label>
                        <input type="password" name="senha" placeholder="Mínimo 8 caracteres" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        ✦ &nbsp;REGISTRAR USUÁRIO
                    </button>
                </form>
                <div class="divider">ou</div>
                <div style="text-align:center;">
                    <a href="index.php" class="link">← Voltar para login</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
