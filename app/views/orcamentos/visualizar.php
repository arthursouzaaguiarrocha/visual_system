<div class="page-header">
    <div>
        <h1>Orçamento <?= e($orcamento['numero']) ?></h1>
        <p class="subtitle">Criado em <?= date('d/m/Y', strtotime($orcamento['criado_em'])) ?> · válido por <?= (int) $orcamento['validade_dias'] ?> dias</p>
    </div>
    <span class="badge badge-<?= e($orcamento['status']) ?>"><?= e($orcamento['status']) ?></span>
</div>

<div class="grid grid-2">
    <div class="card">
        <h2>Cliente</h2>
        <p><strong><?= e($orcamento['cliente_nome']) ?></strong></p>
        <p><?= e($orcamento['cliente_email'] ?? '-') ?></p>
        <p><?= e($orcamento['cliente_telefone'] ?? '-') ?></p>
    </div>
    <div class="card">
        <h2>Alterar status</h2>
        <form method="post" action="index.php?page=orcamento_status">
            <input type="hidden" name="id" value="<?= (int) $orcamento['id'] ?>">
            <div class="form-row">
                <div class="form-group">
                    <select name="status">
                        <?php foreach (['rascunho', 'enviado', 'aprovado', 'recusado', 'expirado'] as $s): ?>
                            <option value="<?= $s ?>" <?= $s === $orcamento['status'] ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn">Atualizar</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <h2>Itens</h2>
    <table>
        <thead><tr><th>Produto</th><th>Quantidade</th><th>Preço unitário</th><th>Subtotal</th></tr></thead>
        <tbody>
        <?php foreach ($itens as $item): ?>
            <tr>
                <td><?= e($item['produto_nome']) ?></td>
                <td><?= e((string) $item['quantidade']) ?></td>
                <td><?= money($item['preco_unitario']) ?></td>
                <td><?= money($item['subtotal']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="calc-summary mt-16">
        <div class="line total"><span>Valor total</span><span><?= money($orcamento['valor_total']) ?></span></div>
    </div>
</div>

<?php if (!empty($orcamento['observacoes'])): ?>
<div class="card">
    <h2>Observações</h2>
    <p><?= nl2br(e($orcamento['observacoes'])) ?></p>
</div>
<?php endif; ?>
