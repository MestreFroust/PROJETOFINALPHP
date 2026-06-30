<?php
$titulo_pagina = 'Minha Conta';
require_once '../includes/sessao.php';
require_once '../includes/banco.php';

exigirLogin();

$usuario  = usuarioLogado();
$erro     = '';
$sucesso  = '';
$aba      = $_GET['aba'] ?? 'noticias';
$msg_get  = $_GET['msg'] ?? '';

$conn = conectar();

// processar formulário de edição de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {

    if ($_POST['acao'] === 'editar_perfil') {
        $novo_nome  = trim($_POST['nome']  ?? '');
        $novo_email = trim($_POST['email'] ?? '');
        $senha_atual = $_POST['senha_atual'] ?? '';
        $nova_senha  = $_POST['nova_senha']  ?? '';
        $nova_senha2 = $_POST['nova_senha2'] ?? '';

        if (empty($novo_nome) || empty($novo_email)) {
            $erro = 'Nome e e-mail são obrigatórios.';
        } elseif (!filter_var($novo_email, FILTER_VALIDATE_EMAIL)) {
            $erro = 'Digite um e-mail válido.';
        } else {
            // checar se email já existe em outro usuário
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $novo_email, $usuario['id']);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $erro = 'Esse e-mail já está sendo usado por outra conta.';
            } else {
                // se quer mudar a senha, validar
                $atualizar_senha = false;
                $hash_nova = '';

                if (!empty($nova_senha)) {
                    // buscar senha atual do banco
                    $stmt2 = $conn->prepare("SELECT senha FROM usuarios WHERE id = ?");
                    $stmt2->bind_param("i", $usuario['id']);
                    $stmt2->execute();
                    $r = $stmt2->get_result()->fetch_assoc();
                    $stmt2->close();

                    if (!password_verify($senha_atual, $r['senha'])) {
                        $erro = 'A senha atual está incorreta.';
                    } elseif (strlen($nova_senha) < 6) {
                        $erro = 'A nova senha precisa ter pelo menos 6 caracteres.';
                    } elseif ($nova_senha !== $nova_senha2) {
                        $erro = 'As novas senhas não conferem.';
                    } else {
                        $atualizar_senha = true;
                        $hash_nova = password_hash($nova_senha, PASSWORD_DEFAULT);
                    }
                }

                if (empty($erro)) {
                    if ($atualizar_senha) {
                        $stmt3 = $conn->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ? WHERE id = ?");
                        $stmt3->bind_param("sssi", $novo_nome, $novo_email, $hash_nova, $usuario['id']);
                    } else {
                        $stmt3 = $conn->prepare("UPDATE usuarios SET nome = ?, email = ? WHERE id = ?");
                        $stmt3->bind_param("ssi", $novo_nome, $novo_email, $usuario['id']);
                    }

                    if ($stmt3->execute()) {
                        // atualizar sessão
                        $_SESSION['usuario_nome']  = $novo_nome;
                        $_SESSION['usuario_email'] = $novo_email;
                        $usuario['nome']  = $novo_nome;
                        $usuario['email'] = $novo_email;
                        $sucesso = 'Dados atualizados com sucesso!';
                    } else {
                        $erro = 'Erro ao salvar as alterações.';
                    }
                    $stmt3->close();
                }
            }
            $stmt->close();
        }
        $aba = 'perfil';

    } elseif ($_POST['acao'] === 'deletar_conta') {
        $senha_confirm = $_POST['senha_confirm'] ?? '';

        $stmt = $conn->prepare("SELECT senha FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $usuario['id']);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!password_verify($senha_confirm, $r['senha'])) {
            $erro = 'Senha incorreta. Conta não foi deletada.';
            $aba = 'perfil';
        } else {
            $stmt2 = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt2->bind_param("i", $usuario['id']);
            $stmt2->execute();
            $stmt2->close();
            $conn->close();
            session_destroy();
            redirecionar('../index.php');
        }
    }
}

// buscar notícias do usuário
$stmt_noticias = $conn->prepare("SELECT id, titulo, criado_em FROM noticias WHERE autor_id = ? ORDER BY criado_em DESC");
$stmt_noticias->bind_param("i", $usuario['id']);
$stmt_noticias->execute();
$res_noticias = $stmt_noticias->get_result();
$minhas_noticias = [];
while ($linha = $res_noticias->fetch_assoc()) {
    $minhas_noticias[] = $linha;
}
$stmt_noticias->close();
$conn->close();

require_once '../includes/cabecalho.php';
?>

<h2 style="margin-bottom:20px;">Minha Conta</h2>

<?php if ($msg_get === 'deletada'): ?>
    <div class="alerta alerta-info">Notícia deletada com sucesso.</div>
<?php endif; ?>

<div class="painel-usuario">
    <!-- SIDEBAR DO PERFIL -->
    <aside>
        <div class="card-perfil">
            <div class="avatar"><?= strtoupper(substr($usuario['nome'], 0, 1)) ?></div>
            <div class="perfil-nome"><?= htmlspecialchars($usuario['nome']) ?></div>
            <div class="perfil-email"><?= htmlspecialchars($usuario['email']) ?></div>
            <div class="perfil-links">
                <a href="?aba=noticias" class="btn <?= $aba === 'noticias' ? 'btn-escuro' : 'btn-outline' ?> btn-bloco">
                    📰 Minhas notícias (<?= count($minhas_noticias) ?>)
                </a>
                <a href="?aba=perfil" class="btn <?= $aba === 'perfil' ? 'btn-escuro' : 'btn-outline' ?> btn-bloco">
                    ✏️ Editar perfil
                </a>
                <a href="nova-noticia.php" class="btn btn-primario btn-bloco">+ Nova notícia</a>
            </div>
        </div>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <div>
        <?php if ($erro): ?>
            <div class="alerta alerta-erro"><?= htmlspecialchars($erro) ?></div>
        <?php elseif ($sucesso): ?>
            <div class="alerta alerta-sucesso"><?= htmlspecialchars($sucesso) ?></div>
        <?php endif; ?>

        <?php if ($aba === 'noticias'): ?>
            <!-- LISTA DE NOTÍCIAS -->
            <div class="card-conteudo">
                <div class="card-titulo">
                    <span>Minhas notícias publicadas</span>
                    <a href="nova-noticia.php" class="btn btn-primario" style="padding:6px 14px; font-size:12px;">+ Nova</a>
                </div>

                <?php if (empty($minhas_noticias)): ?>
                    <div class="vazio">
                        <p>Você ainda não publicou nenhuma notícia.</p>
                        <a href="nova-noticia.php" class="btn btn-primario">Publicar minha primeira notícia</a>
                    </div>
                <?php else: ?>
                    <table class="tabela-noticias">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Data</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($minhas_noticias as $n): ?>
                                <tr>
                                    <td>
                                        <a href="noticia.php?id=<?= $n['id'] ?>">
                                            <?= htmlspecialchars($n['titulo']) ?>
                                        </a>
                                    </td>
                                    <td style="white-space:nowrap; color:#888;">
                                        <?= date('d/m/Y', strtotime($n['criado_em'])) ?>
                                    </td>
                                    <td>
                                        <div class="acoes-tabela">
                                            <a href="editar-noticia.php?id=<?= $n['id'] ?>" 
                                               class="btn btn-escuro" 
                                               style="padding:5px 10px; font-size:11px;">Editar</a>
                                            <a href="deletar-noticia.php?id=<?= $n['id'] ?>" 
                                               class="btn btn-perigo"
                                               style="padding:5px 10px; font-size:11px;"
                                               onclick="return confirm('Deletar essa notícia?')">Deletar</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <!-- EDITAR PERFIL -->
            <div class="card-conteudo">
                <div class="card-titulo">Editar meus dados</div>

                <form method="POST" action="">
                    <input type="hidden" name="acao" value="editar_perfil">

                    <div class="form-grupo">
                        <label>Nome completo *</label>
                        <input type="text" name="nome" 
                               value="<?= htmlspecialchars($usuario['nome']) ?>" 
                               required>
                    </div>

                    <div class="form-grupo">
                        <label>E-mail *</label>
                        <input type="email" name="email" 
                               value="<?= htmlspecialchars($usuario['email']) ?>" 
                               required>
                    </div>

                    <hr style="margin:20px 0; border:none; border-top:1px solid #eee;">
                    <p style="font-size:13px; color:#888; margin-bottom:15px;">
                        Deixe em branco para não alterar a senha.
                    </p>

                    <div class="form-grupo">
                        <label>Senha atual <span style="font-weight:normal;color:#aaa;">(preencha só se quiser trocar)</span></label>
                        <input type="password" name="senha_atual" placeholder="••••••••">
                    </div>

                    <div class="form-grupo">
                        <label>Nova senha</label>
                        <input type="password" name="nova_senha" placeholder="••••••••">
                    </div>

                    <div class="form-grupo">
                        <label>Confirmar nova senha</label>
                        <input type="password" name="nova_senha2" placeholder="••••••••">
                    </div>

                    <button type="submit" class="btn btn-primario">Salvar alterações</button>
                </form>

                <hr style="margin:30px 0; border:none; border-top:1px solid #eee;">

                <!-- DELETAR CONTA -->
                <details style="margin-top:10px;">
                    <summary style="cursor:pointer; color:#c0392b; font-size:13px; font-family:Arial,sans-serif; font-weight:bold; user-select:none;">
                        ⚠️ Zona de perigo — Deletar minha conta
                    </summary>
                    <div style="margin-top:15px; background:#fff5f5; padding:15px; border:1px solid #fcc; border-radius:3px;">
                        <p style="font-size:13px; color:#721c24; margin-bottom:12px;">
                            <strong>Atenção:</strong> Isso vai deletar sua conta e todas as suas notícias permanentemente. Essa ação não pode ser desfeita.
                        </p>
                        <form method="POST" action="" onsubmit="return confirm('CUIDADO! Isso vai deletar sua conta e todas suas notícias. Tem certeza?')">
                            <input type="hidden" name="acao" value="deletar_conta">
                            <div class="form-grupo">
                                <label>Digite sua senha para confirmar</label>
                                <input type="password" name="senha_confirm" placeholder="Sua senha atual" required>
                            </div>
                            <button type="submit" class="btn btn-perigo">Deletar minha conta</button>
                        </form>
                    </div>
                </details>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/rodape.php'; ?>
