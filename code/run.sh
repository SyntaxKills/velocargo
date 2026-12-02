#!/data/data/com.termux/files/usr/bin/bash

set -Eeuo pipefail

cd "$(dirname "$0")"

if ! command -v php >/dev/null 2>&1; then
echo "PHP não encontrado. Instalando pelo Termux..."
pkg update -y
pkg install php -y
fi

if ! php -l index.php >/dev/null; then
echo "Erro de sintaxe PHP. Verifique os arquivos do projeto."
exit 1
fi

clear 2>/dev/null || true
echo "Iniciando VeloCargo..."
exec php index.php
