<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
        'categoria_id',
        'nome',
        'preco',
        'estoque'
    ];

    public function categoria() {
        return $this->belongsTo(Categoria::class);
    }
}
