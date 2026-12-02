<?php

declare(strict_types=1);

abstract class Veiculo {
private bool $disponivel = true;

public function __construct(private string $placa, private string $modelo, private int $ano, private float $capacidadeKg) {
if(trim($placa) === '' || trim($modelo) === '' || $ano < 1900 || $capacidadeKg <= 0) throw new InvalidArgumentException('Dados do veículo inválidos.');
}

public function getPlaca(): string { 
return $this->placa; 
}

public function getModelo(): string { 
return $this->modelo; 
}

public function getAno(): int { 
return $this->ano; 
}

public function getCapacidadeKg(): float { 
return $this->capacidadeKg; 
}
    
public function isDisponivel(): bool { 
return $this->disponivel; 
}

public function setDisponivel(bool $disponivel): void { 
$this->disponivel = $disponivel; 
}

public function podeTransportar(array $volumes, float $distanciaKm): bool {
if(!$this->disponivel || $volumes === [] || $distanciaKm <= 0) return false;
$peso = array_sum(array_map(fn(Volume $v): float => $v->getPesoKg(), $volumes));
return $peso <= $this->capacidadeKg;
}

abstract public function getTipo(): string;
abstract public function getDetalhes(): string;
abstract public function calcularCustoKm(): float;
abstract public function calcularTaxaKg(): float;
}
