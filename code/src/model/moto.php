<?php

declare(strict_types=1);

class Moto extends Veiculo {

public function __construct(string $placa, string $modelo, int $ano, float $capacidadeKg, private int $cilindradas, private bool $bauTermico) {
parent::__construct($placa, $modelo, $ano, $capacidadeKg);
if($cilindradas <= 0) throw new InvalidArgumentException('Cilindrada inválida.');
}

public function getTipo(): string { 
return 'Motocicleta'; 
}

public function getDetalhes(): string { 
return $this->cilindradas . ' cc | Baú térmico: ' . ($this->bauTermico ? 'Sim' : 'Não'); 
}

public function calcularCustoKm(): float { 
return 1.20; 
}

public function calcularTaxaKg(): float {
return 0.15; }

public function podeTransportar(array $volumes, float $distanciaKm): bool {
if(!parent::podeTransportar($volumes, $distanciaKm) || $distanciaKm > 100) return false;
foreach ($volumes as $volume) if ($volume->getTipo() === 'Refrigerada') return false;
return true;
}
}
