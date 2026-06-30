<?php
require_once __DIR__ . '/sessao.php';
$usuario = usuarioLogado();

// pegar a data em português
setlocale(LC_TIME, 'pt_BR.UTF-8', 'pt_BR', 'portuguese');
$data = date('l, d \d\e F \d\e Y');
// tradução manual caso o locale não funcione no servidor
$dias = ['Sunday'=>'Domingo','Monday'=>'Segunda-feira','Tuesday'=>'Terça-feira','Wednesday'=>'Quarta-feira','Thursday'=>'Quinta-feira','Friday'=>'Sexta-feira','Saturday'=>'Sábado'];
$meses = ['January'=>'Janeiro','February'=>'Fevereiro','March'=>'Março','April'=>'Abril','May'=>'Maio','June'=>'Junho','July'=>'Julho','August'=>'Agosto','September'=>'Setembro','October'=>'Outubro','November'=>'Novembro','December'=>'Dezembro'];
$data_ptbr = $dias[date('l')] . ', ' . date('d') . ' de ' . $meses[date('F')] . ' de ' . date('Y');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titulo_pagina) ? htmlspecialchars($titulo_pagina) . ' | ' : '' ?>Portal InfoBR</title>
    <!-- caminho do css muda dependendo de onde o arquivo está -->
    <link rel="stylesheet" href="<?= isset($raiz) ? $raiz : '../' ?>assets/css/estilo.css">
</head>
<body>

<header>
    <div class="header-topo">
        <span class="data-hoje"><?= $data_ptbr ?></span>
        <div class="usuario-info">
            <?php if ($usuario): ?>
                Olá, <strong><?= htmlspecialchars($usuario['nome']) ?></strong>
                <a href="<?= isset($raiz) ? $raiz : '../' ?>pages/minha-conta.php">Minha Conta</a>
                <a href="<?= isset($raiz) ? $raiz : '../' ?>pages/logout.php">Sair</a>
            <?php else: ?>
                <a href="<?= isset($raiz) ? $raiz : '../' ?>pages/login.php">Entrar</a>
                <a href="<?= isset($raiz) ? $raiz : '../' ?>pages/cadastro.php">Cadastrar</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="header-logo">
        <h1>Info<span>BR</span></h1>
        <p class="subtitulo">Seu portal de notícias</p>
    </div>
</header>

<nav>
    <ul>
        <li><a href="<?= isset($raiz) ? $raiz : '../' ?>index.php">Início</a></li>
        <?php if ($usuario): ?>
            <li><a href="<?= isset($raiz) ? $raiz : '../' ?>pages/nova-noticia.php">Publicar Notícia</a></li>
            <li><a href="<?= isset($raiz) ? $raiz : '../' ?>pages/minha-conta.php">Minha Conta</a></li>
            <li><a href="<?= isset($raiz) ? $raiz : '../' ?>pages/logout.php">Sair</a></li>
        <?php else: ?>
            <li><a href="<?= isset($raiz) ? $raiz : '../' ?>pages/login.php">Entrar</a></li>
            <li><a href="<?= isset($raiz) ? $raiz : '../' ?>pages/cadastro.php">Cadastrar-se</a></li>
        <?php endif; ?>
    </ul>
</nav>

<main>
<div class="container">
