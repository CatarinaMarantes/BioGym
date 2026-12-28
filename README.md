# BioGym — Website de gestão de um ginásio

Projeto de **Engenharia de Sistemas de Informação (ESIN)**, 2026/2027
Mestrado em Bioengenharia — Engenharia Biomédica · Turma M.BIOM.EBM_1B

| Autoras | Email |
|---|---|
| Catarina Marantes | up202602687@up.pt |
| Cláudia Reis | up202609579@up.pt |
| Jheniffer Guimarães | up202511696@up.pt |

---

## 1. Em resumo

O BioGym é o website de um ginásio, feito em **HTML, CSS e PHP com SQLite (PDO)**, sem frameworks nem JavaScript. Tem três papéis, e a mesma pessoa pode ter mais do que um (por exemplo, treinadora e membro):

- **Membro:** inscreve-se em aulas, avalia as aulas a que foi, marca sessões de personal training (PT) e avaliações físicas com o seu treinador e consulta o plano de treino.
- **Treinador:** vê as suas aulas e regista presenças, gere sessões de PT e avaliações físicas, cria planos de treino e regista certificações.
- **Administrador:** gere utilizadores e papéis, aulas, modalidades, salas e equipamentos, e valida certificações.

Sem sessão iniciada vê-se a página inicial, as aulas e os treinadores.

---

## 2. Como correr

É preciso ter o Docker instalado e a correr. Na pasta do projeto (no Windows, fora do OneDrive, por exemplo `C:\html`):

```
docker run -d -p 9000:8080 -it --name=php -v <CAMINHO_DO_PROJETO>:/var/www/html gfcg/vesica-php73:dev
```

Em Linux, dar também permissão de escrita ao servidor (para a base de dados e as fotografias):

```
docker exec php chown -R www-data:www-data /var/www/html/sql /var/www/html/images/utilizadores
```

Depois, abrir **http://localhost:9000**.

A base de dados (`sql/biogym.db`) é criada automaticamente na primeira visita, a partir de `create.sql` e `populate.sql`. As datas dos dados de teste são relativas ao dia em que é criada, por isso há sempre aulas futuras.

Para repor a base de dados no estado inicial:
```
docker exec -u www-data php php /var/www/html/sql/recriar.php
```

---

## 3. Contas de teste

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

**Dados de teste:**
- **22 utilizadores**: 1 administrador, 6 treinadores e 16 membros (uma treinadora também é membro; um membro tem a conta desativada).
- **9 modalidades** (Jump ainda não tem aulas nem treinadores), **6 salas** e **36 equipamentos** (disponíveis ou em manutenção; a Sala de Cycling tem uma bicicleta por lugar). Todos os equipamentos estão numa sala.
- **36 aulas**: 12 já decorridas, com presenças e avaliações (a mais recente ainda tem presenças por registar, para testar como treinadora Ana Rocha), e 24 futuras, até quatro semanas depois da criação da base de dados. Uma está lotada, uma tem só uma vaga livre e uma foi cancelada.
- **74 inscrições** (ativas e canceladas), **14 sessões de PT** em todos os estados, **7 planos de treino** com 33 exercícios e **22 avaliações físicas** (18 concluídas, com medições, e 4 marcações pendentes ou confirmadas).
- Os dados respeitam as regras da aplicação: lotação dentro da capacidade da sala, só membros presentes têm avaliações, sem salas, treinadores ou membros com horários sobrepostos, treinadores só dão aulas de modalidades em que têm certificação validada e cada avaliação física usa um plano do treinador que a fez. Cada membro tem um treinador (PT) fixo, e todas as suas sessões de PT e avaliações físicas são com esse treinador.

---

## 4. Funcionalidades por papel

**Visitante (sem sessão)**
- Página inicial com as modalidades e os números do ginásio
- Aulas com filtros (modalidade, nível, data, treinador) e paginação
- Perfis dos treinadores, com pesquisa por nome, filtro por modalidade e ordenação por avaliação
- Registo e login

**Membro**
- Dashboard com o resumo: próximas aulas, sessões de PT, último peso e plano de treino
- Inscrição e cancelamento em aulas; histórico e avaliação (1 a 5 + comentário) das aulas a que esteve presente
- Personal training e avaliações físicas com o seu treinador, marcados escolhendo o dia e uma das horas livres
- Consulta das avaliações físicas (evolução das medições) e do plano de treino
- Estado dos equipamentos
- Perfil: dados, fotografia e palavra-passe

**Treinador**
- As suas aulas, com os inscritos; altera o nível e a lotação das próximas aulas e cancela-as com pelo menos 1 dia de antecedência
- Registo de presenças (presente / faltou) nas aulas já realizadas
- Confirma, recusa, cancela e conclui sessões de PT; confirma, recusa e cancela avaliações físicas e regista as medições
- Planos de treino com exercícios (criar, editar, remover)
- Registo de certificações (ficam por validar)

**Administrador**
- Utilizadores: pesquisa e filtros por papel e por conta (ativa ou desativada), ficha de cada utilizador, ativar/desativar conta, dar e tirar papéis
- Aulas: criar, editar e cancelar, com sala e treinador
- Modalidades (criar, editar, ativar e desativar), salas e equipamentos (criar, editar, apagar, estado e sala de cada equipamento)
- Validar ou rejeitar certificações e consultar as validadas

---

## 5. Estrutura do código

```
html/
├── *.php              Uma página por ecrã (index, aulas, treinadores, dashboard,
│                      membro_*, treinador_*, admin_*, perfil, login, registo)
├── actions/           Um ficheiro por operação (ex.: action_inscrever.php): recebe um
│                      formulário POST, valida, altera a base de dados e redireciona
├── templates/         header_tpl.php e footer_tpl.php (cabeçalho e rodapé), o HTML de
│                      cada página (*_tpl.php) e common.php (mensagens e pequenos componentes)
├── database/          init.php (ligação à base de dados) e todo o SQL, numa função por
│                      consulta, um ficheiro por entidade (aula.php, utilizador.php, ...)
├── sql/               create.sql, populate.sql, biogym.db e recriar.php (repor a base de dados)
├── includes/          config.php (definições), security.php (sessão, e(), token CSRF,
│                      mensagens e permissões) e validacao.php (leitura e validação dos dados)
├── css/               style.css (cores, texto, botões e paginação), layout.css (cabeçalho,
│                      rodapé, banner e cartões), forms.css (formulários) e tables.css (tabelas)
└── images/            Logótipos e fotografias de perfil (utilizadores/<id>.jpg)
```

Como cada pedido funciona:

1. A **página** (ex.: `aulas.php`) lê os dados com as funções de `database/`, dentro de um `try/catch`.
2. Inclui `templates/header_tpl.php`, o seu **template** com o HTML e `templates/footer_tpl.php`.
3. Os formulários enviam para uma **action**, que verifica o token CSRF e o papel, valida os dados, grava e redireciona de volta com uma mensagem de sucesso ou erro (padrão *Post/Redirect/Get*).

O HTML só tem estrutura (elementos semânticos, sem atributos `style`). Toda a aparência está nos 4 ficheiros da pasta `css/`, com as cores em variáveis no início do `style.css`.

---

## 6. Base de dados

14 tabelas:

| Grupo | Tabelas |
|---|---|
| Utilizadores e papéis | `Utilizador`, `Membro`, `Treinador`, `Administrador` |
| Espaços | `Sala`, `Equipamento` |
| Aulas | `Modalidade`, `Aula`, `Inscricao` |
| Treinadores | `Certificacao`, `SessaoPT` |
| Acompanhamento físico | `AvaliacaoFisica`, `PlanoTreino`, `ItemPlano` |

- Os papéis são uma generalização: `Membro`, `Treinador` e `Administrador` usam o `id` do `Utilizador` como chave primária e estrangeira.
- Cada membro tem um treinador (PT), `Membro.idTreinador`, sorteado no registo entre os treinadores ativos.
- As **vagas** de uma aula não são guardadas: são calculadas em cada consulta como `lotacao − inscrições ativas`.
- A `AvaliacaoFisica` guarda a marcação e o estado (`PENDENTE` → `CONFIRMADA` → `CONCLUIDA`, ou `CANCELADA`). As medições e o plano só são obrigatórios quando está concluída (`CHECK`).

### Alterações desde a 1.ª entrega (resposta ao feedback)

| Comentário | O que foi feito |
|---|---|
| `vagas` depende das inscrições e deve ser derivado; a aula deve ter uma lotação que não exceda `Sala.capacidade` | A coluna passou a chamar-se `Aula.lotacao` (número máximo de participantes, `CHECK (lotacao > 0)`). As **vagas disponíveis são um atributo derivado**, calculado em cada consulta como `lotacao − inscrições ATIVAS` (subconsulta em `FROM`, juntada com `LEFT JOIN`, em `sqlAulas()`, `database/aula.php`). Não é guardado, por isso nunca fica desatualizado e um cancelamento liberta a vaga sem código extra. A regra `lotacao ≤ Sala.capacidade` é verificada em PHP ao criar e editar aulas (`validarAula`) e ao reduzir a capacidade de uma sala (`editarSala`). |
| Não se sabe se o membro frequentou a aula, mas só quem frequentou pode avaliar | Novo atributo `Inscricao.presente` (`NULL` = por registar, `1` = presente, `0` = faltou). O treinador regista as presenças depois de a aula começar (`registarPresenca`). Só quem tem `presente = 1` pode avaliar, regra garantida em PHP (`avaliarAula`) e na base de dados por `CHECK ((notaAula IS NULL AND notaTreinador IS NULL) OR presente = 1)`. |
| O treinador de uma aula tem de estar certificado na modalidade; só certificações validadas? | Sim, só certificações com `validada = 1`. Verificado em PHP ao criar e editar aulas (`validarAula`); os perfis e a pesquisa de treinadores também só mostram modalidades validadas. |
| A `Certificacao` deveria ter identificador próprio, porque um treinador pode ter várias certificações da mesma modalidade | **Corrigido:** a `Certificacao` passou a ter `id` próprio (chave primária). Um treinador pode registar várias certificações da mesma modalidade e o administrador valida ou rejeita cada uma pelo seu `id`. |
| `PlanoTreino.objetivo` sem `NOT NULL` | Passou a `NOT NULL` e o campo é obrigatório no formulário. |
| `NOT NULL` em `AvaliacaoFisica.idPlanoTreino` e `ItemPlano.idPlanoTreino`; `UNIQUE(idPlanoTreino, ordem)` | `ItemPlano.idPlanoTreino NOT NULL` e o `UNIQUE` já estavam no `create.sql`. Como a `AvaliacaoFisica` passou a guardar também a marcação (que existe antes de haver medições), `idPlanoTreino` só pode ser `NULL` enquanto a avaliação não está concluída: uma avaliação `CONCLUIDA` tem sempre plano, peso e altura (`CHECK` na tabela e `registarAvaliacao` em PHP). |
| Um plano deve ter pelo menos um exercício (`1..*`) | O plano é criado primeiro e os exercícios acrescentados a seguir, por isso pode estar vazio enquanto é preparado. Só planos com pelo menos um exercício podem ser atribuídos numa avaliação física (`registarAvaliacao` e lista do formulário). |
| `frequenciaSemanal <= 7` não estava justificado | Regra do ginásio: um plano prevê no máximo um treino por dia, logo até 7 por semana. |
| Não é claro o que significa um equipamento sem sala | `Equipamento.idSala` passou a `NOT NULL`: todo o equipamento está numa das salas do ginásio. O administrador pode mudar um equipamento de sala. |
| A descrição não referia as funcionalidades mínimas (registo, login, perfil, pesquisa de aulas e treinadores, equipamentos, administração) | Todas estão implementadas; ver a secção [Funcionalidades por papel](#4-funcionalidades-por-papel). |

Além disso, `biografia` passou de `Utilizador` para `Treinador`, porque só os treinadores têm uma biografia visível no site, e foi acrescentada a associação entre `Membro` e `Treinador` (`Membro.idTreinador`, o PT de cada membro). A tabela `Treinador` tem também `emFuncoes`: quem deixa de ser treinador fica com `emFuncoes = 0` em vez de ser apagado, para se manter o histórico de aulas, sessões, avaliações, planos e certificações.

### Regras garantidas em PHP

O SQL usa `PRIMARY KEY`, `FOREIGN KEY`, `NOT NULL`, `UNIQUE` e `CHECK`. As regras que envolvem várias tabelas são verificadas no PHP, por exemplo:

- inscrições ativas ≤ lotação da aula ≤ capacidade da sala;
- sem sobreposições de horário para a mesma sala, treinador ou membro (`database/horario.php`);
- um treinador só dá aulas de modalidades em que tem certificação validada;
- só se avalia uma aula já terminada, a que se esteve presente, e só uma vez;
- só se inscreve ou cancela numa aula que ainda não começou;
- o registo só aceita idades entre 16 e 100 anos;
- tem de haver sempre um administrador ativo e cada utilizador tem pelo menos um papel;
- cada plano de treino só é visto e editado pelo treinador que o criou.

---

## 7. Segurança

As três proteções dadas nas aulas, mais as palavras-passe:

| Ameaça | Como está resolvido | Onde ver |
|---|---|---|
| **SQL injection** | Todas as consultas com dados do utilizador usam *prepared statements* (`prepare` com `?` + `execute`) | `database/*.php` |
| **XSS** | Tudo o que se mostra passa por `e()`, que chama `htmlspecialchars()` | `includes/security.php` |
| **CSRF** | Token aleatório por sessão, escondido em todos os formulários (`csrf_field()`) e confirmado em todas as actions (`verify_csrf()`), como no exemplo das aulas | `includes/security.php` |
| **Palavras-passe** | Guardadas com `password_hash()` e confirmadas com `password_verify()` | `database/utilizador.php`, `actions/action_login.php` |

Além disso, cada página e cada action verifica no servidor se há sessão e o papel certo (`requerPapel()`).

---

## 8. Notas

- Não incluir o `sql/biogym.db` no ZIP: é criado no primeiro acesso, com datas atuais.
- A imagem Docker usa PHP 7.3, por isso o código não usa funcionalidades de versões posteriores nem as extensões `mbstring` e `gd`.
- Para um utilizador de teste ter fotografia, basta pôr um JPEG em `images/utilizadores/<id>.jpg`. Sem fotografia, aparece a imagem por omissão (`images/utilizadores/semFoto.jpg`, um haltere).
- Se aparecer *"attempt to write a readonly database"*, ou a página inicial não carregar, a pasta `sql/` tem de ter permissões de escrita dentro do container: ver o comando `chown` na secção 2.
