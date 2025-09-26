<?php
// Inicia a sessão em todas as páginas
session_start();

// Inclui os arquivos necessários
require_once '../config/database.php';
require_once '../src/models/UserModel.php';
require_once '../src/controllers/AuthController.php';

// Conecta ao banco de dados
$pdo = getDbConnection();

// Inicializa os controllers
$authController = new AuthController($pdo);

// Um roteador simples para direcionar as requisições
// Ex: index.php?page=login
$page = $_GET['page'] ?? 'dashboard'; // Página padrão é o dashboard
$action = $_GET['action'] ?? null;

// Lógica de roteamento
switch ($page) {
    case 'login':
        if ($action === 'login') {
            $authController->handleLogin();
        } else {
            include '../templates/login.php';
        }
        break;

    case 'logout':
        $authController->handleLogout();
        break;
        
    case 'dashboard':
        // Protege a página: se não estiver logado, redireciona para o login
        if (!$authController->isLoggedIn()) {
            header("Location: index.php?page=login");
            exit();
        }
        
        // Se estiver logado, carrega o dashboard (ainda a ser criado)
        include '../templates/header.php';
        echo "<h1>Dashboard (Página Protegida)</h1>";
        echo "<p>Bem-vindo, " . htmlspecialchars($_SESSION['user']['nome']) . "!</p>";
        echo "<p>Sua função é: " . htmlspecialchars($_SESSION['user']['funcao']) . "</p>";
        include '../templates/footer.php';
        break;

    default:
        // Página não encontrada
        http_response_code(404);
        echo "<h1>404 - Página não encontrada</h1>";
        break;
}
