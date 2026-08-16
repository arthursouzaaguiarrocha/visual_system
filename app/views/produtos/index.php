<div class="page-header">
    <div>
        <h1>Produtos</h1>
        <p class="subtitle">Ficha técnica e preço final calculado automaticamente</p>
    </div>
    <a href="index.php?page=produto_novo" class="btn">+ Novo produto</a>
</div>

<div class="card">
    <?php if (empty($produtos)): ?>
        <p class="empty-state">Nenhum produto cadastrado ainda.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nome</th><th>Custo total</th><th>Margem</th><th>Preço final</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($produtos as $p): ?>
                <tr>
                    <td><?= e($p['nome']) ?></td>
                    <td><?= money($p['calculo']['custo_total']) ?></td>
                    <td><?= e((string) $p['calculo']['margem_lucro']) ?>%</td>
                    <td><strong><?= money($p['calculo']['preco_final']) ?></strong></td>
                    <td class="text-right">
                        <a class="btn btn-secondary btn-sm" href="index.php?page=produto_editar&id=<?= (int) $p['id'] ?>">Editar</a>
                        <a class="btn btn-danger btn-sm" href="index.php?page=produto_excluir&id=<?= (int) $p['id'] ?>" onclick="return confirm('Remover este produto?')">Remover</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
