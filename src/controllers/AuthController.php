<?php

class AuthController {
    private $userModel;

    public function __construct(PDO $pdo) {
        $this->userModel = new UserModel($pdo);
    }

    /**
     * Processa a tentativa de login.
     */
    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';

            $user = $this->userModel->findByEmail($email);

            // Verifica se o usuário existe e se a senha está correta
            if ($user && password_verify($senha, $user['senha_hash'])) {
                // Login bem-sucedido: armazena dados na sessão
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'nome' => $user['nome'],
                    'email' => $user['email'],
                    'funcao' => $user['funcao']
                ];
                header("Location: index.php?page=dashboard"); // Redireciona para o dashboard
                exit();
            } else {
                // Falha no login: redireciona de volta com uma mensagem de erro
                header("Location: index.php?page=login&error=1");
                exit();
            }
        }
    }

    /**
     * Processa o logout do usuário.
     */
    public function handleLogout() {
        session_unset();
        session_destroy();
        header("Location: index.php?page=login");
        exit();
    }
    
    /**
     * Verifica se o usuário está logado.
     * @return bool
     */
    public function isLoggedIn() {
        return isset($_SESSION['user']);
    }
}
