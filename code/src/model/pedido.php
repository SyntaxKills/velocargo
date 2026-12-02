<?php

declare(strict_types=1);

require_once __DIR__ . '/../contract/seguravel.php';

class Pedido implements Seguravel {
private string $status = 'Aguardando coleta';
private ?Veiculo $veiculo = null;
private array $volumes = [];
private array $historico = [];
private float $frete = 0.0;
private float $seguro = 0.0;
private string $apolice = 'Não aplicável';

public function __construct(private string $codigo, private Cliente $cliente, private string $destinatario, private float $distanciaKm) {
if(trim($codigo) === '' || trim($destinatario) === '' || $distanciaKm <= 0) throw new InvalidArgumentException('Dados do pedido inválidos.');
$this->adicionarEvento('Pedido registrado');
}

public function getCodigo(): string { return $this->codigo; }

public function getCliente(): Cliente { return $this->cliente; }

public function getDestinatario(): string { return $this->destinatario; }
    
public function getDistanciaKm(): float { return $this->distanciaKm; }

public function getStatus(): string { return $this->status; }

public function getVeiculo(): ?Veiculo { return $this->veiculo; }

public function getVolumes(): array { return $this->volumes; }

public function getHistorico(): array { return $this->historico; }

public function getApolice(): string { return $this->apolice; }

public function getFrete(): float { return $this->frete; }

public function getSeguro(): float { return $this->seguro; }

public function setVeiculo(Veiculo $veiculo): void {
if(!$veiculo->podeTransportar($this->volumes, $this->distanciaKm)) throw new DomainException('Veículo indisponível ou incompatível com a carga.');
$this->veiculo = $veiculo;

$veiculo->setDisponivel(false);

$this->adicionarEvento('Alocado ao veículo ' . $veiculo->getPlaca());
}

public function adicionarVolume(Volume $volume): void {
if($this->veiculo !== null) throw new DomainException('Não altere volumes após alocar o veículo.');
$this->volumes[] = $volume;
}

public function getPesoTotal(): float {
return array_sum(array_map(fn(Volume $v): float => $v->getPesoKg(), $this->volumes));
}

public function mudarStatus(string $status): void {
$permitidos = ['Aguardando coleta', 'Em trânsito', 'Entregue', 'Com ocorrência'];
if(!in_array($status, $permitidos, true)) throw new InvalidArgumentException('Status inválido.');
if($this->status === 'Entregue') throw new DomainException('Um pedido entregue não pode ser alterado.');
$this->status = $status;
$this->adicionarEvento('Status alterado para: ' . $status);
if($status === 'Entregue' && $this->veiculo !== null) $this->veiculo->setDisponivel(true);
}

public function adicionarEvento(string $descricao): void { 
$this->historico[] = new Evento($descricao); 
}

public function exigeSeguro(): bool {
foreach ($this->volumes as $volume) if (in_array($volume->getTipo(), ['Frágil', 'Refrigerada'], true)) return true;
return $this->distanciaKm > 100;
}

public function setValores(float $frete, float $seguro, string $apolice): void {
$this->frete = $frete; $this->seguro = $seguro; $this->apolice = $apolice;
}

public function calcularSeguro(): float { 
return $this->seguro; 
}

public function gerarApolice(): string {
if(!$this->exigeSeguro()) return 'Não aplicável';
if($this->apolice === 'Não aplicável') return 'AP-' . str_replace('VC-', '', $this->codigo) . '-' . date('Y');
return $this->apolice;
}
}
