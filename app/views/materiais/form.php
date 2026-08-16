<div class="page-header">
    <h1><?= $materia ? 'Editar matéria-prima' : 'Nova matéria-prima' ?></h1>
</div>

<div class="card">
    <form method="post" action="index.php?page=materia_salvar">
        <?php if ($materia): ?>
            <input type="hidden" name="id" value="<?= (int) $materia['id'] ?>">
        <?php endif; ?>

        <div class="form-row">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?= e($materia['nome'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="unidade_medida">Unidade de medida</label>
                <input type="text" id="unidade_medida" name="unidade_medida" placeholder="kg, g, l, un..." value="<?= e($materia['unidade_medida'] ?? '') ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="custo_unitario">Custo unitário (R$)</label>
                <input type="number" step="0.0001" min="0" id="custo_unitario" name="custo_unitario" value="<?= e((string) ($materia['custo_unitario'] ?? '0')) ?>" required>
            </div>
            <div class="form-group">
                <label for="fornecedor">Fornecedor</label>
                <input type="text" id="fornecedor" name="fornecedor" value="<?= e($materia['fornecedor'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="estoque_atual">Estoque atual</label>
                <input type="number" step="0.0001" min="0" id="estoque_atual" name="estoque_atual" value="<?= e((string) ($materia['estoque_atual'] ?? '0')) ?>">
            </div>
            <div class="form-group">
                <label for="estoque_minimo">Estoque mínimo</label>
                <input type="number" step="0.0001" min="0" id="estoque_minimo" name="estoque_minimo" value="<?= e((string) ($materia['estoque_minimo'] ?? '0')) ?>">
            </div>
        </div>

        <button type="submit" class="btn">Salvar</button>
        <a href="index.php?page=materiais" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
