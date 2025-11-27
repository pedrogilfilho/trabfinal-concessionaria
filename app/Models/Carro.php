<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carro extends Model
{
    use HasFactory;

    protected $fillable = [
        'marca',
        'modelo',
        'ano',
        'preco',
        'descricao',
        'imagem_url',
        'imagem_path',
    ];

    protected $casts = [
        'preco' => 'integer',
        'ano' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Obter a URL da imagem
     */
    public function getImagemUrlAttribute()
    {
        if ($this->imagem_path) {
            return asset('storage/' . $this->imagem_path);
        }
        return asset('images/carro-placeholder.png');
    }

    /**
     * Deletar imagem quando o carro é deletado
     */
    protected static function booted()
    {
        static::deleting(function ($carro) {
            if ($carro->imagem_path && file_exists(storage_path('app/public/' . $carro->imagem_path))) {
                unlink(storage_path('app/public/' . $carro->imagem_path));
            }
        });
    }
}
