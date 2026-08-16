<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php if (usuario_autenticado()): ?>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">Visual<span>System</span></div>
        <nav>
            <a href="index.php?page=dashboard" class="<?= ($_GET['page'] ?? 'dashboard') === 'dashboard' ? 'active' : '' ?>">Painel</a>
            <a href="index.php?page=materiais" class="<?= str_starts_with($_GET['page'] ?? '', 'materia') ? 'active' : '' ?>">Matérias-primas</a>
            <a href="index.php?page=produtos" class="<?= str_starts_with($_GET['page'] ?? '', 'produto') ? 'active' : '' ?>">Produtos</a>
            <a href="index.php?page=orcamentos" class="<?= str_starts_with($_GET['page'] ?? '', 'orcamento') ? 'active' : '' ?>">Orçamentos</a>
            <a href="index.php?page=contas_pagar" class="<?= ($_GET['page'] ?? '') === 'contas_pagar' ? 'active' : '' ?>">Contas a pagar</a>
            <a href="index.php?page=contas_receber" class="<?= ($_GET['page'] ?? '') === 'contas_receber' ? 'active' : '' ?>">Contas a receber</a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-chip"><?= e($_SESSION['usuario_nome'] ?? '') ?></div>
            <a href="index.php?page=logout" class="logout">Sair</a>
        </div>
    </aside>
    <main class="content">
        <?php if (!empty($_SESSION['erro'])): ?>
            <div class="alert alert-erro"><?= e($_SESSION['erro']) ?></div>
            <?php unset($_SESSION['erro']); ?>
        <?php endif; ?>
        <?php if (!empty($_SESSION['sucesso'])): ?>
            <div class="alert alert-sucesso"><?= e($_SESSION['sucesso']) ?></div>
            <?php unset($_SESSION['sucesso']); ?>
        <?php endif; ?>
<?php else: ?>
<main class="auth-content">
<?php endif; ?>
