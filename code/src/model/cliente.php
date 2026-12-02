<?php

declare(strict_types=1);

class Cliente {

public function __construct(private string $nome, private string $documento, private string $endereco) {
if(trim($nome) === '' || trim($documento) === '' || trim($endereco) === '') throw new InvalidArgumentException('Preencha todos os dados do cliente.');
}

public function getNome(): string { 
return $this->nome; 
}

public function getDocumento(): string { 
return $this->documento; 
}

public function getEndereco(): string { 
return $this->endereco; 
}

public function isCorporativo(): bool { 
return false; 
}
}
