<div class="auth-card">
    <h1>Criar conta</h1>
    <p class="subtitle">Cadastre-se para usar o Visual System</p>

    <?php if (!empty($_SESSION['erro'])): ?>
        <div class="alert alert-erro"><?= e($_SESSION['erro']) ?></div>
        <?php unset($_SESSION['erro']); ?>
    <?php endif; ?>

    <form method="post" action="index.php?page=cadastro">
        <div class="form-group">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" required>
        </div>
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" minlength="6" required>
        </div>
        <div class="form-group">
            <label for="senha_confirmacao">Confirmar senha</label>
            <input type="password" id="senha_confirmacao" name="senha_confirmacao" minlength="6" required>
        </div>
        <button type="submit" class="btn">Cadastrar</button>
    </form>

    <p class="auth-switch">Já tem uma conta? <a href="index.php?page=login">Entrar</a></p>
</div>
