<?php
// Adiciona um passeio ou uma hospedagem aos favoritos (botão nas páginas de detalhes) e volta à página.
include '../../config/valida.php';
csrf_verificar(); // só aceita POST com o token CSRF da sessão
include '../../config/liga_bd.php';

const FAVORITOS_PAGINAS = [
    'atividade' => 'public/tours/detalhes_tours.php',
    'hospedagem' => 'public/hotels/detalhes_hospedagem.php',
];
$user_id = (int) $_SESSION['id'];
$id_artigo = (int) ($_POST['id_artigo'] ?? 0);
$tipo = $_POST['tipo_reserva'] ?? '';
if ($id_artigo <= 0 || !isset(FAVORITOS_PAGINAS[$tipo])) {
    http_response_code(400);
    exit('Pedido inválido.');
}

// Já está nos favoritos? (o mesmo número pode ser um passeio e uma hospedagem diferentes)
$stmt = $ligacao->prepare("SELECT 1 FROM t_favoritos WHERE id_artigo = ? AND id_user = ? AND tipo_reserva = ?");
$stmt->bind_param("iis", $id_artigo, $user_id, $tipo);
$stmt->execute();
if ($stmt->get_result()->fetch_row()) {
    $mensagem = 'Este artigo já está nos seus favoritos!';
} else {
    $stmt = $ligacao->prepare("INSERT INTO t_favoritos (id_artigo, id_user, tipo_reserva) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $id_artigo, $user_id, $tipo);
    $stmt->execute();
    $mensagem = 'Artigo adicionado aos favoritos!';
}
$voltar = BASE_URL . FAVORITOS_PAGINAS[$tipo] . '?id=' . $id_artigo;
?>
<script>
    alert(<?= json_encode($mensagem) ?>);
    location.replace(<?= json_encode($voltar) ?>);
</script>
<noscript><?= htmlspecialchars($mensagem) ?> <a href="<?= htmlspecialchars($voltar) ?>">Voltar</a></noscript>
