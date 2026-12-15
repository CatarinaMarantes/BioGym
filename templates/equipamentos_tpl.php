<?php drawCabecalhoPagina('BioGym · Espaços', 'Estado dos equipamentos', 'Vê o que está disponível ou em manutenção antes de vires treinar.'); ?>

<!-- Se não existirem equipamentos carregados na BD, mostra uma mensagem vazia -->
<?php if (empty($equipamentos)) { ?>

    <p class="vazio">Ainda não há equipamentos registados.</p>

<?php } else { ?>
<!-- Contentor com scroll horizontal para não quebrar a tabela em ecrãs mais estreitos -->
    <section class="tabela-scroll">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Equipamento</th>
                    <th>Sala</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipamentos as $q) {
                    $estado = estadoEquipamento($q['estado']);
                    // Um equipamento em armazém (sem sala) não pode ser usado, mesmo que funcione
                    if (!$q['sala']) $estado = array('Indisponível', 'neutro'); ?>
                    <tr>
                        <td><?= e($q['nome']) ?></td>
                        <td><?= $q['sala'] ? e($q['sala']) : 'Armazém' ?></td>
                        <td><?php drawEstado($estado[0], $estado[1]); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>

<?php } ?>
