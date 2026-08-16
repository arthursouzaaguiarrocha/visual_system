<?php

class MateriaPrima
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(bool $apenasAtivos = true): array
    {
        $sql = "SELECT * FROM materias_primas";
        if ($apenasAtivos) {
            $sql .= " WHERE ativo = 1";
        }
        $sql .= " ORDER BY nome ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function obterPorId(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM materias_primas WHERE id = :id");
        $stmt->execute(["id" => $id]);

        return $stmt->fetch();
    }

    public function criar(array $dados): int
    {
        $sql = "INSERT INTO materias_primas
                    (nome, unidade_medida, custo_unitario, estoque_atual, estoque_minimo, fornecedor)
                VALUES
                    (:nome, :unidade_medida, :custo_unitario, :estoque_atual, :estoque_minimo, :fornecedor)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            "nome" => $dados['nome'],
            "unidade_medida" => $dados['unidade_medida'],
            "custo_unitario" => $dados['custo_unitario'],
            "estoque_atual" => $dados['estoque_atual'] ?? 0,
            "estoque_minimo" => $dados['estoque_minimo'] ?? 0,
            "fornecedor" => $dados['fornecedor'] ?? null,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function atualizar(int $id, array $dados): bool
    {
        $sql = "UPDATE materias_primas SET
                    nome = :nome,
                    unidade_medida = :unidade_medida,
                    custo_unitario = :custo_unitario,
                    estoque_atual = :estoque_atual,
                    estoque_minimo = :estoque_minimo,
                    fornecedor = :fornecedor
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "id" => $id,
            "nome" => $dados['nome'],
            "unidade_medida" => $dados['unidade_medida'],
            "custo_unitario" => $dados['custo_unitario'],
            "estoque_atual" => $dados['estoque_atual'] ?? 0,
            "estoque_minimo" => $dados['estoque_minimo'] ?? 0,
            "fornecedor" => $dados['fornecedor'] ?? null,
        ]);
    }

    public function desativar(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE materias_primas SET ativo = 0 WHERE id = :id");
        return $stmt->execute(["id" => $id]);
    }

    public function abaixoDoEstoqueMinimo(): array
    {
        $sql = "SELECT * FROM materias_primas WHERE ativo = 1 AND estoque_atual <= estoque_minimo ORDER BY nome";
        return $this->pdo->query($sql)->fetchAll();
    }
}
