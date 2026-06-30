<?php
$titulo_pagina = 'Início';
$raiz = '';

require_once 'includes/banco.php';
require_once 'includes/cabecalho.php';

$conn = conectar();

// pegar mensagens da url (tipo depois de login)
$msg = $_GET['msg'] ?? '';

// buscar todas as notícias, mais recentes primeiro
$sql = "SELECT n.id, n.titulo, n.conteudo, n.criado_em, u.nome as autor_nome
        FROM noticias n
        INNER JOIN usuarios u ON n.autor_id = u.id
        ORDER BY n.criado_em DESC";

$resultado = $conn->query($sql);
$noticias = [];

if ($resultado && $resultado->num_rows > 0) {
    while ($linha = $resultado->fetch_assoc()) {
        $noticias[] = $linha;
    }
}

$conn->close();

// pegar a primeira pra colocar em destaque
$destaque = array_shift($noticias) ?? null;
$demais   = $noticias;
?>

<?php if ($msg === 'login_ok'): ?>
    <div class="alerta alerta-sucesso">Login feito com sucesso! Bem-vindo de volta 😊</div>
<?php elseif ($msg === 'cadastro_ok'): ?>
    <div class="alerta alerta-sucesso">Conta criada com sucesso! Agora você já pode publicar notícias.</div>
<?php elseif ($msg === 'noticia_publicada'): ?>
    <div class="alerta alerta-sucesso">Notícia publicada! Ela já aparece aqui na lista.</div>
<?php elseif ($msg === 'noticia_deletada'): ?>
    <div class="alerta alerta-info">Notícia removida.</div>
<?php endif; ?>

<div class="secao-titulo">Últimas Notícias</div>

<?php if (!$destaque): ?>
    <div class="vazio">
        <p>Ainda não tem nenhuma notícia publicada.</p>
        <?php if (estaLogado()): ?>
            <a href="pages/nova-noticia.php" class="btn btn-primario">Publicar a primeira notícia</a>
        <?php else: ?>
            <a href="pages/login.php" class="btn btn-escuro">Entrar para publicar</a>
        <?php endif; ?>
    </div>
<?php else: ?>

<div class="grid-noticias">
    <!-- coluna principal -->
    <div>
        <!-- NOTÍCIA EM DESTAQUE -->
        <div class="noticia-destaque">
            <div class="noticia-titulo">
                <a href="pages/noticia.php?id=<?= $destaque['id'] ?>">
                    <?= htmlspecialchars($destaque['titulo']) ?>
                </a>
            </div>
            <p class="noticia-resumo">
                <?= htmlspecialchars(substr(strip_tags($destaque['conteudo']), 0, 280)) ?>...
            </p>
            <div class="noticia-meta">
                por <span class="autor"><?= htmlspecialchars($destaque['autor_nome']) ?></span>
                &nbsp;|&nbsp;
                <?= date('d/m/Y \à\s H:i', strtotime($destaque['criado_em'])) ?>
                &nbsp;|&nbsp;
                <a href="pages/noticia.php?id=<?= $destaque['id'] ?>">Ler mais →</a>
            </div>
        </div>

        <!-- DEMAIS NOTÍCIAS -->
        <?php if (!empty($demais)): ?>
            <?php foreach ($demais as $n): ?>
                <div class="noticia-card">
                    <div class="noticia-titulo">
                        <a href="pages/noticia.php?id=<?= $n['id'] ?>">
                            <?= htmlspecialchars($n['titulo']) ?>
                        </a>
                    </div>
                    <p class="noticia-resumo">
                        <?= htmlspecialchars(substr(strip_tags($n['conteudo']), 0, 150)) ?>...
                    </p>
                    <div class="noticia-meta">
                        por <span class="autor"><?= htmlspecialchars($n['autor_nome']) ?></span>
                        &nbsp;|&nbsp;
                        <?= date('d/m/Y', strtotime($n['criado_em'])) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-titulo">Publicar no portal</div>
        <?php if (estaLogado()): ?>
            <p style="font-size:14px; margin-bottom:14px; color:#555;">
                Você está logado como <strong><?= htmlspecialchars($_SESSION['usuario_nome']) ?></strong>. 
                Compartilhe uma notícia com todos!
            </p>
            <a href="pages/nova-noticia.php" class="btn btn-primario btn-bloco">+ Nova Notícia</a>
            <br>
            <a href="pages/minha-conta.php" class="btn btn-outline btn-bloco" style="margin-top:8px;">Minhas publicações</a>
        <?php else: ?>
            <p style="font-size:14px; margin-bottom:14px; color:#555;">
                Faça login para publicar notícias no portal e compartilhar com todos os leitores.
            </p>
            <a href="pages/login.php" class="btn btn-escuro btn-bloco">Entrar</a>
            <br>
            <a href="pages/cadastro.php" class="btn btn-outline btn-bloco" style="margin-top:8px;">Criar conta grátis</a>
        <?php endif; ?>

        <br>
        <div class="sidebar-titulo" style="margin-top:10px;">Sobre o Portal</div>
        <p style="font-size:13px; color:#666; line-height:1.6;">
            O InfoBR é um portal colaborativo onde qualquer pessoa pode criar uma conta e publicar notícias. 
            Projeto desenvolvido como trabalho da disciplina de Desenvolvimento Web.
        </p>
    </aside>
</div>

<?php endif; ?>

<?php require_once 'includes/rodape.php'; ?>
