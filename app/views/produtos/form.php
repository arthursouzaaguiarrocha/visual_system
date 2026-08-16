<div class="page-header">
    <h1><?= $produto ? 'Editar produto' : 'Novo produto' ?></h1>
</div>

<form method="post" action="index.php?page=produto_salvar" id="form-produto">
    <?php if ($produto): ?>
        <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
    <?php endif; ?>

    <div class="card">
        <h2>Dados do produto</h2>
        <div class="form-group">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?= e($produto['nome'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea id="descricao" name="descricao" rows="2"><?= e($produto['descricao'] ?? '') ?></textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="custo_mao_de_obra">Mão de obra por unidade (R$)</label>
                <input type="number" step="0.01" min="0" id="custo_mao_de_obra" name="custo_mao_de_obra" class="calc-input" value="<?= e((string) ($produto['custo_mao_de_obra'] ?? '0')) ?>">
            </div>
            <div class="form-group">
                <label for="custo_fixo_rateado">Custos fixos rateados (R$)</label>
                <input type="number" step="0.01" min="0" id="custo_fixo_rateado" name="custo_fixo_rateado" class="calc-input" value="<?= e((string) ($produto['custo_fixo_rateado'] ?? '0')) ?>">
            </div>
            <div class="form-group">
                <label for="margem_lucro">Margem de lucro (%)</label>
                <input type="number" step="0.01" min="0" id="margem_lucro" name="margem_lucro" class="calc-input" value="<?= e((string) ($produto['margem_lucro'] ?? '0')) ?>">
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Ficha técnica (matérias-primas)</h2>
        <div id="bom-rows">
            <?php if (!empty($composicao)): ?>
                <?php foreach ($composicao as $item): ?>
                    <div class="bom-row">
                        <div class="form-group" style="flex:2">
                            <label>Matéria-prima</label>
                            <select name="materia_prima_id[]" class="calc-input">
                                <option value="">Selecione...</option>
                                <?php foreach ($materiais as $mp): ?>
                                    <option value="<?= (int) $mp['id'] ?>" <?= $mp['id'] == $item['materia_prima_id'] ? 'selected' : '' ?>>
                                        <?= e($mp['nome']) ?> (<?= money($mp['custo_unitario']) ?> / <?= e($mp['unidade_medida']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Quantidade</label>
                            <input type="number" step="0.0001" min="0" name="quantidade[]" class="calc-input" value="<?= e((string) $item['quantidade']) ?>">
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm remove-row">Remover</button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" id="add-row">+ Adicionar matéria-prima</button>

        <template id="bom-row-template">
            <div class="bom-row">
                <div class="form-group" style="flex:2">
                    <label>Matéria-prima</label>
                    <select name="materia_prima_id[]" class="calc-input">
                        <option value="">Selecione...</option>
                        <?php foreach ($materiais as $mp): ?>
                            <option value="<?= (int) $mp['id'] ?>"><?= e($mp['nome']) ?> (<?= money($mp['custo_unitario']) ?> / <?= e($mp['unidade_medida']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantidade</label>
                    <input type="number" step="0.0001" min="0" name="quantidade[]" class="calc-input" value="">
                </div>
                <button type="button" class="btn btn-secondary btn-sm remove-row">Remover</button>
            </div>
        </template>
    </div>

    <div class="card">
        <h2>Preço calculado</h2>
        <div class="calc-summary" id="calc-summary">
            <div class="line"><span>Custo de matérias-primas</span><span id="calc-materiais">R$ 0,00</span></div>
            <div class="line"><span>Mão de obra</span><span id="calc-mao-obra">R$ 0,00</span></div>
            <div class="line"><span>Custos fixos rateados</span><span id="calc-fixo">R$ 0,00</span></div>
            <div class="line"><span>Custo total</span><span id="calc-custo-total">R$ 0,00</span></div>
            <div class="line"><span>Margem de lucro</span><span id="calc-margem">R$ 0,00</span></div>
            <div class="line total"><span>Preço final de venda</span><span id="calc-preco-final">R$ 0,00</span></div>
        </div>
    </div>

    <button type="submit" class="btn">Salvar produto</button>
    <a href="index.php?page=produtos" class="btn btn-secondary">Cancelar</a>
</form>

<script>
const form = document.getElementById('form-produto');
const bomRows = document.getElementById('bom-rows');
const addRowBtn = document.getElementById('add-row');
const template = document.getElementById('bom-row-template');

addRowBtn.addEventListener('click', () => {
    const clone = template.content.cloneNode(true);
    bomRows.appendChild(clone);
    recalcular();
});

bomRows.addEventListener('click', (e) => {
    if (e.target.classList.contains('remove-row')) {
        e.target.closest('.bom-row').remove();
        recalcular();
    }
});

function fmt(v) {
    return 'R$ ' + Number(v).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

async function recalcular() {
    const fd = new FormData(form);
    try {
        const resp = await fetch('index.php?page=produto_calcular_json', { method: 'POST', body: fd });
        const data = await resp.json();
        document.getElementById('calc-materiais').textContent = fmt(data.custo_materiais);
        document.getElementById('calc-mao-obra').textContent = fmt(data.custo_mao_de_obra);
        document.getElementById('calc-fixo').textContent = fmt(data.custo_fixo_rateado);
        document.getElementById('calc-custo-total').textContent = fmt(data.custo_total);
        document.getElementById('calc-margem').textContent = fmt(data.valor_margem);
        document.getElementById('calc-preco-final').textContent = fmt(data.preco_final);
    } catch (err) {
        console.error('Não foi possível calcular o preço agora.', err);
    }
}

form.addEventListener('input', (e) => {
    if (e.target.classList.contains('calc-input')) {
        recalcular();
    }
});
form.addEventListener('change', (e) => {
    if (e.target.classList.contains('calc-input')) {
        recalcular();
    }
});

recalcular();
</script>
