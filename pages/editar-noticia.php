<?php
$titulo_pagina = 'Editar Notícia';
require_once '../includes/sessao.php';
require_once '../includes/banco.php';

exigirLogin();

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    redirecionar('../index.php');
}

$conn = conectar();

// buscar a notícia e checar se o usuário é o autor
$stmt = $conn->prepare("SELECT id, titulo, conteudo, autor_id FROM noticias WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    $stmt->close();
    $conn->close();
    redirecionar('../index.php');
}

$noticia = $resultado->fetch_assoc();
$stmt->close();

// só o autor pode editar
if ($noticia['autor_id'] != $_SESSION['usuario_id']) {
    $conn->close();
    redirecionar('../index.php');
}

$erro  = '';
$titulo_campo = $noticia['titulo'];
$conteudo     = $noticia['conteudo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo_campo = trim($_POST['titulo']   ?? '');
    $conteudo     = trim($_POST['conteudo'] ?? '');

    if (empty($titulo_campo)) {
        $erro = 'O título não pode ficar vazio.';
    } elseif (empty($conteudo)) {
        $erro = 'O conteúdo não pode ficar vazio.';
    } else {
        $stmt2 = $conn->prepare("UPDATE noticias SET titulo = ?, conteudo = ? WHERE id = ? AND autor_id = ?");
        $stmt2->bind_param("ssii", $titulo_campo, $conteudo, $id, $_SESSION['usuario_id']);

        if ($stmt2->execute()) {
            $stmt2->close();
            $conn->close();
            redirecionar("noticia.php?id=$id&msg=editada");
        } else {
            $erro = 'Erro ao salvar as alterações. Tente novamente.';
        }
        $stmt2->close();
    }
}

$conn->close();

require_once '../includes/cabecalho.php';
?>

<a href="noticia.php?id=<?= $id ?>" class="link-voltar">← Voltar para a notícia</a>

<div class="form-container-grande">
    <h2 class="form-titulo">Editar notícia</h2>
    <p class="form-subtitulo">Faça as alterações necessárias e clique em salvar.</p>

    <?php if ($erro): ?>
        <div class="alerta alerta-erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-grupo">
            <label for="titulo">Título *</label>
            <input type="text" id="titulo" name="titulo"
                   value="<?= htmlspecialchars($titulo_campo) ?>"
                   maxlength="200"
                   required>
        </div>

        <div class="form-grupo">
            <label for="conteudo">Conteúdo *</label>
            <textarea id="conteudo" name="conteudo" required><?= htmlspecialchars($conteudo) ?></textarea>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primario">Salvar alterações</button>
            <a href="noticia.php?id=<?= $id ?>" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once '../includes/rodape.php'; ?>
