-- =====================================================================
-- BioGym — Script de criação da base de dados (SQLite)
-- =====================================================================

-- Ativar as chaves estrangeiras
PRAGMA foreign_keys = ON;

-- Remover tabelas pela ordem inversa das dependências
DROP TABLE IF EXISTS AvaliacaoFisica;
DROP TABLE IF EXISTS ItemPlano;
DROP TABLE IF EXISTS PlanoTreino;
DROP TABLE IF EXISTS Certificacao;
DROP TABLE IF EXISTS SessaoPT;
DROP TABLE IF EXISTS Inscricao;
DROP TABLE IF EXISTS Aula;
DROP TABLE IF EXISTS Equipamento;
DROP TABLE IF EXISTS Sala;
DROP TABLE IF EXISTS Modalidade;
DROP TABLE IF EXISTS Administrador;
DROP TABLE IF EXISTS Membro;
DROP TABLE IF EXISTS Treinador;
DROP TABLE IF EXISTS Utilizador;


CREATE TABLE Utilizador (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    telemovel TEXT NOT NULL,
    passwordHash TEXT NOT NULL,
    fotografia BLOB,
    dataRegisto TEXT NOT NULL,
    ativo INTEGER NOT NULL DEFAULT 1 CHECK (ativo IN (0, 1))
);

CREATE TABLE Membro (
    idUtilizador INTEGER PRIMARY KEY,
    dataNascimento TEXT NOT NULL,
    -- Treinador (PT) do membro, sorteado entre os treinadores ativos quando o membro é criado.
    -- As sessões de PT e as avaliações físicas do membro são sempre com este treinador.
    -- Fica a NULL se não houver nenhum treinador disponível (é sorteado mais tarde, ver garantirTreinador()).
    idTreinador INTEGER,
    FOREIGN KEY (idUtilizador) REFERENCES Utilizador(id),
    FOREIGN KEY (idTreinador) REFERENCES Treinador(idUtilizador)
);

CREATE TABLE Treinador (
    idUtilizador INTEGER PRIMARY KEY,
    biografia TEXT,
    FOREIGN KEY (idUtilizador) REFERENCES Utilizador(id)
);

CREATE TABLE Administrador (
    idUtilizador INTEGER PRIMARY KEY,
    FOREIGN KEY (idUtilizador) REFERENCES Utilizador(id)
);

CREATE TABLE Modalidade (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL UNIQUE,
    descricao TEXT
);

CREATE TABLE Sala (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL UNIQUE,
    capacidade INTEGER NOT NULL CHECK (capacidade > 0)
);

CREATE TABLE Equipamento (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    estado TEXT NOT NULL CHECK (estado IN ('DISPONIVEL', 'EM_MANUTENCAO')),
    -- Todo o equipamento está numa das salas do ginásio
    idSala INTEGER NOT NULL,
    FOREIGN KEY (idSala) REFERENCES Sala(id)
);

CREATE TABLE Aula (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    data TEXT NOT NULL,
    horaInicio TEXT NOT NULL,
    horaFim TEXT NOT NULL,
    nivel TEXT NOT NULL CHECK (nivel IN ('INICIANTE', 'INTERMEDIO', 'AVANCADO')),    
    -- Lotação máxima da aula (a regra lotacao <= Sala.capacidade é validada em validarAula(), database/aula.php).
    -- As vagas disponíveis são um atributo derivado: lotacao - COUNT(inscrições ATIVAS), calculado em sqlAulas().
    lotacao INTEGER NOT NULL CHECK (lotacao > 0),
    idModalidade INTEGER NOT NULL,
    idSala INTEGER NOT NULL,
    idTreinador INTEGER NOT NULL,
    cancelada INTEGER NOT NULL DEFAULT 0 CHECK (cancelada IN (0, 1)),
    CHECK (horaFim > horaInicio),
    FOREIGN KEY (idModalidade) REFERENCES Modalidade(id),
    FOREIGN KEY (idSala) REFERENCES Sala(id),
    FOREIGN KEY (idTreinador) REFERENCES Treinador(idUtilizador)
);

CREATE TABLE Inscricao (
    idMembro INTEGER NOT NULL,
    idAula INTEGER NOT NULL,
    dataInscricao  TEXT NOT NULL,
    estado TEXT NOT NULL CHECK (estado IN ('ATIVA', 'CANCELADA')),
    notaAula INTEGER CHECK (notaAula >= 1 AND notaAula <= 5),
    notaTreinador INTEGER CHECK (notaTreinador >= 1 AND notaTreinador <= 5),
    comentario TEXT,
    -- Presença registada pelo treinador: NULL = por registar, 1 = presente, 0 = faltou
    presente INTEGER CHECK (presente IN (0, 1)),
    -- Só quem esteve presente pode avaliar a aula e o treinador
    CHECK ((notaAula IS NULL AND notaTreinador IS NULL) OR presente = 1),
    PRIMARY KEY (idMembro, idAula),
    FOREIGN KEY (idMembro) REFERENCES Membro(idUtilizador),
    FOREIGN KEY (idAula) REFERENCES Aula(id)
);

CREATE TABLE SessaoPT (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    data TEXT NOT NULL,
    horaInicio TEXT NOT NULL,
    horaFim TEXT NOT NULL,
    estado TEXT NOT NULL CHECK (estado IN ('PENDENTE', 'CONFIRMADA', 'CANCELADA', 'CONCLUIDA')),
    idMembro INTEGER NOT NULL,
    idTreinador INTEGER NOT NULL,
    CHECK (horaFim > horaInicio),
    FOREIGN KEY (idMembro) REFERENCES Membro(idUtilizador),
    FOREIGN KEY (idTreinador) REFERENCES Treinador(idUtilizador)
);

CREATE TABLE Certificacao (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idTreinador INTEGER NOT NULL,
    idModalidade INTEGER NOT NULL,
    nome TEXT NOT NULL,
    entidadeEmissora TEXT NOT NULL,
    dataObtencao TEXT NOT NULL,
    validada INTEGER NOT NULL DEFAULT 0 CHECK (validada IN (0, 1)),
    dataValidacao TEXT,
    FOREIGN KEY (idTreinador) REFERENCES Treinador(idUtilizador),
    FOREIGN KEY (idModalidade) REFERENCES Modalidade(id)
);

CREATE TABLE PlanoTreino (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    objetivo TEXT NOT NULL,
    frequenciaSemanal INTEGER NOT NULL CHECK (frequenciaSemanal >= 1 AND frequenciaSemanal <= 7),
    duracaoSemanas INTEGER NOT NULL CHECK (duracaoSemanas > 0),
    idTreinador INTEGER NOT NULL,
    FOREIGN KEY (idTreinador) REFERENCES Treinador(idUtilizador)
);

-- Um plano cria-se vazio e os exercícios são adicionados a seguir, mas registarAvaliacao()
-- exige pelo menos 1 exercício antes de o atribuir a um membro (multiplicidade 1..*).
CREATE TABLE ItemPlano (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idPlanoTreino INTEGER NOT NULL,
    ordem  INTEGER NOT NULL CHECK (ordem > 0),
    exercicio TEXT NOT NULL,
    series INTEGER NOT NULL CHECK (series > 0),
    repeticoes INTEGER NOT NULL CHECK (repeticoes > 0),
    UNIQUE (idPlanoTreino, ordem),
    FOREIGN KEY (idPlanoTreino) REFERENCES PlanoTreino(id)
);

CREATE TABLE AvaliacaoFisica (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    -- Marcação: o membro escolhe o treinador, o dia e a hora; o treinador confirma ou recusa.
    -- Depois de a avaliação acontecer, o treinador regista as medições e ela fica REALIZADA.
    data TEXT NOT NULL,
    horaInicio TEXT NOT NULL,
    horaFim TEXT NOT NULL,
    estado TEXT NOT NULL CHECK (estado IN ('PENDENTE', 'CONFIRMADA', 'CANCELADA', 'REALIZADA')),
    -- Medições: só existem depois de a avaliação ser realizada (até lá ficam a NULL)
    peso REAL CHECK (peso > 0),
    altura REAL CHECK (altura > 0),
    percentagemGordura REAL CHECK (percentagemGordura >= 0 AND percentagemGordura <= 100),
    perimetroCintura REAL CHECK (perimetroCintura > 0),
    perimetroPeito REAL CHECK (perimetroPeito > 0),
    perimetroBraco REAL CHECK (perimetroBraco > 0),
    perimetroCoxa REAL CHECK (perimetroCoxa > 0),
    idMembro INTEGER NOT NULL,
    idTreinador INTEGER NOT NULL,
    idPlanoTreino INTEGER,
    CHECK (horaFim > horaInicio),
    -- Uma avaliação realizada tem sempre peso, altura e o plano de treino atribuído
    CHECK (estado <> 'REALIZADA' OR (peso IS NOT NULL AND altura IS NOT NULL AND idPlanoTreino IS NOT NULL)),
    FOREIGN KEY (idMembro) REFERENCES Membro(idUtilizador),
    FOREIGN KEY (idTreinador) REFERENCES Treinador(idUtilizador),
    FOREIGN KEY (idPlanoTreino) REFERENCES PlanoTreino(id)
);
