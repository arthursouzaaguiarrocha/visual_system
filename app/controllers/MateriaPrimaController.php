<?php

class MateriaPrimaController
{
    private MateriaPrima $model;

    public function __construct(MateriaPrima $model)
    {
        $this->model = $model;
    }

    public function index(): void
    {
        $materiais = $this->model->listar();
        render('materiais/index', ['materiais' => $materiais]);
    }

    public function formularioCriar(): void
    {
        render('materiais/form', ['materia' => null]);
    }

    public function formularioEditar(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $materia = $this->model->obterPorId($id);

        if (!$materia) {
            $_SESSION['erro'] = 'Matéria-prima não encontrada.';
            header('Location: index.php?page=materiais');
            exit;
        }

        render('materiais/form', ['materia' => $materia]);
    }

    public function salvar(): void
    {
        $dados = $this->dadosDoFormulario();
        $id = (int) ($_POST['id'] ?? 0);

        if (empty($dados['nome']) || empty($dados['unidade_medida'])) {
            $_SESSION['erro'] = 'Preencha nome e unidade de medida.';
            header('Location: index.php?page=materiais');
            exit;
        }

        if ($id > 0) {
            $this->model->atualizar($id, $dados);
            $_SESSION['sucesso'] = 'Matéria-prima atualizada com sucesso.';
        } else {
            $this->model->criar($dados);
            $_SESSION['sucesso'] = 'Matéria-prima cadastrada com sucesso.';
        }

        header('Location: index.php?page=materiais');
        exit;
    }

    public function excluir(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->model->desativar($id);
        $_SESSION['sucesso'] = 'Matéria-prima removida.';
        header('Location: index.php?page=materiais');
        exit;
    }

    private function dadosDoFormulario(): array
    {
        return [
            'nome' => trim($_POST['nome'] ?? ''),
            'unidade_medida' => trim($_POST['unidade_medida'] ?? ''),
            'custo_unitario' => (float) str_replace(',', '.', $_POST['custo_unitario'] ?? 0),
            'estoque_atual' => (float) str_replace(',', '.', $_POST['estoque_atual'] ?? 0),
            'estoque_minimo' => (float) str_replace(',', '.', $_POST['estoque_minimo'] ?? 0),
            'fornecedor' => trim($_POST['fornecedor'] ?? '') ?: null,
        ];
    }
}
