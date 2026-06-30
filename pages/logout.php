<?php
require_once '../includes/sessao.php';

// destroy the session and send back to home
session_destroy();
redirecionar('../index.php');
?>
