<?php

declare(strict_types=1);

interface Seguravel {
public function calcularSeguro(): float;

public function gerarApolice(): string;
}
