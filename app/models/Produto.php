<?php

class Produto
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(bool $apenasAtivos = true): array
    {
        $sql = "SELECT * FROM produtos";
        if ($apenasAtivos) {
            $sql .= " WHERE ativo = 1";
        }
        $sql .= " ORDER BY nome ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function obterPorId(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE id = :id");
        $stmt->execute(["id" => $id]);

        return $stmt->fetch();
    }

    /**
     * Retorna a composição (ficha técnica / BOM) do produto,
     * já com os dados da matéria-prima relacionada.
     */
    public function obterComposicao(int $produtoId): array
    {
        $sql = "SELECT pm.id, pm.materia_prima_id, pm.quantidade,
                       mp.nome AS materia_prima_nome, mp.unidade_medida, mp.custo_unitario
                FROM produto_materiais pm
                JOIN materias_primas mp ON mp.id = pm.materia_prima_id
                WHERE pm.produto_id = :produto_id
                ORDER BY mp.nome";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["produto_id" => $produtoId]);

        return $stmt->fetchAll();
    }

    public function criar(array $dados): int
    {
        $sql = "INSERT INTO produtos (nome, descricao, custo_mao_de_obra, custo_fixo_rateado, margem_lucro)
                VALUES (:nome, :descricao, :custo_mao_de_obra, :custo_fixo_rateado, :margem_lucro)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "nome" => $dados['nome'],
            "descricao" => $dados['descricao'] ?? null,
            "custo_mao_de_obra" => $dados['custo_mao_de_obra'] ?? 0,
            "custo_fixo_rateado" => $dados['custo_fixo_rateado'] ?? 0,
            "margem_lucro" => $dados['margem_lucro'] ?? 0,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function atualizar(int $id, array $dados): bool
    {
        $sql = "UPDATE produtos SET
                    nome = :nome,
                    descricao = :descricao,
                    custo_mao_de_obra = :custo_mao_de_obra,
                    custo_fixo_rateado = :custo_fixo_rateado,
                    margem_lucro = :margem_lucro
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "id" => $id,
            "nome" => $dados['nome'],
            "descricao" => $dados['descricao'] ?? null,
            "custo_mao_de_obra" => $dados['custo_mao_de_obra'] ?? 0,
            "custo_fixo_rateado" => $dados['custo_fixo_rateado'] ?? 0,
            "margem_lucro" => $dados['margem_lucro'] ?? 0,
        ]);
    }

    public function desativar(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE produtos SET ativo = 0 WHERE id = :id");
        return $stmt->execute(["id" => $id]);
    }

    /**
     * Substitui toda a composição (BOM) do produto pela lista informada.
     * @param array<int, array{materia_prima_id:int, quantidade:float}> $itens
     */
    public function definirComposicao(int $produtoId, array $itens): void
    {
        $this->pdo->beginTransaction();
        try {
            $del = $this->pdo->prepare("DELETE FROM produto_materiais WHERE produto_id = :produto_id");
            $del->execute(["produto_id" => $produtoId]);

            $insert = $this->pdo->prepare(
                "INSERT INTO produto_materiais (produto_id, materia_prima_id, quantidade)
                 VALUES (:produto_id, :materia_prima_id, :quantidade)"
            );

            foreach ($itens as $item) {
                if (empty($item['materia_prima_id']) || empty($item['quantidade'])) {
                    continue;
                }
                $insert->execute([
                    "produto_id" => $produtoId,
                    "materia_prima_id" => (int) $item['materia_prima_id'],
                    "quantidade" => (float) $item['quantidade'],
                ]);
            }

            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
