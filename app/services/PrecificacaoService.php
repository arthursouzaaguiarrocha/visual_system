<?php

/**
 * Serviço responsável por calcular o custo e o preço final de venda de um produto,
 * a partir da sua ficha técnica (matérias-primas), mão de obra, custos fixos rateados
 * e margem de lucro desejada.
 */
class PrecificacaoService
{
    private Produto $produtoModel;

    public function __construct(Produto $produtoModel)
    {
        $this->produtoModel = $produtoModel;
    }

    /**
     * Calcula o detalhamento completo de custo e preço de um produto.
     *
     * @return array{
     *   custo_materiais: float,
     *   custo_mao_de_obra: float,
     *   custo_fixo_rateado: float,
     *   custo_total: float,
     *   margem_lucro: float,
     *   valor_margem: float,
     *   preco_final: float,
     *   itens: array
     * }
     */
    public function calcular(array $produto, array $composicao): array
    {
        $custoMateriais = 0.0;
        $itens = [];

        foreach ($composicao as $item) {
            $subtotal = (float) $item['quantidade'] * (float) $item['custo_unitario'];
            $custoMateriais += $subtotal;

            $itens[] = [
                'materia_prima_id' => $item['materia_prima_id'],
                'nome' => $item['materia_prima_nome'],
                'unidade_medida' => $item['unidade_medida'],
                'quantidade' => (float) $item['quantidade'],
                'custo_unitario' => (float) $item['custo_unitario'],
                'subtotal' => round($subtotal, 4),
            ];
        }

        $custoMaoDeObra = (float) ($produto['custo_mao_de_obra'] ?? 0);
        $custoFixoRateado = (float) ($produto['custo_fixo_rateado'] ?? 0);
        $margemLucro = (float) ($produto['margem_lucro'] ?? 0);

        $custoTotal = $custoMateriais + $custoMaoDeObra + $custoFixoRateado;
        $valorMargem = $custoTotal * ($margemLucro / 100);
        $precoFinal = $custoTotal + $valorMargem;

        return [
            'custo_materiais' => round($custoMateriais, 4),
            'custo_mao_de_obra' => round($custoMaoDeObra, 4),
            'custo_fixo_rateado' => round($custoFixoRateado, 4),
            'custo_total' => round($custoTotal, 4),
            'margem_lucro' => $margemLucro,
            'valor_margem' => round($valorMargem, 4),
            'preco_final' => round($precoFinal, 2),
            'itens' => $itens,
        ];
    }

    /**
     * Atalho: calcula o preço final já buscando a composição do produto no banco.
     */
    public function calcularPorProdutoId(int $produtoId): ?array
    {
        $produto = $this->produtoModel->obterPorId($produtoId);
        if (!$produto) {
            return null;
        }

        $composicao = $this->produtoModel->obterComposicao($produtoId);

        return $this->calcular($produto, $composicao);
    }
}
