<?php

declare(strict_types=1);

class Precificacao {

public function calcular(Pedido $pedido): array {
$veiculo = $pedido->getVeiculo();

if($veiculo === null) throw new RuntimeException('Pedido sem veículo alocado.');

$base = ($pedido->getDistanciaKm() * $veiculo->calcularCustoKm()) + ($pedido->getPesoTotal() * $veiculo->calcularTaxaKg());
$tipos = array_unique(array_map(fn(Volume $v): string => $v->getTipo(), $pedido->getVolumes()));
$adicional = (in_array('Frágil', $tipos, true) ? 0.12 : 0.0) + (in_array('Refrigerada', $tipos, true) ? 0.18 : 0.0);
$valorAdicional = $base * $adicional;
$subtotal = $base + $valorAdicional;
$desconto = ($pedido->getCliente()->isCorporativo() && $pedido->getDistanciaKm() > 50) ? $subtotal * 0.08 : 0.0;
$frete = $subtotal - $desconto;

$seguro = $pedido->exigeSeguro() ? max(10.0, $frete * 0.03) : 0.0;
$apolice = $pedido->exigeSeguro() ? $pedido->gerarApolice() : 'Não aplicável';

$pedido->setValores($frete, $seguro, $apolice);

return ['base' => $base, 'adicional' => $valorAdicional, 'desconto' => $desconto, 'frete' => $frete, 'seguro' => $seguro, 'total' => $frete + $seguro];
}
}
