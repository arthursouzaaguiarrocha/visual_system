<?php

class OrcamentoController
{
    private Orcamento $model;
    private Produto $produtoModel;
    private PrecificacaoService $precificacao;

    public function __construct(Orcamento $model, Produto $produtoModel, PrecificacaoService $precificacao)
    {
        $this->model = $model;
        $this->produtoModel = $produtoModel;
        $this->precificacao = $precificacao;
    }

    public function index(): void
    {
        $orcamentos = $this->model->listar();
        render('orcamentos/index', ['orcamentos' => $orcamentos]);
    }

    public function formularioCriar(): void
    {
        $produtos = $this->produtoModel->listar();

        // Sugere o preço já calculado (custo + margem) para cada produto.
        foreach ($produtos as &$produto) {
            $composicao = $this->produtoModel->obterComposicao($produto['id']);
            $produto['preco_sugerido'] = $this->precificacao->calcular($produto, $composicao)['preco_final'];
        }
        unset($produto);

        render('orcamentos/form', ['produtos' => $produtos]);
    }

    public function salvar(): void
    {
        $clienteNome = trim($_POST['cliente_nome'] ?? '');

        if (empty($clienteNome)) {
            $_SESSION['erro'] = 'Informe o nome do cliente.';
            header('Location: index.php?page=orcamento_novo');
            exit;
        }

        $produtoIds = $_POST['produto_id'] ?? [];
        $quantidades = $_POST['quantidade'] ?? [];
        $precos = $_POST['preco_unitario'] ?? [];
        $itens = [];

        foreach ($produtoIds as $idx => $produtoId) {
            if (empty($produtoId) || empty($quantidades[$idx])) {
                continue;
            }
            $itens[] = [
                'produto_id' => (int) $produtoId,
                'quantidade' => (float) str_replace(',', '.', $quantidades[$idx]),
                'preco_unitario' => (float) str_replace(',', '.', $precos[$idx] ?? 0),
            ];
        }

        if (empty($itens)) {
            $_SESSION['erro'] = 'Adicione pelo menos um produto ao orçamento.';
            header('Location: index.php?page=orcamento_novo');
            exit;
        }

        $id = $this->model->criar([
            'cliente_nome' => $clienteNome,
            'cliente_email' => trim($_POST['cliente_email'] ?? '') ?: null,
            'cliente_telefone' => trim($_POST['cliente_telefone'] ?? '') ?: null,
            'validade_dias' => (int) ($_POST['validade_dias'] ?? 15),
            'observacoes' => trim($_POST['observacoes'] ?? '') ?: null,
            'criado_por' => $_SESSION['usuario_id'] ?? null,
        ], $itens);

        $_SESSION['sucesso'] = 'Orçamento gerado com sucesso.';
        header('Location: index.php?page=orcamento_visualizar&id=' . $id);
        exit;
    }

    public function visualizar(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $orcamento = $this->model->obterPorId($id);

        if (!$orcamento) {
            $_SESSION['erro'] = 'Orçamento não encontrado.';
            header('Location: index.php?page=orcamentos');
            exit;
        }

        $itens = $this->model->obterItens($id);
        render('orcamentos/visualizar', compact('orcamento', 'itens'));
    }

    public function atualizarStatus(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        try {
            $this->model->atualizarStatus($id, $status);
            $_SESSION['sucesso'] = 'Status do orçamento atualizado.';
        } catch (InvalidArgumentException $e) {
            $_SESSION['erro'] = $e->getMessage();
        }

        header('Location: index.php?page=orcamento_visualizar&id=' . $id);
        exit;
    }
}
