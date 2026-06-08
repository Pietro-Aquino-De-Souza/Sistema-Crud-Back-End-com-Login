# CRUD_BACKEND — Sistema de Gerenciamento de Produtos

Sistema CRUD desenvolvido com **HTML, CSS, JavaScript, PHP e MariaDB**, executado
no ambiente **XAMPP**.

## Equipe
> **Número da equipe:** _preencher_
> **Nome da equipe:** _preencher_
> **Integrantes:** _preencher_

---

## Funcionalidades

- Cadastrar produto (nome, descrição, categoria, quantidade, preço, data de cadastro)
- Listar todos os produtos em tabela
- Editar produto (carrega os dados atuais)
- Excluir produto com confirmação JavaScript (`confirm(...)`)
- Pesquisar produtos por **nome** ou **categoria**
- Validação de formulário em JavaScript
- Mensagens de sucesso/erro com auto-ocultar

---

## Estrutura do projeto

```
CRUD_BACKEND/
├── index.php          # Listagem + busca
├── cadastrar.php      # Formulário de cadastro
├── editar.php         # Formulário de edição
├── excluir.php        # Exclusão do produto
├── php/
│   └── conexao.php    # Conexão PDO com MariaDB
├── css/
│   └── style.css
├── js/
│   └── script.js
├── sql/
│   └── banco.sql      # Script de criação do banco e tabela
└── README.md
```

---

## Como executar (XAMPP)

1. **Instalar e iniciar o XAMPP** — iniciar os módulos **Apache** e **MySQL**.
2. **Criar o banco de dados:**
   - Acessar `http://localhost/phpmyadmin`
   - Clicar em **Importar** e selecionar `sql/banco.sql`
   - (ou colar o conteúdo do arquivo na aba **SQL** e executar)
   - O banco criado se chama **`gerenciamento_produtos`**.
3. **Copiar o projeto** para a pasta `htdocs` do XAMPP:
   ```
   C:\xampp\htdocs\CRUD_BACKEND\
   ```
4. **Abrir no navegador:**
   ```
   http://localhost/CRUD_BACKEND/
   ```

---

## Configuração da conexão

Arquivo `php/conexao.php` (valores padrão do XAMPP):

```php
$host    = 'localhost';
$usuario = 'root';
$senha   = '';
$banco   = 'gerenciamento_produtos';
```

Altere caso seu MariaDB use credenciais diferentes.

---

## Tecnologias

- **HTML5** — estrutura
- **CSS3** — estilização responsiva
- **JavaScript** — validações e `confirm()` de exclusão
- **PHP 8** com **PDO** — back-end e operações no banco
- **MariaDB / MySQL** — banco de dados (XAMPP)
