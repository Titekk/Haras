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
    
    if ($parcelas === 12) {
        $valorTotal = $valor * 1.05;
    } elseif ($parcelas === 24) {
        $valorTotal = $valor * 1.12;
    } else {
        $valorTotal = $valor;
        $parcelas   = 1;
    }

    $valorParcela = $valorTotal / $parcelas;

    $ganhouCupomVip = ($idade >= 18 && $valor > 30000.00);

    echo '<div class="resultado">';
    echo '<h2>Simulação de Financiamento</h2>';
    echo '<p>Proponente: <strong>' . htmlspecialchars($nome) . '</strong></p>';
    echo '<p>Valor do animal: R$ ' . number_format($valor, 2, ',', '.') . '</p>';
    echo '<p>Valor total final: R$ ' . number_format($valorTotal, 2, ',', '.') . '</p>';
    echo '<p>Condição: ' . $parcelas . 'x de R$ ' . number_format($valorParcela, 2, ',', '.') . '</p>';

    if ($ganhouCupomVip) {
        echo '<p class="vip">🎉 Parabéns, ' . htmlspecialchars($nome) . '! Você ganhou um Cupom VIP de R$ 1.000,00!</p>';
    }

    echo '</div>';

} else {
    header('Location: index.php');
    exit;
}
?>

<a class="voltar" href="index.php">&larr; Voltar</a>
</div>
</body>
</html>

