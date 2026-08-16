<?php

class ContaReceberController
{
    private ContaReceber $model;

    public function __construct(ContaReceber $model)
    {
        $this->model = $model;
    }

    public function index(): void
    {
        $this->model->atualizarAtrasadas();
        $status = $_GET['status'] ?? null;
        $contas = $this->model->listar($status ?: null);
        $totalAReceber = $this->model->totalAReceber();

        render('financeiro/receber', compact('contas', 'totalAReceber', 'status'));
    }

    public function salvar(): void
    {
        $dados = [
            'descricao' => trim($_POST['descricao'] ?? ''),
            'cliente' => trim($_POST['cliente'] ?? '') ?: null,
            'orcamento_id' => !empty($_POST['orcamento_id']) ? (int) $_POST['orcamento_id'] : null,
            'valor' => (float) str_replace(',', '.', $_POST['valor'] ?? 0),
            'data_emissao' => $_POST['data_emissao'] ?? date('Y-m-d'),
            'data_vencimento' => $_POST['data_vencimento'] ?? date('Y-m-d'),
            'observacoes' => trim($_POST['observacoes'] ?? '') ?: null,
        ];

        if (empty($dados['descricao']) || $dados['valor'] <= 0) {
            $_SESSION['erro'] = 'Informe a descrição e um valor válido.';
            header('Location: index.php?page=contas_receber');
            exit;
        }

        $this->model->criar($dados);
        $_SESSION['sucesso'] = 'Conta a receber cadastrada.';
        header('Location: index.php?page=contas_receber');
        exit;
    }

    public function marcarComoRecebido(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->model->marcarComoRecebido($id);
        $_SESSION['sucesso'] = 'Conta marcada como recebida.';
        header('Location: index.php?page=contas_receber');
        exit;
    }

    public function cancelar(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->model->cancelar($id);
        $_SESSION['sucesso'] = 'Conta cancelada.';
        header('Location: index.php?page=contas_receber');
        exit;
    }
}
