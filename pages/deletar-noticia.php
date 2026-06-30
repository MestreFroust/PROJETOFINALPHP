<?php
// página só de processamento, sem interface
require_once '../includes/sessao.php';
require_once '../includes/banco.php';

exigirLogin();

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    redirecionar('../index.php');
}

$conn = conectar();

// só deleta se for o autor - segurança dupla!
$stmt = $conn->prepare("DELETE FROM noticias WHERE id = ? AND autor_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['usuario_id']);
$stmt->execute();

$deletou = $stmt->affected_rows > 0;
$stmt->close();
$conn->close();

if ($deletou) {
    redirecionar('../index.php?msg=noticia_deletada');
} else {
    // se não deletou, ou não era autor ou não existia
    redirecionar('../index.php');
}
?>
