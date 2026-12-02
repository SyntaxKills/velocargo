<?php

declare(strict_types=1);

class Evento {
private DateTimeImmutable $data;
   
public function __construct(private string $descricao) {
$this->data = new DateTimeImmutable();
}

public function getData(): string { 
return $this->data->format('d/m/Y H:i:s'); 
}

public function getDescricao(): string { 
return $this->descricao; 
}
}
