# BestWay
# Bem-vindo ao repositório do Best Way!
![image](https://github.com/user-attachments/assets/012ec1b6-7b77-4313-b6e1-e81328c8ee99)

Este projeto é uma aplicação web para gerenciar reservas de viagens, hospedagens, passagens aéreas e passeios turísticos. A aplicação permite que os usuários pesquisem, adicionem itens ao carrinho, façam reservas e visualizem perfis de vendedores.

## Funcionalidades

- **Hospedagem**: Pesquisa e reserva de hospedagens.
- **Passagens Aéreas**: Pesquisa de voos (Google Flights, pela SerpAPI), só ida ou ida e volta, e reserva.
- **Passeios Turísticos**: Pesquisa e reserva de passeios turísticos.
- **Pacotes**: Pacotes de viagem dos vendedores, com pesquisa por destino, data e pessoas, e reserva por pessoa.
- **Carrinho de Compras**: Adição de itens ao carrinho e cálculo do total.
- **Contas**: Registo com confirmação do e-mail e recuperação da palavra-passe por e-mail.
- **Perfil**: Configurações de conta do usuário.
- **Perfil do Vendedor**: Visualização do perfil do vendedor.
- **Chat**: Comunicação entre usuários e vendedores.

## Estrutura do Projeto


- **index.php**: Página inicial.
- **adm/**: Painel de gestão para o administrador/developer.
- **assets/**: CSS (`css/`, um ficheiro por página ou grupo de páginas), JavaScript (`js/`) e imagens.
- **config/**: Configuração e regras partilhadas (acesso, contas, e-mail, reservas, avaliações, pacotes, voos, ofertas).
- **database/**: Arquivos da base de dados.
- **public/**: Arquivos públicos acessíveis via URL.
   - **carrinho/**: Funcionalidades relacionadas ao carrinho de compras.
   - **hotels/**: Funcionalidades relacionadas a hospedagens.
   - **pacotes/**: Funcionalidades relacionadas a pacotes de viagens.
   - **tours/**: Funcionalidades relacionadas a passeios turísticos.
   - **voos/**: Funcionalidades relacionadas a passagens aéreas.
   - **vendedor/**: Funcionalidades do perfil do vendedor.
   - **reservas.php**: Página de gerenciamento de reservas do usuário normal.
- **views/**: Partes reutilizáveis das páginas.
   - **partials/**: cabeçalho, rodapé, newsletter, avaliações e os layouts comuns — `pagina_inicio/fim` (páginas
     públicas simples), `conta_inicio/fim` (login, registo, recuperar palavra-passe) e `painel_inicio/fim` (painéis do
     cliente e do vendedor).
   - **paginas/**: páginas iguais para cliente e vendedor (perfil, chat, configurações); `public/perfil.php` e
     `public/vendedor/admin.php`, por exemplo, só escolhem o painel e incluem `views/paginas/perfil.php`.
- **tests/**: testes de fumo (`smoke_test.sh`) e o servidor falso da SerpAPI.

## Como executar

### Opção 1 — Docker (recomendado)

Precisa apenas do [Docker](https://www.docker.com/products/docker-desktop/) instalado.

```bash
git clone https://github.com/GiulianaFnch/SiteViagens.git
cd SiteViagens
docker compose up
```

- Site: <http://localhost:8080>
- phpMyAdmin: <http://localhost:8081> (utilizador `root`, senha `root`)

A base de dados é criada automaticamente a partir de `database/site_viagens.sql` na primeira execução.
Para recomeçar com a base de dados limpa: `docker compose down -v`.

### Opção 2 — XAMPP / WAMP

Requisitos: PHP 8.1+ (testado em 8.3) e MySQL 5.7+ / MariaDB 10+.
O PHP 8.1 é o mínimo porque é a partir dele que `htmlspecialchars` também escapa aspas simples por omissão (proteção contra XSS).

1. Clone o repositório para a pasta `htdocs` do XAMPP (ex.: `C:\xampp\htdocs\SiteViagens`).
2. No phpMyAdmin, crie a base de dados `site_viagens` e importe `database/site_viagens.sql`.
3. Inicie o Apache e o MySQL e abra <http://localhost/SiteViagens/>.

## Testes

`tests/smoke_test.sh` abre o site a correr e verifica os fluxos principais (login, registo, confirmação do e-mail,
recuperação da palavra-passe, reservas, pacotes, avaliações, permissões, XSS, newsletter, ofertas por e-mail e logout). Corre automaticamente no GitHub a cada push (`.github/workflows/php-lint.yml`).

Para correr localmente, **numa base de dados de teste** (o script altera senhas e reservas dos dados de exemplo):

```bash
php -S 127.0.0.1:8080 -t .            # noutro terminal
tests/smoke_test.sh http://127.0.0.1:8080
```

Com o XAMPP, use o endereço do site (ex.: `http://localhost/SiteViagens`) e, se precisar, o comando do MySQL em
`MYSQL` (ex.: `MYSQL="C:/xampp/mysql/bin/mysql -uroot site_viagens"`).

## Configuração

Toda a configuração fica em `config/config.php`. Para alterar credenciais da base de dados,
o caminho do site ou chaves de API **sem mexer no código versionado**:

```bash
cp config/config.local.example.php config/config.local.php
```

e edite `config/config.local.php` (este ficheiro está no `.gitignore`).
Também é possível usar variáveis de ambiente: `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `BASE_URL`, `SERPAPI_KEY`.

- **BASE_URL** — é detetado automaticamente (ex.: `/SiteViagens/` no XAMPP, `/` no Docker).
- **SERPAPI_KEY** — necessária para a pesquisa de voos. Crie uma chave gratuita em <https://serpapi.com/manage-api-key>
  e guarde-a **só** num destes sítios, que estão no `.gitignore` e nunca vão para o GitHub:
  - XAMPP/servidor: `'serpapi_key' => '...'` em `config/config.local.php`;
  - Docker: `SERPAPI_KEY=...` num ficheiro `.env` na raiz (copie `.env.example`).

  O CI falha se encontrar uma chave escrita no código ou se `config.local.php`/`.env` forem adicionados ao Git.
  Se uma chave chegar a ser publicada, gere uma nova em serpapi.com e apague a antiga: o histórico do Git guarda-a.
- **debug** (`APP_DEBUG`) — `false` por omissão: erros inesperados mostram só uma mensagem genérica e os detalhes vão
  para o log do servidor (no XAMPP, `xampp/apache/logs/error.log`). Ponha `true` no seu computador para ver os erros na página.

### E-mails

O site envia e-mails para confirmar o endereço no registo e para recuperar a palavra-passe (`config/email.php`).

- **email_modo** (`EMAIL_MODO`) — `ficheiro` por omissão: os e-mails **não são enviados**, ficam gravados em
  `storage/emails/` como páginas HTML (abra-as no navegador para clicar nos links). Bom para desenvolvimento.
  Em produção use `smtp` e preencha `smtp_host`, `smtp_porta`, `smtp_seguranca` (`tls` ou `ssl`), `smtp_utilizador`,
  `smtp_senha` e `email_remetente` em `config/config.local.php` (há um exemplo para o Gmail em `config.local.example.php`).
- **url_site** (`SITE_URL`) — endereço público do site (ex.: `https://bestway.pt`), usado nos links dos e-mails.
  Nunca é tirado do pedido, para que ninguém consiga gerar links que apontem para outro site.

### Atualizar uma base de dados existente

Não é preciso fazer nada: na primeira ligação à base de dados depois de atualizar o site, `config/migracoes.php`
aplica por ordem os scripts de `database/migrations/` que ainda faltam e regista-os na tabela `t_migracoes`.
Funciona com qualquer base de dados anterior, incluindo a do volume do Docker (que só importa o dump na
primeira vez). Cada migração aplicada fica no log do servidor (`BestWay: migração aplicada: ...`).

Para criar uma migração nova, junte um ficheiro `database/migrations/NNN_descricao.sql` que possa correr mais de
uma vez sem estragar nada (`ADD COLUMN IF NOT EXISTS`, `CREATE TABLE IF NOT EXISTS`, ...), faça a mesma alteração no
dump e acrescente o nome à tabela `t_migracoes` no fim do dump (os testes verificam isto).

`database/exemplos/atualizar_datas_exemplo.sql` é opcional e nunca corre sozinho: prolonga a disponibilidade dos
passeios e hospedagens **de exemplo** para que possam ser reservados. Não o use com dados reais.

Se aparecer "Ocorreu um erro inesperado", a página mostra um código; procure-o no log do servidor (no XAMPP,
`xampp/apache/logs/error.log`; no Docker, `docker compose logs web`) para ver a causa.

## Reservas

As regras ficam em `config/reservas.php` e são usadas no carrinho, no checkout e nos painéis:

- **Hospedagem** — o cliente escolhe check-in, check-out e nº de quartos. O preço é
  `diária × noites × quartos`, e a reserva só é aceite se houver quartos livres em todas as noites
  (contando apenas reservas confirmadas) e se as datas estiverem dentro do período de disponibilidade.
- **Passeio** — o cliente escolhe o dia (dentro do período do passeio) e o nº de pessoas (1 a 20).
  O preço é `preço × pessoas`. Se o vendedor definir **vagas por dia**, a reserva só é aceite enquanto houver vagas nesse dia
  (migração `007_vagas_passeios.sql`).
- O preço é sempre calculado no servidor; o valor pago fica gravado na reserva e não muda se o
  vendedor alterar o preço depois.
- Finalizar a reserva é uma transação: se algum item deixou de estar disponível, nada é reservado.
- O cliente pode cancelar uma reserva até à data de início; o vendedor e o administrador também.
  Reservas canceladas ficam no histórico e libertam os quartos.

## Voos

A pesquisa (`public/voos/voos.php`, regras em `config/voos.php`) usa a API Google Flights da SerpAPI:

- Os aeroportos indicam-se pelo código IATA de 3 letras (ex.: `LIS`, `OPO`, `FAO`, `MAD`).
- **Só ida**: sem data de volta. Mostra um cartão por voo (horas, companhias, nº de escalas, duração, preço).
- **Ida e volta**: primeiro escolhe-se a ida (o preço é o da viagem completa) e depois a volta, como no Google Flights
  (segundo pedido com o `departure_token` da ida).
- O preço e os dados do voo ficam na sessão; o carrinho só recebe uma referência. A reserva guarda as datas da ida e da
  volta (migração `012_voos_datas.sql`), por isso só pode ser cancelada antes da partida.
- Erros da API (chave inválida, limite de pesquisas, serviço em baixo) aparecem como mensagem na página e o detalhe vai
  para o log, sem a chave. A ligação à SerpAPI verifica sempre o certificado HTTPS.
- Nos testes, o site fala com um servidor falso (`tests/serpapi_falso.php`): `SERPAPI_URL=http://127.0.0.1:8081/search.json`
  e `SERPAPI_KEY=chave-de-teste`, e `SERPAPI_FALSO` com o mesmo endereço para `tests/smoke_test.sh`.

## Pacotes

Regras em `config/pacotes.php` e, para a reserva, em `config/reservas.php`:

- O vendedor cria os seus pacotes em **Vender → Vender Pacotes** ou **Gestão → Gestão de Pacotes**
  (`public/vendedor/pacotes.php`): título, destino, descrição, o que inclui (um item por linha), foto, preço por pessoa,
  duração em dias, período em que há partidas e vagas por partida (em branco = sem limite).
- A página **Pacotes** (`public/pacotes/pacotes.php`) lista os pacotes ativos e pesquisa por destino, data de partida e
  nº de pessoas. Nos detalhes (`detalhes_pacote.php`) o cliente escolhe a partida e as pessoas e adiciona ao carrinho.
- Preço = `preço por pessoa × pessoas`. A reserva guarda a partida e o último dia (partida + duração − 1) e só é aceite
  se houver vagas nessa partida.
- Um pacote com reservas não pode ser apagado (as reservas ficariam sem nome): o vendedor desativa-o, e deixa de
  aparecer e de poder ser reservado. Os 6 pacotes de exemplo vêm no dump.

## Avaliações

- Nota de 1 a 5 estrelas e comentário opcional, em passeios, hospedagens e pacotes.
- Só avalia quem tem uma reserva confirmada desse item que já terminou (check-out, último dia do pacote ou dia do passeio no passado).
- Uma avaliação por utilizador e item: avaliar de novo edita a anterior. Cada um pode apagar a sua; o administrador
  pode apagar qualquer uma.
- O vendedor dono do passeio, da hospedagem ou do pacote pode responder a cada avaliação (e editar ou apagar a resposta).
- A média aparece nos detalhes e nas listagens. Para bases de dados existentes, aplique
  `database/migrations/004_avaliacoes.sql`, `008_resposta_avaliacoes.sql` e `013_avaliacoes_pacotes.sql`.

## Newsletter

O formulário "Inscreva-se para receber nossas ofertas" grava o e-mail em `t_newsletter`
(`public/backend/newsletter.php`). Para bases de dados existentes, aplique `database/migrations/005_newsletter.sql`.

### Ofertas por e-mail

No painel do administrador, **Ofertas** (`adm/ofertas.php`) permite escrever uma oferta (assunto, mensagem e um link
opcional com botão), enviar um teste para o próprio e-mail e depois enviá-la a todos. Regras em `config/ofertas.php`:

- Recebem a oferta os inscritos na newsletter e os utilizadores que aceitam ofertas nas configurações, com o e-mail
  confirmado e a conta ativa — sem e-mails repetidos.
- Cada e-mail traz um link para deixar de receber ofertas (`public/cancelar_ofertas.php`), assinado com HMAC para que
  ninguém cancele os e-mails de outra pessoa; abrir o link só pergunta, cancelar exige carregar no botão. Também vai no
  cabeçalho `List-Unsubscribe`, que o Gmail e outros mostram como "Cancelar subscrição".
- A chave das assinaturas é `chave_app` (`APP_KEY`); se estiver vazia, é gerada em `storage/chave_app.txt`.
- Os envios ficam no histórico (`t_ofertas`, migração `010_ofertas.sql`). O envio é feito no próprio pedido, um e-mail
  de cada vez: serve para listas de algumas centenas de pessoas; para mais, seria preciso uma fila de envio.

## Contas e palavras-passe

As regras ficam em `config/contas.php`:

- **Registo** (clientes e vendedores) — nick único, e-mail válido e palavra-passe com pelo menos 8 caracteres, escrita
  duas vezes. Se algo falhar, o formulário volta preenchido com o aviso.
- **Confirmação do e-mail** — depois do registo é enviado um link (válido 48 horas). Enquanto o e-mail não for confirmado
  não é possível entrar: o login mostra uma página para pedir outro link ou corrigir o endereço. Mudar o e-mail no perfil
  obriga a confirmar o novo. As contas que já existiam ficam confirmadas (migração `009_confirmacao_email_tokens.sql`).
- **Recuperação da palavra-passe** — "Esqueceu a palavra-passe?" no login envia um link (válido 1 hora, só serve uma vez)
  para cada conta com esse e-mail. A resposta é sempre a mesma, exista ou não o e-mail.
- Os links usam tokens aleatórios de 256 bits; na base de dados (`t_tokens`) fica só o hash SHA-256. No máximo 3 e-mails
  de cada tipo por conta e por hora.

## Tipos de utilizador (`t_user.tipo_user`)

| Valor | Tipo |
|-------|------|
| 0 | Cliente |
| 1 | Bloqueado |
| 2 | Vendedor (parceiro) |
| 3 | Vendedor a aguardar aprovação |
| 4 | Administrador (painel em `/adm`) |

As constantes correspondentes (`TIPO_CLIENTE`, `TIPO_ADMIN`, ...) estão em `config/acesso.php`. Ao bloquear um utilizador, o tipo
anterior fica guardado em `tipo_antes_bloqueio` e é reposto quando ele é reativado (migração `006_tipo_antes_bloqueio.sql`).

## Uso

### Perfil do Utilizador
Para visualizar o perfil do usuário normal, use o arquivo `perfil.php`. Este arquivo busca as informações do vendedor na tabela `t_user` onde `tipo_user` é 0.

### Adicionar ao Carrinho
Para adicionar um item ao carrinho, realize a pesquisa que quiser até o item específico, e clique em "Adicionar ao carrinho". Será verificado se o item já está no carrinho e atualiza a quantidade ou insere um novo registro.

### Visualizar Carrinho
Para visualizar os itens no carrinho, use o arquivo `carrinho.php`. Este arquivo exibe os itens adicionados e calcula o total do carrinho.

### Perfil do Vendedor
Para visualizar o perfil do vendedor, use o arquivo `perfil_vendedor.php`. Este arquivo busca as informações do vendedor na tabela `t_user` onde `tipo_user` é 2.

## Contribuição

Contribuições são bem-vindas! Sinta-se à vontade para abrir issues e pull requests.

## Contato

Para mais informações, entre em contato com um dos colaboradores do projeto:
- `Giuliana Finochio`
- `Guilherme Silva`
- `Gabrielle Reis`
- `Karoline Moura`
