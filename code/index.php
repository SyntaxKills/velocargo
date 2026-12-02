<?php

declare(strict_types=1);

$files = [__DIR__ . '/src/contract/seguravel.php', __DIR__ . '/src/model/cliente.php', __DIR__ . '/src/model/corporativo.php', __DIR__ . '/src/model/volume.php', __DIR__ . '/src/model/evento.php', __DIR__ . '/src/model/veiculo.php', __DIR__ . '/src/model/moto.php', __DIR__ . '/src/model/utilitario.php', __DIR__ . '/src/model/caminhao.php', __DIR__ . '/src/model/pedido.php', __DIR__ . '/src/service/precificacao.php',];

foreach ($files as $file) {
require_once $file;
}

class VeloCargo {
private array $veiculos = [];
private array $clientes = [];
private array $pedidos = [];
private int $proximoCodigo = 1003;
private Precificacao $precificacao;

public function __construct() {
$this->precificacao = new Precificacao();
$this->carregarDadosIniciais();
}

private function carregarDadosIniciais(): void {
$this->veiculos = [new Moto('ABC1D23', 'Honda CG 160', 2023, 25, 160, true), new Utilitario('EFG4H56', 'Fiat Fiorino', 2022, 650, 3.2, true), new CaminhaoRefrigerado('IJK7L89', 'Mercedes Sprinter Frigorífica', 2024, 2500, -15, true),];
$this->clientes = [new Cliente('Ana Souza', '123.456.789-00', 'Rua das Flores, 100 - São Paulo/SP'), new ClienteCorporativo('Mercado Central Ltda.', '12.345.678/0001-90', 'Av. Brasil, 500 - Campinas/SP'),];

$pedido1 = new Pedido('VC-1001', $this->clientes[1], 'Carlos Lima - Campinas/SP', 80);

$pedido1->adicionarVolume(new Volume('Caixas de vidro', 120, 'Frágil'));
$pedido1->setVeiculo($this->veiculos[1]);
$pedido1->mudarStatus('Em trânsito');

$this->precificacao->calcular($pedido1);

$pedido2 = new Pedido('VC-1002', $this->clientes[0], 'Farmácia Vida - Santos/SP', 140);

$pedido2->adicionarVolume(new Volume('Medicamentos refrigerados', 300, 'Refrigerada'));
$pedido2->setVeiculo($this->veiculos[2]);
$pedido2->mudarStatus('Em trânsito');

$this->precificacao->calcular($pedido2);
$this->pedidos = [$pedido1, $pedido2];
}

private function ler(string $mensagem): string {
echo $mensagem;

$entrada = fgets(STDIN);
return $entrada === false ? '' : trim($entrada);
}

private function lerNumero(string $mensagem, float $minimo = 0): float {
$entrada = str_replace(',', '.', $this->ler($mensagem));
if(!is_numeric($entrada) || (float) $entrada <= $minimo) throw new InvalidArgumentException("Informe um número válido maior que {$minimo}.");
return (float) $entrada;
}

private function dinheiro(float $valor): string {
return 'R$ ' . number_format($valor, 2, ',', '.');
}

private function pausar(): void {
$this->ler("\nPressione Enter para continuar...");
}

private function listarFrota(): void {
echo "\n=== FROTA ===\n";

foreach ($this->veiculos as $veiculo) {
$situacao = $veiculo->isDisponivel() ? 'DISPONÍVEL' : 'EM ROTA';
$capacidade = number_format($veiculo->getCapacidadeKg(), 2, ',', '.');

echo "\n[{$situacao}] {$veiculo->getTipo()}\n";
echo "Placa: {$veiculo->getPlaca()} | Modelo: {$veiculo->getModelo()} | Ano: {$veiculo->getAno()}\n";
echo "Capacidade: {$capacidade} kg\n";
echo "Especificações: {$veiculo->getDetalhes()}\n";
}
}

private function buscarPedido(string $codigo): ?Pedido {
$codigoLimpo = trim($codigo);
foreach ($this->pedidos as $pedido) {
if(strcasecmp($pedido->getCodigo(), $codigoLimpo) === 0) return $pedido;
}
return null;
}

private function detalharPedido(Pedido $pedido): void {
$veiculo = $pedido->getVeiculo();
$valores = $this->precificacao->calcular($pedido);
$pesoTotal = number_format($pedido->getPesoTotal(), 2, ',', '.');

echo "\n=== PEDIDO {$pedido->getCodigo()} ===\n";
echo "Cliente: {$pedido->getCliente()->getNome()} ({$pedido->getCliente()->getDocumento()})\n";
echo "Destinatário: {$pedido->getDestinatario()}\n";
echo "Distância: {$pedido->getDistanciaKm()} km | Status: {$pedido->getStatus()}\n";
echo 'Veículo: ' . ($veiculo ? "{$veiculo->getTipo()} - {$veiculo->getPlaca()}" : 'Não alocado') . "\n";
echo "Peso total: {$pesoTotal} kg\n";

echo "Volumes:\n";

foreach ($pedido->getVolumes() as $volume) {
echo " - {$volume->getDescricao()} | {$volume->getPesoKg()} kg | {$volume->getTipo()}\n";
}

echo "\nFinanceiro:\n";
echo "Custo base: {$this->dinheiro($valores['base'])}\n";
echo "Adicionais: {$this->dinheiro($valores['adicional'])}\n";
echo "Desconto: -{$this->dinheiro($valores['desconto'])}\n";
echo "Frete: {$this->dinheiro($valores['frete'])}\n";
echo "Seguro: {$this->dinheiro($valores['seguro'])} | Apólice: {$pedido->getApolice()}\n";
echo "Total: {$this->dinheiro($valores['total'])}\n";
echo "\nHistórico:\n";

foreach ($pedido->getHistorico() as $evento) {
echo " - {$evento->getData()} | {$evento->getDescricao()}\n";
}
}

private function consultarPedido(): void {
$codigo = $this->ler('Código de rastreio: ');
$pedido = $this->buscarPedido($codigo);

if($pedido === null) {
echo "Pedido não encontrado.\n";
return;
}

$this->detalharPedido($pedido);
}

private function relatorioFinanceiro(): void {

$bruto = 0.0;
$seguros = 0.0;
$peso = 0.0;
$maiorPedido = null;
$maiorValor = -1.0;

foreach ($this->pedidos as $pedido) {
$valores = $this->precificacao->calcular($pedido);
$bruto += $valores['frete'];
$seguros += $valores['seguro'];

$peso += $pedido->getPesoTotal();

if($valores['total'] > $maiorValor) {
$maiorValor = $valores['total'];
$maiorPedido = $pedido;
}
}

$pesoFormatado = number_format($peso, 2, ',', '.');
$infoMaior = $maiorPedido ? "{$maiorPedido->getCodigo()} - {$this->dinheiro($maiorValor)}" : 'N/A';

echo "\n=== CONSOLIDAÇÃO FINANCEIRA DA SESSÃO ===\n";
echo 'Pedidos registrados: ' . count($this->pedidos) . "\n";
echo "Faturamento bruto (fretes): {$this->dinheiro($bruto)}\n";
echo "Total arrecadado com seguros: {$this->dinheiro($seguros)}\n";
echo "Peso movimentado: {$pesoFormatado} kg\n";
echo "Pedido de maior valor: {$infoMaior}\n";
}

private function criarPedido(): void {
echo "\n=== NOVO PEDIDO ===\nClientes:\n";

foreach ($this->clientes as $indice => $cliente) {
$numero = $indice + 1;
$tipoCliente = $cliente->isCorporativo() ? ' (Corporativo)' : '';
echo "{$numero}. {$cliente->getNome()}{$tipoCliente}\n";
}

$indiceCliente = (int) $this->ler('Selecione o cliente: ') - 1;
if(!isset($this->clientes[$indiceCliente])) throw new InvalidArgumentException('Cliente selecionado não existe.');

$destinatario = $this->ler('Nome/identificação do destinatário: ');
if($destinatario === '') throw new InvalidArgumentException('Destinatário obrigatório.');

$distancia = $this->lerNumero('Distância em km: ');

$volumes = [];
$tiposCarga = ['1' => 'Geral', '2' => 'Frágil', '3' => 'Refrigerada',];

$continuar = true;
while ($continuar) {

$descricao = $this->ler('Descrição do volume: ');
$peso = $this->lerNumero('Peso em kg: ');

echo "Tipo: 1-Geral | 2-Frágil | 3-Refrigerada\n";

$escolhaTipo = $this->ler('Escolha: ');
$tipo = $tiposCarga[$escolhaTipo] ?? null;

if($tipo === null) throw new InvalidArgumentException('Tipo de carga inválido.');

$volumes[] = new Volume($descricao, $peso, $tipo);

$resposta = strtolower($this->ler('Adicionar outro volume? (s/n): '));
$continuar = ($resposta === 's');
}

$codigo = 'VC-' . $this->proximoCodigo;

$pedido = new Pedido($codigo, $this->clientes[$indiceCliente], $destinatario, $distancia);

foreach ($volumes as $volume) {
$pedido->adicionarVolume($volume);
}

echo "\nVeículos compatíveis e disponíveis:\n";
$opcoes = [];
foreach ($this->veiculos as $veiculo) {
if($veiculo->podeTransportar($volumes, $distancia)) {
$opcoes[] = $veiculo;
$numOpcao = count($opcoes);
echo "{$numOpcao}. {$veiculo->getTipo()} - {$veiculo->getPlaca()} ({$veiculo->getCapacidadeKg()} kg)\n";
}
}
if($opcoes === []) throw new DomainException('Não há veículo disponível e compatível com esta carga.');

$indiceVeiculo = (int) $this->ler('Selecione o veículo: ') - 1;
if(!isset($opcoes[$indiceVeiculo])) throw new InvalidArgumentException('Seleção de veículo inválida.');

$pedido->setVeiculo($opcoes[$indiceVeiculo]);
$pedido->mudarStatus('Em trânsito');
$valores = $this->precificacao->calcular($pedido);

$this->pedidos[] = $pedido;
$this->proximoCodigo++;

echo "Pedido criado com sucesso: {$codigo}\n";
echo "Total: {$this->dinheiro($valores['total'])}\n";
}

private function atualizarPedido(): void {
$pedido = $this->buscarPedido($this->ler('Código do pedido: '));

if($pedido === null) throw new InvalidArgumentException('Pedido não encontrado.');

echo "1. Em trânsito\n2. Entregue\n3. Registrar ocorrência\n";

$opcao = $this->ler('Escolha: ');

switch ($opcao) {

case '1':
$pedido->mudarStatus('Em trânsito');
break;

case '2':
$pedido->mudarStatus('Entregue');
break;

case '3':
$descricao = $this->ler('Descreva a ocorrência: ');
if($descricao === '') throw new InvalidArgumentException('A descrição da ocorrência é obrigatória.');
$pedido->adicionarEvento('Ocorrência: ' . $descricao);
$pedido->mudarStatus('Com ocorrência');
break;

default:

throw new InvalidArgumentException('Opção inválida.');
}

echo "Pedido atualizado.\n";
}

public function executar(): void {
$opcao = '';

while ($opcao !== '0') {

echo "\n========================================\n";
echo " VELOCARGO | LOGÍSTICA & DISTRIBUIÇÃO\n";
echo "========================================\n";
echo "1. Listar frota\n";
echo "2. Consultar pedido / rastreio\n";
echo "3. Relatório financeiro\n";
echo "4. Criar pedido de frete\n";
echo "5. Atualizar status / ocorrência\n";
echo "0. Encerrar\n";

$opcao = $this->ler('Escolha: ');

try {

switch ($opcao) {

case '1':
$this->listarFrota();
break;

case '2':
$this->consultarPedido();
break;

case '3':
$this->relatorioFinanceiro();
break;

case '4':
$this->criarPedido();
break;

case '5':
$this->atualizarPedido();
break;

case '0':
echo "Expediente encerrado. Até logo!\n";
break;
default:

echo "Opção inválida.\n";
}
} catch(Throwable $erro) {
echo "\nNão foi possível concluir a operação: {$erro->getMessage()}\n";
}
if($opcao !== '0') {
$this->pausar();
}
}
}
}

$app = new VeloCargo();
$app->executar();