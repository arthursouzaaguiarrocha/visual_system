<?php

require_once __DIR__ . '/../app/core/bootstrap.php';

$page = $_GET['page'] ?? 'dashboard';
$metodo = $_SERVER['REQUEST_METHOD'];

// Páginas acessíveis sem login.
$paginasPublicas = ['login', 'cadastro'];

if (!in_array($page, $paginasPublicas, true)) {
    exigir_login();
}

try {
    $pdo = db();

    switch ($page) {

        // ---------- Autenticação ----------
        case 'login':
            $controller = new UsuarioController(new Usuario($pdo));
            $metodo === 'POST' ? $controller->login() : $controller->formularioLogin();
            break;

        case 'cadastro':
            $controller = new UsuarioController(new Usuario($pdo));
            $metodo === 'POST' ? $controller->cadastro() : $controller->formularioCadastro();
            break;

        case 'logout':
            (new UsuarioController(new Usuario($pdo)))->logout();
            break;

        // ---------- Dashboard ----------
        case 'dashboard':
            $materiaPrimaModel = new MateriaPrima($pdo);
            $produtoModel = new Produto($pdo);
            $orcamentoModel = new Orcamento($pdo);
            $contaPagarModel = new ContaPagar($pdo);
            $contaReceberModel = new ContaReceber($pdo);

            render('dashboard', [
                'totalMateriais' => count($materiaPrimaModel->listar()),
                'totalProdutos' => count($produtoModel->listar()),
                'orcamentosRecentes' => array_slice($orcamentoModel->listar(), 0, 5),
                'materiaisEmFalta' => $materiaPrimaModel->abaixoDoEstoqueMinimo(),
                'totalPagar' => $contaPagarModel->totalPendente(),
                'totalReceber' => $contaReceberModel->totalAReceber(),
            ]);
            break;

        // ---------- Matérias-primas ----------
        case 'materiais':
            $controller = new MateriaPrimaController(new MateriaPrima($pdo));
            $controller->index();
            break;

        case 'materia_novo':
            (new MateriaPrimaController(new MateriaPrima($pdo)))->formularioCriar();
            break;

        case 'materia_editar':
            (new MateriaPrimaController(new MateriaPrima($pdo)))->formularioEditar();
            break;

        case 'materia_salvar':
            (new MateriaPrimaController(new MateriaPrima($pdo)))->salvar();
            break;

        case 'materia_excluir':
            (new MateriaPrimaController(new MateriaPrima($pdo)))->excluir();
            break;

        // ---------- Produtos ----------
        case 'produtos':
            $controller = new ProdutoController(new Produto($pdo), new MateriaPrima($pdo), new PrecificacaoService(new Produto($pdo)));
            $controller->index();
            break;

        case 'produto_novo':
            (new ProdutoController(new Produto($pdo), new MateriaPrima($pdo), new PrecificacaoService(new Produto($pdo))))->formularioCriar();
            break;

        case 'produto_editar':
            (new ProdutoController(new Produto($pdo), new MateriaPrima($pdo), new PrecificacaoService(new Produto($pdo))))->formularioEditar();
            break;

        case 'produto_salvar':
            (new ProdutoController(new Produto($pdo), new MateriaPrima($pdo), new PrecificacaoService(new Produto($pdo))))->salvar();
            break;

        case 'produto_excluir':
            (new ProdutoController(new Produto($pdo), new MateriaPrima($pdo), new PrecificacaoService(new Produto($pdo))))->excluir();
            break;

        case 'produto_calcular_json':
            (new ProdutoController(new Produto($pdo), new MateriaPrima($pdo), new PrecificacaoService(new Produto($pdo))))->calcularJson();
            break;

        // ---------- Orçamentos ----------
        case 'orcamentos':
            (new OrcamentoController(new Orcamento($pdo), new Produto($pdo), new PrecificacaoService(new Produto($pdo))))->index();
            break;

        case 'orcamento_novo':
            (new OrcamentoController(new Orcamento($pdo), new Produto($pdo), new PrecificacaoService(new Produto($pdo))))->formularioCriar();
            break;

        case 'orcamento_salvar':
            (new OrcamentoController(new Orcamento($pdo), new Produto($pdo), new PrecificacaoService(new Produto($pdo))))->salvar();
            break;

        case 'orcamento_visualizar':
            (new OrcamentoController(new Orcamento($pdo), new Produto($pdo), new PrecificacaoService(new Produto($pdo))))->visualizar();
            break;

        case 'orcamento_status':
            (new OrcamentoController(new Orcamento($pdo), new Produto($pdo), new PrecificacaoService(new Produto($pdo))))->atualizarStatus();
            break;

        // ---------- Contas a pagar ----------
        case 'contas_pagar':
            (new ContaPagarController(new ContaPagar($pdo)))->index();
            break;

        case 'contas_pagar_salvar':
            (new ContaPagarController(new ContaPagar($pdo)))->salvar();
            break;

        case 'contas_pagar_pagar':
            (new ContaPagarController(new ContaPagar($pdo)))->marcarComoPago();
            break;

        case 'contas_pagar_cancelar':
            (new ContaPagarController(new ContaPagar($pdo)))->cancelar();
            break;

        // ---------- Contas a receber ----------
        case 'contas_receber':
            (new ContaReceberController(new ContaReceber($pdo)))->index();
            break;

        case 'contas_receber_salvar':
            (new ContaReceberController(new ContaReceber($pdo)))->salvar();
            break;

        case 'contas_receber_receber':
            (new ContaReceberController(new ContaReceber($pdo)))->marcarComoRecebido();
            break;

        case 'contas_receber_cancelar':
            (new ContaReceberController(new ContaReceber($pdo)))->cancelar();
            break;

        default:
            http_response_code(404);
            render('erro_404');
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Erro na aplicação</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
