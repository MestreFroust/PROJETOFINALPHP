<?php
require_once '../includes/sessao.php';
require_once '../includes/banco.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: ../index.php");
    exit;
}

$conn = conectar();

$stmt = $conn->prepare("
    SELECT n.id, n.titulo, n.conteudo, n.criado_em, n.atualizado_em, n.autor_id,
           u.nome as autor_nome
    FROM noticias n
    INNER JOIN usuarios u ON n.autor_id = u.id
    WHERE n.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    $stmt->close();
    $conn->close();
    // notícia não encontrada
    header("Location: ../index.php");
    exit;
}

$noticia = $resultado->fetch_assoc();
$stmt->close();
$conn->close();

$titulo_pagina = $noticia['titulo'];
$usuario = usuarioLogado();
$e_o_autor = $usuario && $usuario['id'] == $noticia['autor_id'];

require_once '../includes/cabecalho.php';
?>

<a href="../index.php" class="link-voltar">← Voltar para todas as notícias</a>

<div class="noticia-completa">
    <h1><?= htmlspecialchars($noticia['titulo']) ?></h1>

    <div class="meta-completa">
        Publicado por <strong><?= htmlspecialchars($noticia['autor_nome']) ?></strong>
        em <?= date('d/m/Y \à\s H:i', strtotime($noticia['criado_em'])) ?>
        <?php if ($noticia['atualizado_em'] !== $noticia['criado_em']): ?>
            &nbsp;&bull;&nbsp; <em>Atualizado em <?= date('d/m/Y', strtotime($noticia['atualizado_em'])) ?></em>
        <?php endif; ?>
    </div>

    <div class="conteudo-noticia">
        <?php
        // cada parágrafo separado por linha em branco
        $paragrafos = explode("\n", nl2br(htmlspecialchars($noticia['conteudo'])));
        foreach ($paragrafos as $p) {
            $p = trim($p);
            if (!empty($p)) {
                echo "<p>$p</p>";
            }
        }
        ?>
    </div>

    <?php if ($e_o_autor): ?>
        <div class="acoes-noticia">
            <a href="editar-noticia.php?id=<?= $noticia['id'] ?>" class="btn btn-escuro">✏️ Editar notícia</a>
            <a href="deletar-noticia.php?id=<?= $noticia['id'] ?>" 
               class="btn btn-perigo"
               onclick="return confirm('Tem certeza que quer deletar essa notícia? Não tem como desfazer.')">
               🗑️ Deletar
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/rodape.php'; ?>
