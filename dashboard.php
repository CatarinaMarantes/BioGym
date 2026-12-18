<?php
// Painel inicial, com uma secção por papel
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/validacao.php';
require_once __DIR__ . '/database/init.php';
require_once __DIR__ . '/database/utilizador.php';
require_once __DIR__ . '/database/aula.php';
require_once __DIR__ . '/database/modalidade.php';
require_once __DIR__ . '/database/sessao_pt.php';
require_once __DIR__ . '/database/plano.php';
require_once __DIR__ . '/database/avaliacao.php';
require_once __DIR__ . '/database/certificacao.php';
require_once __DIR__ . '/database/equipamento.php';
require_once __DIR__ . '/templates/common.php';

requerLogin();

$error_msg = null;
try {
    $db = getDatabaseConnection();
    // Resumo da área de membro
    $resumo = null;
    $plano = null;
    if (temPapel('MEMBRO')) {
        $resumo = getResumoMembro($db, $_SESSION['id']);

        // O plano atual é o da avaliação física mais recente (a primeira da lista)
        $avaliacoes = getAvaliacoesMembro($db, $_SESSION['id']);
        if (!empty($avaliacoes)) $plano = getPlano($db, $avaliacoes[0]['idPlanoTreino']);
    }

    // Resumo da área de treinador
    if (temPapel('TREINADOR')) {
        $treinador = array('aulas' => 0, 'sessoes' => 0, 'porConfirmar' => 0, 'certificacoes' => 0, 'porValidar' => 0);

        foreach (getAulasTreinador($db, $_SESSION['id']) as $aula) {
            if (!$aula['cancelada'] && dataHoraNoFuturo($aula['data'], $aula['horaInicio'])) $treinador['aulas']++;
        }
        foreach (getSessoesTreinador($db, $_SESSION['id']) as $s) {
            if (!dataHoraNoFuturo($s['data'], $s['horaInicio'])) continue; // só as que ainda vão acontecer
            if ($s['estado'] === 'CONFIRMADA') $treinador['sessoes']++;
            if ($s['estado'] === 'PENDENTE') $treinador['porConfirmar']++;
        }
        foreach (getCertificacoesTreinador($db, $_SESSION['id']) as $c) {
            if ($c['validada']) {
                $treinador['certificacoes']++;
            } else {
                $treinador['porValidar']++;
            }
        }
        $treinador['avaliacoes'] = count(getAvaliacoesRegistadasPor($db, $_SESSION['id']));
        $treinador['planos'] = count(getPlanos($db, $_SESSION['id']));
    }

    // Resumo da administração
    if (temPapel('ADMIN')) {
        $admin = array('ativos' => 0, 'desativados' => 0, 'manutencao' => 0);
        foreach (getUtilizadoresComPapeis($db) as $u) {
            if ($u['ativo']) {
                $admin['ativos']++;
            } else {
                $admin['desativados']++;
            }
        }
        $admin['aulas'] = contarAulasDisponiveis($db);
        $admin['modalidades'] = count(getModalidades($db));
        $equipamentos = getEquipamentos($db);
        $admin['equipamentos'] = count($equipamentos);
        foreach ($equipamentos as $q) {
            if ($q['estado'] === 'EM_MANUTENCAO') $admin['manutencao']++;
        }
        $admin['porValidar'] = count(getCertificacoesPendentes($db));
    }
} catch (PDOException $e) {
    $error_msg = 'Não foi possível carregar o painel.';
}

include __DIR__ . '/templates/header_tpl.php';
if ($error_msg === null) {
    include __DIR__ . '/templates/dashboard_tpl.php';
} else {
    include __DIR__ . '/templates/erro_tpl.php';
}
include __DIR__ . '/templates/footer_tpl.php';
