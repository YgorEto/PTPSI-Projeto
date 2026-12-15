--------------------------------PROJETO PTPSI--------------------------------------------------

Projeto para a cadeira Projeto de Tecnologias e Programação de Sistemas de Informação.

Curso Tecnologias e Programação de sistemas de informação.

O projeto resume se em etapas, cada etapa é submetida ao github para a avaliação do projeto.

## Correr o site com Docker

Requisito: Docker Desktop aberto.

```
docker compose up -d --build
```

- Site: http://localhost:8080
- phpMyAdmin: http://localhost:8081

Na primeira vez a base de dados é criada a partir de `docs/E3/schemaRapidspot1.sql` e `docs/E3/dadosRapidSpot1.sql`.
Para recriar a base de dados do zero (apaga os dados):

```
docker compose down -v
docker compose up -d
```

Parar: `docker compose down`
