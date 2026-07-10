# Controle de Estoque

Sistema web de controle de estoque para redes de lojas, desenvolvido em PHP procedural + MySQL, com interface construída em ExtJS.

> Projeto mantido para fins de histórico e portfólio. Parte do código é legado e reflete decisões de um sistema em produção, não um projeto greenfield.

## Funcionalidades

- **Login e perfis de acesso**: `LOJA`, `GERENTE`, `SUPERVISOR`, `ADMINISTRADOR`, cada um com um conjunto diferente de módulos visíveis.
- **Operação de loja**: movimento diário, troca de produtos, baixa de produtos danificados.
- **Gestão (Gerente)**: entrada de produtos, transferência entre lojas, contagem de estoque.
- **Supervisão**: cadastro de fornecedores, categorias e produtos; relatórios de movimentos, entradas, transferências, contagens e danificados.
- **Administração**: relatórios de resumo mensal (geral e por loja), relatório de cartões de crédito/débito, cadastro de usuários e histórico de acessos.

## Stack

- **Backend**: PHP + MySQLi (queries diretas, sem framework/ORM)
- **Frontend**: ExtJS (biblioteca de terceiros incluída em `js/` e `resources/`)
- **Banco de dados**: MySQL/MariaDB — estrutura em [`db_schema.sql`](./db_schema.sql), triggers em [`triggers/`](./triggers)

## Estrutura do projeto

Cada módulo de domínio (`produto`, `categoria`, `fornecedor`, `movimento`, `entrada`, `transferencia`, `contagem`, `danificado`, `troca`, `usuario`, `relatorio`...) é uma pasta própria, geralmente com `list.php`, `new.php`, `edit.php` e `delete.php`.

```
config.php        # conexão com o banco (edite com suas credenciais locais)
cabecalho.php      # cabeçalho comum + checagem de sessão
login.php / login-process.php / logout.php
index.php          # menu principal, filtrado por perfil
db_schema.sql       # estrutura completa do banco
triggers/           # triggers SQL usadas pelo schema
include/            # helpers PHP compartilhados (categorias, fornecedores, lojas...)
js/, resources/     # biblioteca ExtJS de terceiros + assets
```

## Como rodar localmente

1. Suba um MySQL/MariaDB local e importe `db_schema.sql` (e os scripts de `triggers/`).
2. Copie `config.php` e ajuste `$dbserver`, `$username`, `$password` e `$dbname` para o seu ambiente local (**não** commite credenciais reais).
3. Sirva a pasta com PHP embutido, por exemplo:
   ```
   php -S localhost:8000
   ```
4. Crie um usuário `ADMINISTRADOR` diretamente no banco (senha vai como hash — veja abaixo) e acesse `login.php`.

## Notas de segurança

- Autenticação usa `password_hash()` / `password_verify()`. Senhas antigas em texto puro (se restarem de uma base legada) são migradas automaticamente para hash no primeiro login bem-sucedido.
- Consultas SQL são majoritariamente concatenadas com `mysqli_real_escape_string()` em vez de prepared statements — funcional, mas é uma dívida técnica conhecida do projeto original.
- Este é um sistema interno (não exposto publicamente), então validações de borda são mais permissivas do que o ideal para uma aplicação pública.

## Licença

Distribuído sob a licença MIT — veja [LICENSE](./LICENSE).
