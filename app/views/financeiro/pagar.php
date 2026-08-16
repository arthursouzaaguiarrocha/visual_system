<div class="page-header">
    <div>
        <h1>Contas a pagar</h1>
        <p class="subtitle">Total pendente: <strong><?= money($totalPendente) ?></strong></p>
    </div>
</div>

<div class="card">
    <h2>Nova conta a pagar</h2>
    <form method="post" action="index.php?page=contas_pagar_salvar">
        <div class="form-row">
            <div class="form-group" style="flex:2">
                <label for="descricao">Descrição</label>
                <input type="text" id="descricao" name="descricao" required>
            </div>
            <div class="form-group">
                <label for="fornecedor">Fornecedor</label>
                <input type="text" id="fornecedor" name="fornecedor">
            </div>
            <div class="form-group">
                <label for="categoria">Categoria</label>
                <input type="text" id="categoria" name="categoria" placeholder="Insumos, aluguel...">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="valor">Valor (R$)</label>
                <input type="number" step="0.01" min="0" id="valor" name="valor" required>
            </div>
            <div class="form-group">
                <label for="data_emissao">Data de emissão</label>
                <input type="date" id="data_emissao" name="data_emissao" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label for="data_vencimento">Data de vencimento</label>
                <input type="date" id="data_vencimento" name="data_vencimento" required>
            </div>
        </div>
        <div class="form-group">
            <label for="observacoes">Observações</label>
            <textarea id="observacoes" name="observacoes" rows="2"></textarea>
        </div>
        <button type="submit" class="btn">Cadastrar</button>
    </form>
</div>

<div class="card">
    <div class="flex-between">
        <h2>Contas</h2>
        <form method="get" action="index.php">
            <input type="hidden" name="page" value="contas_pagar">
            <select name="status" onchange="this.form.submit()">
                <option value="">Todos os status</option>
                <?php foreach (['pendente', 'pago', 'atrasado', 'cancelado'] as $s): ?>
                    <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <?php if (empty($contas)): ?>
        <p class="empty-state">Nenhuma conta encontrada.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Descrição</th><th>Fornecedor</th><th>Valor</th><th>Vencimento</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($contas as $c): ?>
                <tr>
                    <td><?= e($c['descricao']) ?></td>
                    <td><?= e($c['fornecedor'] ?? '-') ?></td>
                    <td><?= money($c['valor']) ?></td>
                    <td><?= date('d/m/Y', strtotime($c['data_vencimento'])) ?></td>
                    <td><span class="badge badge-<?= e($c['status']) ?>"><?= e($c['status']) ?></span></td>
                    <td class="text-right">
                        <?php if ($c['status'] === 'pendente' || $c['status'] === 'atrasado'): ?>
                            <a class="btn btn-secondary btn-sm" href="index.php?page=contas_pagar_pagar&id=<?= (int) $c['id'] ?>">Marcar como pago</a>
                            <a class="btn btn-danger btn-sm" href="index.php?page=contas_pagar_cancelar&id=<?= (int) $c['id'] ?>" onclick="return confirm('Cancelar esta conta?')">Cancelar</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
