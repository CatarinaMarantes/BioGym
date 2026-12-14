<?php
// Formulário de criar uma aula ou de editar uma aula futura (incluído em admin_aulas_tpl.php).
// A página define $modalidades, $salas, $treinadores e $aula (a aula a editar, ou null).
// Se a aula já tem inscritos, a modalidade, a data e o horário ficam só de leitura.
$edita = $aula !== null;
$bloqueado = $edita && $aula['totalInscritos'] > 0;
// Valores dos campos: os da aula a editar, ou vazios numa aula nova
$v = array();
foreach (array('idModalidade', 'idTreinador', 'nivel', 'idSala', 'lotacao', 'data', 'horaInicio', 'horaFim') as $campo) {
    $v[$campo] = $edita ? $aula[$campo] : '';
}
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
<section class="formulario largo">
    <h2><?= $edita ? 'Editar aula' : 'Nova aula' ?></h2>
    <?php if (empty($modalidades) || empty($salas) || empty($treinadores)) { ?>
        <p>É preciso existir pelo menos uma modalidade, uma sala e um treinador.</p>
    <?php } else { ?>
        <form action="actions/<?= $edita ? 'action_editar_aula.php' : 'action_criar_aula.php' ?>" method="post">
            <?php drawCsrf(); ?>
            <?php if ($edita) { ?>
                <input type="hidden" name="idAula" value="<?= e($aula['id']) ?>">
            <?php } ?>

            <fieldset class="campos">
                <p>
                    <label for="idModalidade">Modalidade</label>
                    <select id="idModalidade" name="idModalidade" required<?= $bloqueado ? ' disabled' : '' ?>>
                        <option value="">Escolher…</option>
                        <?php foreach ($modalidades as $m) { ?>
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
            </fieldset>

            <fieldset class="campos">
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
                    <label for="lotacao">Lotação (n.º máximo de participantes)</label>
                    <input type="number" id="lotacao" name="lotacao" min="<?= $edita ? max(1, (int) $aula['totalInscritos']) : 1 ?>" value="<?= e($v['lotacao']) ?>" required>
                    <small class="ajuda">Máximo: a capacidade da sala.<?= $edita ? ' Mínimo: o número de inscritos (' . e($aula['totalInscritos']) . ').' : '' ?></small>
                </p>
            </fieldset>

            <fieldset class="campos">
                <p>
                    <label for="data">Data</label>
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

            <small class="ajuda">
                A sala e o treinador têm de estar livres nesse horário.
                <?= $bloqueado ? 'Esta aula tem inscritos, por isso a modalidade, a data e o horário não podem ser alterados: cancele a aula e crie outra.' : '' ?>
            </small>

            <span class="acoes">
                <button type="submit" class="botao"><?= $edita ? 'Guardar alterações' : 'Criar aula' ?></button>
                <?php if ($edita) { ?>
                    <a href="admin_aulas.php" class="botao-secundario">Voltar</a>
                <?php } ?>
            </span>
        </form>
    <?php } ?>
</section>
