<?php

// ARQUIVO DE TESTE DE DIAGNÓSTICO
// Coloque este arquivo na sua pasta /public e acesse-o pelo navegador.
// Ex: http://seu-site.com/test_connection.php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<!DOCTYPE html><html lang='pt-br'><head><meta charset='UTF-8'><title>Teste de Conexão com Supabase</title>";
echo "<style>body { font-family: sans-serif; background-color: #f0f2f5; padding: 20px; } .container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 800px; margin: auto; } h1 { color: #333; } .status { padding: 1rem; border-radius: 4px; font-weight: bold; } .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; } .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; white-space: pre-wrap; word-wrap: break-word; } code { background: #eee; padding: 2px 4px; border-radius: 3px; }</style>";
echo "</head><body><div class='container'>";
echo "<h1>Diagnóstico de Conexão com o Banco de Dados</h1>";

// --- PREENCHA COM SUAS CREDENCIAIS AQUI ---
$host     = 'thxgefoywjeaopdsqnfe.supabase.co';
$port     = '5432';
$dbname   = 'postgres';
$user     = 'postgres';
$password = '114211Jo@nir'; // <<< COLOQUE SUA SENHA AQUI!
// -----------------------------------------

echo "<p>Tentando conectar ao host <code>" . htmlspecialchars($host) . "</code> na porta <code>" . htmlspecialchars($port) . "</code>...</p>";

try {
    // String de conexão (DSN)
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password";

    // Opções do PDO
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    // Tentativa de criar a conexão PDO
    $pdo = new PDO($dsn, null, null, $options);

    echo "<div class='status success'>CONEXÃO BEM-SUCEDIDA!</div>";
    echo "<p>O PHP conseguiu se conectar ao seu banco de dados Supabase. O problema anterior provavelmente estava relacionado ao carregamento do arquivo de configuração. Agora podemos prosseguir com confiança!</p>";

} catch (PDOException $e) {
    echo "<div class='status error'>FALHA NA CONEXÃO!</div>";
    echo "<p>Ocorreu um erro ao tentar conectar. Isso geralmente acontece por um dos seguintes motivos:</p>";
    echo "<ul>";
    echo "<li><strong>Senha Incorreta:</strong> Verifique se a senha que você colocou neste script está 100% correta.</li>";
    echo "<li><strong>Firewall / Bloqueio de Rede:</strong> O servidor do Easypanel pode estar bloqueando conexões de saída na porta <code>$port</code>. Isso é comum. Pode ser necessário abrir um ticket de suporte no Easypanel para liberar essa porta.</li>";
    echo "<li><strong>Credenciais Erradas:</strong> Verifique se o host, usuário, etc., estão corretos.</li>";
    echo "</ul>";
    echo "<p><strong>Mensagem de Erro Detalhada:</strong></p>";
    echo "<div class='status error'>" . htmlspecialchars($e->getMessage()) . "</div>";
}

echo "</div></body></html>";
