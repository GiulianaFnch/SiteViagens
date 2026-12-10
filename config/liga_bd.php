<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/migracoes.php';

// cria a variável $ligacao usando as credenciais de config/config.php
$ligacao = mysqli_connect($config['db_host'], $config['db_user'], $config['db_pass'], $config['db_name']);
if (!$ligacao) {
    error_log("BestWay: erro na ligação à base de dados: " . mysqli_connect_error());
    die("Não foi possível ligar à base de dados. Tente novamente mais tarde.");
}
mysqli_set_charset($ligacao, 'utf8mb4');

// Atualiza a estrutura da base de dados se o site tiver migrações novas (uma vez por pedido, é rápido)
if (empty($migracoes_verificadas)) {
    migracoes_aplicar($ligacao);
    $migracoes_verificadas = true;
}
