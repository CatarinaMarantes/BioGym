-- =====================================================================
-- Dados de Teste
-- =====================================================================
-- Palavra-passe de teste para todos os utilizadores: password123

-- Utilizadores
INSERT INTO Utilizador (id, nome, email, telemovel, passwordHash, fotografia, dataRegisto, ativo) VALUES
(1, 'Rui Almeida', 'admin@biogym.pt', '912345678', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-01-01', 1),
(2, 'Carlos Silva', 'carlos.silva@biogym.pt', '923456789', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-01-05', 1),
(3, 'Ana Rocha', 'ana.rocha@biogym.pt', '934567890', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-01-06', 1),
(4, 'João Mendes', 'joao.mendes@gmail.com', '965432109', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-01-10', 1),
(5, 'Maria Santos', 'maria.santos@gmail.com', '987654321', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-01-12', 1),
(6, 'Pedro Costa', 'pedro.costa@biogym.pt', '926112233', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-02-02', 1),
(7, 'Sofia Ferreira', 'sofia.ferreira@biogym.pt', '936223344', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-02-10', 1),
(8, 'Tiago Lopes', 'tiago.lopes@biogym.pt', '916334455', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-03-01', 1),
(9, 'Beatriz Nunes', 'beatriz.nunes@biogym.pt', '927445566', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-10-20', 1),
(10, 'Rita Oliveira', 'rita.oliveira@gmail.com', '961556677', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-03-15', 1),
(11, 'Miguel Antunes', 'miguel.antunes@gmail.com', '962667788', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-04-02', 1),
(12, 'Catarina Sousa', 'catarina.sousa@gmail.com', '913778899', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-04-18', 1),
(13, 'Diogo Martins', 'diogo.martins@hotmail.com', '914889900', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-05-05', 1),
(14, 'Leonor Pereira', 'leonor.pereira@gmail.com', '935990011', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-05-20', 1),
(15, 'Bruno Ribeiro', 'bruno.ribeiro@sapo.pt', '916001122', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-06-01', 1),
(16, 'Joana Teixeira', 'joana.teixeira@gmail.com', '937112233', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-06-14', 1),
(17, 'André Fernandes', 'andre.fernandes@gmail.com', '918223344', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-06-30', 0),
(18, 'Mariana Lopes', 'mariana.lopes@gmail.com', '919334455', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-07-12', 1),
(19, 'Ricardo Neves', 'ricardo.neves@outlook.pt', '965445566', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-08-03', 1),
(20, 'Patrícia Gomes', 'patricia.gomes@gmail.com', '966556677', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-08-25', 1),
(21, 'Hugo Correia', 'hugo.correia@gmail.com', '967667788', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-09-09', 1),
(22, 'Sara Moreira', 'sara.moreira@gmail.com', '968778899', '$2y$10$klWSoqUNUOk.KojlN7NXiezoIMHDHD4zV7tcK6EEnmyTy.cEXNAqG', NULL, '2026-10-01', 1);

-- Atribuição de Papéis (um utilizador pode ter vários)
INSERT INTO Administrador (idUtilizador) VALUES (1);
INSERT INTO Treinador (idUtilizador, biografia) VALUES
(2, 'Especialista em musculação e treino funcional, com 10 anos de experiência em ginásio.'),
(3, 'Instrutora de Yoga e Pilates. Acredita que a mobilidade é a base de qualquer treino.'),
(6, 'Treinador de treino funcional e boxe. Ex-atleta de competição.'),
(7, 'Instrutora de Pilates e Zumba. Aulas cheias de energia.'),
(8, 'Especialista em treino cardiovascular, Spinning e HIIT.'),
(9, 'Professora de Yoga recém-chegada ao BioGym.');
-- Cada membro tem o seu treinador (PT): na aplicação é sorteado no registo; aqui fica fixo
-- para os dados de teste serem sempre os mesmos. Todas as sessões de PT e avaliações físicas
-- de um membro são com o treinador dele. A Ana Rocha (3) é treinadora e membro: o PT dela é outro (Carlos).
INSERT INTO Membro (idUtilizador, dataNascimento, idTreinador) VALUES
(3, '1995-03-08', 2),
(4, '1998-04-15', 2),
(5, '2001-09-22', 8),
(10, '1993-07-30', 7),
(11, '1979-12-05', 2),
(12, '2000-02-14', 3),
(13, '1988-10-09', 6),
(14, '1997-05-27', 3),
(15, '1985-01-19', 8),
(16, '2002-08-11', 7),
(17, '1991-11-23', 6),
(18, '1994-06-02', 8),
(19, '1983-09-17', 3),
(20, '1976-04-04', 9),
(21, '1999-03-21', 6),
(22, '2004-12-12', 9);

-- Modalidades (Jump ainda não tem aulas nem treinadores)
INSERT INTO Modalidade (id, nome, descricao) VALUES
(1, 'Musculação', 'Treino de força e hipertrofia muscular.'),
(2, 'Yoga', 'Prática de flexibilidade, postura e controlo respiratório.'),
(3, 'Spinning', 'Treino cardiovascular de alta intensidade sobre bicicleta.'),
(4, 'Pilates', 'Fortalecimento do core, postura e controlo do movimento.'),
(5, 'Treino Funcional', 'Exercícios com o peso do corpo e movimentos do dia a dia.'),
(6, 'Zumba', 'Aula de dança aeróbica com ritmos latinos.'),
(7, 'Boxe', 'Técnica de boxe, trabalho de saco e condição física.'),
(8, 'HIIT', 'Treino intervalado de alta intensidade, curto e exigente.'),
(9, 'Jump', 'Treino aeróbico de alto gasto calórico sobre mini-trampolim.');

-- Salas
INSERT INTO Sala (id, nome, capacidade) VALUES
(1, 'Sala Principal de Musculação', 30),
(2, 'Estúdio de Pilates/Yoga', 15),
(3, 'Sala de Cycling', 20),
(4, 'Estúdio de Dança', 25),
(5, 'Box de Treino Funcional', 18),
(6, 'Sala de Combate', 12);

-- Equipamentos (todos estão numa sala)
INSERT INTO Equipamento (id, nome, estado, idSala) VALUES
(1, 'Leg Press 45º', 'EM_MANUTENCAO', 1),
(2, 'Leg Extension', 'DISPONIVEL', 1),
(3, 'Leg Curl Sentado', 'DISPONIVEL', 1),
(4, 'Multipower Smith Machine', 'EM_MANUTENCAO', 1),
(5, 'Polia Cruzada (Cable Crossover)', 'DISPONIVEL', 1),
(6, 'Peck Deck / Voador', 'DISPONIVEL', 1),
(7, 'Máquina de Remo Concept2', 'DISPONIVEL', 1),
(8, 'Passadeira Pro 500', 'DISPONIVEL', 1),
(9, 'Elíptica Cross 300', 'DISPONIVEL', 1),
(10, 'Reformer de Pilates', 'DISPONIVEL', 2),
(11, 'Cadillac de Pilates', 'EM_MANUTENCAO', 2),
(12, 'Bicicleta do Instrutor (Cycling)', 'DISPONIVEL', 3),
(13, 'Sistema de Som Principal', 'DISPONIVEL', 4),
(14, 'Trenó de Carga (Prowler)', 'DISPONIVEL', 5),
(15, 'Rack Olímpica de Agachamento', 'DISPONIVEL', 5),
(16, 'Saco de Boxe Pesado 180 cm', 'DISPONIVEL', 6),
(17, 'Bicicleta de Cycling 01', 'DISPONIVEL', 3),
(18, 'Bicicleta de Cycling 02', 'DISPONIVEL', 3),
(19, 'Bicicleta de Cycling 03', 'DISPONIVEL', 3),
(20, 'Bicicleta de Cycling 04', 'DISPONIVEL', 3),
(21, 'Bicicleta de Cycling 05', 'DISPONIVEL', 3),
(22, 'Bicicleta de Cycling 06', 'DISPONIVEL', 3),
(23, 'Bicicleta de Cycling 07', 'EM_MANUTENCAO', 3),
(24, 'Bicicleta de Cycling 08', 'DISPONIVEL', 3),
(25, 'Bicicleta de Cycling 09', 'DISPONIVEL', 3),
(26, 'Bicicleta de Cycling 10', 'DISPONIVEL', 3),
(27, 'Bicicleta de Cycling 11', 'DISPONIVEL', 3),
(28, 'Bicicleta de Cycling 12', 'DISPONIVEL', 3),
(29, 'Bicicleta de Cycling 13', 'DISPONIVEL', 3),
(30, 'Bicicleta de Cycling 14', 'DISPONIVEL', 3),
(31, 'Bicicleta de Cycling 15', 'DISPONIVEL', 3),
(32, 'Bicicleta de Cycling 16', 'DISPONIVEL', 3),
(33, 'Bicicleta de Cycling 17', 'DISPONIVEL', 3),
(34, 'Bicicleta de Cycling 18', 'DISPONIVEL', 3),
(35, 'Bicicleta de Cycling 19', 'DISPONIVEL', 3),
(36, 'Bicicleta de Cycling 20', 'DISPONIVEL', 3);


-- Certificações (as que têm validada = 0 aguardam validação do administrador)
INSERT INTO Certificacao (id, idTreinador, idModalidade, nome, entidadeEmissora, dataObtencao, validada, dataValidacao) VALUES
(1,  2, 1, 'Certificado de Treinador de Musculação Nível 2', 'IFBB Portugal', '2023-05-10', 1, '2023-05-15'),
(2,  2, 3, 'Instrutor de Indoor Cycling', 'Schwinn Fitness', '2024-02-12', 1, '2024-02-20'),
(3,  2, 5, 'Personal Trainer — Treino Funcional', 'NASM', '2022-09-01', 1, '2022-09-10'),
(4,  3, 2, 'Instrutor Certificado de Hatha Yoga', 'Yoga Alliance', '2022-11-20', 1, '2022-11-25'),
(5,  3, 4, 'Instrutor de Pilates Mat', 'Polestar Pilates', '2023-03-14', 1, '2023-03-20'),
(6,  6, 5, 'Functional Training Specialist', 'ACE', '2021-06-18', 1, '2021-06-25'),
(7,  6, 7, 'Treinador de Boxe Nível 1', 'Federação Portuguesa de Boxe', '2020-10-05', 1, '2020-10-12'),
(8,  6, 8, 'Instrutor de HIIT', 'Les Mills', '2026-10-30', 0, NULL),
(9,  7, 4, 'Instrutor de Pilates Clínico', 'Polestar Pilates', '2021-04-22', 1, '2021-05-01'),
(10, 7, 6, 'Zumba Basic 1', 'Zumba Fitness', '2022-01-15', 1, '2022-01-20'),
(11, 8, 3, 'Instrutor de Indoor Cycling', 'Schwinn Fitness', '2023-07-07', 1, '2023-07-12'),
(12, 8, 8, 'Instrutor de HIIT', 'Les Mills', '2024-03-03', 1, '2024-03-10'),
(13, 8, 1, 'Técnico de Exercício Físico', 'IPDJ', '2026-11-02', 0, NULL),
(14, 9, 2, 'Instrutora de Vinyasa Yoga', 'Yoga Alliance', '2026-09-28', 0, NULL);

-- Aulas
-- Padrão semanal (a cada 7 dias):
--   Dia A (09:00 Yoga / 18:30 Spinning)
--   Dia B (07:30 Treino Funcional / 19:00 Zumba)
--   Dia C (10:00 Musculação / 18:00 Pilates)
--   Dia D (18:30 HIIT / 20:00 Boxe)
--   Dia E (09:00 Yoga / 19:00 Spinning)
--   Dia F (10:00 Musculação / 18:00 Pilates)

-- Aulas 1 a 12 já decorreram (a 12 ainda tem presenças por registar).
-- Aulas 13 a 36 são futuras (até +28 dias).
-- A aula 20 está lotada (lotacao 4), a 24 tem 1 vaga livre (lotacao 6) e a 25 foi cancelada.
INSERT INTO Aula (id, data, horaInicio, horaFim, nivel, lotacao, idModalidade, idSala, idTreinador, cancelada) VALUES
(1,  date('now', '-14 days'), '09:00', '10:00', 'INICIANTE',  15, 2, 2, 3, 0),
(2,  date('now', '-14 days'), '18:30', '19:30', 'INTERMEDIO', 20, 3, 3, 2, 0),
(3,  date('now', '-13 days'), '07:30', '08:30', 'AVANCADO',   18, 5, 5, 6, 0),
(4,  date('now', '-13 days'), '19:00', '20:00', 'INICIANTE',  25, 6, 4, 7, 0),
(5,  date('now', '-12 days'), '10:00', '11:00', 'AVANCADO',   30, 1, 1, 2, 0),
(6,  date('now', '-12 days'), '18:00', '19:00', 'INTERMEDIO', 15, 4, 2, 7, 0),
(7,  date('now', '-7 days'),  '09:00', '10:00', 'INICIANTE',  15, 2, 2, 3, 0),
(8,  date('now', '-7 days'),  '18:30', '19:30', 'INTERMEDIO', 20, 3, 3, 8, 0),
(9,  date('now', '-5 days'),  '18:30', '19:15', 'AVANCADO',   20, 8, 3, 8, 0),
(10, date('now', '-5 days'),  '20:00', '21:00', 'INTERMEDIO', 12, 7, 6, 6, 0),
(11, date('now', '-3 days'),  '10:00', '11:00', 'INTERMEDIO', 30, 1, 1, 2, 0),
(12, date('now', '-2 days'),  '18:00', '19:00', 'INICIANTE',  15, 4, 2, 3, 0),
(13, date('now', '+1 days'),  '09:00', '10:00', 'INICIANTE',  15, 2, 2, 3, 0),
(14, date('now', '+1 days'),  '18:30', '19:30', 'INTERMEDIO', 20, 3, 3, 2, 0),
(15, date('now', '+2 days'),  '07:30', '08:30', 'INTERMEDIO', 18, 5, 5, 6, 0),
(16, date('now', '+2 days'),  '19:00', '20:00', 'INICIANTE',  25, 6, 4, 7, 0),
(17, date('now', '+3 days'),  '10:00', '11:00', 'AVANCADO',   30, 1, 1, 2, 0),
(18, date('now', '+3 days'),  '18:00', '19:00', 'INTERMEDIO', 15, 4, 2, 7, 0),
(19, date('now', '+4 days'),  '20:00', '21:00', 'INICIANTE',  12, 7, 6, 6, 0),
(20, date('now', '+4 days'),  '18:30', '19:15', 'AVANCADO',    4, 8, 3, 8, 0),
(21, date('now', '+8 days'),  '09:00', '10:00', 'INICIANTE',  15, 2, 2, 3, 0),
(22, date('now', '+8 days'),  '18:30', '19:30', 'INTERMEDIO', 20, 3, 3, 2, 0),
(23, date('now', '+9 days'),  '07:30', '08:30', 'AVANCADO',   18, 5, 5, 6, 0),
(24, date('now', '+9 days'),  '18:00', '19:00', 'AVANCADO',    6, 4, 2, 3, 0),
(25, date('now', '+10 days'), '19:00', '20:00', 'INICIANTE',  25, 6, 4, 7, 1),
(26, date('now', '+10 days'), '10:00', '11:00', 'INTERMEDIO', 30, 1, 1, 2, 0),
(27, date('now', '+11 days'), '20:00', '21:00', 'INTERMEDIO', 12, 7, 6, 6, 0),
(28, date('now', '+11 days'), '18:30', '19:15', 'INTERMEDIO', 20, 8, 3, 8, 0),
(29, date('now', '+15 days'), '09:00', '10:00', 'INICIANTE',  15, 2, 2, 3, 0),
(30, date('now', '+15 days'), '18:30', '19:30', 'INTERMEDIO', 20, 3, 3, 8, 0),
(31, date('now', '+17 days'), '10:00', '11:00', 'INICIANTE',  30, 1, 1, 2, 0),
(32, date('now', '+17 days'), '18:00', '19:00', 'INICIANTE',  15, 4, 2, 7, 0),
(33, date('now', '+22 days'), '09:00', '10:00', 'INTERMEDIO', 15, 2, 2, 3, 0),
(34, date('now', '+22 days'), '18:30', '19:30', 'AVANCADO',   20, 3, 3, 2, 0),
(35, date('now', '+24 days'), '10:00', '11:00', 'AVANCADO',   30, 1, 1, 2, 0),
(36, date('now', '+28 days'), '18:00', '19:00', 'INTERMEDIO', 15, 4, 2, 3, 0);

-- Inscrições em Aulas (com avaliações nas aulas já decorridas).
-- presente: 1 = esteve na aula, 0 = faltou, NULL = ainda não registado (aula 12 e aulas futuras).
-- Só quem esteve presente tem avaliação.
INSERT INTO Inscricao (idMembro, idAula, dataInscricao, estado, notaAula, notaTreinador, comentario, presente) VALUES
(4,  1,  datetime('now', '-18 days'), 'ATIVA', 5, 5, 'Excelente para quem está a começar.', 1),
(14, 1,  datetime('now', '-17 days'), 'ATIVA', 5, 5, 'A professora corrige a postura com muita atenção.', 1),
(10, 1,  datetime('now', '-16 days'), 'ATIVA', 4, 5, NULL, 1),
(20, 1,  datetime('now', '-16 days'), 'ATIVA', NULL, NULL, NULL, 0),
(12, 1,  datetime('now', '-19 days'), 'CANCELADA', NULL, NULL, NULL, NULL),
(5,  2,  datetime('now', '-17 days'), 'ATIVA', 4, 5, 'Muito intensa, adorei a música!', 1),
(18, 2,  datetime('now', '-16 days'), 'ATIVA', 3, 4, 'Boa aula, mas a sala estava um pouco quente.', 1),
(13, 2,  datetime('now', '-15 days'), 'ATIVA', 4, 4, NULL, 1),
(15, 2,  datetime('now', '-15 days'), 'ATIVA', NULL, NULL, NULL, 1),
(13, 3,  datetime('now', '-16 days'), 'ATIVA', 4, 5, 'Treino exigente e bem estruturado.', 1),
(21, 3,  datetime('now', '-15 days'), 'ATIVA', 5, 5, NULL, 1),
(16, 4,  datetime('now', '-16 days'), 'ATIVA', 5, 5, 'Divertidíssima, passou a hora a voar.', 1),
(12, 4,  datetime('now', '-15 days'), 'ATIVA', 5, 4, 'Ótima energia da professora.', 1),
(22, 4,  datetime('now', '-14 days'), 'ATIVA', 4, 5, NULL, 1),
(3,  4,  datetime('now', '-14 days'), 'ATIVA', 5, 5, NULL, 1),
(4,  5,  datetime('now', '-15 days'), 'ATIVA', 4, 5, 'Boas explicações sobre a técnica dos exercícios.', 1),
(11, 5,  datetime('now', '-15 days'), 'ATIVA', 3, 4, 'Gostei, mas éramos muitos para o espaço.', 1),
(15, 5,  datetime('now', '-14 days'), 'ATIVA', 4, 4, NULL, 1),
(19, 5,  datetime('now', '-13 days'), 'ATIVA', NULL, NULL, NULL, 0),
(10, 6,  datetime('now', '-15 days'), 'ATIVA', 5, 5, 'Senti o core a trabalhar como nunca.', 1),
(20, 6,  datetime('now', '-14 days'), 'ATIVA', 4, 5, 'Aula calma e muito bem orientada.', 1),
(14, 6,  datetime('now', '-13 days'), 'CANCELADA', NULL, NULL, NULL, NULL),
(14, 7,  datetime('now', '-10 days'), 'ATIVA', 5, 5, 'Saí da aula muito mais relaxada.', 1),
(11, 7,  datetime('now', '-9 days'),  'ATIVA', 4, 5, NULL, 1),
(22, 7,  datetime('now', '-9 days'),  'ATIVA', NULL, NULL, NULL, 1),
(5,  8,  datetime('now', '-9 days'),  'ATIVA', 4, 4, NULL, 1),
(15, 8,  datetime('now', '-8 days'),  'ATIVA', NULL, NULL, NULL, 0),
(18, 9,  datetime('now', '-8 days'),  'ATIVA', 5, 4, 'Curta mas dura. Voltarei!', 1),
(13, 9,  datetime('now', '-7 days'),  'ATIVA', 4, 4, NULL, 1),
(4,  9,  datetime('now', '-6 days'),  'ATIVA', NULL, NULL, NULL, 1),
(21, 10, datetime('now', '-8 days'),  'ATIVA', 5, 5, 'Aprendi muito sobre a técnica de base.', 1),
(19, 10, datetime('now', '-7 days'),  'ATIVA', 4, 4, NULL, 1),
(4,  11, datetime('now', '-5 days'),  'ATIVA', NULL, NULL, NULL, 1),
(11, 11, datetime('now', '-5 days'),  'ATIVA', NULL, NULL, NULL, 1),
(19, 11, datetime('now', '-4 days'),  'ATIVA', 4, 5, NULL, 1),
(10, 12, datetime('now', '-4 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(20, 12, datetime('now', '-3 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(16, 12, datetime('now', '-3 days'),  'ATIVA', 5, 5, NULL, 1),
(14, 13, datetime('now', '-2 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(22, 13, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(11, 13, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(5,  14, datetime('now', '-3 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(18, 14, datetime('now', '-2 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(15, 14, datetime('now', '-2 days'),  'CANCELADA', NULL, NULL, NULL, NULL),
(13, 15, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(21, 15, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(16, 16, datetime('now', '-2 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(12, 16, datetime('now', '-2 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(3,  16, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(4,  17, datetime('now', '-2 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(19, 17, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(10, 18, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(20, 18, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(21, 19, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(18, 20, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(13, 20, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(4,  20, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(5,  20, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(15, 20, datetime('now', '+0 days'),  'CANCELADA', NULL, NULL, NULL, NULL),
(14, 21, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(11, 22, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(15, 22, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(18, 23, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(10, 24, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(14, 24, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(20, 24, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(22, 24, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(12, 24, datetime('now', '-1 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(16, 25, datetime('now', '-1 days'),  'CANCELADA', NULL, NULL, NULL, NULL),
(12, 25, datetime('now', '-1 days'),  'CANCELADA', NULL, NULL, NULL, NULL),
(13, 26, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(21, 27, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(4,  31, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL),
(5,  34, datetime('now', '+0 days'),  'ATIVA', NULL, NULL, NULL, NULL);

-- Planos de Treino e Itens (cada plano pertence ao treinador que o criou)
INSERT INTO PlanoTreino (id, nome, objetivo, frequenciaSemanal, duracaoSemanas, idTreinador) VALUES
(1, 'Hipertrofia 3 Dias', 'Ganho de massa muscular', 3, 8, 2),
(2, 'Mobilidade e Postura', 'Flexibilidade e prevenção de lesões', 2, 6, 3),
(3, 'Força para Iniciantes', 'Aprender a técnica dos exercícios base', 2, 6, 2),
(4, 'Condicionamento Funcional', 'Resistência e perda de gordura', 3, 10, 6),
(5, 'Core e Estabilidade', 'Fortalecer o core e melhorar a postura', 2, 8, 7),
(6, 'Resistência Cardiovascular', 'Melhorar o VO2 máx. para corrida', 3, 12, 8),
(7, 'Perda de Peso', 'Défice calórico com treino misto', 4, 12, 8);

INSERT INTO ItemPlano (id, idPlanoTreino, ordem, exercicio, series, repeticoes) VALUES
(1, 1, 1, 'Supino Reto com Barra', 4, 10),
(2, 1, 2, 'Agachamento Livre', 4, 12),
(3, 1, 3, 'Remada Curvada', 4, 10),
(4, 1, 4, 'Peso Morto', 3, 8),
(5, 1, 5, 'Desenvolvimento com Halteres', 3, 12),
(6, 1, 6, 'Elevações', 3, 8),
(7, 2, 1, 'Saudação ao Sol', 3, 8),
(8, 2, 2, 'Gato-Vaca', 3, 10),
(9, 2, 3, 'Ponte de Glúteos', 3, 12),
(10, 2, 4, 'Alongamento dos Isquiotibiais', 2, 5),
(11, 3, 1, 'Agachamento com Halter', 3, 12),
(12, 3, 2, 'Supino com Halteres', 3, 12),
(13, 3, 3, 'Remada na Polia', 3, 12),
(14, 3, 4, 'Prancha (segundos)', 3, 30),
(15, 3, 5, 'Lunges', 3, 10),
(16, 4, 1, 'Burpees', 4, 12),
(17, 4, 2, 'Kettlebell Swing', 4, 15),
(18, 4, 3, 'Box Jumps', 3, 10),
(19, 4, 4, 'Corda Naval (segundos)', 4, 30),
(20, 4, 5, 'Flexões', 3, 15),
(21, 5, 1, 'Prancha Lateral (segundos)', 3, 30),
(22, 5, 2, 'Dead Bug', 3, 12),
(23, 5, 3, 'Bird Dog', 3, 10),
(24, 5, 4, 'Hundred', 2, 10),
(25, 6, 1, 'Intervalos na Passadeira (minutos)', 6, 2),
(26, 6, 2, 'Bicicleta em Ritmo Constante (minutos)', 1, 20),
(27, 6, 3, 'Saltos à Corda', 4, 50),
(28, 6, 4, 'Step-ups', 3, 15),
(29, 7, 1, 'Circuito de Peso Corporal', 4, 10),
(30, 7, 2, 'Remo (minutos)', 3, 5),
(31, 7, 3, 'Agachamento com Salto', 3, 12),
(32, 7, 4, 'Mountain Climbers', 4, 20),
(33, 7, 5, 'Elíptica (minutos)', 1, 25);

-- Avaliações físicas: as realizadas (várias por membro, para se ver a evolução) e, no fim, marcações ainda sem medições
INSERT INTO AvaliacaoFisica (id, data, horaInicio, horaFim, estado, peso, altura, percentagemGordura, perimetroCintura, perimetroPeito, perimetroBraco, perimetroCoxa, idMembro, idTreinador, idPlanoTreino) VALUES
(1, date('now', '-120 days'), '14:00', '15:00', 'REALIZADA', 78.2, 1.78, 19.0, 86.0, 97.0, 33.0, 57.0, 4, 2, 1),
(2, date('now', '-90 days'), '14:00', '15:00', 'REALIZADA', 77.0, 1.78, 17.8, 84.5, 98.0, 33.5, 57.0, 4, 2, 1),
(3, date('now', '-60 days'), '14:00', '15:00', 'REALIZADA', 75.5, 1.78, 16.5, 82.0, 98.0, 34.0, 56.0, 4, 2, 1),
(4, date('now', '-30 days'), '14:00', '15:00', 'REALIZADA', 75.9, 1.78, 15.4, 81.0, 99.5, 34.8, 57.5, 4, 2, 1),
(5, date('now', '-100 days'), '14:00', '15:00', 'REALIZADA', 61.0, 1.65, 24.5, 72.0, 88.0, 27.0, 54.0, 5, 8, 6),
(6, date('now', '-50 days'), '14:00', '15:00', 'REALIZADA', 59.8, 1.65, 23.1, 70.5, 87.5, 26.8, 53.0, 5, 8, 6),
(7, date('now', '-10 days'), '14:00', '15:00', 'REALIZADA', 59.1, 1.65, 22.0, 69.5, 87.0, 26.5, 52.5, 5, 8, 6),
(8, date('now', '-45 days'), '14:00', '15:00', 'REALIZADA', 64.3, 1.7, 27.0, 76.0, NULL, NULL, NULL, 10, 7, 5),
(9, date('now', '-5 days'), '14:00', '15:00', 'REALIZADA', 63.1, 1.7, 25.8, 74.0, NULL, NULL, NULL, 10, 7, 5),
(10, date('now', '-40 days'), '14:00', '15:00', 'REALIZADA', 82.4, 1.82, 21.5, 92.0, 101.0, 33.0, 58.0, 11, 2, 3),
(11, date('now', '-12 days'), '14:00', '15:00', 'REALIZADA', 81.0, 1.82, 20.4, 90.0, 101.5, 33.6, 58.0, 11, 2, 3),
(12, date('now', '-35 days'), '14:00', '15:00', 'REALIZADA', 90.2, 1.8, 26.0, 98.0, 106.0, 35.0, 62.0, 13, 6, 4),
(13, date('now', '-3 days'), '14:00', '15:00', 'REALIZADA', 87.9, 1.8, 24.6, 95.0, 105.0, 35.0, 61.0, 13, 6, 4),
(14, date('now', '-20 days'), '14:00', '15:00', 'REALIZADA', 55.0, 1.6, 21.0, NULL, NULL, NULL, NULL, 14, 3, 2),
(15, date('now', '-60 days'), '14:00', '15:00', 'REALIZADA', 98.5, 1.76, 30.2, 104.0, 110.0, 36.0, 64.0, 15, 8, 7),
(16, date('now', '-25 days'), '14:00', '15:00', 'REALIZADA', 95.1, 1.76, 28.7, 101.0, 108.0, 35.5, 63.0, 15, 8, 7),
(17, date('now', '-15 days'), '14:00', '15:00', 'REALIZADA', 58.4, 1.63, 23.5, 68.0, NULL, NULL, NULL, 16, 7, 5),
(18, date('now', '-30 days'), '14:00', '15:00', 'REALIZADA', 68.7, 1.72, NULL, NULL, NULL, NULL, NULL, 18, 8, 6),
-- Marcações ainda sem medições: a 19 já aconteceu e está por registar (testar como treinadora Ana Rocha)
(19, date('now', '-2 days'), '15:00', '16:00', 'CONFIRMADA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 12, 3, NULL),
(20, date('now', '+4 days'), '09:00', '10:00', 'CONFIRMADA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5,  8, NULL),
(21, date('now', '+5 days'), '15:00', '16:00', 'PENDENTE',   NULL, NULL, NULL, NULL, NULL, NULL, NULL, 4,  2, NULL),
(22, date('now', '+8 days'), '11:00', '12:00', 'PENDENTE',   NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 7, NULL);

-- Sessões de Personal Training (PT)
INSERT INTO SessaoPT (id, data, horaInicio, horaFim, estado, idMembro, idTreinador) VALUES
(1,  date('now', '-15 days'), '11:00', '12:00', 'CONCLUIDA',  4,  2),
(2,  date('now', '-8 days'),  '11:00', '12:00', 'CONCLUIDA',  4,  2),
(3,  date('now', '-10 days'), '17:00', '18:00', 'CONCLUIDA',  13, 6),
(4,  date('now', '-6 days'),  '17:00', '18:00', 'CONCLUIDA',  14, 3),
(5,  date('now', '-4 days'),  '12:00', '13:00', 'CANCELADA',  15, 8),
(6,  date('now', '-1 days'),  '10:00', '11:00', 'CONFIRMADA', 16, 7),
(7,  date('now', '+2 days'),  '11:00', '12:00', 'CONFIRMADA', 4,  2),
(8,  date('now', '+3 days'),  '17:00', '18:00', 'PENDENTE',   5,  8),
(9,  date('now', '+5 days'),  '18:00', '19:00', 'CONFIRMADA', 13, 6),
(10, date('now', '+6 days'),  '12:00', '13:00', 'PENDENTE',   10, 7),
(11, date('now', '+7 days'),  '10:00', '11:00', 'PENDENTE',   12, 3),
(12, date('now', '+9 days'),  '12:00', '13:00', 'CONFIRMADA', 11, 2),
(13, date('now', '+10 days'), '17:00', '18:00', 'PENDENTE',   19, 3),
(14, date('now', '+12 days'), '19:00', '20:00', 'CANCELADA',  21, 6);

