<?php 
namespace App\Models; //endereço residencial da classe

class Movimento extends Model {
    use HasFactory;

    //campos que registram o histórico da movimentação
    protected $fillable = [
        'produto_id',
        'tipo',
        'quantidade',
        'observacao'
    ];

    /**
     * Relacionamento: uma Movimentação pertence a um 
     * Produto
     * Permite usar: $movimento->produto
     */

     public function produto(): BelongsTo{ //Pertence a []
        return $this->belongsTo(Produto::class);
     }
}
?>