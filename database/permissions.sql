-- Configuração de Permissões Inseguras (Para fins educativos)
-- Cria o usuário 'www-data' (o mesmo usuário do Apache) para acesso ao MySQL sem senha.

-- Criação do usuário (se não existir)
CREATE USER IF NOT EXISTS 'www-data'@'localhost' IDENTIFIED BY '';

-- Concessão de privilégios totais no banco sicct_db
GRANT ALL PRIVILEGES ON sicct_db.* TO 'www-data'@'localhost';

-- Aplica as alterações
FLUSH PRIVILEGES;