<div class="auth-card">
    <h1>Visual System</h1>
    <p class="subtitle">Entre na sua conta</p>

    <?php if (!empty($_SESSION['erro'])): ?>
        <div class="alert alert-erro"><?= e($_SESSION['erro']) ?></div>
        <?php unset($_SESSION['erro']); ?>
    <?php endif; ?>

    <form method="post" action="index.php?page=login">
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>
        </div>
        <button type="submit" class="btn">Entrar</button>
    </form>

    <p class="auth-switch">Não tem uma conta? <a href="index.php?page=cadastro">Cadastre-se</a></p>
</div>
