<?php

class ContaPagar
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(?string $status = null): array
    {
        $sql = "SELECT * FROM contas_pagar";
        $params = [];

        if ($status) {
            $sql .= " WHERE status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY data_vencimento ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function obterPorId(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM contas_pagar WHERE id = :id");
        $stmt->execute(["id" => $id]);

        return $stmt->fetch();
    }

    public function criar(array $dados): int
    {
        $sql = "INSERT INTO contas_pagar
                    (descricao, fornecedor, categoria, valor, data_emissao, data_vencimento, observacoes)
                VALUES
                    (:descricao, :fornecedor, :categoria, :valor, :data_emissao, :data_vencimento, :observacoes)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "descricao" => $dados['descricao'],
            "fornecedor" => $dados['fornecedor'] ?? null,
            "categoria" => $dados['categoria'] ?? null,
            "valor" => $dados['valor'],
            "data_emissao" => $dados['data_emissao'],
            "data_vencimento" => $dados['data_vencimento'],
            "observacoes" => $dados['observacoes'] ?? null,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function marcarComoPago(int $id, ?string $dataPagamento = null): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE contas_pagar SET status = 'pago', data_pagamento = :data_pagamento WHERE id = :id"
        );

        return $stmt->execute([
            "id" => $id,
            "data_pagamento" => $dataPagamento ?? date('Y-m-d'),
        ]);
    }

    public function cancelar(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE contas_pagar SET status = 'cancelado' WHERE id = :id");
        return $stmt->execute(["id" => $id]);
    }

    /** Marca como atrasadas as contas pendentes cujo vencimento já passou. */
    public function atualizarAtrasadas(): void
    {
        $this->pdo->exec(
            "UPDATE contas_pagar SET status = 'atrasado'
             WHERE status = 'pendente' AND data_vencimento < CURDATE()"
        );
    }

    public function totalPendente(): float
    {
        $stmt = $this->pdo->query(
            "SELECT COALESCE(SUM(valor),0) AS total FROM contas_pagar WHERE status IN ('pendente','atrasado')"
        );
        return (float) $stmt->fetch()['total'];
    }
}
