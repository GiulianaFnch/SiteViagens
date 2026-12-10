<?php
include '../../config/valida.php';
// Rejeita pedidos POST sem o token CSRF da sessão
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
}
include '../../config/liga_bd.php';

$user_id = $_SESSION['id'];

// Verifica se o método de requisição é POST e se o id_artigo está setado
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_artigo'])) {
    $id_artigo = (int)$_POST['id_artigo'];
    $tipo = $_POST['tipo_reserva'] ?? '';

    // Remove o artigo da tabela de favoritos (o tipo distingue o passeio nº 1 da hospedagem nº 1)
    $sql = "DELETE FROM t_favoritos WHERE id_artigo = ? AND id_user = ? AND tipo_reserva <=> ?";
    $stmt = $ligacao->prepare($sql);
    $stmt->bind_param("iis", $id_artigo, $user_id, $tipo);
    if ($stmt->execute()) {
        $_SESSION['message'] = 'Artigo removido dos favoritos com sucesso!';
    } else {
        $_SESSION['message'] = 'Erro ao remover artigo dos favoritos.';
    }
}

header("Location: ../favoritos.php"); 
exit();
?>
