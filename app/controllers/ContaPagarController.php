<?php

class ContaPagarController
{
    private ContaPagar $model;

    public function __construct(ContaPagar $model)
    {
        $this->model = $model;
    }

    public function index(): void
    {
        $this->model->atualizarAtrasadas();
        $status = $_GET['status'] ?? null;
        $contas = $this->model->listar($status ?: null);
        $totalPendente = $this->model->totalPendente();

        render('financeiro/pagar', compact('contas', 'totalPendente', 'status'));
    }

    public function salvar(): void
    {
        $dados = [
            'descricao' => trim($_POST['descricao'] ?? ''),
            'fornecedor' => trim($_POST['fornecedor'] ?? '') ?: null,
            'categoria' => trim($_POST['categoria'] ?? '') ?: null,
            'valor' => (float) str_replace(',', '.', $_POST['valor'] ?? 0),
            'data_emissao' => $_POST['data_emissao'] ?? date('Y-m-d'),
            'data_vencimento' => $_POST['data_vencimento'] ?? date('Y-m-d'),
            'observacoes' => trim($_POST['observacoes'] ?? '') ?: null,
        ];

        if (empty($dados['descricao']) || $dados['valor'] <= 0) {
            $_SESSION['erro'] = 'Informe a descrição e um valor válido.';
            header('Location: index.php?page=contas_pagar');
            exit;
        }

        $this->model->criar($dados);
        $_SESSION['sucesso'] = 'Conta a pagar cadastrada.';
        header('Location: index.php?page=contas_pagar');
        exit;
    }

    public function marcarComoPago(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->model->marcarComoPago($id);
        $_SESSION['sucesso'] = 'Conta marcada como paga.';
        header('Location: index.php?page=contas_pagar');
        exit;
    }

    public function cancelar(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->model->cancelar($id);
        $_SESSION['sucesso'] = 'Conta cancelada.';
        header('Location: index.php?page=contas_pagar');
        exit;
    }
}
