<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Produto;

class Categoria extends Model
{
    protected $fillable = ['nome'];

    public function produtos() 
    {
        return $this->hasMany(Produto::class);
    }
}
