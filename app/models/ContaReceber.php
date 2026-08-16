<?php

class ContaReceber
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(?string $status = null): array
    {
        $sql = "SELECT * FROM contas_receber";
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
        $stmt = $this->pdo->prepare("SELECT * FROM contas_receber WHERE id = :id");
        $stmt->execute(["id" => $id]);

        return $stmt->fetch();
    }

    public function criar(array $dados): int
    {
        $sql = "INSERT INTO contas_receber
                    (descricao, cliente, orcamento_id, valor, data_emissao, data_vencimento, observacoes)
                VALUES
                    (:descricao, :cliente, :orcamento_id, :valor, :data_emissao, :data_vencimento, :observacoes)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "descricao" => $dados['descricao'],
            "cliente" => $dados['cliente'] ?? null,
            "orcamento_id" => $dados['orcamento_id'] ?? null,
            "valor" => $dados['valor'],
            "data_emissao" => $dados['data_emissao'],
            "data_vencimento" => $dados['data_vencimento'],
            "observacoes" => $dados['observacoes'] ?? null,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function marcarComoRecebido(int $id, ?string $dataRecebimento = null): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE contas_receber SET status = 'recebido', data_recebimento = :data_recebimento WHERE id = :id"
        );

        return $stmt->execute([
            "id" => $id,
            "data_recebimento" => $dataRecebimento ?? date('Y-m-d'),
        ]);
    }

    public function cancelar(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE contas_receber SET status = 'cancelado' WHERE id = :id");
        return $stmt->execute(["id" => $id]);
    }

    /** Marca como atrasadas as contas pendentes cujo vencimento já passou. */
    public function atualizarAtrasadas(): void
    {
        $this->pdo->exec(
            "UPDATE contas_receber SET status = 'atrasado'
             WHERE status = 'pendente' AND data_vencimento < CURDATE()"
        );
    }

    public function totalAReceber(): float
    {
        $stmt = $this->pdo->query(
            "SELECT COALESCE(SUM(valor),0) AS total FROM contas_receber WHERE status IN ('pendente','atrasado')"
        );
        return (float) $stmt->fetch()['total'];
    }
}
