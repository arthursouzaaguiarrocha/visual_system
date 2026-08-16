# Visual System

Sistema web em PHP para pequenos negócios que precisam:

- Cadastrar **matérias-primas** (com custo unitário, estoque e estoque mínimo);
- Cadastrar **produtos**, montando a **ficha técnica (BOM)** com as matérias-primas usadas;
- Calcular automaticamente o **custo e o preço final de venda** de cada produto (matérias-primas + mão de obra + custos fixos rateados + margem de lucro);
- Gerar **orçamentos (quotes)** para clientes a partir dos produtos cadastrados, com numeração automática e controle de status (rascunho, enviado, aprovado, recusado, expirado);
- Controlar **contas a pagar** e **contas a receber**, com marcação de pagamento/recebimento e detecção automática de contas atrasadas.

Não usa nenhum framework — é um MVC simples feito à mão (autoload próprio, front controller único em `public/index.php`, PDO puro para acesso ao banco).

## Requisitos

- PHP 8.1+ com extensões `pdo` e `pdo_mysql`
- MySQL (ou MariaDB) 5.7+

## Instalação

1. **Crie o banco de dados** executando o script SQL:

   ```bash
   mysql -u root -p < database/schema.sql
   ```

   Isso cria o banco `visual_system` e todas as tabelas necessárias.

2. **Configure a conexão com o banco.** O arquivo `config/database.php` lê as credenciais de variáveis de ambiente (com valores padrão para desenvolvimento local). Ajuste conforme seu ambiente, por exemplo:

   ```bash
   export DB_HOST=127.0.0.1
   export DB_PORT=3306
   export DB_NAME=visual_system
   export DB_USER=root
   export DB_PASS=sua_senha
   ```

   Ou edite diretamente as constantes padrão em `config/database.php` se preferir não usar variáveis de ambiente.

3. **Suba o servidor** (para desenvolvimento, o servidor embutido do PHP já é suficiente):

   ```bash
   cd public
   php -S localhost:8000
   ```

   Acesse `http://localhost:8000/index.php?page=login`.

   Em produção, aponte o document root do Apache/Nginx para a pasta `public/`.

4. **Crie sua conta** na tela de cadastro (`?page=cadastro`) e comece a usar.

## Estrutura do projeto

```
config/database.php         Conexão PDO com o MySQL
database/schema.sql         Schema completo do banco
public/index.php            Front controller (roteamento por ?page=)
public/assets/style.css     Estilos da interface
app/core/bootstrap.php      Sessão, autoload e helpers (render, e, money)
app/models/                 Usuario, MateriaPrima, Produto, Orcamento, ContaPagar, ContaReceber
app/services/               PrecificacaoService (motor de cálculo de preço)
app/controllers/            Um controller por área
app/views/                  Views organizadas por módulo
```

## Como funciona o cálculo de preço

O `PrecificacaoService` calcula, para cada produto:

1. **Custo de matérias-primas** = soma de (quantidade × custo unitário) de cada item da ficha técnica;
2. **Custo total** = custo de matérias-primas + mão de obra + custos fixos rateados (esses dois últimos você define por produto, por unidade produzida);
3. **Preço final** = custo total × (1 + margem de lucro / 100).

Esse cálculo é refeito em tempo real (via um endpoint AJAX, `?page=produto_calcular_json`) enquanto você edita o formulário de produto, e é o mesmo valor sugerido automaticamente ao adicionar o produto a um orçamento — embora o preço unitário do orçamento seja sempre editável, para permitir negociações pontuais.

## Próximos passos sugeridos (não implementados)

- Geração de PDF do orçamento para envio ao cliente;
- Baixa automática de estoque das matérias-primas ao aprovar um orçamento;
- Relatórios financeiros (fluxo de caixa consolidado, DRE simplificado);
- Permissões/perfis de usuário (hoje qualquer usuário autenticado tem acesso total);
- Proteção CSRF nos formulários.
