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
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome       = trim($_POST['txt_nome'] ?? '');
    $idadeTexto = trim($_POST['num_idade'] ?? '');
    $valorTexto = trim($_POST['num_valor'] ?? '');
    $parcelas   = trim($_POST['sel_parcelas'] ?? '');

    if ($nome === '' || $idadeTexto === '' || $valorTexto === '' || $parcelas === '') {
        header('Location: index.php');
        exit;
    }

    $idade    = (int) $idadeTexto;
    $valor    = (float) $valorTexto;
    $parcelas = (int) $parcelas;

