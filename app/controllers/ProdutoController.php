<?php

class ProdutoController
{
    private Produto $model;
    private MateriaPrima $materiaPrimaModel;
    private PrecificacaoService $precificacao;

    public function __construct(Produto $model, MateriaPrima $materiaPrimaModel, PrecificacaoService $precificacao)
    {
        $this->model = $model;
        $this->materiaPrimaModel = $materiaPrimaModel;
        $this->precificacao = $precificacao;
    }

    public function index(): void
    {
        $produtos = $this->model->listar();

        // Calcula o preço final de cada produto para exibir na listagem.
        foreach ($produtos as &$produto) {
            $composicao = $this->model->obterComposicao($produto['id']);
            $produto['calculo'] = $this->precificacao->calcular($produto, $composicao);
        }
        unset($produto);

        render('produtos/index', ['produtos' => $produtos]);
    }

    public function formularioCriar(): void
    {
        $materiais = $this->materiaPrimaModel->listar();
        render('produtos/form', ['produto' => null, 'composicao' => [], 'materiais' => $materiais, 'calculo' => null]);
    }

    public function formularioEditar(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $produto = $this->model->obterPorId($id);

        if (!$produto) {
            $_SESSION['erro'] = 'Produto não encontrado.';
            header('Location: index.php?page=produtos');
            exit;
        }

        $composicao = $this->model->obterComposicao($id);
        $materiais = $this->materiaPrimaModel->listar();
        $calculo = $this->precificacao->calcular($produto, $composicao);

        render('produtos/form', compact('produto', 'composicao', 'materiais', 'calculo'));
    }

    public function salvar(): void
    {
        $dados = [
            'nome' => trim($_POST['nome'] ?? ''),
            'descricao' => trim($_POST['descricao'] ?? '') ?: null,
            'custo_mao_de_obra' => (float) str_replace(',', '.', $_POST['custo_mao_de_obra'] ?? 0),
            'custo_fixo_rateado' => (float) str_replace(',', '.', $_POST['custo_fixo_rateado'] ?? 0),
            'margem_lucro' => (float) str_replace(',', '.', $_POST['margem_lucro'] ?? 0),
        ];

        if (empty($dados['nome'])) {
            $_SESSION['erro'] = 'Informe o nome do produto.';
            header('Location: index.php?page=produtos');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->model->atualizar($id, $dados);
        } else {
            $id = $this->model->criar($dados);
        }

        // Composição (matérias-primas usadas), enviada como arrays paralelos do formulário.
        $materiaIds = $_POST['materia_prima_id'] ?? [];
        $quantidades = $_POST['quantidade'] ?? [];
        $itens = [];

        foreach ($materiaIds as $idx => $materiaId) {
            if (empty($materiaId) || empty($quantidades[$idx])) {
                continue;
            }
            $itens[] = [
                'materia_prima_id' => (int) $materiaId,
                'quantidade' => (float) str_replace(',', '.', $quantidades[$idx]),
            ];
        }

        $this->model->definirComposicao($id, $itens);

        $_SESSION['sucesso'] = 'Produto salvo com sucesso.';
        header('Location: index.php?page=produtos');
        exit;
    }

    public function excluir(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->model->desativar($id);
        $_SESSION['sucesso'] = 'Produto removido.';
        header('Location: index.php?page=produtos');
        exit;
    }

    /** Endpoint AJAX simples: retorna o cálculo de preço em JSON, usado ao editar a composição dinamicamente. */
    public function calcularJson(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $produtoTmp = [
            'custo_mao_de_obra' => (float) str_replace(',', '.', $_POST['custo_mao_de_obra'] ?? 0),
            'custo_fixo_rateado' => (float) str_replace(',', '.', $_POST['custo_fixo_rateado'] ?? 0),
            'margem_lucro' => (float) str_replace(',', '.', $_POST['margem_lucro'] ?? 0),
        ];

        $materiaIds = $_POST['materia_prima_id'] ?? [];
        $quantidades = $_POST['quantidade'] ?? [];
        $composicao = [];

        foreach ($materiaIds as $idx => $materiaId) {
            if (empty($materiaId) || $quantidades[$idx] === '') {
                continue;
            }
            $mp = $this->materiaPrimaModel->obterPorId((int) $materiaId);
            if (!$mp) {
                continue;
            }
            $composicao[] = [
                'materia_prima_id' => $mp['id'],
                'materia_prima_nome' => $mp['nome'],
                'unidade_medida' => $mp['unidade_medida'],
                'custo_unitario' => $mp['custo_unitario'],
                'quantidade' => (float) str_replace(',', '.', $quantidades[$idx]),
            ];
        }

        echo json_encode($this->precificacao->calcular($produtoTmp, $composicao));
        exit;
    }
}
