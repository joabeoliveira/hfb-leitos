<?php
// public/test_network.php
// Acesse via http://seu-site.com/public/test_network.php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- PREENCHA COM SUA SENHA AQUI ---
$password = '114211Jo@nir';
// ------------------------------------

$host     = 'thxgefoywjeaopdsqnfe.supabase.co';
$dbname   = 'postgres';
$user     = 'postgres';
$ports_to_test = ['5432', '6543'];

// --- HTML para a página de teste ---
echo "<!DOCTYPE html><html lang='pt-br'><head><meta charset='UTF-8'><title>Diagnóstico de Rede Supabase</title>";
echo "<style>body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;background-color:#f0f2f5;padding:20px}.container{background:white;padding:2rem;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,0.1);max-width:800px;margin:auto}h1{color:#333}.status{padding:1rem;border-radius:4px;font-weight:bold;margin-top:1rem;border:1px solid transparent}.success{background-color:#d4edda;color:#155724;border-color:#c3e6cb}.error{background-color:#f8d7da;color:#721c24;border-color:#f5c6cb}code{background:#eee;padding:2px 4px;border-radius:3px}</style>";
echo "</head><body><div class='container'><h1>Diagnóstico de Rede para Supabase</h1>";
echo "<p>Este script testa a conexão de saída do seu servidor para o Supabase em diferentes portas.</p>";

foreach ($ports_to_test as $port) {
    echo "<hr><h2>Testando Porta: <code>$port</code></h2>";
    
    // Define um tempo limite de conexão de 10 segundos
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 10, 
    ];

    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;user=$user;password=$password";

    try {
        $start_time = microtime(true);
        $pdo = new PDO($dsn, null, null, $options);
        $end_time = microtime(true);
        $duration = round(($end_time - $start_time) * 1000, 2);

        echo "<div class='status success'>SUCESSO!</div>";
        echo "<p>Conexão na porta <strong>$port</strong> estabelecida em $duration ms.</p>";
        $pdo = null;

    } catch (PDOException $e) {
        echo "<div class='status error'>FALHA!</div>";
        echo "<p>Não foi possível conectar na porta <strong>$port</strong>.</p>";
        echo "<p><strong>Erro:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}

echo "<hr><h3>Próximos Passos:</h3>";
echo "<ul><li>Se <strong>ambas as portas falharam com 'Connection timed out'</strong>, o problema é um <strong>firewall no seu servidor</strong>. Você precisa contatar o suporte do Easypanel ou da sua VPS e pedir para liberarem o tráfego de SAÍDA (outbound) para as portas TCP 5432 e 6543.</li>";
echo "<li>Se a porta <strong>5432 falhou</strong> mas a <strong>6543 funcionou</strong>, altere a porta no seu arquivo <code>config/database.php</code> para 6543.</li>";
echo "<li>Se ambas funcionaram, o problema anterior pode ter sido temporário.</li></ul>";

echo "</div></body></html>";
