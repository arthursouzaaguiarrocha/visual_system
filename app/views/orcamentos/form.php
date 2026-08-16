<div class="page-header">
    <h1>Novo orçamento</h1>
</div>

<?php if (empty($produtos)): ?>
    <div class="card">
        <p class="empty-state">Cadastre ao menos um produto antes de gerar um orçamento.</p>
        <a href="index.php?page=produto_novo" class="btn">Cadastrar produto</a>
    </div>
<?php else: ?>

<form method="post" action="index.php?page=orcamento_salvar" id="form-orcamento">
    <div class="card">
        <h2>Dados do cliente</h2>
        <div class="form-row">
            <div class="form-group">
                <label for="cliente_nome">Nome do cliente</label>
                <input type="text" id="cliente_nome" name="cliente_nome" required>
            </div>
            <div class="form-group">
                <label for="cliente_email">E-mail</label>
                <input type="email" id="cliente_email" name="cliente_email">
            </div>
            <div class="form-group">
                <label for="cliente_telefone">Telefone</label>
                <input type="text" id="cliente_telefone" name="cliente_telefone">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="validade_dias">Validade da proposta (dias)</label>
                <input type="number" id="validade_dias" name="validade_dias" value="15" min="1">
            </div>
        </div>
        <div class="form-group">
            <label for="observacoes">Observações</label>
            <textarea id="observacoes" name="observacoes" rows="2"></textarea>
        </div>
    </div>

    <div class="card">
        <h2>Itens do orçamento</h2>
        <div id="item-rows"></div>
        <button type="button" class="btn btn-secondary btn-sm" id="add-item">+ Adicionar produto</button>

        <template id="item-row-template">
            <div class="bom-row item-row">
                <div class="form-group" style="flex:2">
                    <label>Produto</label>
                    <select name="produto_id[]" class="produto-select">
                        <option value="">Selecione...</option>
                        <?php foreach ($produtos as $p): ?>
                            <option value="<?= (int) $p['id'] ?>" data-preco="<?= e((string) $p['preco_sugerido']) ?>"><?= e($p['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantidade</label>
                    <input type="number" step="1" min="1" value="1" name="quantidade[]" class="qtd-input">
                </div>
                <div class="form-group">
                    <label>Preço unitário (R$)</label>
                    <input type="number" step="0.01" min="0" name="preco_unitario[]" class="preco-input">
                </div>
                <div class="form-group">
                    <label>Subtotal</label>
                    <input type="text" class="subtotal-display" value="R$ 0,00" disabled>
                </div>
                <button type="button" class="btn btn-secondary btn-sm remove-item">Remover</button>
            </div>
        </template>

        <div class="calc-summary mt-16">
            <div class="line total"><span>Valor total do orçamento</span><span id="total-orcamento">R$ 0,00</span></div>
        </div>
    </div>

    <button type="submit" class="btn">Gerar orçamento</button>
    <a href="index.php?page=orcamentos" class="btn btn-secondary">Cancelar</a>
</form>

<script>
const itemRows = document.getElementById('item-rows');
const template = document.getElementById('item-row-template');
const totalEl = document.getElementById('total-orcamento');

function fmt(v) {
    return 'R$ ' + Number(v || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function addRow() {
    const clone = template.content.cloneNode(true);
    itemRows.appendChild(clone);
}

document.getElementById('add-item').addEventListener('click', addRow);

itemRows.addEventListener('click', (e) => {
    if (e.target.classList.contains('remove-item')) {
        e.target.closest('.item-row').remove();
        recalcularTotal();
    }
});

itemRows.addEventListener('change', (e) => {
    const row = e.target.closest('.item-row');
    if (!row) return;

    if (e.target.classList.contains('produto-select')) {
        const preco = e.target.selectedOptions[0]?.dataset.preco || 0;
        row.querySelector('.preco-input').value = Number(preco).toFixed(2);
    }
    atualizarSubtotal(row);
    recalcularTotal();
});

itemRows.addEventListener('input', (e) => {
    const row = e.target.closest('.item-row');
    if (!row) return;
    atualizarSubtotal(row);
    recalcularTotal();
});

function atualizarSubtotal(row) {
    const qtd = parseFloat(row.querySelector('.qtd-input').value) || 0;
    const preco = parseFloat(row.querySelector('.preco-input').value) || 0;
    row.querySelector('.subtotal-display').value = fmt(qtd * preco);
}

function recalcularTotal() {
    let total = 0;
    itemRows.querySelectorAll('.item-row').forEach(row => {
        const qtd = parseFloat(row.querySelector('.qtd-input').value) || 0;
        const preco = parseFloat(row.querySelector('.preco-input').value) || 0;
        total += qtd * preco;
    });
    totalEl.textContent = fmt(total);
}

// Começa com uma linha de item.
addRow();
</script>
<?php endif; ?>
