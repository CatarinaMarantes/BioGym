<?php
function getUtilizadorPorEmail($db, $email) {
    $stmt = $db->prepare('SELECT * FROM Utilizador WHERE email = ?');
    $stmt->execute(array($email));
    return $stmt->fetch();
}

function getUtilizadorPorId($db, $id) {
    $stmt = $db->prepare('SELECT * FROM Utilizador WHERE id = ?');
    $stmt->execute(array($id));
    return $stmt->fetch();
}

function emailExiste($db, $email) {
    return getUtilizadorPorEmail($db, $email) !== false;
}

// Devolve os papéis do utilizador, por exemplo array('MEMBRO', 'TREINADOR')
function getPapeis($db, $idUtilizador) {
    $papeis = array();
    if (membroExiste($db, $idUtilizador)) $papeis[] = 'MEMBRO';
    if (treinadorExiste($db, $idUtilizador)) $papeis[] = 'TREINADOR';
    if (administradorExiste($db, $idUtilizador)) $papeis[] = 'ADMIN';
    return $papeis;
}

// Cria o utilizador e o respetivo membro. A palavra-passe é guardada com password_hash()
// O hash inclui um salt aleatório e não pode ser revertido.
function criarMembro($db, $nome, $email, $telemovel, $password, $dataNascimento) {
    $stmt = $db->prepare('INSERT INTO Utilizador (nome, email, telemovel, passwordHash, dataRegisto) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute(array($nome, $email, $telemovel, password_hash($password, PASSWORD_DEFAULT), date('Y-m-d')));
    $id = $db->lastInsertId(); // id do utilizador acabado de inserir

    // O membro fica logo com um treinador (PT) sorteado entre os treinadores ativos (ou NULL se não houver)
    $stmt = $db->prepare('INSERT INTO Membro (idUtilizador, dataNascimento, idTreinador) VALUES (?, ?, ?)');
    $stmt->execute(array($id, $dataNascimento, sortearTreinador($db, $id)));
    return $id;
}

// ---------------------------------------------------------------------
// Treinador (PT) de cada membro
// ---------------------------------------------------------------------

// Sorteia um treinador ativo para o membro e devolve o id dele, ou null se não houver nenhum.
// ORDER BY RANDOM() baralha as linhas e LIMIT 1 fica com a primeira.
// O próprio membro fica de fora (pode ser também treinador), tal como $excluirId:
// o treinador que está a sair, quando os seus membros são redistribuídos.
function sortearTreinador($db, $idMembro, $excluirId = 0) {
    $stmt = $db->prepare('
        SELECT Treinador.idUtilizador
        FROM Treinador
        JOIN Utilizador ON Treinador.idUtilizador = Utilizador.id
        WHERE Utilizador.ativo = 1 AND Utilizador.id NOT IN (?, ?)
        ORDER BY RANDOM()
        LIMIT 1
    ');
    $stmt->execute(array($idMembro, $excluirId));
    $treinador = $stmt->fetch();
    return $treinador ? $treinador['idUtilizador'] : null; // null se não houver treinadores
}

// O treinador atribuído ao membro (id e nome), se ainda for um treinador ativo; senão false.
function getTreinadorDoMembro($db, $idMembro) {
    $stmt = $db->prepare('
        SELECT Utilizador.id, Utilizador.nome
        FROM Membro
        JOIN Treinador ON Membro.idTreinador = Treinador.idUtilizador
        JOIN Utilizador ON Treinador.idUtilizador = Utilizador.id
        WHERE Membro.idUtilizador = ? AND Utilizador.ativo = 1
    ');
    $stmt->execute(array($idMembro));
    return $stmt->fetch();
}

// Garante que o membro tem um treinador ativo e devolve-o (id e nome), ou false se não houver
// nenhum treinador no ginásio. Serve para o caso de o membro se ter registado quando ainda não
// havia treinadores: o sorteio repete-se quando ele abre as páginas de PT ou de avaliações.
function garantirTreinador($db, $idMembro) {
    $treinador = getTreinadorDoMembro($db, $idMembro);
    if ($treinador) return $treinador;

    $stmt = $db->prepare('UPDATE Membro SET idTreinador = ? WHERE idUtilizador = ?');
    $stmt->execute(array(sortearTreinador($db, $idMembro), $idMembro));
    return getTreinadorDoMembro($db, $idMembro);
}

// Quando um treinador deixa de o ser ou a conta é desativada, cada um dos seus membros
// recebe outro treinador sorteado (ou NULL, se não sobrar nenhum).
function redistribuirMembros($db, $idTreinador) {
    $stmt = $db->prepare('SELECT idUtilizador FROM Membro WHERE idTreinador = ?');
    $stmt->execute(array($idTreinador));
    $update = $db->prepare('UPDATE Membro SET idTreinador = ? WHERE idUtilizador = ?');
    foreach ($stmt->fetchAll() as $m) {
        $novo = sortearTreinador($db, $m['idUtilizador'], $idTreinador); // cada membro tem o seu sorteio
        $update->execute(array($novo, $m['idUtilizador']));
    }
}

function treinadorExiste($db, $idUtilizador) {
    $stmt = $db->prepare('SELECT 1 FROM Treinador WHERE idUtilizador = ?');
    $stmt->execute(array($idUtilizador));
    return $stmt->fetch() !== false;
}

function administradorExiste($db, $idUtilizador) {
    $stmt = $db->prepare('SELECT 1 FROM Administrador WHERE idUtilizador = ?');
    $stmt->execute(array($idUtilizador));
    return $stmt->fetch() !== false;
}

function membroExiste($db, $idUtilizador) {
    $stmt = $db->prepare('SELECT 1 FROM Membro WHERE idUtilizador = ?');
    $stmt->execute(array($idUtilizador));
    return $stmt->fetch() !== false;
}

// Treinadores, com as modalidades em que têm certificação validada.
// $excluirId permite deixar de fora o próprio utilizador (que pode ser treinador e membro).
function getTreinadores($db, $excluirId = 0) {
    $stmt = $db->prepare('
        SELECT Utilizador.id, Utilizador.nome
        FROM Treinador
        JOIN Utilizador ON Treinador.idUtilizador = Utilizador.id
        WHERE Utilizador.id <> ? AND Utilizador.ativo = 1
        ORDER BY Utilizador.nome
    ');
    $stmt->execute(array($excluirId));
    $treinadores = $stmt->fetchAll();

    foreach ($treinadores as $i => $t) {
        $treinadores[$i]['modalidades'] = getModalidadesValidadas($db, $t['id']);
    }
    return $treinadores;
}

// Nomes das modalidades em que o treinador tem certificação validada, separados por vírgulas
// (ex.: 'Pilates, Yoga'), ou '' se não tiver nenhuma
function getModalidadesValidadas($db, $idTreinador) {
    $stmt = $db->prepare('
        SELECT DISTINCT Modalidade.nome
        FROM Certificacao
        JOIN Modalidade ON Certificacao.idModalidade = Modalidade.id
        WHERE Certificacao.idTreinador = ? AND Certificacao.validada = 1
        ORDER BY Modalidade.nome
    ');
    $stmt->execute(array($idTreinador));
    $nomes = array();
    foreach ($stmt->fetchAll() as $linha) {
        $nomes[] = $linha['nome'];
    }
    return implode(', ', $nomes);
}

function getMembros($db, $excluirId = 0) {
    $stmt = $db->prepare('
        SELECT Utilizador.id, Utilizador.nome, Utilizador.email
        FROM Membro
        JOIN Utilizador ON Membro.idUtilizador = Utilizador.id
        WHERE Utilizador.id <> ? AND Utilizador.ativo = 1
        ORDER BY Utilizador.nome
    ');
    $stmt->execute(array($excluirId));
    return $stmt->fetchAll();
}

// ---------------------------------------------------------------------
// Administração de utilizadores
// ---------------------------------------------------------------------

// Consulta base dos utilizadores com os seus papéis (1 = tem o papel, 0 = não tem).
// LEFT JOIN: quem não é treinador também aparece, com Treinador.idUtilizador a NULL.
function sqlUtilizadoresComPapeis() {
    return '
        SELECT
            Utilizador.id,
            Utilizador.nome,
            Utilizador.email,
            Utilizador.telemovel,
            Utilizador.dataRegisto,
            Utilizador.ativo,
            Membro.dataNascimento,
            Treinador.biografia,
            Membro.idUtilizador IS NOT NULL AS membro,
            Treinador.idUtilizador IS NOT NULL AS treinador,
            Administrador.idUtilizador IS NOT NULL AS admin
        FROM Utilizador
        LEFT JOIN Membro ON Membro.idUtilizador = Utilizador.id
        LEFT JOIN Treinador ON Treinador.idUtilizador = Utilizador.id
        LEFT JOIN Administrador ON Administrador.idUtilizador = Utilizador.id
    ';
}

// Lista da administração. $pesquisa: parte do email ou do telemóvel (LIKE; vazia = todos,
// porque '%%' corresponde a qualquer texto); $papel: MEMBRO, TREINADOR, ADMIN ou '' (todos).
function getUtilizadoresComPapeis($db, $pesquisa = '', $papel = '') {
    $sql = sqlUtilizadoresComPapeis() . ' WHERE (Utilizador.email LIKE ? OR Utilizador.telemovel LIKE ?)';
    $params = array('%' . $pesquisa . '%', '%' . $pesquisa . '%');

    if ($papel === 'MEMBRO') $sql .= ' AND Membro.idUtilizador IS NOT NULL';
    if ($papel === 'TREINADOR') $sql .= ' AND Treinador.idUtilizador IS NOT NULL';
    if ($papel === 'ADMIN') $sql .= ' AND Administrador.idUtilizador IS NOT NULL';

    $stmt = $db->prepare($sql . ' ORDER BY Utilizador.nome');
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Um utilizador com todos os dados (para a página de detalhe da administração)
function getUtilizadorComPapeis($db, $id) {
    $stmt = $db->prepare(sqlUtilizadoresComPapeis() . ' WHERE Utilizador.id = ?');
    $stmt->execute(array($id));
    return $stmt->fetch();
}

// Dá ou retira o papel de treinador/administrador. Devolve null se correu bem ou o texto do erro.
// Regras: todo o utilizador tem pelo menos um papel; um administrador não se retira a si próprio;
// um treinador com aulas, sessões, certificações, avaliações ou planos não pode deixar de o ser.
function alterarPapel($db, $idAlvo, $papel, $adicionar, $idAtual) {
    if ($papel !== 'TREINADOR' && $papel !== 'ADMIN') return 'Papel inválido.';
    if (!getUtilizadorPorId($db, $idAlvo)) return 'O utilizador não existe.';

    $papeisAtuais = getPapeis($db, $idAlvo);
    $jaTem = in_array($papel, $papeisAtuais);

    if ($adicionar) {
        if ($jaTem) return 'O utilizador já tem esse papel.';
        if ($papel === 'TREINADOR') {
            $stmt = $db->prepare('INSERT INTO Treinador (idUtilizador) VALUES (?)');
        } else {
            $stmt = $db->prepare('INSERT INTO Administrador (idUtilizador) VALUES (?)');
        }
        $stmt->execute(array($idAlvo));
        return null;
    }

    if (!$jaTem) return 'O utilizador não tem esse papel.';
    if (count($papeisAtuais) < 2) return 'Cada utilizador tem de ter pelo menos um papel.';

    if ($papel === 'ADMIN') {
        if ((int) $idAlvo === (int) $idAtual) return 'Não pode retirar o seu próprio papel de administrador.';
        $stmt = $db->prepare('DELETE FROM Administrador WHERE idUtilizador = ?');
        $stmt->execute(array($idAlvo));
        return null;
    }

    // Retirar o papel de treinador: só se não tiver nada associado.
    // UNION junta as cinco consultas: se alguma devolver uma linha, o treinador ainda tem registos.
    $stmt = $db->prepare('
        SELECT 1 FROM Aula WHERE idTreinador = ?
        UNION
        SELECT 1 FROM SessaoPT WHERE idTreinador = ?
        UNION
        SELECT 1 FROM Certificacao WHERE idTreinador = ?
        UNION
        SELECT 1 FROM AvaliacaoFisica WHERE idTreinador = ?
        UNION
        SELECT 1 FROM PlanoTreino WHERE idTreinador = ?
    ');
    $stmt->execute(array($idAlvo, $idAlvo, $idAlvo, $idAlvo, $idAlvo));
    if ($stmt->fetch()) {
        return 'O treinador ainda tem aulas, sessões de personal training, certificações, avaliações físicas ou planos de treino, por isso não pode deixar de o ser.';
    }

    // Os membros que tinham este treinador recebem outro (tem de ser antes do DELETE,
    // por causa da chave estrangeira Membro.idTreinador)
    redistribuirMembros($db, $idAlvo);

    $stmt = $db->prepare('DELETE FROM Treinador WHERE idUtilizador = ?');
    $stmt->execute(array($idAlvo));
    return null;
}

// Ativa ou desativa uma conta. Devolve null se correu bem ou o texto do erro.
// Uma conta desativada não consegue iniciar sessão. Regras:
// - ninguém desativa a própria conta, e tem de sobrar um administrador ativo;
// - um treinador com aulas ou sessões futuras não pode ser desativado;
// - ao desativar um membro, cancelam-se as suas inscrições e sessões futuras;
// - ao desativar um treinador, os seus membros recebem outro treinador (redistribuirMembros).
function alterarEstadoConta($db, $idAlvo, $ativar, $idAtual) {
    $alvo = getUtilizadorPorId($db, $idAlvo);
    if (!$alvo) return 'O utilizador não existe.';

    if ($ativar) {
        if ($alvo['ativo']) return 'A conta já está ativa.';
        $stmt = $db->prepare('UPDATE Utilizador SET ativo = 1 WHERE id = ?');
        $stmt->execute(array($idAlvo));
        return null;
    }

    if (!$alvo['ativo']) return 'A conta já está desativada.';
    if ((int) $idAlvo === (int) $idAtual) return 'Não pode desativar a sua própria conta.';

    $papeis = getPapeis($db, $idAlvo);
    $hoje = date('Y-m-d');
    $agora = date('H:i');

    if (in_array('ADMIN', $papeis)) {
        $stmt = $db->prepare('SELECT COUNT(*) AS total FROM Administrador JOIN Utilizador ON Administrador.idUtilizador = Utilizador.id WHERE Utilizador.ativo = 1');
        $stmt->execute();
        if ($stmt->fetch()['total'] < 2) return 'Tem de existir pelo menos um administrador ativo.';
    }

    if (in_array('TREINADOR', $papeis)) {
        $stmt = $db->prepare('SELECT COUNT(*) AS total FROM Aula WHERE idTreinador = ? AND cancelada = 0 AND (data > ? OR (data = ? AND horaInicio > ?))');
        $stmt->execute(array($idAlvo, $hoje, $hoje, $agora));
        $aulas = $stmt->fetch()['total'];

        $stmt = $db->prepare("SELECT COUNT(*) AS total FROM SessaoPT WHERE idTreinador = ? AND estado IN ('PENDENTE', 'CONFIRMADA') AND (data > ? OR (data = ? AND horaInicio > ?))");
        $stmt->execute(array($idAlvo, $hoje, $hoje, $agora));
        $sessoes = $stmt->fetch()['total'];

        $stmt = $db->prepare("SELECT COUNT(*) AS total FROM AvaliacaoFisica WHERE idTreinador = ? AND estado IN ('PENDENTE', 'CONFIRMADA') AND (data > ? OR (data = ? AND horaInicio > ?))");
        $stmt->execute(array($idAlvo, $hoje, $hoje, $agora));
        $avaliacoes = $stmt->fetch()['total'];

        if ($aulas > 0 || $sessoes > 0 || $avaliacoes > 0) {
            return 'O treinador tem aulas, sessões de PT ou avaliações físicas futuras. Cancele-as antes de desativar a conta.';
        }
    }

    if (in_array('MEMBRO', $papeis)) {
        $stmt = $db->prepare("
            UPDATE Inscricao SET estado = 'CANCELADA'
            WHERE idMembro = ? AND estado = 'ATIVA'
              AND idAula IN (SELECT id FROM Aula WHERE data > ? OR (data = ? AND horaInicio > ?))
        ");
        $stmt->execute(array($idAlvo, $hoje, $hoje, $agora));

        $stmt = $db->prepare("
            UPDATE SessaoPT SET estado = 'CANCELADA'
            WHERE idMembro = ? AND estado IN ('PENDENTE', 'CONFIRMADA')
              AND (data > ? OR (data = ? AND horaInicio > ?))
        ");
        $stmt->execute(array($idAlvo, $hoje, $hoje, $agora));

        $stmt = $db->prepare("
            UPDATE AvaliacaoFisica SET estado = 'CANCELADA'
            WHERE idMembro = ? AND estado IN ('PENDENTE', 'CONFIRMADA')
              AND (data > ? OR (data = ? AND horaInicio > ?))
        ");
        $stmt->execute(array($idAlvo, $hoje, $hoje, $agora));
    }

    $stmt = $db->prepare('UPDATE Utilizador SET ativo = 0 WHERE id = ?');
    $stmt->execute(array($idAlvo));

    // Os membros deste treinador passam para outro treinador ativo
    if (in_array('TREINADOR', $papeis)) redistribuirMembros($db, $idAlvo);
    return null;
}

// ---------------------------------------------------------------------
// Perfil e fotografia
// ---------------------------------------------------------------------

// Atualiza o nome e o telemóvel do perfil
function atualizarPerfil($db, $idUtilizador, $nome, $telemovel) {
    $stmt = $db->prepare('UPDATE Utilizador SET nome = ?, telemovel = ? WHERE id = ?');
    $stmt->execute(array($nome, $telemovel, $idUtilizador));
}

// Biografia de um treinador (só os treinadores têm biografia)
function getBiografia($db, $idTreinador) {
    $stmt = $db->prepare('SELECT biografia FROM Treinador WHERE idUtilizador = ?');
    $stmt->execute(array($idTreinador));
    $treinador = $stmt->fetch();
    return $treinador ? $treinador['biografia'] : null;
}

function atualizarBiografia($db, $idTreinador, $biografia) {
    $stmt = $db->prepare('UPDATE Treinador SET biografia = ? WHERE idUtilizador = ?');
    $stmt->execute(array($biografia === '' ? null : $biografia, $idTreinador));
}

// ---------------------------------------------------------------------
// Fotografia de perfil (como no exemplo das aulas: saveProfilePic em database/users.php)
// A fotografia não fica na base de dados: é um ficheiro JPEG na pasta images/utilizadores,
// com o id do utilizador como nome (ex.: images/utilizadores/4.jpg).
// ---------------------------------------------------------------------

// Caminho da fotografia, relativo à raiz do site (serve para o src do <img>)
function caminhoFotografia($idUtilizador) {
    return 'images/utilizadores/' . (int) $idUtilizador . '.jpg';
}

// true se o utilizador tem fotografia (se o ficheiro existe)
function temFotografia($idUtilizador) {
    return file_exists(__DIR__ . '/../' . caminhoFotografia($idUtilizador));
}

// Verifica a fotografia enviada no campo 'fotografia' do formulário.
// Devolve null se estiver tudo bem (ou se não foi enviada nenhuma) ou o texto do erro.
// getimagesize() lê o próprio ficheiro: não se confia no nome nem no tipo que o browser diz.
// O @ esconde o aviso do PHP quando o ficheiro não é uma imagem (nesse caso devolve false).
function verificarFotografia() {
    if (!isset($_FILES['fotografia']) || $_FILES['fotografia']['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // a fotografia é opcional
    }
    if ($_FILES['fotografia']['error'] !== UPLOAD_ERR_OK) return 'Não foi possível carregar a fotografia.';
    if ($_FILES['fotografia']['size'] > 1000000) return 'A fotografia não pode ter mais de 1 MB.';

    $info = @getimagesize($_FILES['fotografia']['tmp_name']);
    if ($info === false || $info[2] !== IMAGETYPE_JPEG) return 'A fotografia tem de ser uma imagem JPEG (.jpg).';
    return null;
}

// Guarda a fotografia enviada (já verificada) na pasta images/utilizadores.
// Devolve true se foi guardada, false se não foi enviada nenhuma.
function guardarFotografia($idUtilizador) {
    if (!isset($_FILES['fotografia']) || $_FILES['fotografia']['error'] !== UPLOAD_ERR_OK) return false;

    $pasta = __DIR__ . '/../images/utilizadores';
    if (!is_dir($pasta)) mkdir($pasta, 0755, true);

    // move_uploaded_file só aceita ficheiros enviados por um formulário (HTTP POST)
    return move_uploaded_file($_FILES['fotografia']['tmp_name'], __DIR__ . '/../' . caminhoFotografia($idUtilizador));
}

// Apaga a fotografia do utilizador (unlink apaga um ficheiro)
function removerFotografia($idUtilizador) {
    if (temFotografia($idUtilizador)) unlink(__DIR__ . '/../' . caminhoFotografia($idUtilizador));
}

// Perfis dos treinadores ativos, com as modalidades validadas e a avaliação média.
// $pesquisa: parte do nome (opcional). $idModalidade: só quem tem certificação
// validada nessa modalidade (0 = todas). $ordem: 'nome' ou 'avaliacao'.
function getPerfisTreinadores($db, $pesquisa = '', $idModalidade = 0, $ordem = 'nome') {
    // A subconsulta Notas calcula, para cada treinador, a média e o número de notas das suas aulas.
    // LEFT JOIN: um treinador sem notas também aparece (com mediaNota e totalNotas a NULL).
    $sql = '
        SELECT Utilizador.id, Utilizador.nome, Treinador.biografia,
                  Notas.mediaNota, Notas.totalNotas
        FROM Treinador
        JOIN Utilizador ON Treinador.idUtilizador = Utilizador.id
        LEFT JOIN (
            SELECT Aula.idTreinador, AVG(Inscricao.notaTreinador) AS mediaNota, COUNT(Inscricao.notaTreinador) AS totalNotas
            FROM Inscricao JOIN Aula ON Inscricao.idAula = Aula.id
            GROUP BY Aula.idTreinador
        ) AS Notas ON Notas.idTreinador = Utilizador.id
        WHERE Utilizador.ativo = 1
    ';
    $params = array();

    if ($pesquisa !== '') {
        $sql .= ' AND Utilizador.nome LIKE ?';
        $params[] = '%' . $pesquisa . '%';
    }
    if ($idModalidade > 0) {
        $sql .= ' AND Utilizador.id IN (
            SELECT idTreinador FROM Certificacao WHERE idModalidade = ? AND validada = 1
        )';
        $params[] = $idModalidade;
    }

    // Por avaliação: primeiro os que têm notas (IS NULL dá 0 para esses), da média maior para a menor
    if ($ordem === 'avaliacao') {
        $sql .= ' ORDER BY Notas.mediaNota IS NULL, Notas.mediaNota DESC, Utilizador.nome';
    } else {
        $sql .= ' ORDER BY Utilizador.nome';
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $treinadores = $stmt->fetchAll();

    foreach ($treinadores as $i => $t) {
        $treinadores[$i]['modalidades'] = getModalidadesValidadas($db, $t['id']);
        if ($t['totalNotas'] === null) $treinadores[$i]['totalNotas'] = 0;
    }
    return $treinadores;
}

// Resumo mostrado na dashboard do membro
function getResumoMembro($db, $idMembro) {

    $sql = '
        SELECT COUNT(*) AS total
        FROM Inscricao
        JOIN Aula ON Inscricao.idAula = Aula.id
        WHERE Inscricao.idMembro = ?
          AND Inscricao.estado = \'ATIVA\'
          AND Aula.cancelada = 0
          AND (Aula.data > ? OR (Aula.data = ? AND Aula.horaInicio > ?))
    ';

    $stmt = $db->prepare($sql);
    $stmt->execute(array($idMembro, date('Y-m-d'), date('Y-m-d'), date('H:i')));
    $aulas = (int) $stmt->fetch()['total'];

    $sql = '
        SELECT COUNT(*) AS total
        FROM SessaoPT
        WHERE idMembro = ?
          AND estado IN (\'PENDENTE\', \'CONFIRMADA\')
          AND (data > ? OR (data = ? AND horaInicio > ?))
    ';

    $stmt = $db->prepare($sql);
    $stmt->execute(array($idMembro, date('Y-m-d'), date('Y-m-d'), date('H:i')));
    $sessoes = (int) $stmt->fetch()['total'];

    $sql = '
        SELECT data, peso, altura, percentagemGordura
        FROM AvaliacaoFisica
        WHERE idMembro = ? AND estado = \'REALIZADA\'
        ORDER BY data DESC, id DESC
        LIMIT 1
    ';

    $stmt = $db->prepare($sql);
    $stmt->execute(array($idMembro));
    $avaliacao = $stmt->fetch();

    return array(
        'aulas' => $aulas,
        'sessoes' => $sessoes,
        'avaliacao' => $avaliacao
    );
}

// Muda a palavra-passe, guardando só o hash (bcrypt)
function alterarPassword($db, $idUtilizador, $novaPassword) {
    $stmt = $db->prepare('UPDATE Utilizador SET passwordHash = ? WHERE id = ?');
    $stmt->execute(array(password_hash($novaPassword, PASSWORD_DEFAULT), $idUtilizador));
}
