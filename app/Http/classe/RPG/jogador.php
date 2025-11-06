<?php

namespace app\Http\classe\RPG;

use App\Http\classes\RPG\Personagens;
 
class Jogador extends Personagens 
{

private int $Experiencia;

    public function __construct(string $nome, int $vida, int $ataque)
    {
        parent::__construct( $nome,  $vida,  $ataque);

        $this->Experiencia = 0;
    }
    
    public function atacar():string {
        $dano=$this->atacar()*2;
        return "{this->nome} atacou e causou {$dano} de dano.";
    }

    public function ganharExperiencia(int $Experiencia):string{
        $this->Experiencia += $Experiencia;
        return "{$this->nome} ganhou {$Experiencia} de experiencia.";
    }

}

?>