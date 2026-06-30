<?php 
    namespace App\Models;

    class Produto extends Model{
        use HasFactory; //usar dados fakes

        //Campos que o Filament ou Factories podem preencher
        protected $fillable = [// fillable: define lista de colunas do BD que podem ser preenchidas de forma massiva
            'nome',
            'descricao',
            'preco',
            'quantidade_estoque'
        ];

        public function movimentos(): HasMany {
            return $this->hasMany(Movimento::class);
        }
        
    }
?>