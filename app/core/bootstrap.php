<?php
/**
 * Bootstrap da aplicação: sessão, autoload das classes e conexão com o banco.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/database.php';

// Autoload simples baseado em nome de classe -> arquivo.
spl_autoload_register(function (string $class) {
    $dirs = [
        __DIR__ . '/../models/',
        __DIR__ . '/../controllers/',
        __DIR__ . '/../services/',
        __DIR__ . '/../core/',
    ];

    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

/** Retorna o PDO compartilhado da requisição. */
function db(): PDO
{
    return get_pdo_connection();
}

/** Verifica se há um usuário autenticado na sessão. */
function usuario_autenticado(): bool
{
    return !empty($_SESSION['usuario_id']);
}

/** Redireciona para a tela de login caso não haja usuário autenticado. */
function exigir_login(): void
{
    if (!usuario_autenticado()) {
        header('Location: index.php?page=login');
        exit;
    }
}

/** Renderiza uma view dentro do layout padrão. */
function render(string $view, array $dados = []): void
{
    extract($dados);
    $viewFile = __DIR__ . '/../views/' . $view . '.php';

    require __DIR__ . '/../views/layout/header.php';
    if (is_file($viewFile)) {
        require $viewFile;
    } else {
        echo "<p>View não encontrada: " . htmlspecialchars($view) . "</p>";
    }
    require __DIR__ . '/../views/layout/footer.php';
}

/** Helper para escapar saída HTML. */
function e(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

/** Helper para formatar valores monetários em R$. */
function money(float|string $valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}
