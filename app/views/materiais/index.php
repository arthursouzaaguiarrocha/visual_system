<div class="page-header">
    <div>
        <h1>Matérias-primas</h1>
        <p class="subtitle">Cadastro de insumos usados na produção</p>
    </div>
    <a href="index.php?page=materia_novo" class="btn">+ Nova matéria-prima</a>
</div>

<div class="card">
    <?php if (empty($materiais)): ?>
        <p class="empty-state">Nenhuma matéria-prima cadastrada ainda.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nome</th><th>Unidade</th><th>Custo unitário</th><th>Estoque</th><th>Fornecedor</th><th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($materiais as $m): ?>
                <tr>
                    <td><?= e($m['nome']) ?></td>
                    <td><?= e($m['unidade_medida']) ?></td>
                    <td><?= money($m['custo_unitario']) ?></td>
                    <td>
                        <?= e((string) $m['estoque_atual']) ?>
                        <?php if ($m['estoque_atual'] <= $m['estoque_minimo']): ?>
                            <span class="badge badge-atrasado">baixo</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($m['fornecedor'] ?? '-') ?></td>
                    <td class="text-right">
                        <a class="btn btn-secondary btn-sm" href="index.php?page=materia_editar&id=<?= (int) $m['id'] ?>">Editar</a>
                        <a class="btn btn-danger btn-sm" href="index.php?page=materia_excluir&id=<?= (int) $m['id'] ?>" onclick="return confirm('Remover esta matéria-prima?')">Remover</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
