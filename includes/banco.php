<?php
// Configurações do banco de dados
// ATENÇÃO: trocar pelos dados do seu servidor!
define('DB_HOST', 'localhost');
define('DB_NOME', 'portal_noticias');
define('DB_USUARIO', 'root');
define('DB_SENHA', '');

function conectar() {
    $conn = new mysqli(DB_HOST, DB_USUARIO, DB_SENHA, DB_NOME);

    if ($conn->connect_error) {
        die("Erro ao conectar com o banco: " . $conn->connect_error);
    }

    $conn->set_charset("utf8");
    return $conn;
}
?>
