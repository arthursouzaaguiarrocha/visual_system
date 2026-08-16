<div class="page-header">
    <div>
        <h1>Orçamentos</h1>
        <p class="subtitle">Gere e acompanhe propostas comerciais</p>
    </div>
    <a href="index.php?page=orcamento_novo" class="btn">+ Novo orçamento</a>
</div>

<div class="card">
    <?php if (empty($orcamentos)): ?>
        <p class="empty-state">Nenhum orçamento gerado ainda.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Número</th><th>Cliente</th><th>Data</th><th>Valor total</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($orcamentos as $o): ?>
                <tr>
                    <td><?= e($o['numero']) ?></td>
                    <td><?= e($o['cliente_nome']) ?></td>
                    <td><?= date('d/m/Y', strtotime($o['criado_em'])) ?></td>
                    <td><?= money($o['valor_total']) ?></td>
                    <td><span class="badge badge-<?= e($o['status']) ?>"><?= e($o['status']) ?></span></td>
                    <td class="text-right">
                        <a class="btn btn-secondary btn-sm" href="index.php?page=orcamento_visualizar&id=<?= (int) $o['id'] ?>">Ver</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
