<?php

declare(strict_types=1);

class Utilitario extends Veiculo {

public function __construct(string $placa, string $modelo, int $ano, float $capacidadeKg, private float $volumeM3, private bool $eixoReforcado) {
parent::__construct($placa, $modelo, $ano, $capacidadeKg);
if($volumeM3 <= 0) throw new InvalidArgumentException('Volume interno inválido.');
}

public function getTipo(): string { 
return 'Utilitário urbano (VUC)'; 
}

public function getDetalhes(): string { 
return number_format($this->volumeM3, 1, ',', '.') . ' m³ | Eixo reforçado: ' . ($this->eixoReforcado ? 'Sim' : 'Não'); 
}

public function calcularCustoKm(): float { 
return 2.50; 
}

public function calcularTaxaKg(): float { 
return 0.25; 
}

public function podeTransportar(array $volumes, float $distanciaKm): bool {
if(!parent::podeTransportar($volumes, $distanciaKm)) return false;
foreach ($volumes as $volume) if($volume->getTipo() === 'Refrigerada') return false;
return true;
}
}
