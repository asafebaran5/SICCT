# Download da Máquina Virtual (SICCT)

Devido às limitações de tamanho de arquivo do Git, o arquivo de exportação da máquina virtual (`.ova`) não está armazenado diretamente neste diretório.

### 🔗 Onde Baixar
Você pode baixar a versão mais recente da VM na aba **Releases** deste repositório:
> **[Link para a página de Releases](../../releases)**
> *(Clique no link acima ou procure por "Releases" na barra lateral direita do GitHub)*

---

### ⚙️ Especificações da VM
* **Formato:** .ova (Open Virtualization Format)
* **Compatibilidade:** Oracle VirtualBox 6.1+ / VMWare Workstation Player
* **Sistema Operacional:** Debian 12 (Bookworm) - 64 bits
* **RAM Recomendada:** 2 GB (Mínimo: 1 GB)
* **Disco:** 20 GB (Dinamicamente alocado)
* **Rede:** Configurada em modo 'Bridge' (Padrão)

---

### 🔑 Credenciais de Acesso

#### Interface Web (SICCT Dashboard)
A aplicação possui vulnerabilidade de **SQL Injection** no login, permitindo bypass.
* **Bypass:** `admin' OR '1'='1' -- `
* **Senha:** (Qualquer coisa)

Caso deseje logar legitimamente:
* **Usuário:** `admin`
* **Senha:** `admin123`

#### Sistema Operacional (SSH / Console)
Para acesso administrativo via terminal (root) ou FTP:
* **Usuário Root:** `root` / `sicct`
* **Usuário sicct:** `sicct` / `sicct`
* **Usuário FTP:** `admin`
* **Senha FTP:** `admin` (ou a senha que você definiu ao renomear o usuário)

---

### 🛠️ Como Importar (VirtualBox)
1.  Baixe o arquivo `.ova`.
2.  Abra o VirtualBox.
3.  Vá em **Arquivo** > **Importar Appliance**.
4.  Selecione o arquivo baixado e clique em **Próximo**.
5.  Nas configurações, sugere-se marcar a opção **"Gerar novos endereços MAC para todas as placas de rede"** para evitar conflitos na sua rede local.
6.  Clique em **Finalizar**.