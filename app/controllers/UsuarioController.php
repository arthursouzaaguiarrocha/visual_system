<?php

class UsuarioController
{
    private Usuario $usuarioModel;

    public function __construct(Usuario $usuarioModel)
    {
        $this->usuarioModel = $usuarioModel;
    }

    public function formularioCadastro(): void
    {
        render('auth/cadastro');
    }

    public function formularioLogin(): void
    {
        render('auth/login');
    }

    public function cadastro(): void
    {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $senhaConfirmacao = $_POST['senha_confirmacao'] ?? '';

        if (empty($nome) || empty($email) || empty($senha)) {
            $_SESSION['erro'] = 'Preencha todos os campos.';
            header('Location: index.php?page=cadastro');
            exit;
        }

        if ($senha !== $senhaConfirmacao) {
            $_SESSION['erro'] = 'As senhas não coincidem.';
            header('Location: index.php?page=cadastro');
            exit;
        }

        if (strlen($senha) < 6) {
            $_SESSION['erro'] = 'A senha deve ter pelo menos 6 caracteres.';
            header('Location: index.php?page=cadastro');
            exit;
        }

        if ($this->usuarioModel->obter_usuario_pelo_email($email)) {
            $_SESSION['erro'] = 'Já existe uma conta com este e-mail.';
            header('Location: index.php?page=cadastro');
            exit;
        }

        $id = $this->usuarioModel->criar_usuario($nome, $email, $senha);

        $_SESSION['usuario_id'] = $id;
        $_SESSION['usuario_nome'] = $nome;
        header('Location: index.php?page=dashboard');
        exit;
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $usuario = $this->usuarioModel->obter_usuario_pelo_email($email);

        if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
            $_SESSION['erro'] = 'E-mail ou senha inválidos.';
            header('Location: index.php?page=login');
            exit;
        }

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        header('Location: index.php?page=dashboard');
        exit;
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
}
