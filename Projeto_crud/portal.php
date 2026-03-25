<?php
session_start();
include_once './config/config.php';
include_once './classes/Usuario.php';
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}
$usuario = new Usuario($db);
if (isset($_GET['deletar'])) {
    $id = $_GET['deletar'];
    $usuario->deletar($id);
    header('Location: portal.php');
    exit();
}
$dados_usuario = $usuario->lerPorId($_SESSION['usuario_id']);
$nome_usuario  = $dados_usuario['nome'];
$dados = $usuario->ler();

// Contar usuários
$total_stmt = $usuario->ler();
$total = $total_stmt->rowCount();

function saudacao() {
    $hora = date('H');
    if ($hora >= 6  && $hora < 12) return "Bom dia";
    if ($hora >= 12 && $hora < 18) return "Boa tarde";
    return "Boa noite";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PORTAL — Sistema</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .confirm-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.75);
            z-index: 200;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(2px);
        }
        .confirm-overlay.active { display: flex; }
        .confirm-box {
            background: var(--bg-panel);
            border: 1px solid var(--border);
            border-top: 2px solid var(--danger);
            padding: 2rem;
            max-width: 380px;
            width: 100%;
            position: relative;
            animation: panelIn 0.3s ease forwards;
        }
        .confirm-box::before {
            content: '';
            position: absolute;
            top: -1px; right: -1px;
            width: 16px; height: 16px;
            border-top: 2px solid var(--danger);
            border-right: 2px solid var(--danger);
        }
        .confirm-title {
            font-family: var(--font-display);
            font-size: 1.1rem;
            font-weight: 900;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--danger);
            margin-bottom: 0.5rem;
        }
        .confirm-msg {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
        }
        .confirm-actions { display: flex; gap: 0.75rem; }
        .btn-confirm-delete {
            background: var(--danger);
            border-color: var(--danger);
            color: #fff;
            padding: 0.6rem 1.2rem;
            font-family: var(--font-display);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: opacity 0.2s;
        }
        .btn-confirm-delete:hover { opacity: 0.85; }
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-muted);
            font-family: var(--font-mono);
            font-size: 0.8rem;
            letter-spacing: 0.1em;
        }
        .stats-bar {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .stat-item {
            font-family: var(--font-mono);
            font-size: 0.7rem;
            color: var(--text-muted);
        }
        .stat-item strong {
            display: block;
            font-size: 1.4rem;
            color: var(--amber);
            font-family: var(--font-display);
            font-weight: 900;
            line-height: 1;
            margin-bottom: 0.2rem;
        }
    </style>
</head>
<body>
    <nav class="topbar">
        <div class="topbar-brand">SYS<span>CTRL</span></div>
        <div class="topbar-right">
            <div class="greeting">
                <span class="status-dot"></span>
                <?php echo saudacao(); ?>, <strong><?php echo htmlspecialchars($nome_usuario); ?></strong>
            </div>
            <a href="registrar.php" class="btn btn-ghost" style="font-size:0.72rem; padding: 0.35rem 0.85rem;">
                + NOVO
            </a>
            <a href="logout.php" class="btn btn-ghost" style="font-size:0.72rem; padding: 0.35rem 0.85rem;">
                ⏻ SAIR
            </a>
        </div>
    </nav>

    <div class="main-content">
        <div class="stats-bar">
            <div class="stat-item">
                <strong><?php echo $total; ?></strong>
                usuários registrados
            </div>
        </div>

        <div class="section-header">
            <div class="section-title">LISTA DE <span>USUÁRIOS</span></div>
            <div class="record-count" id="record-count"></div>
        </div>

        <div class="table-wrap">
            <table id="user-table">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Nome</th>
                        <th>Gênero</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $rows = [];
                    while ($row = $dados->fetch(PDO::FETCH_ASSOC)):
                        $rows[] = $row;
                    ?>
                    <tr>
                        <td><span class="id-badge"><?php echo str_pad($row['id'], 3, '0', STR_PAD_LEFT); ?></span></td>
                        <td><?php echo htmlspecialchars($row['nome']); ?></td>
                        <td>
                            <span class="sexo-badge <?php echo $row['sexo'] === 'M' ? 'sexo-m' : 'sexo-f'; ?>">
                                <?php echo $row['sexo'] === 'M' ? 'MASC' : 'FEM'; ?>
                            </span>
                        </td>
                        <td style="font-family:var(--font-mono); font-size:0.82rem; color:var(--text-secondary);">
                            <?php echo htmlspecialchars($row['fone']); ?>
                        </td>
                        <td style="font-family:var(--font-mono); font-size:0.8rem; color:var(--text-secondary);">
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">EDITAR</a>
                                <button onclick="confirmarDelete(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['nome']); ?>')" class="btn btn-danger">DELETAR</button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">// nenhum registro encontrado</div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- CONFIRM MODAL -->
    <div class="confirm-overlay" id="confirm-overlay">
        <div class="confirm-box">
            <div class="confirm-title">⚠ Confirmar exclusão</div>
            <div class="confirm-msg" id="confirm-msg">Tem certeza que deseja deletar este usuário? Esta ação não pode ser desfeita.</div>
            <div class="confirm-actions">
                <a href="#" id="confirm-delete-btn" class="btn-confirm-delete">DELETAR</a>
                <button onclick="fecharConfirm()" class="btn btn-ghost" style="font-size:0.8rem;">Cancelar</button>
            </div>
        </div>
    </div>

    <script>
        function confirmarDelete(id, nome) {
            document.getElementById('confirm-msg').textContent = `Deletar "${nome}"? Esta ação não pode ser desfeita.`;
            document.getElementById('confirm-delete-btn').href = `deletar.php?id=${id}`;
            document.getElementById('confirm-overlay').classList.add('active');
        }
        function fecharConfirm() {
            document.getElementById('confirm-overlay').classList.remove('active');
        }
        document.getElementById('confirm-overlay').addEventListener('click', function(e) {
            if (e.target === this) fecharConfirm();
        });

        // Record count
        const rows = document.querySelectorAll('#user-table tbody tr:not(:has(.empty-state))');
        document.getElementById('record-count').textContent = rows.length + ' registro(s)';
    </script>
</body>
</html>
