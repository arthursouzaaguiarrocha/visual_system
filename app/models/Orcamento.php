<?php

class Orcamento
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(): array
    {
        $sql = "SELECT * FROM orcamentos ORDER BY criado_em DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function obterPorId(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM orcamentos WHERE id = :id");
        $stmt->execute(["id" => $id]);

        return $stmt->fetch();
    }

    public function obterItens(int $orcamentoId): array
    {
        $sql = "SELECT oi.*, p.nome AS produto_nome
                FROM orcamento_itens oi
                JOIN produtos p ON p.id = oi.produto_id
                WHERE oi.orcamento_id = :orcamento_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["orcamento_id" => $orcamentoId]);

        return $stmt->fetchAll();
    }

    private function gerarNumero(): string
    {
        $ano = date('Y');
        $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM orcamentos WHERE YEAR(criado_em) = " . (int) $ano);
        $total = (int) $stmt->fetch()['total'] + 1;

        return sprintf('ORC-%s-%04d', $ano, $total);
    }

    /**
     * Cria um orçamento com seus itens, calculando o valor total.
     *
     * @param array{cliente_nome:string, cliente_email?:string, cliente_telefone?:string,
     *              validade_dias?:int, observacoes?:string, criado_por?:int} $dados
     * @param array<int, array{produto_id:int, quantidade:float, preco_unitario:float}> $itens
     */
    public function criar(array $dados, array $itens): int
    {
        $this->pdo->beginTransaction();

        try {
            $valorTotal = 0.0;
            foreach ($itens as $item) {
                $valorTotal += $item['quantidade'] * $item['preco_unitario'];
            }

            $sql = "INSERT INTO orcamentos
                        (numero, cliente_nome, cliente_email, cliente_telefone, validade_dias, observacoes, valor_total, criado_por)
                    VALUES
                        (:numero, :cliente_nome, :cliente_email, :cliente_telefone, :validade_dias, :observacoes, :valor_total, :criado_por)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                "numero" => $this->gerarNumero(),
                "cliente_nome" => $dados['cliente_nome'],
                "cliente_email" => $dados['cliente_email'] ?? null,
                "cliente_telefone" => $dados['cliente_telefone'] ?? null,
                "validade_dias" => $dados['validade_dias'] ?? 15,
                "observacoes" => $dados['observacoes'] ?? null,
                "valor_total" => round($valorTotal, 2),
                "criado_por" => $dados['criado_por'] ?? null,
            ]);

            $orcamentoId = (int) $this->pdo->lastInsertId();

            $insertItem = $this->pdo->prepare(
                "INSERT INTO orcamento_itens (orcamento_id, produto_id, quantidade, preco_unitario, subtotal)
                 VALUES (:orcamento_id, :produto_id, :quantidade, :preco_unitario, :subtotal)"
            );

            foreach ($itens as $item) {
                $subtotal = $item['quantidade'] * $item['preco_unitario'];
                $insertItem->execute([
                    "orcamento_id" => $orcamentoId,
                    "produto_id" => $item['produto_id'],
                    "quantidade" => $item['quantidade'],
                    "preco_unitario" => $item['preco_unitario'],
                    "subtotal" => round($subtotal, 2),
                ]);
            }

            $this->pdo->commit();

            return $orcamentoId;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function atualizarStatus(int $id, string $status): bool
    {
        $permitidos = ['rascunho', 'enviado', 'aprovado', 'recusado', 'expirado'];
        if (!in_array($status, $permitidos, true)) {
            throw new InvalidArgumentException("Status inválido: {$status}");
        }

        $stmt = $this->pdo->prepare("UPDATE orcamentos SET status = :status WHERE id = :id");
        return $stmt->execute(["status" => $status, "id" => $id]);
    }
}
