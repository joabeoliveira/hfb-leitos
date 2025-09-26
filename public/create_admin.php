<?php
// public/create_admin.php

// Define uma constante de segurança para evitar acesso direto a outros arquivos.
define('HFB_LEITOS', true);

// Carrega o "maestro" da aplicação (bootstrap.php).
// __DIR__ é um caminho mágico do PHP que aponta para o diretório atual (public).
// '/../' sobe um nível para a pasta raiz do projeto.
require_once __DIR__ . '/../bootstrap.php';

// --- Detalhes do Administrador ---
$nome = 'Joabe Oliveira';
$email = 'joabeantonio@gmail.com';
$senha_plana = '114211Jo@';
$funcao = 'admin';
// ---------------------------------

// Estilização básica para a página de resultado
echo "<!DOCTYPE html><html lang='pt-br'><head><meta charset='UTF-8'><title>Criação de Admin</title>";
echo "<style>body { font-family: sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; } .container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); text-align: center; max-width: 600px; } .alert { padding: 1rem; border-radius: 4px; margin-bottom: 1rem; border: 1px solid transparent; } .alert-success { background-color: #d4edda; color: #155724; border-color: #c3e6cb; } .alert-warning { background-color: #fff3cd; color: #856404; border-color: #ffeeba; } .alert-danger { background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; } strong { font-weight: bold; }</style>";
echo "</head><body><div class='container'>";
echo "<h2>Status da Criação do Usuário Admin</h2>";

try {
    // A função getPDO() agora é carregada pelo bootstrap.php
    $pdo = getPDO();
    if ($pdo === null) {
        throw new Exception("Não foi possível conectar ao banco de dados. Verifique o arquivo de configuração e os logs do servidor.");
    }

    // 1. Verifica se o usuário já existe
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        echo "<div class='alert alert-warning'>O usuário com o email <strong>" . htmlspecialchars($email) . "</strong> já existe. Nenhuma ação foi tomada.</div>";
    } else {
        // 2. Gera o hash da senha usando o algoritmo mais seguro
        $senha_hash = password_hash($senha_plana, PASSWORD_ARGON2ID);

        // 3. Insere o novo usuário
        // ATENÇÃO: Verifique se o nome da sua coluna de função é 'role' ou 'funcao'
        $sql = "INSERT INTO usuarios (nome, email, senha, role) VALUES (:nome, :email, :senha, :role)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':email' => $email,
            ':senha' => $senha_hash,
            ':role' => $funcao
        ]);

        echo "<div class='alert alert-success'>Usuário administrador <strong>" . htmlspecialchars($nome) . "</strong> criado com sucesso!</div>";
    }

    echo "<div class='alert alert-danger' style='margin-top: 2rem;'><strong>MUITO IMPORTANTE:</strong><br>Apague o arquivo <strong>create_admin.php</strong> do seu servidor agora mesmo.</div>";

} catch (Exception $e) {
    echo "<div class='alert alert-danger'><strong>Ocorreu um erro:</strong><br>" . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div></body></html>";

