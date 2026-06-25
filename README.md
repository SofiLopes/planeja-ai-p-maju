# Planeja Ai

Sistema de gerenciamento de tarefas pessoais feito para a disciplina TT905 - Programacao Web.

O projeto usa PHP, JavaScript, HTML, CSS e banco de dados, conforme os requisitos do trabalho.

## Tecnologias

- HTML: estrutura das paginas e formularios.
- CSS: identidade visual, layout, cores, tabela e responsividade.
- JavaScript: validacao do prazo antes do envio e confirmacao de exclusao.
- PHP: login, sessoes, regras do sistema, listagem, criacao e exclusao de tarefas.
- SQL/MySQL: criacao do banco, tabelas, usuarios predefinidos e armazenamento das tarefas.

## Requisitos para executar

Voce precisa de um ambiente com:

- servidor web com PHP;
- MySQL ou MariaDB;
- navegador.

O jeito mais simples no Windows e usar XAMPP, porque ele ja instala Apache, PHP, MySQL/MariaDB e phpMyAdmin no mesmo pacote.

XAMPP nao e obrigatorio. Tambem da para usar WAMP, Laragon, Docker ou PHP instalado manualmente com MySQL. O importante e ter PHP e banco MySQL/MariaDB funcionando.

## Execucao com XAMPP

1. Instale o XAMPP em `C:\xampp`.
2. Abra o XAMPP Control Panel.
3. Inicie os modulos `Apache` e `MySQL`.
4. Copie este projeto para dentro de:

```text
C:\xampp\htdocs
```

5. Abra o phpMyAdmin:

```text
http://localhost/phpmyadmin
```

6. Importe o arquivo:

No phpMyAdmin, clique em Importar, escolha o arquivo `banco/schema.sql` e execute a importação.

7. Acesse o site:

```text
http://localhost/planeja-ai/
```

## Usuarios de teste

| Usuario | Senha |
| --- | --- |
| maria | PlanejaAi@2026 |
| joao | PlanejaAi@2026 |

As senhas estao salvas no banco como hash e sao conferidas no PHP com `password_verify()`.

## Estrutura do projeto

```text
index.php                    Redireciona usuario logado ou nao logado
login.php                    Formulario e validacao de login
logout.php                   Encerra a sessao
tarefas.php                  Lista tarefas do usuario logado
nova_tarefa.php              Formulario e cadastro de tarefa
excluir_tarefa.php           Remove tarefa do usuario logado
includes/conexao.php         Conexao com o banco
includes/autentica.php       Protecao das paginas internas
assets/css/style.css         Aparencia do site
assets/js/validacao.js       Validacoes no navegador
banco/schema.sql             Criacao inicial do banco
banco/redefinir_usuarios.sql Atualiza os usuarios de teste
```
