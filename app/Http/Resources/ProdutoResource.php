<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdutoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'categoria' => $this->categoria?->nome ?? 'Sem categoria',
            'preco' => (float) $this->preco,
            'preco_formatado' => 'R$' . number_format($this->preco, 2, ',', '.'),
            'estoque' => $this->estoque,
            'estoque_baixo' => $this->estoque < 5,
            'valor_total_item' => round($this->preco * $this->estoque, 2),
        ];
    }
}
