<?php

declare(strict_types=1);

class Volume {

public const TIPOS = ['Geral', 'Frágil', 'Refrigerada'];

public function __construct(private string $descricao, private float $pesoKg, private string $tipo) {
if(trim($descricao) === '' || $pesoKg <= 0 || !in_array($tipo, self::TIPOS, true)) throw new InvalidArgumentException('Volume inválido. Confira descrição, peso e tipo.');
}

public function getDescricao(): string { 
return $this->descricao; 
}

public function getPesoKg(): float { 
return $this->pesoKg; 
}

public function getTipo(): string { 
return $this->tipo; 
}
}
