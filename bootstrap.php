<?php
// bootstrap.php - Ponto de inicialização central da aplicação

// 1. Define uma constante para o caminho raiz do projeto.
// __DIR__ é a pasta onde este arquivo está (a raiz do projeto).
// Isso garante que todos os caminhos de arquivo sejam absolutos e funcionem em qualquer servidor.
define('PROJECT_ROOT', __DIR__);

// 2. Inicia a sessão para todas as requisições, se ainda não estiver ativa.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. Carrega todos os arquivos essenciais da aplicação usando o caminho absoluto.
require_once PROJECT_ROOT . '/config/database.php';
require_once PROJECT_ROOT . '/src/models/UserModel.php';
require_once PROJECT_ROOT . '/src/controllers/AuthController.php';