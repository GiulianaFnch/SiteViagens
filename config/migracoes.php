<?php
// Migrações automáticas: na primeira ligação à base de dados depois de uma atualização do site, aplica por
// ordem os scripts de database/migrations/ que ainda não foram aplicados (ficam registados em t_migracoes).
// Assim quem já tinha a base de dados (XAMPP, ou o volume do Docker) não precisa de correr nada à mão.
//
// Cada script tem de poder correr mais de uma vez sem estragar nada (ADD COLUMN IF NOT EXISTS,
// CREATE TABLE IF NOT EXISTS, UPDATE ... WHERE ...), porque uma base de dados antiga pode já ter parte deles.
// Os scripts de dados de exemplo ficam em database/exemplos/ e nunca são aplicados automaticamente.

function migracoes_ficheiros()
{
    $ficheiros = glob(__DIR__ . '/../database/migrations/*.sql');
    sort($ficheiros);
    return $ficheiros;
}

function migracoes_feitas($ligacao)
{
    try {
        return array_column($ligacao->query("SELECT nome FROM t_migracoes")->fetch_all(), 0);
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() !== 1146) { // 1146 = a tabela não existe (base de dados anterior às migrações automáticas)
            throw $e;
        }
        $ligacao->query("CREATE TABLE IF NOT EXISTS `t_migracoes` (
            `nome` varchar(100) NOT NULL PRIMARY KEY,
            `aplicada_em` timestamp NOT NULL DEFAULT current_timestamp()
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
        return [];
    }
}

function migracoes_aplicar($ligacao)
{
    $ficheiros = migracoes_ficheiros();
    if (!array_diff(array_map('basename', $ficheiros), migracoes_feitas($ligacao))) {
        return; // o caso normal: nada a fazer
    }
    // Só um pedido de cada vez aplica migrações; os outros esperam por ele
    $ligacao->query("SELECT GET_LOCK('bestway_migracoes', 60)");
    try {
        $feitas = migracoes_feitas($ligacao);
        foreach ($ficheiros as $ficheiro) {
            $nome = basename($ficheiro);
            if (in_array($nome, $feitas, true)) {
                continue;
            }
            try {
                $ligacao->multi_query(file_get_contents($ficheiro));
                do {
                    if ($resultado = $ligacao->store_result()) {
                        $resultado->free();
                    }
                } while ($ligacao->more_results() && $ligacao->next_result());
            } catch (mysqli_sql_exception $e) {
                throw new RuntimeException("a migração $nome falhou: " . $e->getMessage(), 0, $e);
            }
            $stmt = $ligacao->prepare("INSERT INTO t_migracoes (nome) VALUES (?)");
            $stmt->bind_param("s", $nome);
            $stmt->execute();
            error_log("BestWay: migração aplicada: $nome");
        }
    } finally {
        $ligacao->query("SELECT RELEASE_LOCK('bestway_migracoes')");
    }
}
