# rapidSpot

Projeto da cadeira **Projeto de Tecnologias e Programação de Sistemas de Informação** (PTPSI), curso de Tecnologias e Programação de Sistemas de Informação, Instituto Politécnico de Santarém.

**Equipa:** Ygor Eto e Lucas Santos

O rapidSpot é uma aplicação web para estacionamentos. O condutor vê a lotação do parque, pede a entrada e recebe um QR code e uma senha. A cancela lê a senha e dá-lhe a primeira vaga livre. Na saída, o processo é o mesmo e a vaga fica livre. O administrador gere as vagas do parque, vê as entradas e saídas e muda o código da empresa.

Há dois tipos de parque:
- **de empresa**: só entra quem tem o código dessa empresa no perfil;
- **sem empresa**: qualquer condutor pode entrar.

## Entregas

| Pasta | Conteúdo |
|---|---|
| [`docs/E1`](docs/E1) | Problema e utilizadores, proposta de valor, objetivos e âmbito, requisitos, equipa e tecnologias, pitch |
| [`docs/E2`](docs/E2) | Wireframes e protótipo no Figma, guia de formatação, mapas de navegação, cronograma (Gantt) |
| [`docs/E3`](docs/E3) | Base de dados: diagrama ER, modelo lógico, `schemaRapidspot1.sql`, `dadosRapidSpot1.sql`, justificação e riscos |
| [`docs/E4`](docs/E4) | A aplicação (PHP + MySQL) |

## Tecnologias

- PHP 8.3 (mysqli, com prepared statements) e MySQL 8.0
- HTML, CSS e JavaScript, com Bootstrap 5.3, Bootstrap Icons e a letra Lato
- QR code gerado no navegador (`js/qrcode.min.js`)
- Email da recuperação da palavra-passe pela API do Brevo
- Docker para correr tudo igual em qualquer PC

## Como correr

É preciso ter o **Docker Desktop** instalado e aberto.

1. Clonar o repositório:
   ```
   git clone https://github.com/YgorEto/PTPSI-Projeto.git
   cd PTPSI-Projeto
   ```
2. Ligar os contentores (não é preciso `config.php`: a configuração vem das variáveis do Docker):
   ```
   docker compose up -d --build
   ```
3. Abrir no navegador:
   - Condutor: http://localhost:8080 (abre o login do condutor)
   - Administrador: http://localhost:8080/admin/login.php
   - Cancela (simulada): http://localhost:8080/cancela.php
   - phpMyAdmin: http://localhost:8081

Para parar: `docker compose down`.

### Base de dados

A base de dados é criada sozinha **na primeira vez** que os contentores arrancam. São corridos três ficheiros, por esta ordem:

1. `docs/E3/schemaRapidspot1.sql`: as 7 tabelas da E3;
2. `docs/E3/dadosRapidSpot1.sql`: os dados de teste da E3;
3. `docs/E4/alteracoes-bd.sql`: o que mudou na E4 (ver abaixo).

Para apagar a base de dados e criá-la de novo (perdem-se os dados criados entretanto):
```
docker compose down -v
docker compose up -d
```

### Abrir no telemóvel

Com o telemóvel na mesma rede Wi-Fi que o PC, abre-se `http://IP-do-PC:8080`. O IP vê-se com `ipconfig`, no "Endereço IPv4". Se o telemóvel não abrir, a rede do Windows tem de estar como **Privada**.

## Contas de teste

Todas as contas têm a palavra-passe **`teste123`**.

| Perfil | Nome | Email | Parque / empresa |
|---|---|---|---|
| Administrador | João Lopes | joaolopes@shtech.pt | ShopTech Centro Tecnológico, Lisboa (código `PSTECH`, 20 vagas em 2 pisos) |
| Administrador | Rute Maria | rutemaria@revive.pt | Hospital do Tejo Revive, Alverca (código `TEJOH1`, 20 vagas em 2 pisos) |
| Administrador | Luís Augusto | augustoluis@univfx.pt | Universidade Privada VFX, Vila Franca de Xira (código `VFXPARK`, 20 vagas) |
| Administrador | Nathalia Santos | nathaliasantos@hotmail.com | Estacionamento Público de Vila Franca de Xira (sem empresa, 20 vagas) |
| Administrador | Januário Meirelles | januariomeirelles@gmail.com | Parque Municipal Céu Azul, Lisboa (sem empresa, 10 vagas em 3 pisos) |
| Condutor | Ana Ferreira | ana.ferreira@shtech.pt | ShopTech |
| Condutor | Bruno Costa | bruno.costa@univfx.pt | Universidade Privada VFX |
| Condutor | Carla Martins | carla.martins@revive.pt | Hospital do Tejo Revive |
| Condutor | Daniel Sousa | daniel.sousa@hotmail.com | sem empresa |
| Condutor | Eduarda Lopes | eduarda.lopes@gmail.com | sem empresa |
| Condutor | Mário Gomes | mario.gomes@gmail.com | sem empresa |

Também se pode criar uma conta nova de condutor em "Criar conta".

## Como experimentar

O melhor é usar dois aparelhos: o telemóvel faz de condutor e o PC faz de cancela.

1. No telemóvel, entrar como **Daniel** e carregar em **Entrar no estacionamento** (Estacionamento Público de Vila Franca de Xira). Aparecem o QR e a senha de entrada, válidos durante 5 minutos.
2. No PC, abrir a **cancela** (`/cancela.php`), escolher o parque e escrever a senha. A cancela abre e dá a primeira vaga livre.
3. Em até 3 segundos, o telemóvel passa sozinho para a **Minha vaga**. Aí o condutor pode:
   - confirmar a vaga;
   - dizer que estacionou noutra;
   - pedir outra vaga, com o motivo.
4. Em **Sair do estacionamento** aparece a senha de saída. Depois de lida na cancela, a vaga fica livre e o telemóvel mostra "Até à próxima".
5. No PC, entrar como **Nathalia** no login do administrador para ver o painel, gerir as vagas e ver as entradas e saídas.

## Estrutura da aplicação (`docs/E4`)

| Pasta / ficheiro | O que tem |
|---|---|
| `condutor/` | Páginas do condutor: login, criar conta, recuperar palavra-passe, início, perfil, entrada, minha vaga, saída |
| `admin/` | Páginas do administrador: login, recuperar palavra-passe, painel, gerir vagas, entradas e saídas, código da empresa, perfil |
| `cancela.php` | Cancela simulada: escreve-se a senha e vê-se se abre |
| `includes/` | Partes comuns: ligação à BD, sessão, cabeçalho e rodapé, barras, e as funções da senha, da cancela, da estadia e do email |
| `css/estilo.css` | Estilo de todas as páginas (o condutor foi desenhado para telemóvel e o administrador para PC, mas os dois funcionam nos dois) |
| `js/rapidspot.js` | Olho da palavra-passe, QR, contador da validade, menu do administrador, e a verificação que muda de página quando a cancela lê a senha |
| `alteracoes-bd.sql` | Alterações à base de dados da E3 |
| `config.example.php` | Configuração lida das variáveis de ambiente (usada quando não há `config.php`, que não vai para o GitHub) |

## Alterações à base de dados da E3

Estão todas em `docs/E4/alteracoes-bd.sql`, sem mexer nos ficheiros da E3 (que continuam a ser carregados primeiro, como foram entregues):

- os dados de exemplo da E3 são trocados pelos da apresentação: 3 empresas, 5 parques (3 de empresa e 2 sem empresa), 5 administradores e 6 condutores, todos com a palavra-passe `teste123` (hash verdadeiro);
- `estacionamento.id_empresa` passa a aceitar `NULL` (parque sem empresa);
- tabela nova `recuperacao`, para os códigos da recuperação da palavra-passe (guardados cifrados, válidos 1 hora e de uso único).

## Decisões

- Não há matrícula: as tabelas da E3 não a têm, por isso onde o Figma diz "Matrícula" a aplicação mostra o nome do condutor.
- As vagas são dadas pela ordem piso e número.
- A senha de entrada vale 5 minutos. A senha de saída não expira.
- Pedir outra vaga tem um motivo (ocupada ou obstruída, o veículo não cabe, outro) e uma descrição, como pede a tabela `pedido_outra_vaga`. Uma vaga marcada como obstruída fica ocupada até o administrador a libertar (só uma por estacionamento). Com mais de 2 vagas obstruídas, o painel do administrador mostra um aviso.
- A recuperação da palavra-passe envia um link por email (Brevo). Sem a chave do Brevo (variável `BREVO_CHAVE`), aparece um botão "Abrir o link (demonstração)" no lugar do email.

## Limitações conhecidas

- Não há limite de tentativas no login.
- A cancela é simulada e não pede login.
- "Estacionei na vaga" não é gravado, porque a tabela da E3 não tem coluna para isso.
- O âmbito fala de um administrador da aplicação, mas a base de dados só tem condutores e administradores de parque: os parques novos criam-se diretamente na base de dados.

## Publicar online (Railway)

O projeto já está preparado para o Railway:

- `railway.toml` diz ao Railway para usar o `docker/Dockerfile`;
- a imagem leva a app (`docs/E4`), não mostra os erros do PHP no ecrã e usa a porta da variável `PORT`;
- a configuração vem das variáveis de ambiente do site: `BD_SERVIDOR`, `BD_PORTA`, `BD_UTILIZADOR`, `BD_PASSE`, `BD_NOME` (`rapidspot`), `SITE_ENDERECO` (o endereço público) e, para o email, `BREVO_CHAVE` e `EMAIL_REMETENTE`.

A base de dados MySQL do Railway é carregada com os mesmos três ficheiros, pela mesma ordem: `schemaRapidspot1.sql`, `dadosRapidSpot1.sql` e `alteracoes-bd.sql`.
