# BioGym — Website de Gestão de Ginásio

Projeto da unidade curricular **Engenharia de Sistemas de Informação (ESIN)**, 2026/2027
Mestrado em Bioengenharia — Engenharia Biomédica · Turma M.BIOM.EBM_1B

## Autoras

| Nome | Email |
|---|---|
| Catarina Marantes | up202602687@up.pt |
| Cláudia Reis | up202609579@up.pt |
| Jheniffer Guimarães | up202511696@up.pt |

---

## Descrição

O BioGym é um website de gestão de um ginásio com três tipos de utilizadores:

- **Membros** — registam-se, iniciam e terminam sessão e editam o perfil (dados, fotografia e palavra-passe); pesquisam e filtram aulas (modalidade, nível, data, treinador) e inscrevem-se ou cancelam a inscrição; avaliam as aulas a que estiveram presentes; consultam e pesquisam os perfis dos treinadores (nome, modalidade, avaliação); consultam a disponibilidade dos equipamentos; têm um treinador (PT) próprio, sorteado quando se registam; marcam sessões de personal training com esse treinador num calendário semanal que só mostra os horários livres dele; marcam avaliações físicas com o mesmo treinador (no mesmo calendário) e acompanham as suas medições e o plano de treino.
- **Treinadores** — veem as suas aulas e os membros inscritos, alteram o nível e a lotação das próximas aulas, registam as presenças, gerem as sessões de PT, confirmam as avaliações físicas marcadas e registam-nas, criam planos de treino e registam as suas certificações.
- **Administradores** — gerem utilizadores (ativar/desativar contas, atribuir papéis, incluindo promover a treinador ou a administrador), criam, editam e cancelam aulas e atribuem-lhes sala e treinador, gerem modalidades, salas e equipamentos (criar, editar e apagar; estado e localização dos equipamentos) e validam ou rejeitam as certificações dos treinadores (e consultam as já validadas, por modalidade ou na ficha de cada treinador).

Um utilizador pode acumular vários papéis (por exemplo, ser treinador e membro ao mesmo tempo), mas tem sempre pelo menos um.

### Tecnologias

- HTML, CSS e PHP (sem frameworks, bibliotecas externas nem JavaScript)
- SQLite, acedido através de PDO
- Docker, com a imagem `gfcg/vesica-php73:dev` (PHP 7.3 + Apache)

---

## Como executar

### 1. Pré-requisitos

- Docker Desktop (Windows/macOS) ou Docker Engine (Linux) instalado e em execução.

### 2. Arrancar o container

Substituir `<CAMINHO_DO_PROJETO>` pelo caminho da pasta que contém este README.

**Windows (PowerShell como administrador):**
```
docker run -d -p 9000:8080 -it --name=php -v <CAMINHO_DO_PROJETO>:/var/www/html gfcg/vesica-php73:dev
```
Exemplo: `-v C:\html:/var/www/html`

**Linux / macOS:**
```
sudo docker run -d -p 9000:8080 -it --name=php -v <CAMINHO_DO_PROJETO>:/var/www/html gfcg/vesica-php73:dev
```

### 3. Abrir o website

Abrir no browser: **http://localhost:9000**

Sem sessão iniciada, o website mostra a página inicial pública (apresentação do ginásio, modalidades e próximas aulas); as páginas Aulas e Treinadores também se veem sem sessão. Depois do login, mostra a dashboard do utilizador.

A base de dados (`database/biogym.db`) é criada e povoada automaticamente na primeira visita, a partir de `create.sql` e `populate.sql`. Não é preciso correr mais nenhum comando.

### 4. (Opcional) Recriar a base de dados

A pasta `database/` está protegida por um `.htaccess` e não é acessível pelo browser. O script `init.php` também só corre a partir da linha de comandos.

Para repor a base de dados no estado inicial, executar com o container a correr:
```
docker exec -u www-data php php /var/www/html/database/init.php
```
Deve aparecer `Base de dados criada. Utilizadores: 22`. O script apaga o `biogym.db` e volta a criá-lo a partir de `create.sql` e `populate.sql`. O `-u www-data` garante que o ficheiro pertence ao utilizador do Apache, que precisa de escrever nele.

> **Atenção (Windows):** colocar o projeto fora do OneDrive (por exemplo em `C:\html`). Dentro do OneDrive, o servidor pode responder *Forbidden* por não conseguir ler os ficheiros.

### Comandos úteis do Docker

| Ação | Comando |
|---|---|
| Ver containers em execução | `docker ps` |
| Voltar a arrancar o container (nos dias seguintes) | `docker start php` |
| Parar o container | `docker stop php` |
| Apagar o container (os ficheiros do projeto não se perdem) | `docker rm -f php` |

---

## Contas de teste

A palavra-passe de **todas** as contas é `password123`.

| Nome | Email | Papel(éis) | Para testar |
|---|---|---|---|
| Rui Almeida | admin@biogym.pt | Administrador | Gestão de utilizadores, aulas, modalidades, salas e equipamentos; validar as 3 certificações pendentes |
| Carlos Silva | carlos.silva@biogym.pt | Treinador (Musculação, Spinning, Treino Funcional) | Aulas, sessões de PT confirmadas, planos e avaliações físicas |
| Ana Rocha | ana.rocha@biogym.pt | Treinadora (Yoga, Pilates) + Membro | Vista com dois papéis |
| Pedro Costa | pedro.costa@biogym.pt | Treinador (Treino Funcional, Boxe) | Certificação de HIIT por validar |
| Sofia Ferreira | sofia.ferreira@biogym.pt | Treinadora (Pilates, Zumba) | Sessão de PT já decorrida por concluir; aula cancelada |
| Tiago Lopes | tiago.lopes@biogym.pt | Treinador (Spinning, HIIT) | Aula lotada; certificação de Musculação por validar |
| Beatriz Nunes | beatriz.nunes@biogym.pt | Treinadora | Recém-chegada: só tem uma certificação por validar, sem aulas |
| João Mendes | joao.mendes@gmail.com | Membro | Inscrições, aulas por avaliar, PT e 4 avaliações físicas (evolução) |
| Maria Santos | maria.santos@gmail.com | Membro | Sessão de PT pendente, 3 avaliações físicas |
| Diogo Martins | diogo.martins@hotmail.com | Membro | Plano de treino funcional e avaliações |
| André Fernandes | andre.fernandes@gmail.com | Membro | **Conta desativada**: o login é recusado |

Há ainda mais 11 membros (Rita Oliveira, Miguel Antunes, Catarina Sousa, Leonor Pereira, Bruno Ribeiro, Joana Teixeira, Mariana Lopes, Ricardo Neves, Patrícia Gomes, Hugo Correia e Sara Moreira), com inscrições e avaliações, para as aulas e os perfis dos treinadores terem dados realistas.

### Resumo dos dados de teste

- **22 utilizadores**: 1 administrador, 6 treinadores e 16 membros (uma treinadora também é membro; um membro tem a conta desativada).
- **9 modalidades** (Jump ainda não tem aulas nem treinadores), **6 salas** e **36 equipamentos** (disponíveis ou em manutenção; a Sala de Cycling tem uma bicicleta por lugar). Todos os equipamentos estão numa sala.
- **36 aulas**: 12 já decorridas, com presenças e avaliações (a mais recente ainda tem presenças por registar, para testar como treinadora Ana Rocha), e 24 futuras, até quatro semanas depois da criação da base de dados. Uma está lotada, uma tem só uma vaga livre e uma foi cancelada.
- **74 inscrições** (ativas e canceladas), **14 sessões de PT** em todos os estados, **7 planos de treino** com 33 exercícios e **22 avaliações físicas** (18 realizadas, com medições, e 4 marcações pendentes ou confirmadas).
- Os dados respeitam as regras da aplicação: lotação dentro da capacidade da sala, só membros presentes têm avaliações, sem salas, treinadores ou membros com horários sobrepostos, treinadores só dão aulas de modalidades em que têm certificação validada e cada avaliação física usa um plano do treinador que a fez. Cada membro tem um treinador (PT) fixo, e todas as suas sessões de PT e avaliações físicas são com esse treinador.

---

## Estrutura do projeto

```
html/
├── README.md
├── index.php            Página inicial pública (quem tem sessão vai para a dashboard)
├── login.php            Login
├── registo.php          Registo de novo membro
├── dashboard.php        Painel do utilizador, com uma secção por papel
├── aulas.php            Aulas disponíveis, com filtros, paginação e inscrição/cancelamento
├── treinadores.php      Perfis dos treinadores, com pesquisa por nome, filtro por modalidade e ordenação por avaliação
├── equipamentos.php     Estado dos equipamentos (disponível, em manutenção)
├── perfil.php           Edição do perfil (nome, telemóvel, biografia, fotografia) e da palavra-passe
├── membro_*.php         (membro) As minhas aulas, personal training, avaliações físicas, plano de treino
├── treinador_*.php      (treinador) Aulas e presenças, sessões de PT, avaliações físicas, planos de treino, certificações
├── admin_*.php          (administrador) Utilizadores e aulas (lista + página de detalhe com «Ver»), modalidades, salas e equipamentos, certificações
├── actions/             Um ficheiro por operação (ex.: action_inscrever.php, action_criar_aula.php,
│                        action_presenca.php), cada um com try/catch
├── templates/           O HTML de cada página (um *_tpl.php por página), common.php (cabeçalho,
│                        rodapé e componentes) e os topos das áreas (*_separadores_tpl.php)
├── css/                 style, layout, forms, tables, cards, dashboard e inicio
├── images/              Logótipos do BioGym (cabeçalho e página inicial)
│   └── utilizadores/    Fotografias de perfil, uma por utilizador: <id>.jpg
├── database/
│   ├── .htaccess        Bloqueia o acesso à pasta a partir do browser
│   ├── create.sql       Criação das tabelas
│   ├── populate.sql     Dados de teste
│   ├── init.php         (Re)cria biogym.db (só pela linha de comandos)
│   ├── biogym.db        Base de dados SQLite (criada na primeira visita; não vai no ZIP)
│   ├── connection.php   Ligação PDO (cria a base de dados na primeira visita)
│   ├── utilizador.php   Utilizadores, papéis, contas ativas/desativadas, perfil e fotografia (verificar, guardar e remover o ficheiro)
│   ├── aula.php         Aulas, inscrições, avaliação de aulas, criar/editar/cancelar aulas
│   ├── modalidade.php   Modalidades
│   ├── horario.php      Horário de abertura do ginásio e sobreposições de horários
│   ├── sessao_pt.php    Sessões de personal training
│   ├── plano.php        Planos de treino e os seus exercícios
│   ├── avaliacao.php    Avaliações físicas (marcação, confirmação e registo das medições)
│   ├── certificacao.php Certificações dos treinadores
│   ├── sala.php         Salas
│   └── equipamento.php  Equipamentos
└── utils/session.php    Sessão, CSRF, permissões e validação de dados
```

Cada área (membro, treinador e administração) tem uma página por secção, com uma linha de navegação no topo. Cada página só tem PHP: vai buscar os dados à base de dados dentro de um `try/catch` e inclui o seu template, onde está o HTML.

### Organização do código

- **`database/`** — todo o SQL está aqui, em funções agrupadas por entidade (ex.: `utilizador.php`). As páginas, os templates e as actions nunca escrevem SQL: só chamam estas funções.
- **HTML e CSS separados** — o HTML descreve só a estrutura, com elementos semânticos (`header`, `nav`, `main`, `section`, `article`, `footer`, `ul`/`li`, `time`), evitando `div`. Toda a aparência está nos ficheiros da pasta `css/`, sem atributos `style`; as cores estão definidas como variáveis CSS no início de `css/style.css`.
- **`templates/`** — HTML reutilizável. Todas as páginas usam `drawHeader()` e `drawFooter()`.
- **`actions/`** — um ficheiro por operação. Recebem formulários `POST`, verificam o token CSRF e o papel (`iniciarAction()`), validam os dados, alteram a base de dados dentro de um `try/catch` e redirecionam (padrão *Post/Redirect/Get*). Não produzem HTML.
- **Páginas na raiz** — seguem sempre a mesma estrutura:
  ```php
  require_once __DIR__ . '/utils/session.php';
  require_once __DIR__ . '/database/connection.php';
  require_once __DIR__ . '/templates/common.php';
  // lógica e consultas
  drawHeader();
  // conteúdo
  drawFooter();
  ```

---

## Base de dados

O modelo é composto por 14 tabelas:

| Grupo | Tabelas |
|---|---|
| Utilizadores e papéis | `Utilizador`, `Membro`, `Treinador`, `Administrador` |
| Espaços e equipamentos | `Sala`, `Equipamento` |
| Aulas | `Modalidade`, `Aula`, `Inscricao` |
| Treinadores | `Certificacao`, `SessaoPT` (só sessões de personal training) |
| Acompanhamento físico | `AvaliacaoFisica` (marcação e medições), `PlanoTreino`, `ItemPlano` |

Os papéis são modelados como uma generalização: `Membro`, `Treinador` e `Administrador` usam o `id` do `Utilizador` como chave primária e estrangeira.

Cada membro tem **um treinador (PT) atribuído**: `Membro.idTreinador` é uma chave estrangeira para `Treinador` (associação «acompanha», `Membro *` — `0..1 Treinador`). Quando o membro se regista, `criarMembro()` sorteia um treinador entre os treinadores ativos (`sortearTreinador()`, com `ORDER BY RANDOM() LIMIT 1`). As sessões de PT e as avaliações físicas do membro são sempre com esse treinador. A coluna pode ficar `NULL` se, no momento do registo, não houver nenhum treinador ativo. `SessaoPT` e `AvaliacaoFisica` continuam a guardar o seu `idTreinador`, para o histórico não mudar se o membro passar para outro treinador.

O personal training e a avaliação física são **dois processos independentes**, cada um na sua tabela. Uma `AvaliacaoFisica` guarda a marcação (`data`, `horaInicio`, `horaFim`) e um `estado`: o membro marca-a (`PENDENTE`), o treinador confirma-a ou recusa-a (`CONFIRMADA` / `CANCELADA`) e, depois de ela acontecer, regista as medições e atribui um plano de treino (`REALIZADA`). Por isso as medições e `idPlanoTreino` só ficam preenchidos quando a avaliação é realizada, regra garantida por `CHECK (estado <> 'REALIZADA' OR (peso IS NOT NULL AND altura IS NOT NULL AND idPlanoTreino IS NOT NULL))`.

### Alterações ao modelo desde a 1.ª entrega

Resposta aos comentários do professor à 1.ª entrega. O diagrama UML não foi refeito, por isso esta secção regista onde o `create.sql` e o código diferem dele, e porquê.

| Comentário | O que foi feito |
|---|---|
| `vagas` depende das inscrições e deve ser derivado; a aula deve ter uma lotação que não exceda `Sala.capacidade` | A coluna passou a chamar-se `Aula.lotacao` (número máximo de participantes, `CHECK (lotacao > 0)`). As **vagas disponíveis são um atributo derivado**, calculado em cada consulta como `lotacao − inscrições ATIVAS` (subconsulta em `FROM`, juntada com `LEFT JOIN`, em `sqlAulas()`, `database/aula.php`). Não é guardado, por isso nunca fica desatualizado e um cancelamento liberta a vaga sem código extra. A regra `lotacao ≤ Sala.capacidade` é verificada em PHP ao criar e editar aulas (`validarAula`) e ao reduzir a capacidade de uma sala (`editarSala`). |
| Não se sabe se o membro frequentou a aula, mas só quem frequentou pode avaliar | Novo atributo `Inscricao.presente` (`NULL` = por registar, `1` = presente, `0` = faltou). O treinador regista as presenças depois de a aula começar (`registarPresenca`). Só quem tem `presente = 1` pode avaliar, regra garantida em PHP (`avaliarAula`) e na base de dados por `CHECK ((notaAula IS NULL AND notaTreinador IS NULL) OR presente = 1)`. |
| O treinador de uma aula tem de estar certificado na modalidade; só certificações validadas? | Sim, só certificações com `validada = 1`. Verificado em PHP ao criar e editar aulas (`validarAula`); os perfis e a pesquisa de treinadores também só mostram modalidades validadas. |
| A `Certificacao` deveria ter identificador próprio, porque um treinador pode ter várias certificações da mesma modalidade | **Corrigido:** a `Certificacao` passou a ter `id` próprio (chave primária). Um treinador pode registar várias certificações da mesma modalidade e o administrador valida ou rejeita cada uma pelo seu `id`. |
| `PlanoTreino.objetivo` sem `NOT NULL` | Passou a `NOT NULL` e o campo é obrigatório no formulário. |
| `NOT NULL` em `AvaliacaoFisica.idPlanoTreino` e `ItemPlano.idPlanoTreino`; `UNIQUE(idPlanoTreino, ordem)` | `ItemPlano.idPlanoTreino NOT NULL` e o `UNIQUE` já estavam no `create.sql`. Como a `AvaliacaoFisica` passou a guardar também a marcação (que existe antes de haver medições), `idPlanoTreino` só pode ser `NULL` enquanto a avaliação não está realizada: uma avaliação `REALIZADA` tem sempre plano, peso e altura (`CHECK` na tabela e `registarAvaliacao` em PHP). |
| Um plano deve ter pelo menos um exercício (`1..*`) | O plano é criado primeiro e os exercícios acrescentados a seguir, por isso pode estar vazio enquanto é preparado. Só planos com pelo menos um exercício podem ser atribuídos numa avaliação física (`registarAvaliacao` e lista do formulário). |
| `frequenciaSemanal <= 7` não estava justificado | Regra do ginásio: um plano prevê no máximo um treino por dia, logo até 7 por semana. |
| Não é claro o que significa um equipamento sem sala | `Equipamento.idSala` passou a `NOT NULL`: todo o equipamento está numa das salas do ginásio. O administrador pode mudar um equipamento de sala. |
| A descrição não referia as funcionalidades mínimas (registo, login, perfil, pesquisa de aulas e treinadores, equipamentos, administração) | Todas estão implementadas; ver a secção [Descrição](#descrição) e a lista de [Funcionalidades](#funcionalidades). |

Além disso, `biografia` passou de `Utilizador` para `Treinador`, porque só os treinadores têm uma biografia visível no site, e foi acrescentada a associação entre `Membro` e `Treinador` (`Membro.idTreinador`, o PT de cada membro).

As regras que envolvem mais do que uma tabela são garantidas em PHP, como nas aulas; o SQL usa apenas `PRIMARY KEY`, `FOREIGN KEY`, `NOT NULL`, `UNIQUE` e `CHECK`.

### Regras de negócio garantidas em PHP

Algumas regras não podem ser impostas apenas com restrições SQL e são verificadas no código:

- Um utilizador registado tem sempre pelo menos um papel (o registo cria `Utilizador` e logo a seguir `Membro`).
- Só se registam membros com pelo menos 16 anos: a data de nascimento tem de ser válida e não pode ser posterior à data de há 16 anos (`actions/action_registo.php`; o campo do formulário tem o mesmo limite em `max`). Não é um `CHECK` em SQL porque o SQLite não permite `date('now')` em restrições `CHECK`, já que o resultado muda com o dia. Também não se aceitam datas de há mais de 100 anos.
- As vagas disponíveis de uma aula são derivadas: `lotacao` menos as inscrições com estado `ATIVA`.
- O número de inscrições ativas numa aula não pode exceder a lotação.
- A lotação de uma aula não pode exceder a capacidade da sala, e a capacidade de uma sala não pode descer abaixo da lotação das aulas futuras que lá decorrem.
- O treinador regista as presenças das suas aulas depois de elas começarem; uma presença é definitiva (por isso «Marcar presente» pede confirmação), mas uma falta pode ser corrigida. O treinador não vê quem avaliou a aula: as avaliações e os comentários são anónimos.
- Um membro só pode avaliar (uma vez) aulas que já terminaram e a que esteve presente; as notas vão de 1 a 5.
- Uma sala ou um treinador não podem ter duas aulas/sessões sobrepostas, e um membro não pode ter duas atividades sobrepostas (`database/horario.php`).
- As aulas decorrem dentro do horário de abertura do ginásio, das 07:00 às 22:00 (`dentroDoHorario()`, em `database/horario.php`). As sessões de PT já só podem ser marcadas das 08:00 às 21:00, pelo calendário.
- Uma aula dura entre 30 minutos e 1 hora (`minutosDoDia()`, em `database/horario.php`, converte as horas em minutos para calcular a duração).
- Um treinador só pode dar aulas de modalidades em que tem certificação validada.
- Só se pode inscrever ou cancelar uma aula que ainda não começou; um treinador não se pode inscrever nas suas próprias aulas.
- Um membro que cancele uma inscrição pode voltar a inscrever-se (a inscrição cancelada é reativada, porque a chave é `(idMembro, idAula)`).
- Cada membro tem um treinador (PT) sorteado entre os treinadores ativos quando se regista (nunca ele próprio, se também for treinador). Só pode marcar sessões de PT e avaliações físicas com esse treinador: as páginas já não deixam escolher outro, e `criarSessaoPT()` e `marcarAvaliacao()` recusam qualquer outro, mesmo que o pedido seja alterado. Se no registo não havia treinadores, o sorteio repete-se quando o membro abre as páginas de PT ou de avaliações (`garantirTreinador()`). Quando um treinador é desativado ou deixa de ser treinador, cada um dos seus membros recebe outro treinador sorteado (`redistribuirMembros()`); se não sobrar nenhum, fica sem treinador até haver um.
- Uma sessão de PT é criada como `PENDENTE`; o treinador confirma ou recusa, e só pode concluir sessões confirmadas que já começaram.
- Um utilizador tem sempre pelo menos um papel; um administrador não se retira a si próprio; um treinador com aulas, sessões, certificações, avaliações ou planos de treino não deixa de o ser.
- Só se editam aulas futuras. Com inscritos, a modalidade, a data e o horário ficam bloqueados e a lotação não pode ficar abaixo do número de inscritos. Cancelar uma aula cancela as inscrições ativas e liberta a sala e o treinador.
- Uma conta desativada não inicia sessão e, se já tinha sessão, perde-a no pedido seguinte. Ninguém desativa a própria conta, tem de sobrar um administrador ativo, e um treinador com aulas ou sessões futuras não pode ser desativado. Ao desativar um membro, cancelam-se as suas inscrições e sessões de PT futuras.
- Cada plano de treino pertence ao treinador que o criou: só esse treinador o vê, o edita e o atribui numa avaliação física, e só se o plano tiver pelo menos um exercício. Pode ser editado a qualquer momento, mas um plano já atribuído numa avaliação física não pode ficar sem exercícios.
- O nome e os papéis de quem tem sessão iniciada são relidos da base de dados em cada pedido (`atualizarSessao()`), por isso uma mudança de papéis vale logo, sem novo login.
- O calendário de marcação de PT só oferece blocos de 1 hora livres: usa as mesmas verificações de sobreposição do treinador e do membro que a marcação (`treinadorOcupado()` e `membroOcupado()`).
- Só se apaga uma sala que nunca teve aulas (as aulas antigas continuam a apontar para ela); também não pode ter equipamentos (têm de ser mudados de sala ou apagados primeiro).
- Não há duas modalidades com o mesmo nome; uma modalidade não se apaga, porque as aulas e as certificações antigas continuam a usá-la, e pela mesma razão o nome de uma modalidade com aulas ou certificações não pode mudar (só a descrição).
- Um treinador só altera o nível e a lotação das suas próprias aulas, e só antes de começarem; as regras de lotação são as mesmas da administração (`editarAula`). Só o administrador cancela aulas.

---

## Segurança

| Ameaça | Medida implementada |
|---|---|
| **SQL injection** | Todas as consultas com dados do utilizador usam *prepared statements* (`prepare()` + `execute()`). |
| **XSS** | Todo o conteúdo dinâmico é escapado com `htmlspecialchars()` antes de ser mostrado. |
| **CSRF** | É gerado um token aleatório por sessão (`bin2hex(random_bytes(32))`, como no exemplo de segurança das aulas), incluído em todos os formulários `POST` e comparado com o da sessão em todas as actions. |
| **Palavras-passe** | Guardadas com `password_hash()` (bcrypt) e verificadas com `password_verify()`. |
| **Sessões** | O id de sessão é regenerado após o login e após mudar a palavra-passe (`session_regenerate_id(true)`), para evitar o roubo de sessão (*session fixation*). |
| **Cookie de sessão** | Marcado como `HttpOnly` (`session_set_cookie_params`), para não poder ser lido por JavaScript num ataque XSS. |
| **Validação** | Os dados são validados no servidor, mesmo quando o HTML já os valida (`required`, `min`, `max` e os tipos `email`, `number`, `date`, `time`). |
| **Enumeração de contas** | O login devolve a mesma mensagem para email inexistente e para palavra-passe errada. |
| **Logout** | Feito por `POST` com token CSRF, e não por um link. |
| **Acesso à base de dados** | A pasta `database/` tem um `.htaccess` com `Require all denied`, para que o `biogym.db` e os scripts não possam ser descarregados nem executados pelo browser. O `init.php` recusa correr fora da linha de comandos. |
| **Upload de fotografia** | Como no exemplo das aulas: só JPEG, até 1 MB. O tipo é confirmado com `getimagesize()` (lê o conteúdo do ficheiro, não o nome nem o tipo declarado) e o ficheiro é guardado com `move_uploaded_file()` em `images/utilizadores/<id>.jpg`. O nome do ficheiro é sempre o `id` do utilizador, nunca o nome enviado, por isso não se pode escolher onde o ficheiro fica. |
| **Páginas privadas e permissões** | Cada página e cada action exige sessão e o papel certo (`requerPapel()` / `iniciarAction()`); sem permissão, redireciona com mensagem de erro. Esconder um botão não chega: a verificação é sempre feita no servidor. |

---

## Funcionalidades

### Implementadas

- [x] Ambiente Docker configurado e testado
- [x] Base de dados criada e povoada a partir dos scripts SQL
- [x] Ligação PDO com chaves estrangeiras ativas
- [x] Header, footer e mensagens de sucesso/erro comuns a todas as páginas
- [x] Registo de novos membros (com validação)
- [x] Login e logout com sessões
- [x] Menu que muda conforme o utilizador tenha ou não sessão iniciada
- [x] Dashboard com uma secção por papel (membro, treinador, administrador)
- [x] Resumo do membro: próximas aulas inscritas, sessões de PT agendadas e último peso registado
- [x] Listagem das próximas aulas (modalidade, nível, data, horário, sala, treinador e vagas disponíveis)
- [x] Pasta `database/` protegida contra acesso pelo browser
- [x] Inscrição e cancelamento de inscrição em aulas, com página «As minhas aulas»
- [x] Marcação e cancelamento de sessões de personal training (membro) e confirmação/recusa/conclusão (treinador)
- [x] Consulta das avaliações físicas e do plano de treino (membro)
- [x] Registo de avaliações físicas e gestão de planos de treino e exercícios (treinador)
- [x] Listagem das aulas do treinador com os membros inscritos
- [x] Registo de certificações (treinador) e validação/rejeição (administrador)
- [x] Gestão de utilizadores e papéis, aulas, salas e equipamentos (administrador)
- [x] Revisão do design: contrastes de cor conforme WCAG AA, botões, tabelas e estados reutilizáveis

- [x] Filtros na listagem de aulas (modalidade, nível, data, treinador)
- [x] Avaliação de aulas e treinadores (1 a 5 + comentário) na página «As minhas aulas»
- [x] Perfis dos treinadores, com avaliação média
- [x] Estado dos equipamentos para os membros
- [x] Edição do perfil, incluindo fotografia (todos os papéis)
- [x] Administração: editar e cancelar aulas, ativar/desativar contas
- [x] Planos de treino com dono (cada treinador só vê e edita os seus)
- [x] Paginação da lista de aulas (9 por página), mantendo os filtros escolhidos
- [x] Pesquisa de treinadores por nome, filtro por modalidade e ordenação por avaliação, com ligação para as aulas de cada treinador
- [x] Alteração da palavra-passe pelo próprio utilizador (exige a atual)
- [x] O formulário de registo mantém os dados escritos quando há um erro (exceto as palavras-passe)
- [x] Registo de presenças nas aulas pelo treinador; só os membros presentes podem avaliar a aula
- [x] Fotografia de perfil (ou as iniciais do nome) no cabeçalho, com ligação para o perfil
- [x] Página inicial pública e página de treinadores visível sem sessão
- [x] Calendário semanal de marcação de PT, com blocos de 1 hora e os horários ocupados do treinador e do membro já excluídos
- [x] Gestão de modalidades pelo administrador (criar e editar)
- [x] Edição das próprias aulas pelo treinador: botão «Editar» nas aulas futuras para alterar o nível e a lotação (a sala, a data, o horário e o cancelamento continuam a ser do administrador)
- [x] Confirmação antes de marcar uma presença (uma presença não pode ser retirada)
- [x] Marcação de avaliações físicas pelo membro num calendário semanal; o treinador confirma ou recusa e regista as medições a partir da marcação
- [x] Treinador (PT) atribuído a cada membro por sorteio no registo; as sessões de PT e as avaliações físicas são sempre com esse treinador
- [x] Planos de treino editáveis (dados do plano, editar e remover exercícios)
- [x] Administração com páginas de detalhe: lista de utilizadores com pesquisa (email ou telemóvel) e filtro por papel, e lista de aulas com «Ver» e botão «+ Nova aula»

---

## Histórico de desenvolvimento

### 1.ª entrega
- Descrição do tópico, diagrama UML e modelo relacional.
- Scripts SQL de criação (`create.sql`) e povoamento (`populate.sql`).

### Revisão dos dados de teste
- Corrigido o hash das palavras-passe, que correspondia a `password` e não a `password123`.
- Removido o papel dos nomes e emails dos utilizadores (ex.: "Carlos Silva (Treinador)" → "Carlos Silva"), já que os papéis são guardados nas tabelas próprias.
- Acrescentado um utilizador com dois papéis (Ana Rocha: treinadora e membro).
- Acrescentada a certificação de Spinning ao Carlos Silva, que dá a aula de Spinning.
- Corrigidas as inscrições, que apontavam para aulas que já não existiam (erro de chave estrangeira ao criar a base de dados).
- Acrescentadas aulas já decorridas com avaliações, inscrições em aulas futuras, uma inscrição cancelada e sessões de PT futuras, para testar todas as funcionalidades.
- Corrigida uma vírgula em falta na tabela `Certificacao` do `create.sql`.

### 2.ª entrega (em curso)
1. Configuração do Docker e teste de PHP + SQLite.
2. Estrutura de pastas e script `init.php` para criar a base de dados.
3. Ligação PDO (`connection.php`).
4. Templates comuns (header/footer) e CSS base.
5. Registo, login e logout com proteção CSRF.
6. Página inicial com as próximas aulas e informação completa (JOIN com `Modalidade`, `Sala` e `Utilizador`).
7. Página de aulas com vagas disponíveis (contando só inscrições ativas).
8. Dashboard por papel, com o resumo do membro. O `index.php` passa a redirecionar para o login ou para a dashboard.
9. Proteção da pasta `database/` (`.htaccess`) e do `init.php` (só linha de comandos).
10. Revisão da separação estrutura/apresentação: elementos semânticos em vez de `<div>`, texto em maiúsculas feito com CSS e não no HTML, CSS reorganizado com variáveis e sem regras duplicadas.
11. Inscrição e cancelamento de aulas, com regras de vagas e de horário.
12. Personal training (marcação, confirmação, conclusão), avaliações físicas, planos de treino e certificações.
13. Área de administração: utilizadores e papéis, aulas, salas, equipamentos e validação de certificações.
14. Revisão do design: tokens de cor com contraste mínimo WCAG AA (4.5:1), componentes comuns (botões, tabelas, estados) e dashboard sem cartões «Em desenvolvimento».
15. Simplificação da estrutura das páginas de membro, treinador e administrador (mais tarde reorganizadas numa página por secção, ver o ponto 26).
16. Funcionalidades que faltavam: filtros de aulas, avaliação de aulas, perfis de treinadores, estado dos equipamentos, perfil com fotografia.
17. Administração: editar e cancelar aulas (`cancelada` em `Aula`), ativar/desativar contas (`ativo` em `Utilizador`), papéis atualizados em cada pedido.
18. Código: planos de treino com dono (`idTreinador` em `PlanoTreino`), campos de formulário em `fieldset`/`p` em vez de `div`, cores soltas passadas para variáveis CSS.
19. Dados de teste com datas relativas (`date('now', '+3 days')`), para haver sempre aulas e sessões futuras.
20. Revisão final: paginação das aulas (`LIMIT`/`OFFSET`, com a condição dos filtros partilhada entre a contagem e a listagem), pesquisa de treinadores (`LIKE`), alteração da palavra-passe, registo que repõe os campos após um erro, resumo do membro sem aulas canceladas nem já começadas, leitura dos campos de login/registo com `post()` e remoção de código duplicado.
21. Resposta ao feedback da 1.ª entrega: `Aula.vagas` passou a `Aula.lotacao` (vagas disponíveis derivadas), presenças nas aulas (`Inscricao.presente`) como condição para avaliar, `PlanoTreino.objetivo` obrigatório, planos sem exercícios não podem ser atribuídos, todos os equipamentos numa sala (`Equipamento.idSala NOT NULL`). Ver [Alterações ao modelo desde a 1.ª entrega](#alterações-ao-modelo-desde-a-1ª-entrega).
22. Estilo unificado em todas as páginas (botões principais verdes, cores só em variáveis CSS) e fotografia no cabeçalho.
23. Marcação de PT num calendário semanal (só blocos livres), gestão de modalidades pelo administrador e cookie de sessão `HttpOnly`.
24. Revisão dos dados de teste: equipamentos só disponíveis ou em manutenção, 1 administrador, aulas num padrão semanal até quatro semanas.
25. `Certificacao` com `id` próprio (feedback da 1.ª entrega): várias certificações da mesma modalidade por treinador.
26. Organização como nas aulas: as áreas de treinador e de administração passaram a ter uma página por secção, com o HTML em templates, e `action_gestao.php` foi dividido num ficheiro por operação, cada um com `try/catch`. Um pedido de PT que chega à hora sem resposta passa para o histórico como «Sem resposta».
27. Revisão para usar só o que foi dado nas aulas: página inicial pública, treinadores visíveis sem sessão, avaliação de aulas numa página própria; CSS, HTML, SQL e PHP sem funcionalidades que não constam dos slides nem dos exemplos (por exemplo `box-shadow`, `<details>`, `GROUP_CONCAT`, `COALESCE`, transações e funções anónimas).
28. Horários de quem é treinador e membro ao mesmo tempo: a verificação de sobreposições passa a contar os dois papéis da mesma pessoa (uma aula em que está inscrita bloqueia esse horário para dar aulas ou PT, e vice-versa).
29. Funções de base de dados num ficheiro por entidade, como nos exemplos das aulas (`database/category.php`, `database/product.php`): `database/gestao.php` foi dividido em `horario.php`, `sessao_pt.php`, `plano.php`, `avaliacao.php`, `certificacao.php`, `sala.php` e `equipamento.php`, e as modalidades passaram de `aula.php` para `modalidade.php`.
30. Melhorias na administração: telemóvel na lista de utilizadores; equipamentos numa tabela simples (nome, sala, estado) com «Editar» (nome, estado e sala num só formulário) e «Apagar»; apagar salas sem aulas; horário de abertura do ginásio (07:00–22:00) para as aulas.
31. Planos de treino editáveis: o treinador muda os dados do plano (nome, objetivo, frequência, duração) e edita ou remove exercícios; um plano já atribuído numa avaliação física fica sempre com pelo menos um exercício.
32. Gestão de aulas do administrador dividida em «Próximas aulas» (da mais próxima para a mais distante) e «Aulas passadas» (da mais recente para a mais antiga); cada aula dura entre 30 minutos e 1 hora.
33. Utilizadores da administração mais simples: lista com nome, email, papéis e conta, pesquisa por email ou telemóvel (`LIKE`) e filtro por papel; cada utilizador tem uma página própria (`admin_utilizador.php`) com a fotografia, todos os dados (incluindo a biografia dos treinadores) e os botões para gerir papéis e conta.
34. Agendamento de avaliações físicas: `SessaoPT.tipo` (`'PT'` ou `'AVALIACAO'`) e `AvaliacaoFisica.idSessao`. O membro marca num calendário semanal, o treinador confirma ou recusa e, depois de a avaliação acontecer, regista as medições a partir da marcação (que fica concluída). Área do treinador reorganizada (marcações, formulário e histórico; planos com a edição no sítio certo) e palavra-passe do perfil só aparece quando a pessoa a quer alterar.
35. Confirmação de presença: «Marcar presente» pede confirmação («Confirmar presença» ou «Cancelar»), porque uma presença não pode ser retirada; a página volta ao cartão da aula (`#aula-ID`).
36. Avaliação de aulas de novo na própria linha do Histórico («Avaliar» abre o formulário nessa linha, com `?avaliar=ID`); o treinador deixa de ver o telemóvel dos inscritos; idade aceite no registo entre 16 e 100 anos.
37. Gestão de aulas do administrador como a de utilizadores: a lista mostra só modalidade, data, horário, treinador e estado, com «Ver» para a página da aula (`admin_aula.php`: dados, inscritos e ações), e o formulário só aparece com «+ Nova aula» (`?nova=1`), voltando preenchido quando há um erro.
38. `connection.php` simplificado: retirado o código que atualizava bases de dados antigas (`ALTER TABLE`, `PRAGMA table_info`), que não foi dado nas aulas; um `biogym.db` antigo recria-se com o passo 4.
39. Avaliação física separada do personal training, por conselho do professor: o agendamento passou da `SessaoPT` (que perdeu a coluna `tipo`) para a própria `AvaliacaoFisica` (`data`, `horaInicio`, `horaFim`, `estado`; deixa de existir `idSessao`). Funções próprias em `database/avaliacao.php` (`marcarAvaliacao`, `cancelarAvaliacaoMembro`, `atualizarAvaliacaoTreinador`, `registarAvaliacao`); o treinador regista as medições sempre a partir de uma marcação confirmada.
40. Retirado o que não foi dado nas aulas: o *responsive design* (`css/responsive.css`, as regras `@media` e o `<meta name="viewport">`) e os ícones em SVG (`templates/icones.php`, `drawIconePainel`, `drawIlustracaoAula` e o CSS associado). Sem fotografia, o avatar mostra as iniciais do nome.
41. Associação membro–treinador: cada membro tem um PT (`Membro.idTreinador`), sorteado no registo entre os treinadores ativos; as sessões de PT e as avaliações físicas são sempre com ele (deixa de se escolher o treinador nessas páginas). Membros redistribuídos quando o treinador é desativado ou perde o papel; a página do utilizador na administração mostra o PT de cada membro.
42. Revisão final de conformidade com os slides e os exemplos das aulas:
    - fotografia de perfil guardada numa pasta (`images/utilizadores/<id>.jpg`) com `move_uploaded_file()` e verificada com `getimagesize()`, como no exemplo de segurança das aulas, em vez de numa coluna `BLOB` (retirada a coluna `Utilizador.fotografia` e o `foto.php`);
    - nomes de tabelas sempre escritos no SQL (deixou de haver tabelas passadas por variável em `alterarPapel()` e `getPapeis()`);
    - contagens com `COUNT(*) AS total` e `$stmt->fetch()['total']`, como no `init.php` (retirada a função `primeiroValor()`);
    - listas «próximas» e «histórico» obtidas com duas consultas (`ORDER BY ... ASC` e `ORDER BY ... DESC`) em vez de `array_reverse()`; `list()` substituído por `$r = f(); $x = $r[0];`;
    - validação das medições sem passagem por referência; uma só ligação à base de dados em `atualizarSessao()`;
    - certificações dos treinadores numa lista (`ul`/`li`) e grelhas de aulas em `ul`/`li` com `article`, em vez de `blockquote` e `section` sem título; retirado o atributo `autocomplete` dos campos de palavra-passe.

---

## Notas

- As datas dos dados de teste são relativas ao dia em que o `biogym.db` é criado e vão até quatro semanas depois. Por isso, **não incluir o `biogym.db` no ZIP**: assim a base de dados é criada no dia em que o professor abrir o site, com datas atuais.
- Esta versão alterou o esquema (sem a coluna `Utilizador.fotografia`, marcação e `estado` em `AvaliacaoFisica`, que deixou de usar a `SessaoPT`, `Utilizador.ativo`, `Aula.cancelada`, `PlanoTreino.idTreinador`, `Aula.lotacao`, `Inscricao.presente`, `PlanoTreino.objetivo NOT NULL`, `Membro.idTreinador`): quem tiver um `biogym.db` antigo tem de o recriar com o passo 4.
- **Fotografias de perfil:** cada fotografia é o ficheiro `images/utilizadores/<id>.jpg`, em que `<id>` é o `id` do utilizador em `populate.sql` (treinadores, que aparecem na página pública: `2` Carlos Silva, `3` Ana Rocha, `6` Pedro Costa, `7` Sofia Ferreira, `8` Tiago Lopes, `9` Beatriz Nunes; outros: `1` Rui Almeida, `4` João Mendes, `5` Maria Santos, `13` Diogo Martins). Para um utilizador de teste já ter fotografia, basta copiar para lá uma imagem **JPEG** com esse nome; sem ficheiro, o avatar mostra as iniciais. A pasta `images/utilizadores/` tem de ter permissões de escrita dentro do container para o upload funcionar. As fotografias ficam acessíveis pelo endereço do ficheiro, como no exemplo das aulas.
- O código não usa as extensões `mbstring` nem `gd`, que podem não existir na imagem Docker.
- O código usa só o que foi dado nas aulas (slides de HTML, CSS, SQL, PHP e segurança, e os exemplos das aulas T e TP). As consultas SQL usam `JOIN`, `LEFT JOIN`, subconsultas em `FROM` e em `WHERE ... IN`, `GROUP BY` e funções de agregação.
- A imagem Docker usa **PHP 7.3**, por isso não são usadas funcionalidades de versões posteriores (`fn() =>`, `match`, `str_contains`, `?->`, argumentos com nome).
- **Antes da entrega final:**
  - testar o ZIP numa pasta nova, sem `biogym.db`, só com o `docker run`;
  - validar o HTML de cada página em [validator.w3.org](https://validator.w3.org/) e o CSS em [jigsaw.w3.org/css-validator](https://jigsaw.w3.org/css-validator/).
- Se aparecer o erro *"attempt to write a readonly database"*, a pasta `database/` (e não só o ficheiro `.db`) tem de ter permissões de escrita dentro do container.
