<?php
// config/database.php

/**
 * Arquivo de configuração para conexão com o banco de dados PostgreSQL local
 * gerenciado pelo Easypanel.
 */

// --- INÍCIO DA CONFIGURAÇÃO - PREENCHA COM OS DADOS DO SEU POSTGRESQL LOCAL ---

// O 'Host' é o NOME DO SERVIÇO do seu container PostgreSQL no Easypanel.
// Não é 'localhost'. Verifique no seu painel do Easypanel.
// Exemplos comuns: 'postgres', 'db', 'meu-banco'
define('DB_HOST', 'postgres');

// A porta padrão do PostgreSQL é 5432.
define('DB_PORT', '5432');

// O nome do banco de dados que criamos no passo anterior.
define('DB_NAME', 'hfb_leitos');

// O usuário que você usa para acessar o banco de dados.
define('DB_USER', 'postgres');

// A senha para o usuário acima.
define('DB_PASSWORD', '114211Jo@');

// --- FIM DA CONFIGURAÇÃO ---

function getPDO(): ?PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf("pgsql:host=%s;port=%s;dbname=%s;user=%s;password=%s",
            DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD
        );
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, null, null, $options);
        } catch (PDOException $e) {
            error_log("Erro na conexão com o banco de dados: " . $e->getMessage());
            die("Ocorreu um erro ao conectar com o banco de dados local. Verifique os logs do servidor.");
        }
    }
    return $pdo;
}

