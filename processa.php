<?php
include 'cabecalho.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $busca = trim($_GET['txt_busca'] ?? '');

    if ($busca === '') {
        header('Location: index.php');
        exit;
    }

    echo '<div class="resultado">';
    echo '<h2>Resultado da Busca</h2>';
    echo '<p>Você pesquisou por: <strong>' . htmlspecialchars($busca) . '</strong></p>';
    echo '<p>(Aqui entraria a consulta ao plantel real de cavalos do Haras Prime.)</p>';
    echo '</div>';
}
