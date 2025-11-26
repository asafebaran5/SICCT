# SICCT - Sistema de Controle de Constelação de Satélites (Vulnerable Lab)

![Status](https://img.shields.io/badge/Status-Vulnerable-red) ![Type](https://img.shields.io/badge/Type-Educational%20%2F%20Research-blue) ![Platform](https://img.shields.io/badge/Platform-Debian%20%7C%20Apache%20%7C%20PHP-lightgrey)

O **SICCT** (Simulador de Interface de Controle Terrestre) é um ambiente de simulação desenvolvido para demonstrar vulnerabilidades críticas em sistemas de Tecnologia Operacional (OT) com foco no setor aeroespacial. Este projeto simula uma Estação de Controle Terrestre (*Ground Control Station*) utilizada para gerenciar constelações de satélites.

O objetivo é fornecer um cenário realista para pesquisadores e estudantes de cibersegurança praticarem técnicas de **Red Teaming**, exploração de falhas web e pós-exploração (Code & Log Tampering), demonstrando como falhas clássicas de TI podem impactar operações espaciais críticas.

## 🎯 Cenários de Vulnerabilidade

O sistema foi intencionalmente projetado com falhas de segurança comuns em interfaces de gerenciamento legadas ou mal configuradas:

1.  **Authentication Bypass (SQL Injection):** Acesso administrativo à interface web sem credenciais válidas, permitindo o controle da estação.
2.  **Remote Code Execution (Command Injection):** Execução de comandos do sistema operacional através da ferramenta de diagnóstico de downlink.
3.  **Path Traversal / LFI:** Leitura arbitrária de arquivos do sistema (incluindo `/etc/passwd` e logs) através do módulo de auditoria.
4.  **Critical Integrity Failure (SQL Injection):** Injeção de comandos maliciosos na tabela de manobras orbitais, permitindo sabotagem da missão.
5.  **Insecure Configuration (FTP):** Permissões de escrita excessivas permitindo alteração do código-fonte (**Code Tampering/Backdooring**) e manipulação de logs (**Log Poisoning**) para encobrir rastros.

## 📂 Estrutura do Repositório

```bash
/
├── src/                  # Código-fonte da aplicação web (PHP/HTML)
├── database/             # Script SQL para criação do banco de dados (Schema e Permissões)
├── config_samples/       # Exemplos das configurações vulneráveis (Apache/Vsftpd/PHP)
├── vm/                   # Instruções de download da VM (.ova) e hashes de integridade
└── README.md             # Documentação oficial
```
## 🚀 Instalação e Uso

### Opção 1: Importar a Máquina Virtual (Recomendado)
A maneira mais rápida de iniciar é utilizando a imagem pré-configurada, que já contém o servidor web, banco de dados e as más configurações de sistema de arquivos aplicadas.

1.  Acesse a pasta `vm/` deste repositório e leia o arquivo `INSTRUCOES_DOWNLOAD.md`.
2.  Baixe o arquivo `.ova` na aba **[Releases](../../releases)**.
3.  Importe no **Oracle VirtualBox** ou **VMWare**.
4.  Inicie a VM (Rede configurada em modo Bridge).

### Opção 2: Instalação Manual (Build from Source)
Se preferir instalar em seu próprio servidor Debian/Ubuntu:

1.  Instale a stack LAMP: `sudo apt install apache2 mariadb-server php php-mysql vsftpd`.
2.  Importe o banco de dados: `sudo mysql < database/schema.sql` e `sudo mysql < database/permissions.sql`.
3.  Copie os arquivos de `src/` para `/var/www/html/`.
4.  Aplique as configurações vulneráveis descritas na pasta `config_samples/`.

---

## 🕵️‍♂️ Guia de Acesso (Credenciais)

### Interface Web (Simulador)
* **URL:** `http://[IP-DA-VM]/`
* **Vulnerabilidade (Bypass):** `admin' OR '1'='1' -- `
* **Credencial Legítima:** `admin` / `admin123`

### Acesso ao Sistema (FTP)
Para explorar as falhas de configuração de permissão:
* **Usuário:** `admin`
* **Senha:** `admin123`

---

## ⚠️ Documentação das Más Configurações (Blue Team)

Para fins de estudo, destacamos as configurações inseguras aplicadas propositalmente:

* **Permissões de Arquivos:** O usuário `admin` (FTP) possui `write` access em `/var/www/html` e `/var/log/sicct`, permitindo a modificação da aplicação e destruição de evidências.
* **FTP (Vsftpd):** Configurado com `local_enable=YES` e `write_enable=YES` sem chroot adequado.
* **PHP:** Executado sem sanitização de inputs em funções críticas como `shell_exec()` e `mysqli_query()`.

---

## 📄 Apêndice A – Acesso ao Código Fonte e Ambiente Virtual

*O texto abaixo refere-se à documentação oficial do trabalho acadêmico associado a este projeto.*

> **APÊNDICE A – ACESSO AO CÓDIGO FONTE E AMBIENTE VIRTUAL**
>
> Para garantir a reprodutibilidade dos experimentos apresentados neste trabalho e fomentar a pesquisa em segurança cibernética no setor aeroespacial, todo o artefato desenvolvido (SICCT Vulnerável) foi disponibilizado publicamente.
>
> O repositório oficial contém:
> * **Código-fonte:** Scripts PHP, configurações do Apache e estrutura do banco de dados MySQL.
> * **Ambiente Virtual:** Arquivo de exportação da máquina virtual (.ova), compatível com Oracle VirtualBox e VMWare, pré-configurado com as vulnerabilidades demonstradas.
> * **Manual de Instalação:** Instruções passo a passo para deploy do simulador.
>
> Os arquivos podem ser acessados através do seguinte endereço eletrônico:
> **https://github.com/asafebaran5/SICCT-Vulnerable**

---

## ⚖️ Aviso Legal (Disclaimer)

Este projeto foi desenvolvido exclusivamente para fins **educacionais e de pesquisa acadêmica**. O autor não se responsabiliza pelo uso indevido das informações ou códigos aqui disponibilizados.

* **NÃO** utilize este ambiente em redes de produção ou acessíveis publicamente na internet. Ele é intencionalmente inseguro.
* **NÃO** utilize as técnicas demonstradas em sistemas para os quais você não tenha permissão explícita.
