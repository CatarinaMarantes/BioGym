<?php
// Formulário de criar uma aula ou de editar uma aula futura (incluído em admin_aulas_tpl.php).
// A página define $modalidades, $salas, $treinadores e $aula (a aula a editar, ou null).

$edita = $aula !== null;
// Se estivermos a editar uma aula que já tem inscritos, certos campos críticos ficam bloqueados
// para não mudar de repente o horário/data/modalidade a quem já se inscreveu.
$bloqueado = $edita && $aula['totalInscritos'] > 0;
// Valores dos campos: os da aula a editar, ou vazios numa aula nova
$v = array();
foreach (array('idModalidade', 'idTreinador', 'nivel', 'idSala', 'lotacao', 'data', 'horaInicio', 'horaFim') as $campo) {
    $v[$campo] = $edita ? $aula[$campo] : '';
}

// Numa aula nova, define 'INICIANTE' como nível por defeito
if (!$edita) $v['nivel'] = 'INICIANTE';

// Depois de um erro ao guardar, repõe o que o administrador tinha escrito (ver guardarFormAula)
if (isset($_SESSION['formAula'])) {
    $g = $_SESSION['formAula'];
    unset($_SESSION['formAula']);
    if ((int) $g['idAula'] === ($edita ? (int) $aula['id'] : 0)) {
        $v['idModalidade'] = $g['idModalidade'];
        $v['idTreinador']  = $g['idTreinador'];
        $v['nivel']        = $g['nivel'];
        $v['idSala']       = $g['idSala'];
        $v['lotacao']      = $g['lotacao'];
        $v['data']         = $g['data'];
        $v['horaInicio']   = $g['inicio'];
        $v['horaFim']      = $g['fim'];
    }
}
?>
<section class="bloco">
    <!-- Título muda conforme seja edição ou criação -->
    <h2><?= $edita ? 'Editar aula' : 'Nova aula' ?></h2>
    <!-- Só mostra o formulário se existirem dados base mínimos para escolher (modalidade, sala e treinador) -->
    <?php if (empty($modalidades) || empty($salas) || empty($treinadores)) { ?>
        <p>É preciso existir pelo menos uma modalidade, uma sala e um treinador.</p>
    <?php } else { ?>
        <form action="actions/<?= $edita ? 'action_editar_aula.php' : 'action_criar_aula.php' ?>" method="post">
            <?php echo csrf_field(); ?>
            <?php if ($edita) { ?>
                <input type="hidden" name="idAula" value="<?= e($aula['id']) ?>">
            <?php } ?>

            <fieldset class="campos">
                <p>
                    <label for="idModalidade">Modalidade</label>
                    <select id="idModalidade" name="idModalidade" required<?= $bloqueado ? ' disabled' : '' ?>>
                        <option value="">Escolher…</option>
                        <?php foreach ($modalidades as $m) { ?>
                            <?php if (!$m['ativa'] && (int) $v['idModalidade'] !== (int) $m['id']) continue; // desativada: só aparece se for a da aula a editar ?>
                            <option value="<?= e($m['id']) ?>"<?= (int) $v['idModalidade'] === (int) $m['id'] ? ' selected' : '' ?>><?= e($m['nome']) ?></option>
                        <?php } ?>
                    </select>
                    <?php if ($bloqueado) { ?>
                        <input type="hidden" name="idModalidade" value="<?= e($aula['idModalidade']) ?>">
                    <?php } ?>
                </p>
                <p>
                    <label for="idTreinador">Treinador</label>
                    <select id="idTreinador" name="idTreinador" required>
                        <option value="">Escolher…</option>
                        <?php foreach ($treinadores as $t) { ?>
                            <option value="<?= e($t['id']) ?>"<?= (int) $v['idTreinador'] === (int) $t['id'] ? ' selected' : '' ?>>
                                <?= e($t['nome']) ?><?= $t['modalidades'] ? ' (' . e($t['modalidades']) . ')' : ' (sem certificações validadas)' ?>
                            </option>
                        <?php } ?>
                    </select>
                </p>
                <p>
                    <label for="nivel">Nível</label>
                    <select id="nivel" name="nivel" required>
                        <?php foreach (array('INICIANTE', 'INTERMEDIO', 'AVANCADO') as $n) { ?>
                            <option value="<?= e($n) ?>"<?= $v['nivel'] === $n ? ' selected' : '' ?>><?= e(nomeNivel($n)) ?></option>
                        <?php } ?>
                    </select>
                </p>
                <p>
                    <label for="idSala">Sala</label>
                    <select id="idSala" name="idSala" required>
                        <option value="">Escolher…</option>
                        <?php foreach ($salas as $s) { ?>
                            <option value="<?= e($s['id']) ?>"<?= (int) $v['idSala'] === (int) $s['id'] ? ' selected' : '' ?>><?= e($s['nome']) ?> (<?= e($s['capacidade']) ?> lugares)</option>
                        <?php } ?>
                    </select>
                </p>
                <p>
                    <label for="lotacao">Lotação máxima</label>
       <!-- Na edição, o mínimo não pode ser inferior ao número de inscritos já existentes (e nunca < 1) -->             
                    <input type="number" id="lotacao" name="lotacao" min="<?= $edita ? max(1, (int) $aula['totalInscritos']) : 1 ?>" value="<?= e($v['lotacao']) ?>" required>
                    <small class="ajuda">Máximo: a capacidade da sala.<?= $edita ? ' Mínimo: o número de inscritos (' . e($aula['totalInscritos']) . ').' : '' ?></small>
                </p>
                <p>
                    <label for="data">Data</label>
    <!-- Em aula nova, impede datas anteriores a hoje (min); em edição, não força min="hoje" caso a data original seja passada/especial,
                         e limita sempre até 1 ano à frente (max) -->
                    <input type="date" id="data" name="data" value="<?= e($v['data']) ?>"<?= $edita ? '' : ' min="' . date('Y-m-d') . '"' ?> max="<?= date('Y-m-d', strtotime('+1 year')) ?>" required<?= $bloqueado ? ' readonly' : '' ?>>
                </p>
                <p>
                    <label for="horaInicio">Hora de início</label>
                    <input type="time" id="horaInicio" name="horaInicio" min="07:00" max="22:00" value="<?= e($v['horaInicio']) ?>" required<?= $bloqueado ? ' readonly' : '' ?>>
                </p>
                <p>
                    <label for="horaFim">Hora de fim</label>
                    <input type="time" id="horaFim" name="horaFim" min="07:00" max="22:00" value="<?= e($v['horaFim']) ?>" required<?= $bloqueado ? ' readonly' : '' ?>>
                </p>
            </fieldset>
<!-- Aviso geral de disponibilidade e aviso específico quando há inscritos -->
            <p class="ajuda">
                A sala e o treinador têm de estar livres nesse horário.
                <?= $bloqueado ? 'Esta aula tem inscritos, por isso a modalidade, a data e o horário não podem ser alterados: cancele a aula e crie outra.' : '' ?>
            </p>
<!-- Botões de submissão e cancelamento -->
            <p class="acoes">
                <button type="submit" class="botao"><?= $edita ? 'Guardar alterações' : 'Criar aula' ?></button>
                <!-- A editar, volta à página da aula; a criar, volta à lista -->
                <a href="<?= $edita ? 'admin_aula.php?id=' . e($aula['id']) : 'admin_aulas.php' ?>" class="botao-secundario">Cancelar</a>
            </p>
        </form>
    <?php } ?>
</section>
