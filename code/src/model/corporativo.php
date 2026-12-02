<?php

declare(strict_types=1);

class ClienteCorporativo extends Cliente {
public function isCorporativo(): bool { 
return true; 
}
}
