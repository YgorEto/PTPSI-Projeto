# rapidSpot  E3  - Base de dados

Ygor Eto e Lucas Santos

## Ficheiros
- rapidspot-er .pdf: diagrama entidade-relação
- modelo-logico.pdf: tabelas, tipos e chaves
- schemaRapidspot1.sql: cria a base e as 7 tabelas
- dadosRapidSpot1.sql: insere os dados de teste
- justificacao.md: normalização e sistema escolhido
- riscos.md: recursos e riscos

## Como recriar a base
Versão usada: MySQL 8.0

1. Correr o schemaRapidspot1.sql (apaga a base `rapidspot` se existir e cria-a de novo).
2. Correr o dadosRapidSpot1.sql.

Pela linha de comandos, dentro da pasta docs/E3/:
mysql -u root -p < schemaRapidspot1.sql
mysql -u root -p < dadosRapidSpot1.sql

No fim do dadosRapidSpot1.sql há consultas SELECT que mostram os dados, para confirmar que correu bem.

Com o Docker do projeto (ver o README principal) a base é criada sozinha com estes dois ficheiros e com o `docs/E4/alteracoes-bd.sql` da E4.
