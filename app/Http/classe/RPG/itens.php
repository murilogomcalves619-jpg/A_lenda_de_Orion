<?php
/* Classe Itens */

abstract class Items {
    private string $name_item;
    private float $weight;

    public function __construct(string $name_item, float $weight) {
        $this->name_item = $name_item;
        $this->weight = $weight;
    }

    abstract public function use():string;

    public function getItem():string {
        return $this->name_item;
    }

}

?>