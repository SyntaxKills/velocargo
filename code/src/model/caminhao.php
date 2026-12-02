<?php

declare(strict_types=1);

class CaminhaoRefrigerado extends Veiculo {

public function __construct(string $placa, string $modelo, int $ano, float $capacidadeKg, private float $temperaturaMinima, private bool $certificadoSanitario) {
parent::__construct($placa, $modelo, $ano, $capacidadeKg);
if($temperaturaMinima > 0) throw new InvalidArgumentException('A temperatura mínima deve ser zero ou negativa.');
}

public function getTipo(): string { return 'Caminhão refrigerado'; }

public function getDetalhes(): string { return 'Temperatura mínima: ' . $this->temperaturaMinima . ' °C | Certificado sanitário: ' . ($this->certificadoSanitario ? 'Vigente' : 'Inválido'); }

public function calcularCustoKm(): float { return 4.80; }

public function calcularTaxaKg(): float { return 0.40; }

public function podeTransportar(array $volumes, float $distanciaKm): bool {
if(!parent::podeTransportar($volumes, $distanciaKm)) return false;
foreach ($volumes as $volume) {
if($volume->getTipo() === 'Refrigerada' && !$this->certificadoSanitario) return false;
}
return true;
}
}
