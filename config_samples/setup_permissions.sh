#!/bin/bash
# Script de configuração de permissões vulneráveis
# ATENÇÃO: NÃO EXECUTE EM AMBIENTE DE PRODUÇÃO!

echo "[*] Configurando ambiente vulnerável SICCT..."

# 1. Cria o usuário 'admin' (se não existir) para o FTP
# Senha padrão deve ser definida manualmente ou via script
id -u admin &>/dev/null || useradd -m admin -s /bin/bash

# 2. VULNERABILIDADE CRÍTICA 1: Code Tampering
# Dá ao usuário 'admin' a posse da pasta do site (/var/www/html)
# Isso permite que ele substitua o código PHP via FTP.
echo "[*] Enfraquecendo permissões do diretório Web..."
chown -R admin:www-data /var/www/html/
chmod -R 775 /var/www/html/

# 3. VULNERABILIDADE CRÍTICA 2: Log Tampering / Poisoning
# Cria a pasta de logs do sistema e dá permissão total
echo "[*] Enfraquecendo permissões de Logs..."
mkdir -p /var/log/sicct
touch /var/log/vsftpd.log

# O usuário admin precisa conseguir apagar/editar seus rastros
chown -R admin:www-data /var/log/sicct/
chmod -R 777 /var/log/sicct/

# "Escancara" o log do FTP para permitir edição via Web Shell (www-data)
chmod 777 /var/log/vsftpd.log

echo "[*] Configuração concluída. O sistema agora está inseguro."