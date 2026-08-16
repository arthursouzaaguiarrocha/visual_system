<div class="page-header">
    <div>
        <h1>Painel</h1>
        <p class="subtitle">Visão geral do seu negócio</p>
    </div>
</div>

<div class="grid grid-4">
    <div class="stat-card">
        <div class="label">Matérias-primas</div>
        <div class="value"><?= (int) $totalMateriais ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Produtos</div>
        <div class="value"><?= (int) $totalProdutos ?></div>
    </div>
    <div class="stat-card">
        <div class="label">A pagar (pendente)</div>
        <div class="value"><?= money($totalPagar) ?></div>
    </div>
    <div class="stat-card">
        <div class="label">A receber (pendente)</div>
        <div class="value"><?= money($totalReceber) ?></div>
    </div>
</div>

<div class="grid grid-2 mt-16">
    <div class="card">
        <h2>Orçamentos recentes</h2>
        <?php if (empty($orcamentosRecentes)): ?>
            <p class="empty-state">Nenhum orçamento gerado ainda.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Número</th><th>Cliente</th><th>Valor</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($orcamentosRecentes as $o): ?>
                    <tr>
                        <td><a href="index.php?page=orcamento_visualizar&id=<?= (int) $o['id'] ?>"><?= e($o['numero']) ?></a></td>
                        <td><?= e($o['cliente_nome']) ?></td>
                        <td><?= money($o['valor_total']) ?></td>
                        <td><span class="badge badge-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Estoque baixo</h2>
        <?php if (empty($materiaisEmFalta)): ?>
            <p class="empty-state">Nenhuma matéria-prima abaixo do estoque mínimo.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Matéria-prima</th><th>Estoque</th><th>Mínimo</th></tr></thead>
                <tbody>
                <?php foreach ($materiaisEmFalta as $m): ?>
                    <tr>
                        <td><?= e($m['nome']) ?></td>
                        <td><?= e((string) $m['estoque_atual']) ?> <?= e($m['unidade_medida']) ?></td>
                        <td><?= e((string) $m['estoque_minimo']) ?> <?= e($m['unidade_medida']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
