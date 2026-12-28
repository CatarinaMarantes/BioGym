# BioGym

Projeto de Engenharia de Sistemas de Informação, 2026/2027  
Mestrado em Bioengenharia, Engenharia Biomédica - Turma M.BIOM.EBM_1B

**Autoras**
- Catarina Marantes (up202602687)
- Cláudia Reis (up202609579)
- Jheniffer Guimarães (up202511696)

---

## 1. Descrição

O BioGym é o website de um ginásio. Os membros podem inscrever-se em aulas, marcam sessões de personal training (PT) e avaliações físicas com o seu treinador e seguem o seu plano de treino. Já os treinadores acompanham os membros e a administração gere as contas, as aulas e os espaços.

Cada utilizador pode ter mais do que um papel: ser membro, treinador e administrador.

Foi feito em HTML, CSS, PHP e SQLite, e corre em Docker.

---

## 2. Como correr

Abrir o Docker e executar este comando no terminal, trocando `<PASTA_DO_PROJETO>` pelo caminho da pasta onde está o `index.php` (por exemplo, `C:\html`):

```
docker run -d -p 9000:8080 -it --name=BioGym -v "<PASTA_DO_PROJETO>:/var/www/html" gfcg/vesica-php73:dev
```

Depois, abrir http://localhost:9000 no browser. A base de dados é criada sozinha na primeira visita, já com dados de teste.

Para voltar aos dados iniciais:

```
docker exec -u www-data BioGym php /var/www/html/sql/recriar.php
```

Só em Linux, se a página inicial não carregar, é preciso dar permissão de escrita ao servidor:

```
docker exec BioGym chown -R www-data:www-data /var/www/html/sql /var/www/html/images/utilizadores
```

---

## 3. Contas de teste

A palavra-passe de todas as contas é `password123`.

**Administrador:** `admin@biogym.pt`, para a gestão do ginásio e as certificações por validar.

**Treinador:** `carlos.silva@biogym.pt`, com aulas, sessões de PT, planos e avaliações físicas.

**Treinadora e membro:** `ana.rocha@biogym.pt`, com dois papéis na mesma conta e presenças por registar.

**Treinadora com PT por concluir:** `sofia.ferreira@biogym.pt`, com uma sessão que já passou e uma aula cancelada.

**Membro:** `joao.mendes@gmail.com`, com inscrições, aulas por avaliar, PT e evolução das medições.

**Conta desativada:** `andre.fernandes@gmail.com`, em que o login é recusado.

---

## 4. Funcionalidades por papel

**Visitante:** consulta as modalidades, as aulas (com filtros e paginação) e os treinadores (com pesquisa e ordenação), regista-se e inicia sessão.

**Membro:** inscreve-se em aulas, cancela inscrições e avalia as aulas a que esteve presente. Marca sessões de PT e avaliações físicas com o seu treinador. Consulta as suas medições, o plano de treino e o estado dos equipamentos. Edita o perfil, a fotografia e a palavra-passe.

**Treinador:** vê as suas aulas e os inscritos, altera o nível e a lotação, cancela aulas e regista presenças. Gere os pedidos de PT e de avaliação física e regista as medições. Cria planos de treino com exercícios e regista certificações.

**Administrador:** pesquisa utilizadores, ativa e desativa contas e atribui papéis. Gere aulas, modalidades, salas, equipamentos e certificações.

---

## 5. Estrutura do código

Na pasta principal há um ficheiro `.php` por página. O resto está dividido por pastas:

`actions/` recebe os formulários, valida, grava e redireciona.

`templates/` tem o HTML das páginas.

`database/` tem a ligação à base de dados e as consultas SQL.

`includes/` tem a configuração, a segurança e a validação dos dados.

`sql/` cria as tabelas e insere os dados iniciais.

`css/` e `images/` têm os estilos, os logótipos e as fotografias.

---

## 6. Segurança

**SQL injection:** são usados *prepared statements* em todas as consultas com dados do utilizador.

**XSS:** os dados são mostrados com `htmlspecialchars()`, através da função `e()`.

**CSRF:** há um token em todos os formulários, verificado em todas as actions.

**Palavras-passe:** são guardadas com `password_hash()`.

**Permissões:** cada página e cada action verifica no servidor a sessão e o papel.
