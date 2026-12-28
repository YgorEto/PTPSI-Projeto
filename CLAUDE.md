# rapidSpot — notas do projeto para o Claude (partilhado: Ygor e Lucas)

Lê isto no início de cada conversa. Quando uma etapa ou ecrã for validado, atualiza as tabelas abaixo e faz commit deste ficheiro junto.

## Onde parámos (atualizar no fim de cada sessão)
- **2026-12-13:** etapa 2 acabada (commit 056bf8e): os 19 ecrãs do Figma e as 2 páginas `nova-passe.php`, só com dados de exemplo.
- **2026-12-15:** passámos do XAMPP para o **Docker** (commit 5d49bd6). A BD é criada sozinha com a E3 + os scripts em `docker/`. Ligados à BD: login, criar conta e início (só o nome) do condutor (87d3a1a); recuperar palavra-passe do condutor e do admin, ainda sem email (bb0802c). CSS/JS com `?v=` para não ficarem na cache (70d5318).
- **2026-12-16:** etapas 3 e 4 acabadas: tudo o que muda a BD está em `docs/E4/alteracoes-bd.sql` (palavras-passe `teste123`, `id_empresa` NULL + Parque Municipal do Cartaxo sem empresa, tabela `recuperacao` com o código cifrado); email da recuperação pelo Brevo (`includes/email.php`, chave no `config.php`; sem chave aparece o botão de demonstração).
- Por testar: envio real pelo Brevo (pôr `$BREVO_CHAVE` e `$EMAIL_REMETENTE` no `config.php`). Quem já tinha a BD tem de a recriar (`docker compose down -v` e `docker compose up -d`) por causa do `alteracoes-bd.sql`.
- **2026-12-16 (tarde):** etapa 5 acabada: início com parques e lotação reais, "Cheio", pedido do código (o código certo fica no perfil, `utilizador.id_empresa`); perfil grava nome, email e código da empresa.
- **2026-12-17:** etapa 6 acabada: `entrada.php?parque=id` com senha real (6 algarismos, válida 5 min, `includes/senha.php`), QR verdadeiro (`js/qrcode.min.js`), contador e expiração; a linha de `condutor` é criada na primeira entrada.
- **2026-12-17 (tarde):** etapa 7 acabada: `/cancela.php` (sem login, escolhe-se o parque) e botão "Ler na cancela (demonstração)" no ecrã do QR, os dois com `ler_senha()` (`includes/cancela.php`): dá a 1.ª vaga livre (grava `senha.id_vaga` e `usada_em`), na saída liberta a vaga.
- **2026-12-20:** Docker instalado no PC do Ygor. Etapa 8 acabada: funções em `includes/estadia.php` (estacionamento em curso, troca de vaga, pedidos, última saída); `vaga.php` com a vaga real e o aviso "Pedir outra vaga" com motivo e descrição; grelha real separada por piso (`escolher-vaga.php`, `vaga-ocupada.php`); vaga obstruída fica ocupada (só uma por estacionamento); `saida.php` com senha de saída real (não expira) e QR; `saida-concluida.php` com o parque real; `entrada.php` manda para a Minha vaga quem já está estacionado. O Parque Municipal do Cartaxo passou a ter 20 vagas (`alteracoes-bd.sql`): quem já tinha a BD tem de a recriar (`docker compose down -v` e `docker compose up -d`) para as ter.
- **2026-12-20 (noite):** etapa 9 em 3 partes (9a login + barra + painel; 9b Gerir vagas + pedidos; 9c Entradas e saídas + Código + Perfil). **9a feita:** `admin/login.php` real (só administradores); `includes/admin.php` (cada página do admin começa com `require` dele: sessão, `exigir_perfil('administrador')`, `$parque` do admin por `estacionamento.id_administrador`, `$admin_nome`, `$parque_nome`, `$parque_cidade`); painel com números reais, coluna Piso, condutor e hora de entrada, e o aviso de mais de 2 vagas obstruídas; admin sem parque vê "Ainda não tem um estacionamento atribuído".
- **9b feita:** `admin/vagas.php` real: escolher a vaga na tabela (`?vaga=id`) abre o cartão; cada ação grava logo e mostra o aviso (sem "Guardar alterações"); acrescentar escolhendo o piso (número mais baixo que falta); **tirar só vagas livres que nunca foram usadas** (as senhas e os pedidos apontam para a vaga e o MySQL não deixa apagar); ícone ⚠ nas vagas com pedido por analisar, com motivo, descrição e quem pediu no cartão; "Libertar vaga" (ocupada sem condutor; marca os pedidos como analisados) e "Marcar como analisado".
- **9c feita (etapa 9 acabada):** `admin/movimentos.php` com as entradas e saídas reais (`senha.usada_em`), colunas Data, Hora, Tipo, Vaga (com piso) e Condutor, filtros de dia e tipo, 10 por página com Anterior/Seguinte; `admin/codigo.php` lê e grava `empresa.codigo` (único, 6–16 letras maiúsculas ou algarismos) e a data; parque sem empresa mostra "Estacionamento aberto a todos", sem formulário; `admin/perfil.php` grava nome, email (único) e palavra-passe só se preenchida, e o nome novo passa logo para a barra.
- **2026-12-28:** etapa 10 começada. Testes: percurso completo do condutor e do admin sem erros e capturas de todos os ecrãs (condutor a 390px sem deslocamento horizontal). Corrigido: início só com o primeiro nome, plural "1 ocupada", "Ver a minha vaga" no início quando já está estacionado, exemplos dos campos sem os nomes do Figma, perfil do admin sem empresa não fala do código.
- **2026-12-28 (tarde):** teste no telemóvel: o ecrã do QR passa sozinho para a vaga / "Até à próxima" quando a cancela lê a senha (`condutor/estado.php`, o JS pergunta de 3 em 3 s); login e páginas do admin adaptados ao telemóvel (menu ☰, tabelas deslizam). Revisão: `index.php` manda para o login, cookie da sessão `HttpOnly` + `SameSite=Lax`, tirado o QR de demonstração; **tirados os botões "Ler na cancela (demonstração)"**: a cancela só abre pela `/cancela.php` (noutro aparelho ou separador). README da raiz reescrito e README da E3 corrigido.
- **Etapa 10 acabada e no GitHub** (último push: `d58bc85`). Para testar no telemóvel cada um corre o Docker no seu PC e abre `http://IP-do-PC:8080` (mesma rede, rede do Windows como Privada; se não abrir, regra na firewall para a porta 8080 só na rede Privada, a tirar depois).
- **Etapa 11, parte 1 feita (2026-12-28):** projeto preparado para o Railway: `railway.toml` (usa o `docker/Dockerfile`); o Dockerfile copia `docs/E4` para a imagem, usa o `php.ini` de produção (erros fora do ecrã) e a porta `PORT`; `.dockerignore` (só `docs/E4`, sem `config.php` nem o SQL); `includes/ligacao.php` usa o `config.example.php` quando não há `config.php`, com a variável nova `BD_PORTA`. Testado a correr a imagem como no Railway (porta 8090, sem `config.php`). **Quem já tinha o Docker tem de fazer `docker compose up -d --build`.**
- **Dados da apresentação (2026-12-28):** o `alteracoes-bd.sql` apaga os exemplos da E3 e mete os nossos: empresas ShopTech (`PSTECH`), Hospital do Tejo Revive (`TEJOH1`, o Ygor pediu TEJOH mas tem de ter 6+), Universidade Privada VFX (`VFXPARK`); parques 1 ShopTech (João Lopes), 2 Hospital (Rute Maria), 3 Estacionamento Público de VFX sem empresa (Nathalia Santos), 4 Universidade (Luís Augusto), 5 Céu Azul sem empresa, 10 vagas em 3 pisos (Januário Meirelles); condutores Ana Ferreira, Bruno Costa, Daniel Sousa (id 8, sem empresa), Carla Martins, Eduarda Lopes, Mário Gomes; tudo `teste123`. O início abre no parque onde o condutor está estacionado (senão o da empresa, senão o 1.º sem empresa). Quem já tinha a BD tem de a recriar (`docker compose down -v` e `docker compose up -d`).
- **Etapa 11, parte 2 (2026-12-28):** site online em **https://rapidspot.up.railway.app** (Railway, conta do Ygor, teste de 30 dias / 5 dólares; serviço PTPSI-Projeto + MySQL, variáveis `BD_*` com referências `${{MySQL....}}`, `PORT=8080`, `SITE_ENDERECO`). BD carregada com os 3 ficheiros pelo script local `.superpowers/carregar-bd-railway.sh` (lê o `MYSQL_PUBLIC_URL` de `.superpowers/railway-mysql.txt`, que é ignorado pelo git; esvaziar depois). Cada push para o `main` atualiza o site. **Falta:** tirar o acesso público do MySQL, convidar o Lucas (Project Settings → Members), testar no telemóvel com dados móveis, email (Brevo). Entrega a 5 jan 2027, apresentação a 7 jan.

## O projeto
- Cadeira PTPSI (IPSantarém). Equipa: Ygor Eto e Lucas Santos.
- App web de estacionamento (parques de empresa e sem empresa): lotação, QR code/senha de entrada, cancela simulada, vagas dadas por ordem.
- Stack: PHP (mysqli) + MySQL + HTML/CSS/JS + Bootstrap 5.3 + Bootstrap Icons, fonte Lato.
- Repositório: https://github.com/YgorEto/PTPSI-Projeto (ramo `main`). Código da app em `docs/E4/`.
- Entregas feitas: E1 `docs/E1/` (âmbito, requisitos), E2 `docs/E2/` (Figma, mapas de navegação), E3 `docs/E3/` (BD: 7 tabelas).
- Figma: `docs/E2/RapidSpotFigma.pdf` (30 ecrãs: condutor 390px, administrador 1440px). Guia: `docs/E2/FormataçãoRapidSpot.pdf`. Navegação: `docs/E2/MapaNavegacao*.drawio`.

## Como correr (em qualquer PC)
Com **Docker** (já não se usa o XAMPP):
1. **Instalar o Docker Desktop** e abri-lo (tem de estar a correr).
2. **Ter o projeto:** `git clone https://github.com/YgorEto/PTPSI-Projeto.git` (ou `git pull` se já existir a pasta).
3. Já **não é preciso** `config.php`: sem ele a app usa o `config.example.php`, que lê tudo das variáveis do Docker (quem já o tem pode deixá-lo).
4. Na raiz do projeto: `docker compose up -d --build` (parar: `docker compose down`).
5. **Abrir:** http://localhost:8080/condutor/login.php (condutor), http://localhost:8080/admin/login.php (administrador) e http://localhost:8081 (phpMyAdmin).
- Contentores (`docker-compose.yml`): `web` (PHP 8.3 + Apache, `docker/Dockerfile`, a pasta `docs/E4` está ligada, as mudanças aparecem logo; `docker/dev.ini` mostra os erros do PHP só no PC), `db` (MySQL 8.0) e `phpmyadmin`.
- A BD é criada sozinha **só na primeira vez**: `docs/E3/schemaRapidspot1.sql`, `docs/E3/dadosRapidSpot1.sql`, `docs/E4/alteracoes-bd.sql` (todas as contas de exemplo com a palavra-passe `teste123`, parque sem empresa, tabela `recuperacao`). Depois de mudar ou acrescentar um script, recriar a BD: `docker compose down -v` e `docker compose up -d` (apaga os dados criados à mão).
- Problemas comuns: `docker compose` dá erro de ligação → o Docker Desktop não está aberto; o navegador mostra CSS antigo → Ctrl+F5.
- Ficheiros que **não** vão para o GitHub e não são precisos para correr: `CLAUDE.local.md`, `.superpowers/`, `docs/superpowers/`, `config.php`.

## Regras de trabalho
- Seguir uma lógica de desenvolvimento (não o Gantt): o que outras partes precisam vem primeiro.
- **Uma etapa / um ecrã de cada vez.** No fim: mostrar o que foi feito e como testar, e pedir validação. Só depois fazer commit e passar ao seguinte. Nunca adiantar trabalho.
- Commits só locais; o push é feito por nós no terminal (`git pull` antes, `git push` depois).
- **Commits sem o Claude como coautor** (nunca a linha `Co-Authored-By: Claude ...`). O coautor é o colega: nos commits do Ygor `Co-authored-by: Lucas Santos <lukasfenix777@gmail.com>`.
- Dividir o trabalho entre os dois para evitar conflitos (cada ecrã tem a sua secção no `estilo.css`).
- **Comentários no código:** poucos, curtos e simples, como se fôssemos nós a escrever (ex.: `// olho da palavra-passe`, `// Para os acentos aparecerem bem`). Sem "(Figma p. X)", sem blocos `/* ==== */`, sem listas de parâmetros, sem frases longas.
- Planear com o plugin **Superpowers** (brainstorming → spec → writing-plans → executing-plans, execução direta). Instalar: `claude plugin install superpowers@anthropic-plugin-directory`.

## Decisões tomadas
- Seguir as tabelas da E3. **Sem matrícula**: onde o Figma diz "Matrícula" mostra-se "Condutor" (nome).
- Ordem das vagas = `piso, numero` (não há coluna de ordem): **sem botões Subir/Descer** no Gerir vagas.
- Entradas/saídas e hora de entrada vêm de `senha.usada_em`; expiração calculada de `senha.criada_em`.
- Recuperar palavra-passe **a sério** (decidido depois dos ecrãs do Figma, é uma evolução do projeto): o pedido gera um código aleatório (guardado cifrado, expira em 1 hora, só serve uma vez) numa tabela nova `recuperacao`; o email é enviado pela API do **Brevo** (`includes/email.php`, com curl, sem PHPMailer) (gratuito, funciona no Docker e no alojamento online; chave no `config.php`); o link abre `nova-passe.php` (condutor e admin) com "Nova palavra-passe" + "Confirmar palavra-passe". O aviso "Link enviado" aparece sempre, mesmo que o email não exista. O endereço do site para o link fica no `config.php`.
- No fim o site vai para um alojamento gratuito com BD MySQL a sério (etapa 11).
- 2 tipos de parque: **de empresa** (só gera QR quem tem o código dessa empresa no perfil) e **sem empresa** (qualquer condutor gera QR). O condutor pode ter ou não código.
- Alterações à BD (num ficheiro à parte em `docs/E4/`, sem mexer nos ficheiros da E3): `estacionamento.id_empresa` passa a aceitar NULL (NULL = parque sem empresa) e tabela nova `recuperacao` (recuperar palavra-passe).
- A linha da tabela `condutor` é criada sozinha na primeira entrada num parque.
- Cancela simulada: página `/cancela.php` (escrever a senha → "abre"/"não abre" com motivo). O botão atalho no ecrã do QR foi tirado na etapa 10: o ecrã do QR muda sozinho quando a cancela lê a senha.
- **Pedir outra vaga com motivo** (não está no Figma, mas a tabela `pedido_outra_vaga` da E3 pede-o): o aviso "Pedir outra vaga" do `vaga.php` ganha o "Motivo" em rádio (A vaga está ocupada ou obstruída / O meu veículo não cabe / Outro = `ocupada_ou_obstruida`, `veiculo_nao_cabe`, `outro`) e "Descrição (opcional)" (até 255 caracteres). "Pedir nova vaga" grava o pedido com estado `por_analisar` e segue para a grelha `vaga-ocupada.php`. Visual e gravação feitos juntos na etapa 8; mostrar os pedidos ao admin decide-se na etapa 9.
- **Vaga obstruída fica presa** (decidido na etapa 8): ao trocar de vaga depois de "Pedir outra vaga", a vaga antiga fica `ocupada` se o motivo for `ocupada_ou_obstruida` e `livre` nos outros motivos. **Só uma por estacionamento:** se o mesmo condutor marcar outra como obstruída, essa fica livre (o pedido grava-se na mesma). Evita que um condutor vá bloqueando vagas uma a uma.
- **Aviso ao admin (etapa 9):** com **mais de 2 vagas obstruídas** no parque (3 ou mais vagas ainda `ocupada` com pedido `ocupada_ou_obstruida` em `por_analisar`; as que já estão livres não contam), o painel do admin mostra um aviso para as verificar; desaparece quando as liberta ou analisa. O ⚠ do Gerir vagas aparece em todas as vagas com pedidos por analisar, livres ou não.

## Etapas
Estados: ✅ feita · 🔄 em curso · ⏳ por fazer

| # | Etapa | Estado |
|---|---|---|
| 0 | Estrutura base: includes (cabeçalho, rodapé, sessão, ligação), config.example.php, index.php de teste | ✅ |
| 1 | Peças comuns: `css/estilo.css`, `includes/componentes.php`, barras, rodapé do admin, `js/rapidspot.js` (as amostras em `/amostra/` foram apagadas no fim da etapa 2) | ✅ |
| 2 | Ecrãs do Figma (só front end, dados de exemplo) — ver "Ecrãs" abaixo | ✅ |
| 3 | Base de dados: criar BD com a E3 + `docs/E4/alteracoes-bd.sql` (id_empresa NULL, parque sem empresa, tabela `recuperacao`, palavras-passe de teste reais com `password_hash`); `config.php` (BD, Brevo, endereço do site) | ✅ (as alterações estão em `docs/E4/alteracoes-bd.sql`, que o Docker corre depois da E3) |
| 4 | Ligar conta do condutor à BD: criar conta, login, sair, recuperar palavra-passe (email pelo Brevo + `nova-passe.php`) | ✅ (também o recuperar do admin; sem chave do Brevo no `config.php` aparece o botão "Abrir o link (demonstração)") |
| 5 | Ligar início + perfil: parques reais, lotação real, "Cheio", regra do código da empresa | ✅ (o menu abre no parque da empresa do condutor ou num sem empresa; `?estado=cheio` e `?estado=codigo` deixaram de existir, vêm dos dados reais) |
| 6 | Pedir entrada: senha + QR verdadeiros, contador, expiração | ✅ (validade 5 min em `VALIDADE_SENHA`; recarregar mostra a mesma senha; expirada → "Tentar de novo" gera outra) |
| 7 | Cancela: `/cancela.php` + botão atalho; valida senha, dá a 1.ª vaga livre, regista entrada/saída | ✅ (motivos: não existe, já usada, expirada, parque cheio; a saída já é validada, as senhas de saída nascem na etapa 8) |
| 8 | Ligar Minha vaga + saída: confirmar, estacionei noutra, pedir outra vaga (com motivo e descrição no aviso, ver "Decisões"), libertar vaga | ✅ ("Estacionei na vaga" continua `?estado=confirmada`, sem gravar, porque a E3 não tem coluna; a senha de saída não expira e acompanha a troca de vaga; códigos de entrada e saída não se repetem no parque enquanto estão por usar) |
| 9 | Ligar administrador: login, recuperar palavra-passe, painel (com o aviso de mais de 2 vagas obstruídas, ver "Decisões"), gerir vagas, entradas e saídas, código, perfil | ✅ (em 3 partes: 9a login + painel, 9b Gerir vagas + pedidos, 9c movimentos, código, perfil; todas as páginas do admin começam com `require includes/admin.php`) |
| 10 | Testes finais telemóvel/PC, revisão, README | ✅ |
| 11 | Publicar online no **Railway** (site pelo `docker/Dockerfile` + MySQL do Railway; o Dockerfile tem de copiar `docs/E4` e usar a porta `PORT`; importar a E3 e `docs/E4/alteracoes-bd.sql`; confirmar os limites do plano gratuito e que o Brevo envia de lá) | 🔄 (parte 1 feita: projeto preparado) |

## Peças comuns (usar sempre, não repetir HTML/CSS)
- Página: `$titulo` → `include includes/cabecalho.php` … `include includes/rodape.php`.
- Condutor: `<div class="ecra-condutor">` + `<main class="conteudo-condutor">`. Depois do login: `$pagina` + `include includes/barra-condutor.php`. Antes do login: `<div class="topo-entrada"><?php logo(); ?></div>`.
- Admin: `<div class="ecra-admin">` + `$pagina`, `$admin_nome`, `$parque_nome`, `$parque_cidade` + `includes/barra-admin.php` + `<main class="conteudo-admin">` + `includes/rodape-admin.php`.
- Funções (`includes/componentes.php`): `logo($claro, $link)`, `iniciais($nome)`, `data_por_extenso()`, `aviso($id, $tipo, $titulo, $texto, $botoes, $destaque = '', $aberto = false)` com `$tipo` = sucesso / email / erro / info.
- Classes: `titulo`, `subtitulo`, `campo` + `rotulo`, `campo-caixa` (input + `icone-campo`), `mostrar-passe` (olho), `ajuda`, `com-erro` + `erro`, `btn btn-rapidspot`, `btn btn-secundario`, `btn-admin`, `link-azul`, `cartao`, `caixa-clara`, `icone-destaque`, `barra-lotacao`, `texto-cheio`, `etiqueta etiqueta-livre|ocupada`, `cartao-admin`, `estatistica`, `tabela-admin`, `avatar`.
- Formulários: `method="post"` para a própria página. Texto de variáveis sempre com `htmlspecialchars()`.

## Ecrãs (etapa 2) — especificação
Um ecrã de cada vez, igual ao Figma, com os dados de exemplo do Figma (condutor: Ana Martins, ana.martins@exemplo.pt, Parque do Oriente, vaga 12, 20 vagas; admin: Mariana Costa, Parque da Boavista, Porto · Piso 0). Os botões navegam entre ecrãs; nada é gravado ainda. Um ecrã do Figma que é só um aviso por cima de outro é um `aviso()` na mesma página; estados do mesmo ecrã usam `?estado=...` (valor desconhecido = estado normal, sem erros).

Verificação de cada ecrã: `php -l` sem erros; a página abre sem avisos PHP e tem os textos do Figma; comparar uma captura com a página do Figma; condutor a 390px sem barra de deslocamento horizontal.

| # | Página | Figma | Estado |
|---|---|---|---|
| 1 | `condutor/login.php` | 1 | ✅ |
| 2 | `condutor/criar-conta.php` | 2 | ✅ |
| 3 | `condutor/recuperar.php` (aviso "Link enviado" depois do POST) | 3, 4 | ✅ |
| 4 | `condutor/inicio.php` (`?estado=cheio`, `?estado=codigo`) | 5, 7, 8 | ✅ |
| 5 | `condutor/perfil.php` | 6 | ✅ |
| 6 | `condutor/entrada.php` (+ `includes/cartao-qr.php`) | 9 | ✅ |
| 7 | `condutor/entrada-expirada.php` | 10 | ✅ |
| 8 | `condutor/vaga.php` (`?estado=confirmada`) | 11, 12, 14 | ✅ |
| 9 | `condutor/vaga-ocupada.php` (+ `includes/grelha-vagas.php`) | 13 | ✅ |
| 10 | `condutor/escolher-vaga.php` | 15 | ✅ |
| 11 | `condutor/saida.php` | 16 | ✅ |
| 12 | `condutor/saida-concluida.php` (+ `/sair.php` para terminar a sessão; o "Sair" do admin usa `/sair.php?de=admin`) | 20 | ✅ |
| 13 | `admin/login.php` (+ `includes/painel-marca-admin.php`) | 17 | ✅ |
| 14 | `admin/recuperar.php` | 18, 19 | ✅ |
| 15 | `admin/painel.php` | 21 | ✅ |
| 16 | `admin/vagas.php` | 22, 27, 29, 30 | ✅ |
| 17 | `admin/movimentos.php` | 24 | ✅ |
| 18 | `admin/codigo.php` | 25, 23 | ✅ |
| 19 | `admin/perfil.php` | 26, 28 | ✅ |
| 20 | `condutor/nova-passe.php` (fora do Figma) | — | ✅ |
| 21 | `admin/nova-passe.php` (fora do Figma) | — | ✅ |

### Detalhes dos ecrãs por fazer
- **4 Início:** barra (`$pagina='inicio'`); "Olá, Ana" / "Vamos encontrar o teu lugar?"; lista Estacionamento; cartão de lotação (carro + P azul, "Disponibilidade atual", "12 vagas livres · 8 ocupadas", barra 60%); "→ Entrar no estacionamento" → `entrada.php`; nota "A seguir, terás um QR e uma senha para apresentar na entrada." `?estado=cheio`: "0 vagas livres · 20 ocupadas", barra vazia, "Cheio" em vez do botão e da nota. `?estado=codigo`: aviso aberto "Pedir código da empresa" ("Introduz o código fornecido pela tua empresa para continuar.", campo, "Continuar", "Cancelar"); se o ícone destoar, acrescentar `$com_icone = true` no fim de `aviso()`.
- **5 Perfil:** barra (`$pagina='perfil'` → link "Início"); "O teu perfil" / "Os teus dados, sempre à mão."; avatar azul grande "AM" + "Ana Martins" + "Condutor rapidSpot"; Nome, Email, Código da empresa; "Guardar"; "Voltar" → `inicio.php`.
- **6 A tua entrada:** "A tua entrada" / "Apresenta o QR na cancela ou utiliza a senha de entrada."; pin + parque; cartão com QR de demonstração, "QR de demonstração", "Senha de entrada", "483 729"; caixa "Válido 4:59" com relógio; botão "Avançar (demonstração)" → `vaga.php`. Cartão do QR em `includes/cartao-qr.php` (`$tipo_senha`, `$senha`) para reusar na saída.
- **7 Entrada expirada:** título, texto, "Tentar de novo" → `entrada.php`, "Voltar ao início" (secundário, texto azul) → `inicio.php`, cartão "O que acontece agora".
- **8 Minha vaga:** cartão (pin + parque, "12" grande, "A tua vaga: 12"); "Estacionei na vaga 12" → `?estado=confirmada`; "Estacionei noutra vaga" → `escolher-vaga.php`; "Pedir outra vaga" abre aviso ("Queres pedir outra vaga? A vaga 12 mantém-se atribuída até receberes uma nova indicação.", "Pedir nova vaga" → `vaga-ocupada.php`, "Cancelar"); "Sair do estacionamento" → `saida.php`. Confirmada: "Tudo pronto. Bom estacionamento!", "Vaga confirmada" com check, sem o 1.º botão.
- **9 Vaga já ocupada:** grelha 4 colunas de 20 vagas (`input radio` + `label`; livre branca, ocupada cinzenta e `disabled`, atribuída com borda azul, escolhida amarela com check); ocupadas 1, 3, 5, 7, 9, 11, 16, 20; legenda; "A tua vaga atribuída: 12"; "Escolhe uma vaga disponível"; "Escolher outra"; "Voltar". Grelha em `includes/grelha-vagas.php` (`$vagas`, `$vaga_atribuida`).
- **10 Escolher outra vaga:** reusa a grelha; "Seleciona a vaga onde estacionaste."; "Vaga 14 selecionada"; "Confirmar" → `vaga.php?estado=confirmada`; "Voltar".
- **11 Saída:** "Boa viagem, Ana"; cartão QR com "Senha de saída" "824 916"; "A saída fica concluída após a leitura na cancela."; "Voltar" → `vaga.php`; botão demonstração → `saida-concluida.php`.
- **12 Até à próxima:** caixa com carro e seta; "Até à próxima"; texto; cartão parque / "Estacionamento" "Concluído"; "Voltar ao início".
- **13 Login admin:** ecrã dividido: painel azul à esquerda (logo, P grande, "O seu parque. Tudo sob controlo.", texto, "Gestão simples · Mais controlo", "Área exclusiva de administração") em `includes/painel-marca-admin.php`; cartão à direita ("ADMINISTRAÇÃO DO ESTACIONAMENTO", "Início de sessão", Email, Palavra-passe, "Esqueci-me da palavra-passe", "Entrar" → `painel.php`, nota); "rapidSpot · Estacionar com simplicidade.".
- **14 Recuperar admin:** mesmo layout; "← Voltar ao início de sessão"; Email; "Enviar link"; nota. POST → aviso "Link enviado" com o email e botão "Voltar ao início de sessão".
- **15 Painel:** título + "Gerir vagas" → `vagas.php`; 4 cartões (total de vagas, livres, ocupadas, ocupação); tabela A01–A08 com coluna "Condutor".
- **16 Gerir vagas:** tabela com rádio por linha (A03 selecionada), "8 vagas · 4 livres · 4 ocupadas"; cartão da vaga + link "Estado da vaga"; cartão "Organizar vagas" ("Acrescentar vaga", "Tirar vaga", "Só é possível retirar vagas que estejam livres."), **sem Subir/Descer**; total em destaque por baixo do título; a vaga nova fica com o número mais baixo que não existe; "Guardar alterações". Avisos: erro "Vaga ocupada", info "Estado da vaga", sucesso "Vagas guardadas" (sem a frase da ordem).
- **17 Entradas e saídas:** "Movimentos de hoje"; filtros (data, "Todos os tipos"); tabela Data / Hora / Tipo (seta entrada/saída) / Vaga; "A mostrar 1–8 de 8 movimentos" / "Página 1 de 1".
- **18 Código da empresa:** "Código atual" BOAVISTA26; "Código novo" com `pattern="[A-Z0-9]{6,16}"` e ajuda "Utilize entre 6 e 16 letras maiúsculas ou algarismos, sem espaços."; "Guardar"; cartão "Um código, a sua empresa". POST → aviso "Código guardado".
- **19 Editar perfil admin:** "Dados pessoais" (Nome, Email, Palavra-passe + ajuda 8 caracteres, "Guardar"); cartão com avatar MC, "Administradora", parque e morada. POST → aviso "Perfil guardado".
- **20 Nova palavra-passe do condutor:** layout do condutor antes do login (como o recuperar); "Nova palavra-passe" / texto curto; campos "Nova palavra-passe" e "Confirmar palavra-passe" (olho, ajuda 8 caracteres); "Guardar"; erro se não forem iguais; POST certo → aviso de sucesso com "Iniciar sessão" → `login.php`; `?estado=invalido` → mensagem "link inválido ou expirado" + "Pedir novo link" → `recuperar.php`. O aviso "Link enviado" do recuperar tem o botão "Abrir o link (demonstração)" para esta página, até haver email.
- **21 Nova palavra-passe do admin:** o mesmo, com o ecrã dividido do login do admin.

## Pendentes
- **Email (Brevo), a configurar depois com o Ygor:** criar conta em brevo.com; confirmar o remetente (Senders → Add a sender); criar a chave (SMTP & API → API Keys); pôr `BREVO_CHAVE`, `EMAIL_REMETENTE` e `SITE_ENDERECO` nas variáveis do site no Railway (a chave nunca no GitHub). Se não chegar: desligar "Authorized IPs" no Brevo (o Railway muda de IP); com remetente Gmail pode cair no spam. Testar com uma conta que tenha um email verdadeiro.
- Validade da senha: decidido 5 min (como o Figma).
- O âmbito fala de "administrador da app"; a BD só tem `condutor` e `administrador` (preparar parques direto na BD).
- As palavras-passe dos dados da E3 são hashes falsos: resolvido em `docs/E4/alteracoes-bd.sql` (todas `teste123`), sem mexer na E3.
