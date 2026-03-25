<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}
include_once './config/config.php';
include_once './classes/Usuario.php';
$usuario = new Usuario($db);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = $_POST['id'];
    $nome  = $_POST['nome'];
    $sexo  = $_POST['sexo'];
    $fone  = $_POST['fone'];
    $email = $_POST['email'];
    $usuario->atualizar($id, $nome, $sexo, $fone, $email);
    header('Location: portal.php');
    exit();
}
if (isset($_GET['id'])) {
    $id  = $_GET['id'];
    $row = $usuario->lerPorId($id);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDITAR USUÁRIO — Sistema</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-id-label {
            font-family: var(--font-mono);
            font-size: 0.72rem;
            color: var(--text-muted);
            margin-bottom: 0.25rem;
        }
        .edit-id-value {
            font-family: var(--font-display);
            font-size: 1.6rem;
            font-weight: 900;
            color: var(--amber);
            letter-spacing: 0.1em;
            line-height: 1;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <div class="panel panel-wide">
            <div class="panel-header">
                <div class="panel-tag">// modificar registro</div>
                <div class="panel-title">EDITAR <span>USUÁRIO</span></div>
            </div>
            <div class="panel-body">
                <div class="edit-id-label">ID DO REGISTRO</div>
                <div class="edit-id-value">#<?php echo str_pad($row['id'], 3, '0', STR_PAD_LEFT); ?></div>

                <form method="POST" autocomplete="off">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <div class="field-row">
                        <div class="field">
                            <label>── nome completo</label>
                            <input type="text" name="nome" value="<?php echo htmlspecialchars($row['nome']); ?>" required>
                        </div>
                        <div class="field">
                            <label>── telefone</label>
                            <input type="text" name="fone" value="<?php echo htmlspecialchars($row['fone']); ?>" required>
                        </div>
                    </div>

                    <div class="field">
                        <label>── gênero</label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="sexo" value="M"
                                    <?php echo ($row['sexo'] === 'M') ? 'checked' : ''; ?> required>
                                Masculino
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="sexo" value="F"
                                    <?php echo ($row['sexo'] === 'F') ? 'checked' : ''; ?>>
                                Feminino
                            </label>
                        </div>
                    </div>

                    <div class="field">
                        <label>── endereço de e-mail</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        ✎ &nbsp;SALVAR ALTERAÇÕES
                    </button>
                </form>

                <div class="divider">ou</div>
                <div style="text-align:center;">
                    <a href="portal.php" class="link">← Cancelar e voltar ao portal</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
